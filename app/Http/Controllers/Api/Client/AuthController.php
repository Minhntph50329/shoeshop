<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\Api\Client\Auth\ApiLoginRequest;
use App\Http\Requests\Api\Client\Auth\ApiRegisterRequest;
use App\Http\Resources\Client\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\LoginNotification;
use App\Mail\VerifyRegistration;
use App\Services\AdminNotificationService;
use App\Services\LoginRateLimitService;
use App\Services\EmailOtpService;

class AuthController extends Controller
{
    /**
     * POST /api/client/auth/register
     * Gửi mã OTP xác thực về email (hiệu lực 1 phút) trước khi tạo tài khoản
     */
    public function register(ApiRegisterRequest $request, EmailOtpService $otpService)
    {
        $validated = $request->validated();
        $email = mb_strtolower(trim($validated['email']));

        $pendingData = [
            'fullname'     => $validated['fullname'],
            'email'        => $email,
            'phone_number' => $validated['phone_number'] ?? null,
            'password'     => Hash::make($validated['password']),
        ];

        try {
            $expiresIn = $otpService->sendRegisterOtp($email, $pendingData);
        } catch (\Exception $e) {
            Log::warning('Không thể gửi email OTP đăng ký: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể gửi mã OTP tới email này. Vui lòng kiểm tra lại địa chỉ email và thử lại.',
            ], 500);
        }

