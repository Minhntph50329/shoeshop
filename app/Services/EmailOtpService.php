<?php

namespace App\Services;

use App\Mail\OtpVerificationMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class EmailOtpService
{
    public const OTP_TTL_SECONDS = 60; // Hiệu lực đúng 1 phút (60 giây)
    public const PENDING_TTL_SECONDS = 900; // Lưu dữ liệu tạm 15 phút để hỗ trợ gửi lại OTP

    /**
     * Sinh mã OTP 6 chữ số
     */
    public function generateCode(): string
    {
        return (string) random_int(100000, 999999);
    }

    /**
     * Lưu thông tin đăng ký tạm + tạo & gửi OTP đăng ký (hiệu lực 60 giây)
     */
    public function sendRegisterOtp(string $email, array $pendingData): int
    {
        $normalizedEmail = mb_strtolower(trim($email));
        $otp = $this->generateCode();
        $expiresAt = time() + self::OTP_TTL_SECONDS;

        // Lưu dữ liệu đăng ký tạm để có thể resend nếu OTP 60s hết hạn
        Cache::put($this->registerPendingKey($normalizedEmail), $pendingData, self::PENDING_TTL_SECONDS);

        // Lưu mã OTP chỉ có hiệu lực đúng 60 giây
        Cache::put($this->registerOtpKey($normalizedEmail), [
            'otp'        => $otp,
            'expires_at' => $expiresAt,
        ], self::OTP_TTL_SECONDS);

        Mail::to($normalizedEmail)->send(new OtpVerificationMail(
            otp: $otp,
            purpose: 'register',
            recipientName: $pendingData['fullname'] ?? 'Quý khách',
            ttlSeconds: self::OTP_TTL_SECONDS
        ));

        return self::OTP_TTL_SECONDS;
    }

    /**
     * Gửi lại OTP đăng ký từ dữ liệu tạm đã lưu
     */
    public function resendRegisterOtp(string $email): array
    {
        $normalizedEmail = mb_strtolower(trim($email));
        $pendingData = Cache::get($this->registerPendingKey($normalizedEmail));

        if (!is_array($pendingData)) {
            return [
                'success' => false,
                'message' => 'Phiên đăng ký đã hết hạn. Vui lòng điền lại thông tin đăng ký.',
            ];
        }

        $ttl = $this->sendRegisterOtp($normalizedEmail, $pendingData);

        return [
            'success'    => true,
            'expires_in' => $ttl,
            'message'    => 'Mã OTP mới đã được gửi đến email của bạn. Mã có hiệu lực trong 1 phút.',
        ];
    }

    /**
     * Xác thực OTP đăng ký; trả về pendingData nếu hợp lệ
     */
    public function verifyRegisterOtp(string $email, string $otp): array
    {
        $normalizedEmail = mb_strtolower(trim($email));
        $otpData = Cache::get($this->registerOtpKey($normalizedEmail));
        $pendingData = Cache::get($this->registerPendingKey($normalizedEmail));

        if (!is_array($otpData) || time() > (int) ($otpData['expires_at'] ?? 0)) {
            return [
                'success' => false,
                'message' => 'Mã OTP đã hết hạn (hiệu lực 1 phút) hoặc không tồn tại. Vui lòng yêu cầu gửi lại mã mới.',
            ];
        }

        if (!hash_equals((string) $otpData['otp'], trim($otp))) {
            return [
                'success' => false,
                'message' => 'Mã OTP không chính xác. Vui lòng kiểm tra lại.',
            ];
        }

        if (!is_array($pendingData)) {
            return [
                'success' => false,
                'message' => 'Thông tin đăng ký đã hết hạn. Vui lòng đăng ký lại.',
            ];
        }

        Cache::forget($this->registerOtpKey($normalizedEmail));
        Cache::forget($this->registerPendingKey($normalizedEmail));

        return [
            'success' => true,
            'data'    => $pendingData,
        ];
    }

    /**
     * Tạo & gửi OTP đổi email mới (hiệu lực 60 giây)
     */
    public function sendChangeEmailOtp(int $userId, string $newEmail, string $recipientName = 'Quý khách'): int
    {
        $normalizedEmail = mb_strtolower(trim($newEmail));
        $otp = $this->generateCode();
        $expiresAt = time() + self::OTP_TTL_SECONDS;

        Cache::put($this->changeEmailOtpKey($userId, $normalizedEmail), [
            'otp'        => $otp,
            'new_email'  => $normalizedEmail,
            'expires_at' => $expiresAt,
        ], self::OTP_TTL_SECONDS);

        Mail::to($normalizedEmail)->send(new OtpVerificationMail(
            otp: $otp,
            purpose: 'change_email',
            recipientName: $recipientName,
            ttlSeconds: self::OTP_TTL_SECONDS
        ));

        return self::OTP_TTL_SECONDS;
    }

    /**
     * Xác thực OTP đổi email mới
     */
    public function verifyChangeEmailOtp(int $userId, string $newEmail, string $otp): array
    {
        $normalizedEmail = mb_strtolower(trim($newEmail));
        $key = $this->changeEmailOtpKey($userId, $normalizedEmail);
        $otpData = Cache::get($key);

        if (!is_array($otpData) || time() > (int) ($otpData['expires_at'] ?? 0)) {
            return [
                'success' => false,
                'message' => 'Mã OTP đã hết hạn (hiệu lực 1 phút) hoặc không tồn tại. Vui lòng gửi lại mã mới.',
            ];
        }

        if (!hash_equals((string) $otpData['otp'], trim($otp))) {
            return [
                'success' => false,
                'message' => 'Mã OTP không chính xác. Vui lòng kiểm tra lại.',
            ];
        }

        Cache::forget($key);

        return [
            'success'   => true,
            'new_email' => $normalizedEmail,
        ];
    }

    protected function registerOtpKey(string $email): string
    {
        return 'register_otp:' . sha1($email);
    }

    protected function registerPendingKey(string $email): string
    {
        return 'register_pending:' . sha1($email);
    }

    protected function changeEmailOtpKey(int $userId, string $newEmail): string
    {
        return 'change_email_otp:' . $userId . ':' . sha1($newEmail);
    }
}
