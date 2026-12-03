<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // ─── Helper: format price ────────────────────────────────────────────────
    private function formatPrice($value): string
    {
        return number_format((float) $value, 0, ',', '.') . ' đ';
    }

    // ─── Helper: build item array ─────────────────────────────────────────────
    private function buildItemArray(CartItem $item): array
    {
        $product = $item->product;
        $variant = $item->variant;

        // Resolve image
        $image = null;
        if ($variant && $variant->image) {
            $image = asset($variant->image);
        } elseif ($product && $product->image) {
            $image = asset($product->image);
        }

        // Resolve stock
        $maxStock = $variant ? $variant->stock : ($product ? $product->stock : 0);

        // Resolve attributes
        $attributes = [];
        if ($variant && $variant->relationLoaded('attributeValues')) {
            foreach ($variant->attributeValues as $val) {
                $attributes[] = [
                    'attribute' => $val->attribute->name ?? '',
                    'value'     => $val->value,
                ];
            }
        }

        return [
            'id'              => $item->id,
            'product_id'      => $item->product_id,
            'product_variant_id' => $item->product_variant_id,
            'product_name'    => $product->name ?? 'Sản phẩm không tồn tại',
            'product_slug'    => $product->slug ?? null,
            'product_url'     => $product ? route('products.show', $product->id) : '#',
            'sku'             => $variant->sku ?? null,
            'image'           => $image,
            'attributes'      => $attributes,
            'quantity'        => $item->quantity,
            'max_stock'       => $maxStock,
            'price_at_time'   => (float) $item->price_at_time,
            'price_formatted' => $this->formatPrice($item->price_at_time),
            'subtotal'        => (float) $item->subtotal,
            'subtotal_formatted' => $this->formatPrice($item->subtotal),
        ];
    }

    // ─── Helper: build cart response ─────────────────────────────────────────
    private function buildCartResponse(Cart $cart): array
    {
        $cart->load(['items.product', 'items.variant.attributeValues.attribute']);

        $items = $cart->items->map(fn($item) => $this->buildItemArray($item))->values();

        return [
            'items'   => $items,
            'summary' => [
                'item_count'        => $cart->items->count(),
                'total_quantity'    => $cart->total_quantity,
                'subtotal'          => (float) $cart->total,
                'subtotal_formatted'=> $this->formatPrice($cart->total),
                'shipping'          => 0,
                'shipping_label'    => 'Miễn phí',
                'total'             => (float) $cart->total,
                'total_formatted'   => $this->formatPrice($cart->total),
            ],
        ];
    }

    // ─── GET /api/client/cart ─────────────────────────────────────────────────
    public function index()
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập để xem giỏ hàng.'], 401);
        }

        $cart = Cart::firstOrCreate(
            ['user_id' => Auth::id(), 'status' => 'active']
        );

        return response()->json([
            'success' => true,
            'data'    => $this->buildCartResponse($cart),
        ]);
    }

    // ─── POST /api/client/cart/add ────────────────────────────────────────────
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập để thêm vào giỏ hàng.'], 401);
        }

        $request->validate([
            'product_id'         => 'required|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'quantity'           => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Variable product phải có variant
        if ($product->product_type === 'variable' && !$request->filled('product_variant_id')) {
            return response()->json(['success' => false, 'message' => 'Vui lòng chọn đầy đủ phân loại (size, màu) sản phẩm.'], 400);
        }

        $variant     = null;
        $maxStock    = $product->stock;
        $priceAtTime = $product->price;

        if ($request->filled('product_variant_id')) {
            $variant = ProductVariant::where('id', $request->product_variant_id)
                ->where('product_id', $product->id)
                ->first();

            if (!$variant) {
                return response()->json(['success' => false, 'message' => 'Phân loại sản phẩm không hợp lệ hoặc không tồn tại.'], 400);
            }

            $maxStock    = $variant->stock;
            $priceAtTime = $variant->price ?? $product->price;
        }

        $cart = Cart::firstOrCreate(['user_id' => Auth::id(), 'status' => 'active']);

        // Kiểm tra trùng lặp
        $cartItem    = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('product_variant_id', $request->product_variant_id)
            ->first();

        $existingQty = $cartItem ? $cartItem->quantity : 0;
        $newTotalQty = $existingQty + $request->quantity;

        if ($newTotalQty > $maxStock) {
            $productLabel = $variant ? "mã SKU {$variant->sku}" : "'{$product->name}'";
            return response()->json([
                'success' => false,
                'message' => "Rất tiếc, sản phẩm {$productLabel} chỉ còn tồn kho {$maxStock} sản phẩm. (Giỏ hàng của bạn đã có {$existingQty} món).",
            ], 400);
        }

        if ($cartItem) {
            $cartItem->update(['quantity' => $newTotalQty, 'price_at_time' => $priceAtTime]);
        } else {
            CartItem::create([
                'cart_id'            => $cart->id,
                'product_id'         => $product->id,
                'product_variant_id' => $request->product_variant_id,
                'quantity'           => $request->quantity,
                'price_at_time'      => $priceAtTime,
            ]);
        }

        // Xóa khỏi wishlist nếu có
        Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->delete();

        $cart = $cart->fresh();

        return response()->json([
            'success'    => true,
            'message'    => 'Đã thêm sản phẩm vào giỏ hàng!',
            'cart_count' => $cart->total_quantity,
            'data'       => $this->buildCartResponse($cart),
        ]);
    }

    // ─── PUT /api/client/cart/{id} ────────────────────────────────────────────
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $request->validate(['quantity' => 'required|integer|min:1']);

        $cart = Cart::where('user_id', Auth::id())->where('status', 'active')->first();
        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy giỏ hàng.'], 404);
        }

        $cartItem = CartItem::with(['product', 'variant'])
            ->where('cart_id', $cart->id)
            ->where('id', $id)
            ->first();

        if (!$cartItem) {
            return response()->json(['success' => false, 'message' => 'Sản phẩm không có trong giỏ hàng.'], 404);
        }

        $maxStock = $cartItem->variant ? $cartItem->variant->stock : $cartItem->product->stock;

        if ($request->quantity > $maxStock) {
            return response()->json([
                'success' => false,
                'message' => "Không thể tăng số lượng. Sản phẩm này chỉ còn tồn kho tối đa {$maxStock} món.",
            ], 400);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        $cart->load(['items.product', 'items.variant.attributeValues.attribute']);

        return response()->json([
            'success' => true,
            'message' => 'Đã cập nhật số lượng giỏ hàng.',
            'data'    => $this->buildCartResponse($cart),
        ]);
    }

    // ─── DELETE /api/client/cart/clear ───────────────────────────────────────
    public function clear()
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $cart = Cart::where('user_id', Auth::id())->where('status', 'active')->first();
        if ($cart) {
            CartItem::where('cart_id', $cart->id)->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã dọn dẹp giỏ hàng.',
            'data'    => [
                'items'   => [],
                'summary' => [
                    'item_count'         => 0,
                    'total_quantity'     => 0,
                    'subtotal'           => 0,
                    'subtotal_formatted' => '0 đ',
                    'shipping'           => 0,
                    'shipping_label'     => 'Miễn phí',
                    'total'              => 0,
                    'total_formatted'    => '0 đ',
                ],
            ],
        ]);
    }

    // ─── DELETE /api/client/cart/{id} ────────────────────────────────────────
    public function destroy($id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $cart = Cart::where('user_id', Auth::id())->where('status', 'active')->first();
        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy giỏ hàng.'], 404);
        }

        $deleted = CartItem::where('cart_id', $cart->id)->where('id', $id)->delete();
        if (!$deleted) {
            return response()->json(['success' => false, 'message' => 'Sản phẩm không có trong giỏ hàng.'], 404);
        }

        $cart->load(['items.product', 'items.variant.attributeValues.attribute']);

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa sản phẩm khỏi giỏ hàng.',
            'data'    => $this->buildCartResponse($cart),
        ]);
    }

    // ─── DELETE /api/client/cart/remove-multiple ─────────────────────────────
    public function removeMultiple(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $request->validate([
            'item_ids'   => 'required|array',
            'item_ids.*' => 'exists:cart_items,id',
        ]);

        $cart = Cart::where('user_id', Auth::id())->where('status', 'active')->first();
        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy giỏ hàng.'], 404);
        }

        $count = CartItem::where('cart_id', $cart->id)
            ->whereIn('id', $request->item_ids)
            ->delete();

        $cart->load(['items.product', 'items.variant.attributeValues.attribute']);

        return response()->json([
            'success' => true,
            'message' => "Đã xóa {$count} sản phẩm được chọn khỏi giỏ hàng.",
            'data'    => $this->buildCartResponse($cart),
        ]);
    }
}
