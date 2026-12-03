<?php

namespace App\Http\Requests\Api\Admin\Attribute;

use App\Http\Requests\Api\BaseApiRequest;

class StoreAttributeValueRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'value'      => 'required|string|max:255|regex:/^[^,]+$/',
            'color_code' => 'nullable|string|max:50',
            'is_active'  => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'value.required'     => 'Vui lòng nhập giá trị thuộc tính.',
            'value.string'       => 'Giá trị thuộc tính phải là chuỗi ký tự.',
            'value.max'          => 'Giá trị thuộc tính không được quá 255 ký tự.',
            'value.regex'        => 'Giá trị thuộc tính không được chứa dấu phẩy.',
            'color_code.max'     => 'Mã màu không được vượt quá 50 ký tự.',
            'is_active.boolean'  => 'Trạng thái hoạt động phải là kiểu boolean.',
        ];
    }
}

