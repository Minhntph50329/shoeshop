<?php

namespace App\Http\Requests\Api\Admin\Attribute;

use App\Http\Requests\Api\BaseApiRequest;

class StoreAttributeRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255|unique:attributes,name',
            'is_variant' => 'nullable|boolean',
            'is_active'  => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Vui lòng nhập tên thuộc tính.',
            'name.string'        => 'Tên thuộc tính phải là chuỗi ký tự.',
            'name.unique'        => 'Tên thuộc tính này đã tồn tại.',
            'name.max'           => 'Tên thuộc tính không được vượt quá 255 ký tự.',
            'is_variant.boolean' => 'Thuộc tính biến thể phải là kiểu boolean.',
            'is_active.boolean'  => 'Trạng thái hoạt động phải là kiểu boolean.',
        ];
    }
}

