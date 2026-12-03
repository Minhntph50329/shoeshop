<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Http\Resources\Client\ProductListResource;
use App\Http\Resources\Client\ProductDetailResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of products for client with search, filters, sorting and pagination.
     */
    public function index(Request $request)
    {
        $query = Product::where('status', 'active')
            ->with(['brand', 'categories', 'activeReviews']);

        // 1. Tìm kiếm theo từ khóa (tên, SKU, mô tả ngắn)
        $keyword = $request->get('q') ?? $request->get('keyword');
        if (!empty($keyword)) {
            $keyword = trim($keyword);
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%")
                  ->orWhere('short_description', 'like', "%{$keyword}%");
            });
        }

        // 2. Lọc theo danh mục (ID hoặc Slug, bao gồm cả danh mục con)
        if ($request->filled('category')) {
            $catParam = $request->category;
            $targetCat = is_numeric($catParam)
                ? Category::find($catParam)
                : Category::where('slug', $catParam)->first();

            if ($targetCat) {
                $categoryIds = Category::where('id', $targetCat->id)
                    ->orWhere('parent_id', $targetCat->id)
                    ->pluck('id');
                $query->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                });
            } else {
                $query->whereHas('categories', function ($q) use ($catParam) {
                    if (is_numeric($catParam)) {
                        $q->where('categories.id', $catParam);
                    } else {
                        $q->where('categories.slug', $catParam);
                    }
                });
            }
        }

        // 3. Lọc theo thương hiệu (ID hoặc Slug)
        if ($request->filled('brand')) {
            $brandParam = $request->brand;
            if (is_numeric($brandParam)) {
                $query->where('brand_id', $brandParam);
            } else {
                $query->whereHas('brand', function ($q) use ($brandParam) {
                    $q->where('slug', $brandParam);
                });
            }
        }

        // 4. Lọc theo khoảng giá
        if ($request->filled('min_price') && is_numeric($request->min_price)) {
            $query->where('price', '>=', (float) $request->min_price);
        }
        if ($request->filled('max_price') && is_numeric($request->max_price)) {
            $query->where('price', '<=', (float) $request->max_price);
        }

        // 5. Lọc theo thuộc tính / giá trị biến thể (size, color, attribute values)
        if ($request->filled('attribute_values')) {
            $valIds = is_array($request->attribute_values)
                ? $request->attribute_values
                : explode(',', $request->attribute_values);
            $valIds = array_filter(array_map('intval', $valIds));

            if (!empty($valIds)) {
                $query->whereHas('variants.attributeValues', function ($q) use ($valIds) {
                    $q->whereIn('attribute_values.id', $valIds);
                });
            }
        }

        // Lọc theo kích thước (Size)
        if ($request->filled('size')) {
            $sizeParams = is_array($request->size) ? $request->size : explode(',', $request->size);
            $sizeParams = array_filter(array_map('trim', $sizeParams));
            if (!empty($sizeParams)) {
                $query->whereHas('variants', function ($qv) use ($sizeParams) {
                    $qv->where('is_active', true)
                       ->whereNull('deleted_at')
                       ->whereHas('attributeValues', function ($qa) use ($sizeParams) {
                           $qa->where(function($sub) use ($sizeParams) {
                               foreach ($sizeParams as $s) {
                                   $sub->orWhere('attribute_values.value', (string) $s)
                                       ->orWhere('attribute_values.id', (string) $s);
                               }
                           });
                       });
                });
            }
        }

        // Lọc theo màu sắc (Color) dựa trên bảng biến thể sản phẩm (product_variants)
        if ($request->filled('color')) {
            $colorParams = is_array($request->color) ? $request->color : explode(',', $request->color);
            $colorParams = array_filter(array_map('trim', $colorParams));
            if (!empty($colorParams)) {
                $query->whereHas('variants', function ($qv) use ($colorParams) {
                    $qv->where('is_active', true)
                       ->whereNull('deleted_at')
                       ->whereHas('attributeValues', function ($qa) use ($colorParams) {
                           $qa->where(function($sub) use ($colorParams) {
                               foreach ($colorParams as $c) {
                                   $sub->orWhere('attribute_values.value', (string) $c)
                                       ->orWhere('attribute_values.id', (string) $c);
                               }
                           });
                       });
                });
            }
        }

        // Đảm bảo không trùng sản phẩm
        $query->distinct();

        // 6. Sắp xếp (Sorting)
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('views', 'desc');
                break;
            case 'rating':
                // Sắp xếp theo đánh giá trung bình
                $query->withAvg('activeReviews', 'rating')
                      ->orderByDesc('active_reviews_avg_rating');
                break;
            case 'best_seller':
                // Sắp xếp theo số lượng bán chạy
                $query->withSum(['variants as total_sold' => function ($sq) {
                    // or order items count
                }], 'stock')->latest();
                break;
            case 'oldest':
                $query->orderBy('id', 'asc');
                break;
            case 'latest':
            default:
                $query->latest('id');
                break;
        }

        // 7. Phân trang
        $perPage = max(1, min(50, (int) $request->get('per_page', 12)));
        $products = $query->paginate($perPage);

        // Filters metadata (Categories và Brands đang hoạt động)
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with(['children' => function ($q) {
                $q->withCount('products');
            }])
            ->withCount('products')
            ->get()
            ->map(function ($cat) {
                return [
                    'id'             => $cat->id,
                    'name'           => $cat->name,
                    'slug'           => $cat->slug,
                    'products_count' => $cat->products_count,
                    'children'       => $cat->children->map(function ($child) {
                        return [
                            'id'             => $child->id,
                            'name'           => $child->name,
                            'slug'           => $child->slug,
                            'products_count' => $child->products_count,
                        ];
                    }),
                ];
            });

        $brands = Brand::where('is_active', true)
            ->where('is_visible', true)
            ->withCount('products')
            ->get()
            ->map(function ($b) {
                return [
                    'id'             => $b->id,
                    'name'           => $b->name,
                    'slug'           => $b->slug,
                    'products_count' => $b->products_count,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách sản phẩm thành công.',
            'data'    => ProductListResource::collection($products),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
                'from'         => $products->firstItem(),
                'to'           => $products->lastItem(),
            ],
            'filters' => [
                'categories' => $categories,
                'brands'     => $brands,
            ],
        ]);
    }

    /**
     * Display the specified product detail by ID or Slug.
     */
    public function show($slugOrId)
    {
        $product = Product::where('status', 'active')
            ->where(function ($q) use ($slugOrId) {
                $q->where('slug', $slugOrId)
                  ->orWhere('id', $slugOrId);
            })
            ->with([
                'brand',
                'categories',
                'variants.attributeValues.attribute',
                'infoAttributeValues.attribute',
                'activeReviews.user',
                'activeReviews.images',
                'activeReviews.adminReplies.user',
            ])
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm hoặc sản phẩm đã ngừng kinh doanh.',
            ], 404);
        }

        // Tăng lượt xem (mỗi phiên chỉ tính 1 lần)
        $sessionKey = 'viewed_product_' . $product->id;
        if (!session()->has($sessionKey)) {
            $product->increment('views');
            session()->put($sessionKey, true);
        }

        // Lấy danh sách sản phẩm liên quan (cùng danh mục)
        $categoryIds = $product->categories->pluck('id');
        $relatedProducts = Product::where('status', 'active')
            ->where('id', '!=', $product->id)
            ->whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            })
            ->take(4)
            ->get();

        $product->related_products_list = $relatedProducts;

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin chi tiết sản phẩm thành công.',
            'data'    => new ProductDetailResource($product),
        ]);
    }

    /**
     * Get related products for a product.
     */
    public function related($slugOrId)
    {
        $product = Product::where('status', 'active')
            ->where(function ($q) use ($slugOrId) {
                $q->where('slug', $slugOrId)
                  ->orWhere('id', $slugOrId);
            })
            ->with('categories')
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm.',
            ], 404);
        }

        $categoryIds = $product->categories->pluck('id');
        $limit = request()->get('limit', 4);

        $related = Product::where('status', 'active')
            ->where('id', '!=', $product->id)
            ->whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            })
            ->latest('id')
            ->take((int) $limit)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách sản phẩm liên quan thành công.',
            'data'    => ProductListResource::collection($related),
        ]);
    }
}
