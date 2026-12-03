<?php

namespace App\Http\Requests\Api\Admin\Order;

use App\Http\Requests\Api\BaseApiRequest;

class UpdateOrderStatusRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'status_id'     => 'required|integer|exists:order_statuses,id',
            'note'          => 'nullable|string|max:1000',
            'cancel_reason' => 'nullable|string|max:255',
            'cancel_note'   => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'status_id.required' => 'Vui lòng chọn trạng thái đơn hàng.',
            'status_id.integer'  => 'Mã trạng thái phải là số nguyên.',
            'status_id.exists'   => 'Trạng thái đơn hàng không hợp lệ trong hệ thống.',
            'note.max'           => 'Ghi chú không được vượt quá 1000 ký tự.',
            'cancel_reason.max'  => 'Lý do hủy không được vượt quá 255 ký tự.',
            'cancel_note.max'    => 'Ghi chú hủy không được vượt quá 1000 ký tự.',
        ];
    }
}

