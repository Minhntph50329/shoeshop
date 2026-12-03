<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Gợi ý tìm kiếm nhanh (Live Search Suggestion)
     * Tìm kiếm đa đối tượng: Sản phẩm, Danh mục, Thương hiệu, Tin tức
     */
    public function suggest(Request $request)
    {
        $keyword = trim($request->get('q', ''));

        if (mb_strlen($keyword) < 1) {
            return response()->json([
                'keyword' => '',
                'products' => [],
                'categories' => [],
                'brands' => [],
                'posts' => [],
                'total' => 0,
            ]);
        }

        // 1. Sản phẩm (Tìm theo tên hoặc mã SKU)
        $products = Product::where('status', 'active')
            ->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%");
            })
            ->with(['brand', 'images'])
            ->take(4)
            ->get()
            ->map(function ($product) {
                $image = $product->image 
                    ? asset($product->image) 
                    : ($product->images->first() ? asset($product->images->first()->url) : 'https://placehold.co/80x80/f1f5f9/94a3b8?text=No+Img');

                $price = $product->price;
                $formattedPrice = function_exists('format_price') ? format_price($price) : number_format($price, 0, ',', '.') . ' ₫';

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'slug' => $product->slug,
                    'url' => route('products.show', $product->slug),
                    'price' => $formattedPrice,
                    'image' => $image,
                    'brand' => $product->brand ? $product->brand->name : null,
                ];
            });

        // 2. Danh mục sản phẩm
        $categories = Category::where('is_active', true)
            ->where('name', 'like', "%{$keyword}%")
            ->take(3)
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'url' => route('shop', ['category' => $category->slug]),
                ];
            });

        // 3. Thương hiệu
        $brands = Brand::where('is_active', true)
            ->where('name', 'like', "%{$keyword}%")
            ->take(3)
            ->get()
            ->map(function ($brand) {
                return [
                    'id' => $brand->id,
                    'name' => $brand->name,
                    'slug' => $brand->slug,
                    'logo' => $brand->logo ? asset($brand->logo) : null,
                    'url' => route('shop', ['brand' => $brand->slug]),
                ];
            });

        // 4. Tin tức / Bài viết blog
        $posts = BlogPost::where('is_active', true)
            ->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('content', 'like', "%{$keyword}%");
            })
            ->take(2)
            ->get()
            ->map(function ($post) {
                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'slug' => $post->slug,
                    'thumbnail' => $post->thumbnail ? asset($post->thumbnail) : null,
                    'url' => route('blog.show', $post->slug),
                    'date' => $post->created_at ? $post->created_at->format('d/m/Y') : '',
                ];
            });

        $totalCount = $products->count() + $categories->count() + $brands->count() + $posts->count();

        return response()->json([
            'keyword' => $keyword,
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'posts' => $posts,
            'total' => $totalCount,
            'shop_url' => route('shop', ['q' => $keyword]),
        ]);
    }
}
