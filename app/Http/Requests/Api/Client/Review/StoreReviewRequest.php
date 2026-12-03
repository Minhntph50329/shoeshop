<?php

namespace App\Http\Requests\Api\Client\Review;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id'    => ['required', 'integer', 'exists:products,id'],
            'order_id'      => ['nullable', 'integer'],
            'order_item_id' => ['nullable', 'integer'],
            'rating'        => ['required', 'integer', 'min:1', 'max:5'],
            'review_text'   => ['required', 'string', 'min:5', 'max:1000'],
            'images'        => ['nullable', 'array', 'max:5'],
            'images.*'      => ['image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required'  => 'Sản phẩm đánh giá không hợp lệ.',
            'product_id.exists'    => 'Sản phẩm không tồn tại.',
            'rating.required'      => 'Vui lòng chọn số sao đánh giá (1-5 sao).',
            'rating.integer'       => 'Số sao đánh giá phải là số nguyên.',
            'rating.min'           => 'Số sao đánh giá tối thiểu là 1 sao.',
            'rating.max'           => 'Số sao đánh giá tối đa là 5 sao.',
            'review_text.required' => 'Vui lòng nhập nội dung đánh giá.',
            'review_text.min'      => 'Nội dung đánh giá phải có ít nhất 5 ký tự.',
            'review_text.max'      => 'Nội dung đánh giá không được vượt quá 1000 ký tự.',
            'images.max'           => 'Bạn chỉ được tải lên tối đa 5 hình ảnh.',
            'images.*.image'       => 'Tệp tải lên phải là hình ảnh hợp lệ.',
            'images.*.mimes'       => 'Định dạng hình ảnh phải là jpeg, png, jpg, gif, svg hoặc webp.',
            'images.*.max'         => 'Kích thước mỗi hình ảnh không được vượt quá 2MB.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => $validator->errors()->first() ?: 'Dữ liệu đánh giá không hợp lệ.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
