<?php

namespace App\Http\Requests\Api\Admin\Staff;

use App\Http\Requests\Api\BaseApiRequest;

class UpdateRoleRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'role' => 'required|in:Super Admin,Admin,Staff|exists:roles,name',
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => 'Vui lòng chọn vai trò.',
            'role.in'       => 'Vai trò không hợp lệ.',
            'role.exists'   => 'Vai trò không tồn tại trong hệ thống.',
        ];
    }
}
