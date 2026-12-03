<?php

namespace App\Http\Requests\Api\Client\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fullname'              => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone_number'          => ['nullable', 'string', 'max:20', 'unique:users,phone_number'],
            'password'              => ['required', 'string', 'min:6', 'confirmed'],
            'password_confirmation' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'fullname.required'              => 'Vui lòng nhập họ và tên.',
            'email.required'                 => 'Vui lòng nhập địa chỉ email.',
            'email.email'                    => 'Địa chỉ email không hợp lệ.',
            'email.unique'                   => 'Địa chỉ email này đã được sử dụng.',
            'phone_number.max'               => 'Số điện thoại không được vượt quá 20 ký tự.',
            'phone_number.unique'            => 'Số điện thoại này đã được đăng ký tài khoản khác.',
            'password.required'              => 'Vui lòng nhập mật khẩu.',
            'password.min'                   => 'Mật khẩu phải có tối thiểu 6 ký tự.',
            'password.confirmed'             => 'Mật khẩu xác nhận không khớp.',
            'password_confirmation.required' => 'Vui lòng nhập lại mật khẩu xác nhận.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Dữ liệu đăng ký không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
