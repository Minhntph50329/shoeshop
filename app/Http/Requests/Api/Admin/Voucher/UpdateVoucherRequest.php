<?php

namespace App\Http\Requests\Api\Admin\Voucher;

use App\Http\Requests\Api\BaseApiRequest;
use Illuminate\Validation\Rule;

class UpdateVoucherRequest extends BaseApiRequest
{
    public function rules(): array
    {
        $id = $this->route('voucher') ?? $this->route('id');

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('coupons', 'code')->ignore($id)
            ],
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'discount_type' => 'required|in:fixed,percent',
            'discount_value' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if (request('discount_type') === 'percent') {
                        if ($value <= 0 || $value > 100) {
                            $fail('Giá trị giảm theo phần trăm phải nằm trong khoảng từ 1% đến 100%.');
                        }
                    }
                }
            ],
            'usage_limit' => 'nullable|integer|min:1',
            'is_active' => 'required|boolean',
            'is_notified' => 'nullable|boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Vui lòng nhập mã Voucher.',
            'code.unique' => 'Mã Voucher này đã tồn tại trong hệ thống.',
            'code.max' => 'Mã Voucher không được vượt quá 50 ký tự.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'discount_type.required' => 'Vui lòng chọn loại giảm giá (cố định hoặc phần trăm).',
            'discount_type.in' => 'Loại giảm giá không hợp lệ.',
            'discount_value.required' => 'Vui lòng nhập giá trị giảm giá.',
            'discount_value.numeric' => 'Giá trị giảm giá phải là số.',
            'discount_value.min' => 'Giá trị giảm giá không được âm.',
            'usage_limit.integer' => 'Giới hạn số lần dùng phải là số nguyên.',
            'usage_limit.min' => 'Giới hạn số lần dùng tối thiểu là 1.',
            'is_active.required' => 'Vui lòng chọn trạng thái kích hoạt.',
            'is_active.boolean' => 'Trạng thái kích hoạt không hợp lệ.',
            'start_date.date' => 'Ngày bắt đầu không đúng định dạng ngày giờ.',
            'end_date.date' => 'Ngày kết thúc không đúng định dạng ngày giờ.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải diễn ra sau hoặc bằng ngày bắt đầu.',
        ];
    }
}
