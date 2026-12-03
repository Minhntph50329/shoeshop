<?php

namespace App\Http\Requests\Api\Admin\Brand;

use App\Http\Requests\Api\BaseApiRequest;

class StoreBrandRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255|unique:brands,name',
            'logo'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'is_active'  => 'nullable|boolean',
            'is_visible' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'       => 'Vui lòng nhập tên thương hiệu.',
            'name.string'         => 'Tên thương hiệu phải là chuỗi ký tự.',
            'name.unique'         => 'Tên thương hiệu này đã tồn tại.',
            'name.max'            => 'Tên thương hiệu không được vượt quá 255 ký tự.',
            'logo.image'          => 'File tải lên phải là hình ảnh.',
            'logo.mimes'          => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif, svg, webp.',
            'logo.max'            => 'Dung lượng ảnh logo không được vượt quá 2MB.',
            'is_active.boolean'   => 'Trạng thái hoạt động phải là kiểu boolean.',
            'is_visible.boolean'  => 'Trạng thái hiển thị phải là kiểu boolean.',
        ];
    }
}

