<?php

namespace App\Http\Requests\Api\Client\Checkout;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fullname'      => ['required', 'string', 'max:255'],
            'phone'         => ['required', 'string', 'max:20'],
            'email'         => ['required', 'email', 'max:255'],
            'province'      => ['required', 'string', 'max:100'],
            'address'       => ['required', 'string', 'max:500'],
            'payment_id'    => ['required', 'exists:payments,id'],
            'shipping_type' => ['required', 'in:standard,express'],
            'note'          => ['nullable', 'string', 'max:500'],
            'coupon_code'   => ['nullable', 'string'],
            'items'         => ['nullable'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $province = $this->input('province');
            if ($province && !app(\App\Services\ShippingService::class)->isShippingAllowed($province)) {
                $validator->errors()->add('province', 'Hiện tại cửa hàng chỉ hỗ trợ giao hàng tại khu vực Hà Nội. Vui lòng chọn địa chỉ nhận hàng tại Hà Nội.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'fullname.required'      => 'Vui lòng nhập họ và tên người nhận.',
            'phone.required'         => 'Vui lòng nhập số điện thoại người nhận.',
            'email.required'         => 'Vui lòng nhập địa chỉ email nhận thông tin đơn hàng.',
            'email.email'            => 'Địa chỉ email không đúng định dạng.',
            'province.required'      => 'Vui lòng chọn tỉnh/thành phố giao hàng.',
            'address.required'       => 'Vui lòng nhập địa chỉ giao hàng cụ thể.',
            'payment_id.required'    => 'Vui lòng chọn phương thức thanh toán.',
            'payment_id.exists'      => 'Phương thức thanh toán đã chọn không hợp lệ.',
            'shipping_type.required' => 'Vui lòng chọn phương thức vận chuyển.',
            'shipping_type.in'       => 'Phương thức vận chuyển không hợp lệ.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Thông tin đơn hàng chưa đầy đủ hoặc không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
