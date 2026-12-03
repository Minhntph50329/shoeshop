<?php

namespace App\Http\Requests\Api\Admin\Attribute;

use App\Http\Requests\Api\BaseApiRequest;
use Illuminate\Validation\Rule;

class UpdateAttributeRequest extends BaseApiRequest
{
    public function rules(): array
    {
        $id = $this->route('attribute') ?? $this->route('id');
        if (is_object($id)) {
            $id = $id->id;
        }

        return [
            'name'       => ['sometimes', 'required', 'string', 'max:255', Rule::unique('attributes', 'name')->ignore($id)],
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

