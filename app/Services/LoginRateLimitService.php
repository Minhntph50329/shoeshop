<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LoginRateLimitService
{
    public const MAX_ATTEMPTS = 3;
    public const BASE_LOCK_SECONDS = 30;
    public const CACHE_TTL_SECONDS = 86400; // 24 giờ

    /**
     * Tạo cache key duy nhất theo email (lowercase) kết hợp IP
     */
    public function throttleKey(string $email, Request $request): string
    {
        $normalizedEmail = mb_strtolower(trim($email));
        $ip = $request->ip() ?? '127.0.0.1';

        return 'login_throttle:' . sha1($normalizedEmail . '|' . $ip);
    }

    /**
     * Kiểm tra xem cặp email + IP hiện tại có đang bị khóa đăng nhập hay không.
     * Trả về số giây còn lại nếu đang bị khóa, ngược lại trả về 0.
     */
    public function getRemainingLockSeconds(string $key): int
    {
        $state = Cache::get($key);
        if (!is_array($state) || empty($state['locked_until'])) {
            return 0;
        }

        $remaining = (int) $state['locked_until'] - time();

        return $remaining > 0 ? $remaining : 0;
    }

    /**
     * Ghi nhận một lần đăng nhập thất bại và trả về trạng thái mới:
     * - locked: bool
     * - retry_after: int (số giây bị khóa nếu locked = true)
     * - remaining_attempts: int (số lần còn lại nếu chưa bị khóa)
     * - lock_level: int
     */
    public function recordFailedAttempt(string $key): array
    {
        $state = Cache::get($key, [
            'attempts'     => 0,
            'lock_level'   => 0,
            'locked_until' => null,
        ]);

        $now = time();

        // Nếu vẫn đang trong thời gian khóa, không tăng thêm cấp độ mà trả về thời gian còn lại
        if (!empty($state['locked_until']) && $now < (int) $state['locked_until']) {
            return [
                'locked'             => true,
                'retry_after'        => (int) $state['locked_until'] - $now,
                'remaining_attempts' => 0,
                'lock_level'         => (int) ($state['lock_level'] ?? 1),
            ];
        }

        // Nếu đã từng bị khóa và vừa hết thời gian khóa, tiếp tục sai sẽ tăng cấp độ khóa ngay (60s, 120s...)
        if ((int) ($state['lock_level'] ?? 0) >= 1) {
            $newLevel = (int) $state['lock_level'] + 1;
            $lockSeconds = $this->calculateLockSeconds($newLevel);

            $newState = [
                'attempts'     => self::MAX_ATTEMPTS,
                'lock_level'   => $newLevel,
                'locked_until' => $now + $lockSeconds,
            ];

            Cache::put($key, $newState, self::CACHE_TTL_SECONDS);

            return [
                'locked'             => true,
                'retry_after'        => $lockSeconds,
                'remaining_attempts' => 0,
                'lock_level'         => $newLevel,
            ];
        }

        // Chưa từng bị khóa: tăng số lần sai (1 -> 2 -> 3)
        $attempts = (int) ($state['attempts'] ?? 0) + 1;

        if ($attempts >= self::MAX_ATTEMPTS) {
            $newLevel = 1;
            $lockSeconds = $this->calculateLockSeconds($newLevel);

            $newState = [
                'attempts'     => $attempts,
                'lock_level'   => $newLevel,
                'locked_until' => $now + $lockSeconds,
            ];

            Cache::put($key, $newState, self::CACHE_TTL_SECONDS);

            return [
                'locked'             => true,
                'retry_after'        => $lockSeconds,
                'remaining_attempts' => 0,
                'lock_level'         => $newLevel,
            ];
        }

        $newState = [
            'attempts'     => $attempts,
            'lock_level'   => 0,
            'locked_until' => null,
        ];

        Cache::put($key, $newState, self::CACHE_TTL_SECONDS);

        return [
            'locked'             => false,
            'retry_after'        => 0,
            'remaining_attempts' => max(0, self::MAX_ATTEMPTS - $attempts),
            'lock_level'         => 0,
        ];
    }

    /**
     * Reset bộ đếm và thời gian khóa khi đăng nhập thành công
     */
    public function clear(string $key): void
    {
        Cache::forget($key);
    }

    /**
     * Tính thời gian khóa theo cấp độ:
     * Cấp 1: 30s, Cấp 2: 60s, Cấp 3: 120s, Cấp 4: 240s...
     */
    protected function calculateLockSeconds(int $level): int
    {
        return self::BASE_LOCK_SECONDS * (2 ** max(0, $level - 1));
    }
}
