<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\BannerResource;
use App\Http\Resources\Admin\BrandResource;
use App\Http\Resources\Admin\CategoryResource;
use App\Http\Resources\Admin\NewsResource;
use App\Http\Resources\Client\ProductListResource;
use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * GET /api/client/home
     * Dữ liệu tổng hợp toàn bộ trang chủ (Home Overview)
     */
    public function index(Request $request)
    {
        $limitProducts = max(1, min(24, (int) $request->input('limit_products', 8)));
        $limitNews     = max(1, min(12, (int) $request->input('limit_news', 4)));

        // 1. Banners đang hoạt động
        $banners = Banner::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        // 2. Danh mục nổi bật
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with(['children' => function ($q) {
                $q->where('is_active', true)->withCount('products');
            }])
            ->withCount('products')
            ->take(6)
            ->get();

        // 3. Thương hiệu đồng hành
        $brands = Brand::where('is_active', true)
            ->where('is_visible', true)
            ->withCount('products')
            ->take(8)
            ->get();

        // 4. Sản phẩm mới về (Latest Products)
        $latestProducts = Product::where('status', 'active')
            ->with(['brand', 'categories', 'activeReviews'])
            ->latest('id')
            ->take($limitProducts)
            ->get();

        // 5. Sản phẩm bán chạy (Best Sellers - theo số lượng đặt hàng hoặc lượt xem)
        $bestSellers = Product::where('status', 'active')
            ->with(['brand', 'categories', 'activeReviews'])
            ->withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->orderByDesc('views')
            ->take($limitProducts)
            ->get();

        // 6. Sản phẩm khuyến mãi / nổi bật (Discount / Featured Products)
        $featuredProducts = Product::where('status', 'active')
            ->where('discount', '>', 0)
            ->with(['brand', 'categories', 'activeReviews'])
            ->orderByDesc('discount')
            ->latest('id')
            ->take($limitProducts)
            ->get();

        // Nếu ít sản phẩm giảm giá, bổ sung sản phẩm xem nhiều nhất
        if ($featuredProducts->count() < 4) {
            $featuredProducts = Product::where('status', 'active')
                ->with(['brand', 'categories', 'activeReviews'])
                ->orderByDesc('views')
                ->take($limitProducts)
                ->get();
        }

        // 7. Tin tức / Bài viết mới nhất
        $latestNews = BlogPost::where('is_active', '!=', 0)
            ->with(['category', 'author'])
            ->latest('id')
            ->take($limitNews)
            ->get();

        // 8. Wishlist IDs của khách hàng đang đăng nhập (nếu có)
        $wishlistIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray()
            : [];

        return response()->json([
            'success' => true,
            'message' => 'Lấy dữ liệu trang chủ thành công.',
            'data'    => [
                'banners'           => BannerResource::collection($banners),
                'categories'        => CategoryResource::collection($categories),
                'brands'            => BrandResource::collection($brands),
                'latest_products'   => ProductListResource::collection($latestProducts),
                'best_sellers'      => ProductListResource::collection($bestSellers),
                'featured_products' => ProductListResource::collection($featuredProducts),
                'latest_news'       => NewsResource::collection($latestNews),
                'wishlist_ids'      => $wishlistIds,
            ],
            'meta'    => [
                'timestamp'        => now()->toIso8601String(),
                'banners_count'    => $banners->count(),
                'categories_count' => $categories->count(),
                'brands_count'     => $brands->count(),
            ],
        ]);
    }

    /**
     * GET /api/client/home/banners
     * Danh sách Banner trang chủ
     */
    public function banners(Request $request)
    {
        $query = Banner::where('is_active', true)->orderBy('sort_order', 'asc');

        if ($request->filled('position')) {
            $query->where('poisition', $request->position);
        }

        $banners = $query->get();

        return response()->json([
            'success' => true,
            'data'    => BannerResource::collection($banners),
            'total'   => $banners->count(),
        ]);
    }

    /**
     * GET /api/client/home/categories
     * Danh mục nổi bật
     */
    public function categories(Request $request)
    {
        $limit = max(1, min(50, (int) $request->input('limit', 12)));

        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with(['children' => function ($q) {
                $q->where('is_active', true)->withCount('products');
            }])
            ->withCount('products')
            ->take($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => CategoryResource::collection($categories),
            'total'   => $categories->count(),
        ]);
    }

    /**
     * GET /api/client/home/brands
     * Thương hiệu đồng hành
     */
    public function brands(Request $request)
    {
        $limit = max(1, min(50, (int) $request->input('limit', 12)));

        $brands = Brand::where('is_active', true)
            ->where('is_visible', true)
            ->withCount('products')
            ->take($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => BrandResource::collection($brands),
            'total'   => $brands->count(),
        ]);
    }

    /**
     * GET /api/client/home/latest-products
     * Sản phẩm mới về (hỗ trợ phân trang)
     */
    public function latestProducts(Request $request)
    {
        $perPage = max(1, min(24, (int) $request->input('per_page', 8)));

        $products = Product::where('status', 'active')
            ->with(['brand', 'categories', 'activeReviews'])
            ->latest('id')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => ProductListResource::collection($products),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
            ],
        ]);
    }

    /**
     * GET /api/client/home/best-sellers
     * Sản phẩm bán chạy (hỗ trợ phân trang)
     */
    public function bestSellers(Request $request)
    {
        $perPage = max(1, min(24, (int) $request->input('per_page', 8)));

        $products = Product::where('status', 'active')
            ->with(['brand', 'categories', 'activeReviews'])
            ->withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->orderByDesc('views')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => ProductListResource::collection($products),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
            ],
        ]);
    }

    /**
     * GET /api/client/home/featured-products
     * Sản phẩm nổi bật / Khuyến mãi (hỗ trợ phân trang)
     */
    public function featuredProducts(Request $request)
    {
        $perPage = max(1, min(24, (int) $request->input('per_page', 8)));

        $query = Product::where('status', 'active')
            ->with(['brand', 'categories', 'activeReviews']);

        if ($request->input('type') === 'discount' || $request->boolean('discount_only', true)) {
            $query->where('discount', '>', 0)->orderByDesc('discount');
        } else {
            $query->orderByDesc('views');
        }

        $products = $query->latest('id')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => ProductListResource::collection($products),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
            ],
        ]);
    }

    /**
     * GET /api/client/home/news
     * Tin tức / Bài viết mới nhất (hỗ trợ phân trang)
     */
    public function news(Request $request)
    {
        $perPage = max(1, min(20, (int) $request->input('per_page', 4)));

        $posts = BlogPost::where('is_active', '!=', 0)
            ->with(['category', 'author'])
            ->latest('id')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => NewsResource::collection($posts),
            'meta'    => [
                'current_page' => $posts->currentPage(),
                'last_page'    => $posts->lastPage(),
                'per_page'     => $posts->perPage(),
                'total'        => $posts->total(),
            ],
        ]);
    }
}
