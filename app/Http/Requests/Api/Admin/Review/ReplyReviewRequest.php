<?php

namespace App\Http\Requests\Api\Admin\Review;

use App\Http\Requests\Api\BaseApiRequest;

class ReplyReviewRequest extends BaseApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reply_text' => 'required|string|max:1000',
        ];
    }

    /**
     * Custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'reply_text.required' => 'Vui lòng nhập nội dung phản hồi.',
            'reply_text.string'   => 'Nội dung phản hồi phải là chuỗi ký tự.',
            'reply_text.max'      => 'Nội dung phản hồi không được vượt quá 1000 ký tự.',
        ];
    }
}
