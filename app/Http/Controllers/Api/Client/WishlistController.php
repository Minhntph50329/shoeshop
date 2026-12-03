<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use App\Http\Requests\Api\Client\Wishlist\AddWishlistRequest;
use App\Http\Resources\Client\WishlistResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * GET /api/client/wishlist
     * Lấy danh sách sản phẩm yêu thích của khách hàng đang đăng nhập
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để xem danh sách yêu thích.',
            ], 401);
        }

        $perPage = (int) $request->input('per_page', 12);
        $paginator = Wishlist::with(['product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => WishlistResource::collection($paginator->items()),
            'meta'    => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
                'from'         => $paginator->firstItem(),
                'to'           => $paginator->lastItem(),
            ],
            'links'   => [
                'first' => $paginator->url(1),
                'last'  => $paginator->url($paginator->lastPage()),
                'prev'  => $paginator->previousPageUrl(),
                'next'  => $paginator->nextPageUrl(),
            ],
        ]);
    }

    /**
     * POST /api/client/wishlist
     * Thêm sản phẩm vào danh sách yêu thích (không cho phép thêm trùng)
     */
    public function store(AddWishlistRequest $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thêm sản phẩm vào danh sách yêu thích.',
            ], 401);
        }

        $productId = (int) $request->product_id;

        $exists = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->exists();

        if ($exists) {
            return response()->json([
                'success'        => false,
                'message'        => 'Sản phẩm này đã có trong danh sách yêu thích của bạn.',
                'is_wishlisted'  => true,
                'wishlist_count' => Wishlist::where('user_id', Auth::id())->count(),
            ], 409);
        }

        $wishlist = Wishlist::create([
            'user_id'    => Auth::id(),
            'product_id' => $productId,
        ]);

        return response()->json([
            'success'        => true,
            'message'        => 'Đã thêm sản phẩm vào danh sách yêu thích!',
            'is_wishlisted'  => true,
            'wishlist_count' => Wishlist::where('user_id', Auth::id())->count(),
            'data'           => new WishlistResource($wishlist->load('product')),
        ], 201);
    }

    /**
     * DELETE /api/client/wishlist/{productId}
     * Xóa sản phẩm khỏi danh sách yêu thích
     */
    public function destroy($productId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thực hiện thao tác này.',
            ], 401);
        }

        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where(function ($q) use ($productId) {
                $q->where('product_id', $productId)
                  ->orWhere('id', $productId);
            })
            ->first();

        if (!$wishlist) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm không có trong danh sách yêu thích.',
            ], 404);
        }

        $wishlist->delete();

        return response()->json([
            'success'        => true,
            'message'        => 'Đã xóa sản phẩm khỏi danh sách yêu thích.',
            'is_wishlisted'  => false,
            'wishlist_count' => Wishlist::where('user_id', Auth::id())->count(),
        ]);
    }

    /**
     * POST /api/client/wishlist/toggle/{productId}
     * Bật/Tắt trạng thái yêu thích sản phẩm (Thêm nếu chưa có, xóa nếu đã có)
     */
    public function toggle($productId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thêm sản phẩm vào danh sách yêu thích.',
            ], 401);
        }

        $product = Product::find($productId);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm không tồn tại.',
            ], 404);
        }

        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $isWishlisted = false;
            $message = 'Đã xóa sản phẩm khỏi danh sách yêu thích.';
        } else {
            Wishlist::create([
                'user_id'    => Auth::id(),
                'product_id' => $product->id,
            ]);
            $isWishlisted = true;
            $message = 'Đã thêm sản phẩm vào danh sách yêu thích!';
        }

        return response()->json([
            'success'        => true,
            'message'        => $message,
            'is_wishlisted'  => $isWishlisted,
            'wishlist_count' => Wishlist::where('user_id', Auth::id())->count(),
        ]);
    }

    /**
     * GET /api/client/wishlist/check/{productId}
     * Kiểm tra xem sản phẩm đã có trong danh sách yêu thích chưa
     */
    public function check($productId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => true,
                'data'    => [
                    'product_id'    => (int) $productId,
                    'is_wishlisted' => false,
                ],
            ]);
        }

        $isWishlisted = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->exists();

        return response()->json([
            'success' => true,
            'data'    => [
                'product_id'    => (int) $productId,
                'is_wishlisted' => $isWishlisted,
            ],
        ]);
    }
}
