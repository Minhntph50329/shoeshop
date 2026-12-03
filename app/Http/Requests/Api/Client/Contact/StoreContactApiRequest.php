<?php

namespace App\Http\Requests\Api\Client\Contact;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreContactApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => 'required|string|min:2|max:255',
            'email'   => 'required|email:filter|max:255',
            'phone'   => ['nullable', 'string', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/'],
            'message' => 'required|string|min:10|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Vui lòng nhập họ và tên của bạn.',
            'name.min'         => 'Họ và tên phải có ít nhất 2 ký tự.',
            'name.max'         => 'Họ và tên không được vượt quá 255 ký tự.',
            'email.required'   => 'Vui lòng nhập địa chỉ email.',
            'email.email'      => 'Địa chỉ email không đúng định dạng.',
            'email.max'        => 'Địa chỉ email không được vượt quá 255 ký tự.',
            'phone.regex'      => 'Số điện thoại không hợp lệ (yêu cầu số điện thoại Việt Nam 10 chữ số).',
            'message.required' => 'Vui lòng nhập nội dung lời nhắn.',
            'message.min'      => 'Nội dung lời nhắn phải có ít nhất 10 ký tự.',
            'message.max'      => 'Nội dung lời nhắn không được vượt quá 2000 ký tự.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => $validator->errors()->first() ?: 'Dữ liệu gửi lên không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
