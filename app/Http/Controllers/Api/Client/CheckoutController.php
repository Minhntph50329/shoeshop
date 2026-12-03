<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\PaymentLog;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Services\ShippingService;
use App\Services\AdminNotificationService;
use App\Mail\OrderSuccessMail;
use App\Http\Requests\Api\Client\Checkout\ApplyVoucherRequest;
use App\Http\Requests\Api\Client\Checkout\ApiCheckoutRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    protected ShippingService $shippingService;

    public function __construct(ShippingService $shippingService)
    {
        $this->shippingService = $shippingService;
    }

    private function formatPrice($value): string
    {
        return number_format((float) $value, 0, ',', '.') . ' đ';
    }

    private function parseItemIds($items): array
    {
        if (empty($items)) {
            return [];
        }
        if (is_array($items)) {
            return array_map('intval', $items);
        }
        if (is_string($items)) {
            return array_filter(array_map('intval', explode(',', $items)));
        }
        return [];
    }

    private function getVariantAttributes($variant): ?string
    {
        if (!$variant) return null;
        try {
            $attrs = $variant->attributeValues()->get()->map(fn($v) => ($v->attribute->name ?? '') . ': ' . $v->value)->implode(', ');
            return $attrs ?: ($variant->sku ?? null);
        } catch (\Exception $e) {
            return $variant->sku ?? null;
        }
    }

    /**
     * GET /api/client/checkout/summary
     * Lấy tóm tắt đơn hàng trước khi thanh toán
     */
    public function summary(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $user = Auth::user();
        $selectedItemIds = $this->parseItemIds($request->input('items'));

        $cart = Cart::with(['items' => function ($q) use ($selectedItemIds) {
            if (!empty($selectedItemIds)) {
                $q->whereIn('id', $selectedItemIds);
            }
        }, 'items.product', 'items.variant.attributeValues.attribute'])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Giỏ hàng của bạn đang trống.',
                'data'    => null,
            ], 404);
        }

        $items = [];
        $subtotal = 0;

        foreach ($cart->items as $item) {
            $product = $item->product;
            $variant = $item->variant;
            $price   = $item->price_at_time ?? ($variant ? (float) $variant->price : (float) $product->price);
            $itemSubtotal = $price * $item->quantity;
            $subtotal += $itemSubtotal;

            $maxStock = $variant ? $variant->stock : ($product ? $product->stock : 0);

            $items[] = [
                'cart_item_id' => $item->id,
                'product_id'   => $product->id,
                'product_name' => $product->name,
                'variant_id'   => $variant?->id,
                'sku'          => $variant?->sku ?? $product->sku,
                'attributes'   => $this->getVariantAttributes($variant),
                'price'        => $price,
                'price_formatted' => $this->formatPrice($price),
                'quantity'     => $item->quantity,
                'max_stock'    => $maxStock,
                'subtotal'     => $itemSubtotal,
                'subtotal_formatted' => $this->formatPrice($itemSubtotal),
            ];
        }

        // Shipping preview
        $province = $request->input('province', 'Hà Nội');
        $baseShippingFee = $this->shippingService->calculateFee($province);
        $freeShippingMin = (int) Setting::get('free_shipping_min', 500000);
        if ($subtotal >= $freeShippingMin) {
            $baseShippingFee = 0;
        }

        // Active payments
        $payments = Payment::where('is_active', true)->get()->map(function ($p) {
            return [
                'id'       => $p->id,
                'name'     => $p->name,
                'is_vnpay' => str_contains(strtolower($p->name), 'vnpay'),
                'is_cod'   => str_contains(strtolower($p->name), 'cod'),
                'logo'     => $p->logo ? asset($p->logo) : null,
            ];
        });

        // Addresses
        $addresses = $user->addresses()->latest()->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'items'            => $items,
                'items_count'      => count($items),
                'subtotal'         => $subtotal,
                'subtotal_formatted' => $this->formatPrice($subtotal),
                'shipping_estimate'=> [
                    'standard'           => $baseShippingFee,
                    'standard_formatted' => $baseShippingFee == 0 ? 'Miễn phí' : $this->formatPrice($baseShippingFee),
                    'express'            => $baseShippingFee + 20000,
                    'express_formatted'  => $this->formatPrice($baseShippingFee + 20000),
                ],
                'payments'         => $payments,
                'addresses'        => $addresses,
            ],
        ]);
    }

    /**
     * POST /api/client/checkout/calculate
     * Tính toán chi tiết tiền hàng, phí ship, giảm giá voucher và tổng thanh toán
     */
    public function calculate(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập.'], 401);
        }

        $user = Auth::user();
        $selectedItemIds = $this->parseItemIds($request->input('items'));

        $cart = Cart::with(['items' => function ($q) use ($selectedItemIds) {
            if (!empty($selectedItemIds)) {
                $q->whereIn('id', $selectedItemIds);
            }
        }, 'items.product', 'items.variant'])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Giỏ hàng trống.'], 400);
        }

        $subtotal = 0;
        foreach ($cart->items as $item) {
            $price = $item->price_at_time ?? ($item->variant ? (float) $item->variant->price : (float) $item->product->price);
            $subtotal += $price * $item->quantity;
        }

        // Phí vận chuyển
        $province = $request->input('province', 'Hà Nội');

        if (!$this->shippingService->isShippingAllowed($province)) {
            return response()->json([
                'success' => false,
                'not_allowed' => true,
                'message' => 'Hiện tại cửa hàng chỉ hỗ trợ giao hàng tại khu vực Hà Nội. Vui lòng chọn địa chỉ nhận hàng tại Hà Nội.',
            ], 422);
        }

        $baseFee = $this->shippingService->calculateFee($province);
        $freeShippingMin = (int) Setting::get('free_shipping_min', 500000);
        if ($subtotal >= $freeShippingMin) {
            $baseFee = 0;
        }

        $shippingType = $request->input('shipping_type', 'standard');
        $shippingFee = ($shippingType === 'express') ? ($baseFee + 20000) : $baseFee;

        // Mã giảm giá
        $discountAmount = 0;
        $voucherData = null;
        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', $request->coupon_code)->first();
            if ($coupon && $coupon->isValid()) {
                if ($coupon->discount_type === 'percent') {
                    $discountAmount = $subtotal * ($coupon->discount_value / 100);
                } else {
                    $discountAmount = min((float) $coupon->discount_value, $subtotal);
                }
                $voucherData = [
                    'id'                 => $coupon->id,
                    'code'               => $coupon->code,
                    'title'              => $coupon->title,
                    'discount_type'      => $coupon->discount_type,
                    'discount_value'     => (float) $coupon->discount_value,
                    'discount_amount'    => $discountAmount,
                    'discount_formatted' => $this->formatPrice($discountAmount),
                ];
            }
        }

        $grandTotal = max(0, $subtotal - $discountAmount + $shippingFee);

        return response()->json([
            'success' => true,
            'data'    => [
                'subtotal'              => $subtotal,
                'subtotal_formatted'    => $this->formatPrice($subtotal),
                'shipping_type'         => $shippingType,
                'shipping_fee'          => $shippingFee,
                'shipping_fee_formatted'=> $shippingFee == 0 ? 'Miễn phí' : $this->formatPrice($shippingFee),
                'voucher'               => $voucherData,
                'discount_amount'       => $discountAmount,
                'discount_formatted'    => $this->formatPrice($discountAmount),
                'grand_total'           => $grandTotal,
                'grand_total_formatted' => $this->formatPrice($grandTotal),
            ],
        ]);
    }

    /**
     * POST /api/client/checkout/apply-voucher
     * Kiểm tra và áp dụng voucher cho đơn hàng
     */
    public function applyVoucher(ApplyVoucherRequest $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập để áp dụng mã giảm giá.'], 401);
        }

        $code = trim($request->code);
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Mã giảm giá không tồn tại.',
            ], 404);
        }

        if (!$coupon->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'Mã giảm giá đã hết hạn, bị vô hiệu hóa hoặc đã vượt quá lượt sử dụng.',
            ], 400);
        }

        $user = Auth::user();
        $selectedItemIds = $this->parseItemIds($request->input('items'));

        $cart = Cart::with(['items' => function ($q) use ($selectedItemIds) {
            if (!empty($selectedItemIds)) {
                $q->whereIn('id', $selectedItemIds);
            }
        }, 'items.product', 'items.variant'])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Giỏ hàng của bạn đang trống để áp dụng mã giảm giá.',
            ], 400);
        }

        $subtotal = 0;
        foreach ($cart->items as $item) {
            $price = $item->price_at_time ?? ($item->variant ? (float) $item->variant->price : (float) $item->product->price);
            $subtotal += $price * $item->quantity;
        }

        if ($coupon->discount_type === 'percent') {
            $discount = $subtotal * ($coupon->discount_value / 100);
            $label = $coupon->discount_value . '%';
        } else {
            $discount = min((float) $coupon->discount_value, $subtotal);
            $label = $this->formatPrice($coupon->discount_value);
        }

        $newTotal = max(0, $subtotal - $discount);

        return response()->json([
            'success' => true,
            'message' => "Áp dụng thành công! Giảm {$label}",
            'data'    => [
                'voucher' => [
                    'id'                 => $coupon->id,
                    'code'               => $coupon->code,
                    'title'              => $coupon->title,
                    'discount_type'      => $coupon->discount_type,
                    'discount_value'     => (float) $coupon->discount_value,
                    'discount_amount'    => $discount,
                    'discount_formatted' => $this->formatPrice($discount),
                ],
                'subtotal'           => $subtotal,
                'subtotal_formatted' => $this->formatPrice($subtotal),
                'discount'           => $discount,
                'discount_formatted' => $this->formatPrice($discount),
                'new_subtotal'       => $newTotal,
                'new_subtotal_formatted' => $this->formatPrice($newTotal),
            ],
        ]);
    }

    /**
     * POST /api/client/checkout/order
     * Xử lý đặt hàng: kiểm tra tồn kho, tạo đơn, trừ kho, tích hợp VNPay/COD
     */
    public function order(ApiCheckoutRequest $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập để đặt hàng.'], 401);
        }

        $user = Auth::user();
        $selectedItemIds = $this->parseItemIds($request->input('items'));

        $cart = Cart::with(['items' => function ($q) use ($selectedItemIds) {
            if (!empty($selectedItemIds)) {
                $q->whereIn('id', $selectedItemIds);
            }
        }, 'items.product', 'items.variant'])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Giỏ hàng của bạn đang trống.'], 400);
        }

        // ── 1. KIỂM TRA TỒN KHO TRƯỚC KHI ĐẶT HÀNG ─────────────────────────
        foreach ($cart->items as $item) {
            $product  = $item->product;
            $variant  = $item->variant;
            $maxStock = $variant ? $variant->stock : ($product ? $product->stock : 0);

            if ($item->quantity > $maxStock) {
                $label = $variant ? "SKU: {$variant->sku}" : "'{$product->name}'";
                return response()->json([
                    'success' => false,
                    'message' => "Sản phẩm {$label} hiện chỉ còn tồn kho {$maxStock} món (yêu cầu: {$item->quantity}). Vui lòng điều chỉnh lại số lượng trong giỏ hàng.",
                ], 400);
            }
        }

        // ── 2. TÍNH TOÁN TIỀN HÀNG, PHÍ SHIP, VOUCHER ────────────────────────
        $subtotal = 0;
        foreach ($cart->items as $item) {
            $price = $item->price_at_time ?? ($item->variant ? (float) $item->variant->price : (float) $item->product->price);
            $subtotal += $price * $item->quantity;
        }

        $province = $request->input('province', 'Hà Nội');

        if (!$this->shippingService->isShippingAllowed($province)) {
            return response()->json([
                'success' => false,
                'message' => 'Hiện tại cửa hàng chỉ hỗ trợ giao hàng tại khu vực Hà Nội. Vui lòng chọn địa chỉ nhận hàng tại Hà Nội.',
            ], 422);
        }

        $baseFee  = $this->shippingService->calculateFee($province);
        $freeShippingMin = (int) Setting::get('free_shipping_min', 500000);
        if ($subtotal >= $freeShippingMin) {
            $baseFee = 0;
        }
        $shippingFee = ($request->shipping_type === 'express') ? ($baseFee + 20000) : $baseFee;

        $discountAmount = 0;
        $couponId = null;
        if ($request->filled('coupon_code')) {
            $couponCode = trim($request->coupon_code);
            $coupon = Coupon::where('code', $couponCode)->first();
            if (!$coupon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mã giảm giá không tồn tại. Vui lòng kiểm tra lại hoặc xóa mã trước khi đặt hàng.',
                    'errors'  => ['coupon_code' => ['Mã giảm giá không tồn tại.']],
                ], 422);
            }
            if (!$coupon->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mã giảm giá đã hết hạn, bị vô hiệu hóa hoặc đã vượt quá lượt sử dụng. Vui lòng kiểm tra lại hoặc xóa mã trước khi đặt hàng.',
                    'errors'  => ['coupon_code' => ['Mã giảm giá không còn hiệu lực.']],
                ], 422);
            }
            if ($coupon->discount_type === 'percent') {
                $discountAmount = $subtotal * ($coupon->discount_value / 100);
            } else {
                $discountAmount = min((float) $coupon->discount_value, $subtotal);
            }
            $couponId = $coupon->id;
        }

        // ── 3. DB TRANSACTION TẠO ĐƠN VÀ TRỪ KHO ─────────────────────────────
        DB::beginTransaction();
        try {
            // Tạo đơn hàng
            $order = Order::create([
                'code'            => Order::generateCode(),
                'user_id'         => $user->id,
                'payment_id'      => $request->payment_id,
                'phone_number'    => $request->phone,
                'email'           => $request->email,
                'fullname'        => $request->fullname,
                'address'         => $request->address,
                'note'            => $request->note,
                'total_amount'    => $subtotal,
                'discount_amount' => $discountAmount,
                'shipping_type'   => $request->shipping_type,
                'shipping_fee'    => $shippingFee,
                'is_paid'         => false,
                'coupon_id'       => $couponId,
            ]);

            // Tạo các item trong đơn hàng và trừ kho
            foreach ($cart->items as $item) {
                $product = $item->product;
                $variant = $item->variant;
                $price   = $item->price_at_time ?? ($variant ? (float) $variant->price : (float) $product->price);

                OrderItem::create([
                    'order_id'           => $order->id,
                    'product_id'         => $product->id,
                    'product_variant_id' => $variant?->id,
                    'name'               => $product->name,
                    'price'              => (float) $product->price,
                    'old_price'          => null,
                    'quantity'           => $item->quantity,
                    'name_variant'       => $variant ? ($variant->sku ?? null) : null,
                    'attributes_variant' => $this->getVariantAttributes($variant),
                    'price_variant'      => $variant ? (float) $variant->price : null,
                    'quantity_variant'   => $variant ? $variant->stock : null,
                ]);

                // Trừ số lượng tồn kho
                if ($variant) {
                    $variant->decrement('stock', $item->quantity);
                    if ($variant->stock <= 5 && class_exists(AdminNotificationService::class)) {
                        app(AdminNotificationService::class)->sendLowStock($product, $variant);
                    }
                } else {
                    $product->decrement('stock', $item->quantity);
                    if ($product->stock <= 5 && class_exists(AdminNotificationService::class)) {
                        app(AdminNotificationService::class)->sendLowStock($product);
                    }
                }
            }

            // Ghi trạng thái đơn ban đầu: 1 (Chờ xác nhận)
            DB::table('order_order_status')->insert([
                'order_id'        => $order->id,
                'order_status_id' => 1,
                'modified_by'     => $user->id,
                'note'            => 'Đơn hàng mới được đặt qua API',
                'is_current'      => true,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            OrderStatusHistory::create([
                'order_id'        => $order->id,
                'order_status_id' => 1,
                'modifier_id'     => $user->id,
                'note'            => 'Đơn hàng mới được đặt qua API',
                'is_current'      => true,
            ]);

            // Tăng số lượt sử dụng voucher
            if ($couponId) {
                Coupon::where('id', $couponId)->increment('usage_count');
            }

            // Dọn dẹp các items đã mua khỏi giỏ hàng
            $totalCartItemsCount = DB::table('cart_items')->where('cart_id', $cart->id)->count();
            $orderedItemsCount   = $cart->items->count();

            if ($totalCartItemsCount === $orderedItemsCount) {
                $cart->update(['status' => 'ordered']);
            } else {
                DB::table('cart_items')
                    ->where('cart_id', $cart->id)
                    ->whereIn('id', $cart->items->pluck('id'))
                    ->delete();
            }

            DB::commit();

            // ── 4. PHƯƠNG THỨC THANH TOÁN & CHUYỂN HƯỚNG ────────────────────
            $payment  = Payment::find($request->payment_id);
            $isVnpay  = $payment && stripos($payment->name, 'vnpay') !== false;
            $grandTotal = max(0, $subtotal - $discountAmount + $shippingFee);

            if ($isVnpay) {
                $redirectUrl = route('checkout.payment.online', ['order_id' => $order->id]);
                return response()->json([
                    'success' => true,
                    'message' => 'Tạo đơn hàng thành công! Đang chuyển hướng tới cổng thanh toán VNPay...',
                    'data'    => [
                        'order_id'              => $order->id,
                        'order_code'            => $order->code,
                        'total_amount'          => $subtotal,
                        'discount_amount'       => $discountAmount,
                        'shipping_fee'          => $shippingFee,
                        'grand_total'           => $grandTotal,
                        'grand_total_formatted' => $this->formatPrice($grandTotal),
                        'payment_method'        => $payment->name,
                        'is_vnpay'              => true,
                        'redirect_url'          => $redirectUrl,
                        'payment_url'           => $redirectUrl,
                    ],
                ], 201);
            }

            // Gửi email xác nhận COD
            try {
                $recipientEmail = $order->email ?? ($order->user->email ?? null);
                if ($recipientEmail) {
                    $order->load(['items.product.images', 'payment']);
                    Mail::to($recipientEmail)->send(new OrderSuccessMail($order));
                }
            } catch (\Exception $e) {
                Log::warning('Không thể gửi email xác nhận đơn hàng: ' . $e->getMessage());
            }

            // Gửi admin notification
            try {
                if (class_exists(AdminNotificationService::class)) {
                    app(AdminNotificationService::class)->sendNewOrder($order);
                }
            } catch (\Exception $e) {
                Log::warning('Không thể gửi thông báo đơn hàng cho admin: ' . $e->getMessage());
            }

            $successUrl = route('checkout.success', ['code' => $order->code]);

            return response()->json([
                'success' => true,
                'message' => 'Đặt hàng thành công!',
                'data'    => [
                    'order_id'              => $order->id,
                    'order_code'            => $order->code,
                    'total_amount'          => $subtotal,
                    'discount_amount'       => $discountAmount,
                    'shipping_fee'          => $shippingFee,
                    'grand_total'           => $grandTotal,
                    'grand_total_formatted' => $this->formatPrice($grandTotal),
                    'payment_method'        => $payment?->name ?? 'COD',
                    'is_vnpay'              => false,
                    'redirect_url'          => $successUrl,
                ],
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Lỗi đặt hàng Checkout API: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Đã xảy ra lỗi khi tạo đơn hàng: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST /api/client/checkout/vnpay-simulate
     * Hỗ trợ kiểm thử thanh toán VNPay giả lập trực tiếp qua API (Postman / AJAX)
     */
    public function vnpaySimulate(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'simulate' => 'nullable|in:success,fail',
        ]);

        $order = Order::findOrFail($request->order_id);
        $simulate = $request->input('simulate', 'success');

        if ($request->filled('card_number') && $request->filled('password')) {
            if ($request->card_number !== '123456789' || $request->password !== '123456') {
                return response()->json([
                    'success' => false,
                    'message' => 'Thông tin thẻ thanh toán không chính xác. Số thẻ thử nghiệm: 123456789, mật khẩu: 123456.',
                ], 422);
            }
            $simulate = 'success';
        }

        $responseCode = ($simulate === 'success') ? '00' : '99';
        $grandTotal = max(0, $order->total_amount - $order->discount_amount + $order->shipping_fee);

        // Ghi PaymentLog
        PaymentLog::create([
            'order_id'       => $order->id,
            'txn_ref'        => $order->code,
            'response_code'  => $responseCode,
            'transaction_no' => 'MOCK-' . time(),
            'amount'         => $grandTotal,
            'bank_code'      => 'VNPAY',
            'response_data'  => json_encode($request->all()),
        ]);

        if ($responseCode === '00') {
            $order->update(['is_paid' => true]);

            // Gửi email xác nhận sau khi thanh toán online thành công
            try {
                $recipientEmail = $order->email ?? ($order->user->email ?? null);
                if ($recipientEmail) {
                    $order->load(['items.product', 'payment']);
                    Mail::to($recipientEmail)->send(new OrderSuccessMail($order));
                }
            } catch (\Exception $e) {
                Log::warning('Không thể gửi mail xác nhận đơn hàng sau khi thanh toán VNPay: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Thanh toán VNPay thành công!',
                'data'    => [
                    'order_id'     => $order->id,
                    'order_code'   => $order->code,
                    'is_paid'      => true,
                    'amount_paid'  => $grandTotal,
                    'redirect_url' => route('checkout.success', ['code' => $order->code]),
                ],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Thanh toán VNPay thất bại hoặc bị hủy bỏ.',
            'data'    => [
                'order_id'   => $order->id,
                'order_code' => $order->code,
                'is_paid'    => false,
            ],
        ], 400);
    }
}
