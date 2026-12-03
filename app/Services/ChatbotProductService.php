<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;

class ChatbotProductService
{
    /**
     * Lấy danh sách sản phẩm active phù hợp làm ngữ cảnh thực tế cho AI
     */
    public function getContextProducts(string $query = '', int $limit = 35): Collection
    {
        $baseQuery = Product::where('status', 'active')
            ->with([
                'brand',
                'categories',
                'variants' => function ($q) {
                    $q->where('is_active', true)->whereNull('deleted_at');
                },
                'variants.attributeValues.attribute',
                'activeReviews',
            ]);

        $totalActive = Product::where('status', 'active')->count();

        // Nếu số lượng sản phẩm ít (<= $limit), lấy toàn bộ để AI tư vấn & so sánh chính xác nhất
        if ($totalActive <= $limit) {
            return $baseQuery->latest('id')->get();
        }

        // Nếu có nhiều sản phẩm, ưu tiên tìm các sản phẩm liên quan đến từ khóa trước
        $keywords = collect(preg_split('/\s+/u', mb_strtolower(trim($query))))
            ->filter(fn($w) => mb_strlen($w) >= 2)
            ->take(6)
            ->values();

        $matched = collect();
        if ($keywords->isNotEmpty()) {
            $searchQuery = (clone $baseQuery)->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->orWhere('name', 'like', "%{$word}%")
                      ->orWhere('short_description', 'like', "%{$word}%")
                      ->orWhere('sku', 'like', "%{$word}%")
                      ->orWhereHas('brand', fn($b) => $b->where('name', 'like', "%{$word}%"))
                      ->orWhereHas('categories', fn($c) => $c->where('name', 'like', "%{$word}%"));
                }
            });
            $matched = $searchQuery->take($limit)->get();
        }

        if ($matched->count() >= $limit) {
            return $matched;
        }

        // Bổ sung thêm sản phẩm phổ biến/mới nhất để AI có lựa chọn gần nhất khi cần
        $excludeIds = $matched->pluck('id')->all();
        $fallback = (clone $baseQuery)
            ->when(!empty($excludeIds), fn($q) => $q->whereNotIn('id', $excludeIds))
            ->orderByDesc('views')
            ->take($limit - $matched->count())
            ->get();

        return $matched->concat($fallback);
    }

    /**
     * Lấy danh mục và thương hiệu đang hoạt động
     */
    public function getStoreTaxonomy(): array
    {
        $categories = Category::where('is_active', true)->pluck('name')->values()->all();
        $brands = Brand::where('is_active', true)->where('is_visible', true)->pluck('name')->values()->all();

        return [
            'categories' => $categories,
            'brands'     => $brands,
        ];
    }

    /**
     * Chỉ lấy các sản phẩm đang hoạt động theo danh sách ID mà AI gợi ý (chống bịa dữ liệu)
     */
    public function getVerifiedProductsByIds(array $ids): array
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (empty($cleanIds)) {
            return [];
        }

        $products = Product::where('status', 'active')
            ->whereIn('id', $cleanIds)
            ->with([
                'brand',
                'categories',
                'variants' => function ($q) {
                    $q->where('is_active', true)->whereNull('deleted_at');
                },
                'variants.attributeValues.attribute',
                'activeReviews',
            ])
            ->get()
            ->keyBy('id');

        $ordered = [];
        foreach ($cleanIds as $id) {
            if ($products->has($id)) {
                $ordered[] = $this->formatForCard($products->get($id));
            }
        }

        return array_slice($ordered, 0, 6);
    }

    /**
     * Chuẩn hóa dữ liệu sản phẩm gọn gàng để đưa vào prompt AI
     */
    public function formatProductsForPrompt(Collection $products): array
    {
        return $products->map(function (Product $product) {
            $variantDetails = [];
            $sizes = [];
            $colors = [];
            $totalVariantStock = 0;

            foreach ($product->variants as $variant) {
                $vSize = null;
                $vColor = null;

                foreach ($variant->attributeValues as $attrVal) {
                    $attrName = mb_strtolower($attrVal->attribute->name ?? '');
                    if (str_contains($attrName, 'size') || str_contains($attrName, 'kích thước')) {
                        $vSize = $attrVal->value;
                        $sizes[] = $attrVal->value;
                    } elseif (str_contains($attrName, 'màu') || str_contains($attrName, 'color')) {
                        $vColor = $attrVal->value;
                        $colors[] = $attrVal->value;
                    }
                }

                $totalVariantStock += (int) $variant->stock;
                $variantDetails[] = [
                    'size'  => $vSize,
                    'color' => $vColor,
                    'price' => (float) ($variant->price ?? $product->final_price),
                    'stock' => (int) $variant->stock,
                ];
            }

            $effectiveStock = $product->variants->isNotEmpty() ? $totalVariantStock : (int) $product->stock;

            return [
                'id'                => $product->id,
                'name'              => $product->name,
                'sku'               => $product->sku,
                'brand'             => $product->brand?->name ?? 'Veloce',
                'categories'        => $product->categories->pluck('name')->values()->all(),
                'price'             => (float) $product->price,
                'final_price'       => (float) $product->final_price,
                'discount'          => (float) ($product->discount ?? 0),
                'effective_stock'   => $effectiveStock,
                'sizes'             => array_values(array_unique($sizes)),
                'colors'            => array_values(array_unique($colors)),
                'variants'          => $variantDetails,
                'average_rating'    => (float) $product->average_rating,
                'reviews_count'     => (int) $product->reviews_count,
                'short_description' => $product->short_description,
            ];
        })->values()->all();
    }

    /**
     * Chuẩn hóa dữ liệu sản phẩm để render card gợi ý trên giao diện Chatbot
     */
    public function formatForCard(Product $product): array
    {
        $imageUrl = null;
        if ($product->image) {
            $imageUrl = str_starts_with($product->image, 'http') ? $product->image : asset($product->image);
        }

        $sizes = [];
        $colors = [];
        $totalVariantStock = 0;

        foreach ($product->variants as $variant) {
            $totalVariantStock += (int) $variant->stock;
            foreach ($variant->attributeValues as $attrVal) {
                $attrName = mb_strtolower($attrVal->attribute->name ?? '');
                if (str_contains($attrName, 'size') || str_contains($attrName, 'kích thước')) {
                    $sizes[] = $attrVal->value;
                } elseif (str_contains($attrName, 'màu') || str_contains($attrName, 'color')) {
                    $colors[] = $attrVal->value;
                }
            }
        }

        $effectiveStock = $product->variants->isNotEmpty() ? $totalVariantStock : (int) $product->stock;
        $price = (float) $product->price;
        $finalPrice = (float) $product->final_price;

        return [
            'id'                    => $product->id,
            'name'                  => $product->name,
            'slug'                  => $product->slug,
            'brand_name'            => $product->brand?->name ?? 'Veloce',
            'price'                 => $price,
            'final_price'           => $finalPrice,
            'formatted_price'       => number_format($price, 0, ',', '.') . ' đ',
            'formatted_final_price' => number_format($finalPrice, 0, ',', '.') . ' đ',
            'has_discount'          => $finalPrice < $price,
            'stock'                 => $effectiveStock,
            'in_stock'              => $effectiveStock > 0,
            'sizes'                 => array_values(array_unique($sizes)),
            'colors'                => array_values(array_unique($colors)),
            'image_url'             => $imageUrl,
            'detail_url'            => route('products.show', $product->slug ?? $product->id),
        ];
    }
}
