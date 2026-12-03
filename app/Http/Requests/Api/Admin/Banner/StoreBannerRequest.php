<?php

namespace App\Http\Requests\Api\Admin\Banner;

use App\Http\Requests\Api\BaseApiRequest;

class StoreBannerRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'link' => 'nullable|string|max:500',
            'poisition' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Vui lòng chọn ảnh Banner.',
            'image.image' => 'File tải lên phải là hình ảnh.',
            'image.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif, webp.',
            'image.max' => 'Dung lượng ảnh không được vượt quá 2MB.',
            'sort_order.integer' => 'Thứ tự sắp xếp phải là số nguyên.',
            'sort_order.min' => 'Thứ tự sắp xếp tối thiểu là 0.',
            'is_active.required' => 'Vui lòng chọn trạng thái hiển thị.',
            'is_active.boolean' => 'Trạng thái hiển thị không hợp lệ.',
        ];
    }
}