        return response()->json([
            'success'      => true,
            'requires_otp' => true,
            'message'      => 'Mã OTP gồm 6 chữ số đã được gửi đến email của bạn. Mã chỉ có hiệu lực trong 1 phút.',
            'data'         => [
                'email'      => $email,
                'expires_in' => $expiresIn,
            ],
        ]);
    }

    /**
     * POST /api/client/auth/register/verify-otp
     * Xác thực mã OTP và hoàn tất đăng ký tài khoản
     */
    public function verifyRegisterOtp(Request $request, EmailOtpService $otpService)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ], [
            'email.required' => 'Vui lòng cung cấp địa chỉ email.',
            'email.email'    => 'Email không đúng định dạng.',
            'otp.required'   => 'Vui lòng nhập mã OTP.',
            'otp.digits'     => 'Mã OTP phải gồm đúng 6 chữ số.',
        ]);

        $email = mb_strtolower(trim($validated['email']));
        $result = $otpService->verifyRegisterOtp($email, $validated['otp']);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], 422);
        }

        if (User::where('email', $email)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Email này đã được đăng ký trước đó.',
            ], 422);
        }

        $pending = $result['data'];
        $user = User::create([
            'fullname'          => $pending['fullname'],
            'email'             => $pending['email'],
            'phone_number'      => $pending['phone_number'] ?? null,
            'password'          => $pending['password'],
            'role'              => 'client',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        // Gửi thông báo cho quản trị viên
        try {
            if (class_exists(AdminNotificationService::class)) {
                app(AdminNotificationService::class)->sendNewCustomer($user);
            }
        } catch (\Exception $e) {
            Log::warning('Không thể gửi thông báo admin khi có khách hàng mới: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Xác thực OTP và đăng ký tài khoản thành công! Bạn có thể đăng nhập ngay bây giờ.',
            'data'    => [
                'user' => new UserResource($user),
            ],
        ], 201);
    }

    /**
     * POST /api/client/auth/register/resend-otp
     * Gửi lại mã OTP đăng ký (hiệu lực 1 phút)
     */
    public function resendRegisterOtp(Request $request, EmailOtpService $otpService)
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Vui lòng cung cấp địa chỉ email.',
            'email.email'    => 'Email không đúng định dạng.',
        ]);

        try {
            $result = $otpService->resendRegisterOtp($validated['email']);
        } catch (\Exception $e) {
            Log::warning('Không thể gửi lại email OTP đăng ký: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể gửi lại mã OTP. Vui lòng thử lại sau.',
            ], 500);
        }

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'data'    => [
                'expires_in' => $result['expires_in'],
            ],
        ]);
    }

    /**
     * POST /api/client/auth/login
     * Đăng nhập tài khoản
     */
    public function login(ApiLoginRequest $request, LoginRateLimitService $rateLimiter)
    {
        $credentials = [
            'email'    => $request->email,
            'password' => $request->password,
        ];

        $throttleKey = $rateLimiter->throttleKey($credentials['email'], $request);

        // 1. Kiểm tra nếu đang bị khóa đăng nhập
        $remainingLock = $rateLimiter->getRemainingLockSeconds($throttleKey);
        if ($remainingLock > 0) {
            return response()->json([
                'success'     => false,
                'locked'      => true,
                'retry_after' => $remainingLock,
                'remaining_attempts' => 0,
                'message'     => "Bạn đã nhập sai quá nhiều lần. Vui lòng thử lại sau {$remainingLock} giây.",
            ], 429);
        }

        $user = User::where('email', $request->email)->first();

        // 2. Kiểm tra tài khoản tồn tại & mật khẩu khớp (trả thông báo chung để không lộ email tồn tại)
        if (!$user || !Hash::check($request->password, $user->password)) {
            $limitState = $rateLimiter->recordFailedAttempt($throttleKey);

            if ($limitState['locked']) {
                return response()->json([
                    'success'            => false,
                    'locked'             => true,
                    'retry_after'        => $limitState['retry_after'],
                    'remaining_attempts' => 0,
                    'message'            => "Bạn đã nhập sai quá nhiều lần. Đăng nhập bị tạm khóa trong {$limitState['retry_after']} giây.",
                ], 429);
            }

            return response()->json([
                'success'            => false,
                'locked'             => false,
                'retry_after'        => 0,
                'remaining_attempts' => $limitState['remaining_attempts'],
                'message'            => "Thông tin đăng nhập không chính xác. Bạn còn {$limitState['remaining_attempts']} lần thử.",
            ], 422);
        }

        // Kiểm tra trạng thái tài khoản bị khóa bởi Admin
        if ($user->status === 'locked') {
            $reason = $user->reason_lock ? ' Lý do: ' . $user->reason_lock : '';
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản của bạn đã bị khóa.' . $reason,
            ], 403);
        }

        // Kiểm tra tài khoản đã xác nhận email chưa
        if (is_null($user->email_verified_at)) {
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản của bạn chưa được xác nhận. Vui lòng kiểm tra email để xác nhận.',
            ], 403);
        }

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $rateLimiter->clear($throttleKey);
            $request->session()->regenerate();

            $currentUser = Auth::user();

            // Gửi email thông báo đăng nhập (bọc try-catch)
            try {
                Mail::to($currentUser->email)->send(new LoginNotification(
                    $currentUser,
                    now()->format('d/m/Y H:i:s'),
                    $request->ip(),
                    $request->userAgent()
                ));
            } catch (\Exception $e) {
                Log::info('Không thể gửi mail thông báo đăng nhập: ' . $e->getMessage());
            }

            $isAdmin = $currentUser->isAdmin();
            $redirectUrl = $isAdmin ? route('admin.dashboard') : url('/');

            return response()->json([
                'success' => true,
                'message' => 'Đăng nhập thành công!',
                'data'    => [
                    'user'         => new UserResource($currentUser),
                    'is_admin'     => $isAdmin,
                    'redirect_url' => $redirectUrl,
                ],
            ]);
        }

        $limitState = $rateLimiter->recordFailedAttempt($throttleKey);

        if ($limitState['locked']) {
            return response()->json([
                'success'            => false,
                'locked'             => true,
                'retry_after'        => $limitState['retry_after'],
                'remaining_attempts' => 0,
                'message'            => "Bạn đã nhập sai quá nhiều lần. Đăng nhập bị tạm khóa trong {$limitState['retry_after']} giây.",
            ], 429);
        }

        return response()->json([
            'success'            => false,
            'locked'             => false,
            'retry_after'        => 0,
            'remaining_attempts' => $limitState['remaining_attempts'],
            'message'            => "Thông tin đăng nhập không chính xác. Bạn còn {$limitState['remaining_attempts']} lần thử.",
        ], 422);
    }

    /**
     * POST /api/client/auth/logout
     * Đăng xuất tài khoản
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Đã đăng xuất thành công.',
        ]);
    }

    /**
     * GET /api/client/auth/me
     * Lấy thông tin tài khoản hiện tại
     */
    public function me(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập.',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data'    => new UserResource(Auth::user()),
        ]);
    }
}
