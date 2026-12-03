<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $imageUrl = null;
        if ($this->image) {
            $imageUrl = str_starts_with($this->image, 'http') ? $this->image : asset($this->image);
        }

        // Gallery images
        $galleryUrls = [];
        if (!empty($this->gallery) && is_array($this->gallery)) {
            foreach ($this->gallery as $gImg) {
                if ($gImg) {
                    $galleryUrls[] = str_starts_with($gImg, 'http') ? $gImg : asset($gImg);
                }
            }
        }

        $price = (float) $this->price;
        $finalPrice = (float) $this->final_price;
        $discount = (float) ($this->discount ?? 0);
        $hasDiscount = $discount > 0 && $finalPrice < $price;

        // Process Variants
        $variantsData = [];
        $groupedAttrs = [];

        if ($this->variants && $this->variants->count() > 0) {
            foreach ($this->variants as $variant) {
                // Collect attribute values for this variant
                $attrValues = [];
                $valueIds = [];

                foreach ($variant->attributeValues as $val) {
                    $attr = $val->attribute;
                    $attrName = $attr->name ?? 'Thuộc tính';
                    $attrId = $val->attribute_id;

                    $attrValues[] = [
                        'attribute_id'   => $attrId,
                        'attribute_name' => $attrName,
                        'value_id'       => $val->id,
                        'value'          => $val->value,
                        'color_code'     => $val->color_code,
                    ];
                    $valueIds[] = $val->id;

                    // Group unique attributes and values for UI selector
                    if (!isset($groupedAttrs[$attrId])) {
                        $isColor = in_array(mb_strtolower($attrName, 'UTF-8'), ['màu sắc', 'mau sac', 'color', 'colour', 'màu']);
                        $groupedAttrs[$attrId] = [
                            'id'       => $attrId,
                            'name'     => $attrName,
                            'is_color' => $isColor,
                            'values'   => [],
                        ];
                    }

                    if (!isset($groupedAttrs[$attrId]['values'][$val->id])) {
                        $groupedAttrs[$attrId]['values'][$val->id] = [
                            'id'         => $val->id,
                            'value'      => $val->value,
                            'color_code' => $val->color_code,
                        ];
                    }
                }

                sort($valueIds);
                $combinationKey = implode('-', $valueIds);

                $variantImg = null;
                if ($variant->image) {
                    $variantImg = str_starts_with($variant->image, 'http') ? $variant->image : asset($variant->image);
                }

                $variantPrice = (float) $variant->price;

                $variantsData[] = [
                    'id'               => $variant->id,
                    'sku'              => $variant->sku,
                    'price'            => $variantPrice,
                    'formatted_price'  => number_format($variantPrice, 0, ',', '.') . ' đ',
                    'stock'            => (int) $variant->stock,
                    'is_in_stock'      => (int) $variant->stock > 0,
                    'image_url'        => $variantImg,
                    'is_active'        => (bool) $variant->is_active,
                    'combination_key'  => $combinationKey,
                    'attribute_values' => $attrValues,
                ];
            }
        }

        // Format grouped attributes values into sequential arrays
        $formattedGroupedAttrs = array_values(array_map(function ($group) {
            $group['values'] = array_values($group['values']);
            return $group;
        }, $groupedAttrs));

        // Additional information attributes (Chất liệu, Xuất xứ...)
        $infoAttributes = [];
        if ($this->infoAttributeValues && $this->infoAttributeValues->count() > 0) {
            $groupedInfo = $this->infoAttributeValues->groupBy('attribute_id');
            foreach ($groupedInfo as $attrId => $values) {
                $attr = $values->first()->attribute;
                if ($attr) {
                    $infoAttributes[] = [
                        'attribute_id'   => $attr->id,
                        'attribute_name' => $attr->name,
                        'values'         => $values->pluck('value')->toArray(),
                        'display_text'   => $values->pluck('value')->implode(', '),
                    ];
                }
            }
        }

        // Related products
        $relatedProducts = [];
        if (isset($this->related_products_list)) {
            $relatedProducts = ProductListResource::collection($this->related_products_list);
        }

        return [
            'id'                     => $this->id,
            'name'                   => $this->name,
            'slug'                   => $this->slug,
            'sku'                    => $this->sku,
            'price'                  => $price,
            'formatted_price'        => number_format($price, 0, ',', '.') . ' đ',
            'discount'               => $discount,
            'formatted_discount'     => number_format($discount, 0, ',', '.') . ' đ',
            'final_price'            => $finalPrice,
            'formatted_final_price'  => number_format($finalPrice, 0, ',', '.') . ' đ',
            'has_discount'           => $hasDiscount,
            'image_url'              => $imageUrl,
            'gallery_urls'           => $galleryUrls,
            'stock'                  => (int) $this->stock,
            'is_in_stock'            => (int) $this->stock > 0,
            'views'                  => (int) $this->views,
            'average_rating'         => (float) $this->average_rating,
            'reviews_count'          => (int) $this->reviews_count,
            'description'            => $this->description,
            'short_description'      => $this->short_description,
            'brand'                  => $this->brand ? [
                'id'       => $this->brand->id,
                'name'     => $this->brand->name,
                'slug'     => $this->brand->slug,
                'logo_url' => $this->brand->logo ? (str_starts_with($this->brand->logo, 'http') ? $this->brand->logo : asset($this->brand->logo)) : null,
            ] : null,
            'categories'             => $this->categories->map(function ($cat) {
                return [
                    'id'   => $cat->id,
                    'name' => $cat->name,
                    'slug' => $cat->slug,
                ];
            }),
            'has_variants'           => count($variantsData) > 0,
            'variants'               => $variantsData,
            'grouped_attributes'     => $formattedGroupedAttrs,
            'info_attributes'        => $infoAttributes,
            'related_products'       => $relatedProducts,
            'detail_url'             => route('products.show', $this->slug ?? $this->id),
        ];
    }
}
