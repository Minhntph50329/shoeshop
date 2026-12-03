<?php

namespace App\Http\Requests\Api\Admin\News;

use App\Http\Requests\Api\BaseApiRequest;
use Illuminate\Validation\Rule;

class UpdateNewsRequest extends BaseApiRequest
{
    public function rules(): array
    {
        $id = $this->route('news') ?? $this->route('id');
        $isPatch = $this->isMethod('PATCH');

        return [
            'title' => [$isPatch ? 'sometimes' : 'required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('blog_posts', 'slug')->ignore($id)],
            'content' => [$isPatch ? 'sometimes' : 'required', 'string'],
            'category_id' => ['nullable', 'exists:blog_categories,id'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'is_active' => [$isPatch ? 'sometimes' : 'required', 'boolean'],
            'alow_comments' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tiêu đề bài viết.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'slug.unique' => 'Đường dẫn (slug) này đã tồn tại.',
            'content.required' => 'Vui lòng nhập nội dung bài viết.',
            'category_id.exists' => 'Danh mục bài viết không tồn tại.',
            'thumbnail.image' => 'File tải lên phải là hình ảnh.',
            'thumbnail.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif, webp.',
            'thumbnail.max' => 'Dung lượng ảnh tối đa là 2MB.',
            'is_active.required' => 'Vui lòng chọn trạng thái bài viết.',
            'is_active.boolean' => 'Trạng thái bài viết không hợp lệ.',
        ];
    }
}
