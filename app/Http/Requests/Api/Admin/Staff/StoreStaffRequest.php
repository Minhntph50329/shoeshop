<?php

namespace App\Http\Requests\Api\Admin\Staff;

use App\Http\Requests\Api\BaseApiRequest;

class StoreStaffRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'fullname'       => 'required|string|max:255',
            'email'          => 'required|email|max:255|unique:users,email',
            'phone_number'   => 'nullable|string|max:20',
            'password'       => 'required|string|min:6',
            'role'           => 'required|in:Super Admin,Admin,Staff|exists:roles,name',
            'status'         => 'required|in:active,locked',
            'gender'         => 'nullable|in:male,female,other',
            'birthday'       => 'nullable|date',
            'bank_name'      => 'nullable|string|max:255',
            'user_bank_name' => 'nullable|string|max:255',
            'bank_account'   => 'nullable|string|max:255',
            'reason_lock'    => 'nullable|string|max:500',
            'avatar'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'fullname.required' => 'Vui lòng nhập họ và tên.',
            'fullname.max'      => 'Họ và tên không được vượt quá 255 ký tự.',
            'email.required'    => 'Vui lòng nhập địa chỉ email.',
            'email.email'       => 'Địa chỉ email không đúng định dạng.',
            'email.unique'      => 'Địa chỉ email này đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min'      => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'role.required'     => 'Vui lòng chọn vai trò.',
            'role.in'           => 'Vai trò không hợp lệ.',
            'role.exists'       => 'Vai trò không tồn tại trong hệ thống.',
            'status.required'   => 'Vui lòng chọn trạng thái tài khoản.',
            'status.in'         => 'Trạng thái tài khoản không hợp lệ.',
            'gender.in'         => 'Giới tính không hợp lệ.',
            'birthday.date'     => 'Ngày sinh không đúng định dạng ngày.',
            'avatar.image'      => 'File tải lên phải là hình ảnh.',
            'avatar.mimes'      => 'Ảnh phải có định dạng jpeg, png, jpg, gif hoặc webp.',
            'avatar.max'        => 'Dung lượng ảnh đại diện không được vượt quá 2MB.',
        ];
    }
}
