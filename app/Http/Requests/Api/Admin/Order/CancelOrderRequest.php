<?php

namespace App\Http\Requests\Api\Admin\Order;

use App\Http\Requests\Api\BaseApiRequest;

class CancelOrderRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'cancel_reason' => 'required|string|max:255',
            'cancel_note'   => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'cancel_reason.required' => 'Vui lòng cung cấp lý do hủy đơn hàng.',
            'cancel_reason.max'      => 'Lý do hủy không được vượt quá 255 ký tự.',
            'cancel_note.max'        => 'Ghi chú hủy không được vượt quá 1000 ký tự.',
        ];
    }
}

