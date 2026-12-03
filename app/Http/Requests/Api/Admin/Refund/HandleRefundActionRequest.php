<?php

namespace App\Http\Requests\Api\Admin\Refund;

use App\Http\Requests\Api\BaseApiRequest;

class HandleRefundActionRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'action'             => 'required|in:approve,reject,complete',
            'aadmin_reason'      => 'nullable|string|max:1000',
            'img_refunded_money' => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'action.required'          => 'Vui lòng chọn hành động xử lý.',
            'action.in'                => 'Hành động không hợp lệ (chỉ chấp nhận approve, reject hoặc complete).',
            'aadmin_reason.max'        => 'Lý do phản hồi không được vượt quá 1000 ký tự.',
            'img_refunded_money.image' => 'File tải lên phải là hình ảnh minh chứng.',
            'img_refunded_money.max'   => 'Dung lượng ảnh minh chứng không được vượt quá 2MB.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->sometimes('aadmin_reason', 'required', function ($input) {
            return $input->action === 'reject';
        });
    }
}
