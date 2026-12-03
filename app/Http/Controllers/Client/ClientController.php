<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    /**
     * Trang chủ (Home Page)
     */
    public function index()
    {
        $banners = Banner::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with('children')
            ->take(6)
            ->get();

        $brands = Brand::where('is_active', true)
            ->where('is_visible', true)
            ->take(8)
            ->get();

        $latestProducts = Product::where('status', 'active')
            ->with(['brand', 'categories', 'activeReviews'])
            ->latest()
            ->take(8)
            ->get();

        $discountProducts = Product::where('status', 'active')
            ->where('discount', '>', 0)
            ->with(['brand', 'categories', 'activeReviews'])
            ->latest()
            ->take(8)
            ->get();

        $latestNews = \App\Models\BlogPost::where('is_active', '!=', 0)
            ->with(['category', 'author'])
            ->latest()
            ->take(4)
            ->get();

        $blogCategories = \App\Models\BlogCategory::where('is_active', true)
            ->withCount(['posts' => function($q) {
                $q->where('is_active', '!=', 0);
            }])
            ->get()
            ->filter(fn($c) => $c->posts_count > 0)
            ->values();

        $wishlistIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray()
            : [];

        return view('client.home', compact('banners', 'categories', 'brands', 'latestProducts', 'discountProducts', 'wishlistIds', 'latestNews', 'blogCategories'));
    }

    /**
     * Trang cửa hàng (Shop Page với lọc sản phẩm, danh mục, thương hiệu)
     */
    public function shop(Request $request)
    {
        $query = Product::where('status', 'active')->with(['brand', 'categories', 'activeReviews']);

        // Tìm kiếm theo từ khóa
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%");
            });
        }

        // Lọc theo danh mục (ID hoặc Slug, bao gồm cả danh mục con)
        if ($request->filled('category')) {
            $catParam = $request->category;
            $targetCat = is_numeric($catParam)
                ? Category::find($catParam)
                : Category::where('slug', $catParam)->first();

            if ($targetCat) {
                $categoryIds = Category::where('id', $targetCat->id)
                    ->orWhere('parent_id', $targetCat->id)
                    ->pluck('id');
                $query->whereHas('categories', function($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                });
            } else {
                $query->whereHas('categories', function($q) use ($catParam) {
                    if (is_numeric($catParam)) {
                        $q->where('categories.id', $catParam);
                    } else {
                        $q->where('categories.slug', $catParam);
                    }
                });
            }
        }

        // Lọc theo thương hiệu (ID hoặc Slug)
        if ($request->filled('brand')) {
            $brandParam = $request->brand;
            if (is_numeric($brandParam)) {
                $query->where('brand_id', $brandParam);
            } else {
                $query->whereHas('brand', function($q) use ($brandParam) {
                    $q->where('slug', $brandParam);
                });
            }
        }

        // Lọc theo khoảng giá
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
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

        // Sắp xếp
        $sort = $request->input('sort', 'latest');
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
            default:
                $query->latest();
                break;
        }

        $perPage = \App\Models\Setting::get('products_per_page', 12);
        $products = $query->paginate($perPage)->withQueryString();

        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with(['children' => function($q) {
                $q->withCount('products');
            }])
            ->withCount('products')
            ->get();

        $brands = Brand::where('is_active', true)
            ->where('is_visible', true)
            ->withCount('products')
            ->get();

        // Danh sách màu & kích thước: chỉ lấy những màu/size thực sự tồn tại trong các biến thể sản phẩm đang được hiển thị
        $productQueryForAttrs = Product::where('status', 'active');
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $productQueryForAttrs->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%");
            });
        }
        if ($request->filled('category')) {
            $catParam = $request->category;
            $targetCat = is_numeric($catParam)
                ? Category::find($catParam)
                : Category::where('slug', $catParam)->first();

            if ($targetCat) {
                $categoryIds = Category::where('id', $targetCat->id)
                    ->orWhere('parent_id', $targetCat->id)
                    ->pluck('id');
                $productQueryForAttrs->whereHas('categories', function($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                });
            } else {
                $productQueryForAttrs->whereHas('categories', function($q) use ($catParam) {
                    if (is_numeric($catParam)) {
                        $q->where('categories.id', $catParam);
                    } else {
                        $q->where('categories.slug', $catParam);
                    }
                });
            }
        }
        if ($request->filled('brand')) {
            $brandParam = $request->brand;
            if (is_numeric($brandParam)) {
                $productQueryForAttrs->where('brand_id', $brandParam);
            } else {
                $productQueryForAttrs->whereHas('brand', function($q) use ($brandParam) {
                    $q->where('slug', $brandParam);
                });
            }
        }
        if ($request->filled('min_price')) {
            $productQueryForAttrs->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $productQueryForAttrs->where('price', '<=', $request->max_price);
        }

        $activeProductIds = $productQueryForAttrs->pluck('id');

        $sizes = \App\Models\AttributeValue::whereHas('attribute', function($q) {
            $q->where('name', 'like', '%size%')
              ->orWhere('name', 'like', '%kích thước%');
        })
        ->whereHas('variants', function($qv) use ($activeProductIds) {
            $qv->where('is_active', true)
               ->whereNull('deleted_at')
               ->whereIn('product_id', $activeProductIds);
        })
        ->distinct()
        ->orderBy('value')
        ->get();

        $colors = \App\Models\AttributeValue::whereHas('attribute', function($q) {
            $q->where('name', 'like', '%màu%')
              ->orWhere('name', 'like', '%color%');
        })
        ->whereHas('variants', function($qv) use ($activeProductIds) {
            $qv->where('is_active', true)
               ->whereNull('deleted_at')
               ->whereIn('product_id', $activeProductIds);
        })
        ->distinct()
        ->orderBy('value')
        ->get();

        $wishlistIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray()
            : [];

        return view('client.products.index', compact('products', 'categories', 'brands', 'wishlistIds', 'sizes', 'colors'));
    }

    /**
     * Trang chi tiết sản phẩm
     */
    public function productDetail($slug)
    {
        $product = Product::where('status', 'active')
            ->where(function($q) use ($slug) {
                $q->where('slug', $slug)
                  ->orWhere('id', $slug);
            })
            ->with(['brand', 'categories', 'variants.attributeValues.attribute', 'activeReviews.user', 'activeReviews.images', 'activeReviews.replies.user'])
            ->firstOrFail();

        // Tăng lượt xem (Mỗi tài khoản/phiên chỉ tính 1 lượt xem)
        $sessionKey = 'viewed_product_' . $product->id;
        if (!session()->has($sessionKey)) {
            $product->increment('views');
            session()->put($sessionKey, true);
        }

        // Sản phẩm liên quan (cùng danh mục)
        $categoryIds = $product->categories->pluck('id');
        $relatedProducts = Product::where('status', 'active')
            ->where('id', '!=', $product->id)
            ->whereHas('categories', function($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            })
            ->take(4)
            ->get();

        $isWishlisted = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->exists()
            : false;

        $wishlistIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray()
            : [];

        return view('client.products.show', compact('product', 'relatedProducts', 'isWishlisted', 'wishlistIds'));
    }
}
