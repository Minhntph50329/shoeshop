<?php

namespace App\Http\Requests\Api\Admin\Category;

use App\Http\Requests\Api\BaseApiRequest;

class StoreCategoryRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:255|unique:categories,name',
            'parent_id' => 'nullable|exists:categories,id',
            'icon'      => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Vui lòng nhập tên danh mục.',
            'name.string'       => 'Tên danh mục phải là chuỗi ký tự.',
            'name.unique'       => 'Tên danh mục này đã tồn tại.',
            'name.max'          => 'Tên danh mục không được vượt quá 255 ký tự.',
            'parent_id.exists'  => 'Danh mục cha được chọn không tồn tại.',
            'is_active.boolean' => 'Trạng thái hoạt động phải là kiểu boolean.',
        ];
    }
}

