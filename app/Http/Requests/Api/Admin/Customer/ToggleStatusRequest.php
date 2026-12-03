<?php

namespace App\Http\Requests\Api\Admin\Customer;

use App\Http\Requests\Api\BaseApiRequest;

class ToggleStatusRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'status'      => 'nullable|in:active,locked',
            'reason_lock' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'status.in'       => 'Trạng thái không hợp lệ (chỉ chấp nhận active hoặc locked).',
            'reason_lock.max' => 'Lý do khóa không được vượt quá 500 ký tự.',
        ];
    }
}

