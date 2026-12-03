<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\EmailOtpService;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Api\Client\Profile\ApiUpdateProfileRequest;
use App\Http\Requests\Api\Client\Profile\ApiUpdatePasswordRequest;
use App\Http\Requests\Api\Client\Profile\ApiStoreAddressRequest;
use App\Http\Resources\Client\UserProfileResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * GET /api/client/profile
     * Lấy thông tin tài khoản đang đăng nhập
     */
    public function index()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để xem thông tin tài khoản.',
            ], 401);
        }

        $user = Auth::user()->load('addresses');

        return response()->json([
            'success' => true,
            'data'    => new UserProfileResource($user),
        ]);
    }

    /**
     * POST|PUT /api/client/profile
     * Cập nhật thông tin cá nhân & ảnh đại diện
     */
    public function updateProfile(ApiUpdateProfileRequest $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $user = Auth::user();
        $validated = $request->validated();

        // Xử lý upload avatar nếu có
        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                $oldPath = str_replace('storage/', '', $user->avatar);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('avatar')->store('users', 'public');
            $validated['avatar'] = 'storage/' . $path;
        }

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thông tin cá nhân thành công!',
            'data'    => new UserProfileResource($user->fresh(['addresses'])),
        ]);
    }

    /**
     * PUT /api/client/profile/password
     * Đổi mật khẩu tài khoản
     */
    public function updatePassword(ApiUpdatePasswordRequest $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mật khẩu hiện tại không chính xác.',
                'errors'  => [
                    'current_password' => ['Mật khẩu hiện tại không chính xác.'],
                ],
            ], 422);
        }

        $user->update([
            'password'           => Hash::make($request->password),
            'is_change_password' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đổi mật khẩu thành công!',
        ]);
    }

    /**
     * GET /api/client/profile/addresses
     * Lấy danh sách địa chỉ nhận hàng của người dùng
     */
    public function getAddresses()
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $addresses = Auth::user()->addresses()->latest()->get()->map(function ($addr) {
            $typeLabel = match ($addr->address_type) {
                'home'   => 'Nhà riêng',
                'office' => 'Văn phòng',
                default  => 'Khác',
            };
            return [
                'id'                 => $addr->id,
                'fullname'           => $addr->fullname,
                'phone_number'       => $addr->phone_number,
                'address'            => $addr->address,
                'province'           => $addr->province,
                'district'           => $addr->district,
                'ward'               => $addr->ward,
                'street'             => $addr->street,
                'address_type'       => $addr->address_type,
                'address_type_label' => $typeLabel,
                'is_default'         => (bool) $addr->is_default,
                'full_address'       => $addr->full_address,
            ];
        });

        return response()->json([
            'success' => true,
            'data'    => $addresses,
        ]);
    }

    /**
     * POST /api/client/profile/addresses
     * Thêm địa chỉ nhận hàng mới
     */
    public function storeAddress(ApiStoreAddressRequest $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $user = Auth::user();
        $validated = $request->validated();
        $isDefault = $request->boolean('is_default');

        if ($isDefault || $user->addresses()->count() === 0) {
            $user->addresses()->update(['is_default' => false]);
            $validated['is_default'] = true;
        }

        $validated['user_id'] = $user->id;

        $address = UserAddress::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Thêm địa chỉ giao hàng thành công!',
            'data'    => [
                'id'           => $address->id,
                'fullname'     => $address->fullname,
                'phone_number' => $address->phone_number,
                'address'      => $address->address,
                'province'     => $address->province,
                'district'     => $address->district,
                'ward'         => $address->ward,
                'street'       => $address->street,
                'address_type' => $address->address_type,
                'is_default'   => (bool) $address->is_default,
                'full_address' => $address->full_address,
            ],
        ], 201);
    }

    /**
     * DELETE /api/client/profile/addresses/{id}
     * Xóa địa chỉ nhận hàng
     */
    public function destroyAddress($id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $address = UserAddress::where('user_id', Auth::id())->where('id', $id)->first();

        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy địa chỉ giao hàng.',
            ], 404);
        }

        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa địa chỉ giao hàng thành công.',
        ]);
    }

    /**
     * POST /api/client/profile/change-email/send-otp
     * Gửi mã OTP xác nhận (hiệu lực 1 phút) đến địa chỉ email mới
     */
    public function sendChangeEmailOtp(Request $request, EmailOtpService $otpService)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $user = Auth::user();

        $validated = $request->validate([
            'new_email' => 'required|email|max:255',
        ], [
            'new_email.required' => 'Vui lòng nhập địa chỉ email mới.',
            'new_email.email'    => 'Địa chỉ email mới không đúng định dạng.',
            'new_email.max'      => 'Địa chỉ email không được vượt quá 255 ký tự.',
        ]);

        $newEmail = mb_strtolower(trim($validated['new_email']));

        if ($newEmail === mb_strtolower(trim($user->email))) {
            return response()->json([
                'success' => false,
                'message' => 'Email mới phải khác với địa chỉ email hiện tại.',
            ], 422);
        }

        if (User::where('email', $newEmail)->where('id', '!=', $user->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Địa chỉ email này đã được sử dụng bởi tài khoản khác.',
            ], 422);
        }

        try {
            $expiresIn = $otpService->sendChangeEmailOtp($user->id, $newEmail, $user->fullname ?? 'Quý khách');
        } catch (\Exception $e) {
            Log::warning('Không thể gửi OTP đổi email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Không thể gửi mã OTP đến email mới. Vui lòng kiểm tra lại email và thử lại.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Mã OTP gồm 6 chữ số đã được gửi đến email mới. Mã chỉ có hiệu lực trong 1 phút.',
            'data'    => [
                'new_email'  => $newEmail,
                'expires_in' => $expiresIn,
            ],
        ]);
    }

    /**
     * POST /api/client/profile/change-email/verify-otp
     * Xác nhận mã OTP và cập nhật địa chỉ email mới cho người dùng
     */
    public function verifyChangeEmailOtp(Request $request, EmailOtpService $otpService)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $user = Auth::user();

        $validated = $request->validate([
            'new_email' => 'required|email|max:255',
            'otp'       => 'required|digits:6',
        ], [
            'new_email.required' => 'Vui lòng nhập địa chỉ email mới.',
            'new_email.email'    => 'Địa chỉ email mới không đúng định dạng.',
            'otp.required'       => 'Vui lòng nhập mã OTP.',
            'otp.digits'         => 'Mã OTP phải gồm đúng 6 chữ số.',
        ]);

        $newEmail = mb_strtolower(trim($validated['new_email']));
        $result = $otpService->verifyChangeEmailOtp($user->id, $newEmail, $validated['otp']);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], 422);
        }

        if (User::where('email', $newEmail)->where('id', '!=', $user->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Địa chỉ email này đã được sử dụng bởi tài khoản khác.',
            ], 422);
        }

        $user->update([
            'email'             => $newEmail,
            'email_verified_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đổi địa chỉ email mới thành công!',
            'data'    => [
                'email' => $user->email,
            ],
        ]);
    }
}
