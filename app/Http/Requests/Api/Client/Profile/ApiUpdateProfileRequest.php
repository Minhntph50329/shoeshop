<?php

namespace App\Http\Requests\Api\Client\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiUpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fullname'       => ['required', 'string', 'max:255'],
            'phone_number'   => ['nullable', 'string', 'max:20'],
            'gender'         => ['nullable', 'in:male,female,other'],
            'birthday'       => ['nullable', 'date'],
            'bank_name'      => ['nullable', 'string', 'max:255'],
            'user_bank_name' => ['nullable', 'string', 'max:255'],
            'bank_account'   => ['nullable', 'string', 'max:255'],
            'avatar'         => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'fullname.required' => 'Vui lòng nhập họ và tên.',
            'phone_number.max'  => 'Số điện thoại không được vượt quá 20 ký tự.',
            'gender.in'         => 'Giới tính không hợp lệ.',
            'birthday.date'     => 'Ngày sinh không đúng định dạng.',
            'avatar.image'      => 'File tải lên phải là hình ảnh.',
            'avatar.mimes'      => 'Ảnh đại diện phải có định dạng: jpeg, png, jpg, gif, webp.',
            'avatar.max'        => 'Dung lượng ảnh tối đa 2MB.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Dữ liệu không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
