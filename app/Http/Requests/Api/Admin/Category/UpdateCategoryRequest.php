<?php

namespace App\Http\Requests\Api\Admin\Category;

use App\Http\Requests\Api\BaseApiRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends BaseApiRequest
{
    public function rules(): array
    {
        $id = $this->route('category') ?? $this->route('id');
        if (is_object($id)) {
            $id = $id->id;
        }

        return [
            'name'      => ['sometimes', 'required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($id)],
            'parent_id' => ['nullable', 'exists:categories,id', Rule::notIn([$id])],
            'icon'      => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Vui lòng nhập tên danh mục.',
            'name.string'        => 'Tên danh mục phải là chuỗi ký tự.',
            'name.unique'        => 'Tên danh mục này đã tồn tại.',
            'name.max'           => 'Tên danh mục không được vượt quá 255 ký tự.',
            'parent_id.exists'   => 'Danh mục cha được chọn không tồn tại.',
            'parent_id.not_in'   => 'Danh mục không thể làm cha của chính nó.',
            'is_active.boolean'  => 'Trạng thái hoạt động phải là kiểu boolean.',
        ];
    }
}

