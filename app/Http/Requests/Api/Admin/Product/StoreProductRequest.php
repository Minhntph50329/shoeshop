<?php

namespace App\Http\Requests\Api\Admin\Product;

use App\Http\Requests\Api\BaseApiRequest;

class StoreProductRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'product_type'                => 'required|in:simple,variable',
            'name'                        => 'required|string|max:255',
            'brand_id'                    => 'nullable|exists:brands,id',
            'sku'                         => 'nullable|string|max:100|unique:products,sku',
            'price'                       => 'required_if:product_type,simple|nullable|numeric|min:0',
            'stock'                       => 'required_if:product_type,simple|nullable|integer|min:0',
            'discount'                    => 'nullable|numeric|min:0',
            'discount_start'              => 'nullable|date',
            'discount_end'                => 'nullable|date|after_or_equal:discount_start',
            'status'                      => 'nullable|in:draft,active,hidden',
            'short_description'           => 'nullable|string',
            'description'                 => 'nullable|string',
            'image'                       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'gallery'                     => 'nullable|array',
            'gallery.*'                   => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'category_ids'                => 'nullable|array',
            'category_ids.*'              => 'exists:categories,id',
            'info_attribute_value_ids'    => 'nullable|array',
            'info_attribute_value_ids.*'  => 'exists:attribute_values,id',
            'variants'                    => 'required_if:product_type,variable|array',
            'variants.*.sku'              => 'nullable|string|max:100|unique:product_variants,sku',
            'variants.*.price'            => 'nullable|numeric|min:0',
            'variants.*.stock'            => 'nullable|integer|min:0',
            'variants.*.image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'variants.*.attribute_value_ids' => 'required_with:variants|array|min:1',
            'variants.*.attribute_value_ids.*' => 'exists:attribute_values,id',
        ];
    }

    public function messages(): array
    {
        return [
            'product_type.required'              => 'Vui lòng chọn loại sản phẩm (simple hoặc variable).',
            'product_type.in'                    => 'Loại sản phẩm phải là simple hoặc variable.',
            'name.required'                      => 'Vui lòng nhập tên sản phẩm.',
            'name.max'                           => 'Tên sản phẩm không được vượt quá 255 ký tự.',
            'price.required_if'                  => 'Vui lòng nhập giá cho sản phẩm đơn giản.',
            'price.numeric'                      => 'Giá bán phải là số.',
            'price.min'                          => 'Giá bán không được nhỏ hơn 0.',
            'stock.required_if'                  => 'Vui lòng nhập số lượng tồn kho cho sản phẩm đơn giản.',
            'stock.integer'                      => 'Số lượng tồn kho phải là số nguyên.',
            'stock.min'                          => 'Số lượng tồn kho không được nhỏ hơn 0.',
            'sku.unique'                         => 'Mã SKU này đã tồn tại.',
            'image.image'                        => 'Ảnh đại diện phải là file hình ảnh.',
            'image.max'                          => 'Dung lượng ảnh đại diện tối đa 2MB.',
            'gallery.*.image'                    => 'File trong thư viện ảnh phải là hình ảnh.',
            'gallery.*.max'                      => 'Dung lượng ảnh trong thư viện tối đa 2MB.',
            'brand_id.exists'                    => 'Thương hiệu không tồn tại.',
            'category_ids.*.exists'              => 'Danh mục không tồn tại.',
            'discount_end.after_or_equal'        => 'Thời gian kết thúc giảm giá phải sau hoặc bằng thời gian bắt đầu.',
            'status.in'                          => 'Trạng thái sản phẩm phải là draft, active hoặc hidden.',
            'variants.required_if'               => 'Vui lòng cung cấp danh sách biến thể khi loại sản phẩm là variable.',
            'variants.*.attribute_value_ids.required_with' => 'Mỗi biến thể phải có ít nhất một giá trị thuộc tính.',
            'variants.*.attribute_value_ids.*.exists'      => 'Thuộc tính của biến thể không tồn tại.',
        ];
    }
}

