<?php

namespace App\Http\Requests\Api\Client\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiStoreAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fullname'     => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20'],
            'address'      => ['required', 'string', 'max:500'],
            'province'     => ['required', 'string', 'max:255'],
            'district'     => ['required', 'string', 'max:255'],
            'ward'         => ['required', 'string', 'max:255'],
            'street'       => ['nullable', 'string', 'max:255'],
            'address_type' => ['required', 'in:home,office,other'],
            'is_default'   => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'fullname.required'     => 'Vui lòng nhập họ và tên người nhận.',
            'phone_number.required' => 'Vui lòng nhập số điện thoại người nhận.',
            'phone_number.max'      => 'Số điện thoại không được vượt quá 20 ký tự.',
            'address.required'      => 'Vui lòng nhập địa chỉ đầy đủ.',
            'province.required'     => 'Vui lòng chọn Tỉnh / Thành phố.',
            'district.required'     => 'Vui lòng chọn Quận / Huyện.',
            'ward.required'         => 'Vui lòng chọn Phường / Xã.',
            'address_type.required' => 'Vui lòng chọn loại địa chỉ.',
            'address_type.in'       => 'Loại địa chỉ không hợp lệ.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Dữ liệu địa chỉ không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
