<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Mail\OrderSuccessMail;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\PaymentLog;
use App\Http\Requests\Client\Checkout\CheckoutRequest;
use App\Http\Requests\Client\Checkout\CreateAddressRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Trang checkout
     */
    public function index()
    {
        $user = auth()->user();

        $selectedItemIds = request()->query('items') ? explode(',', request()->query('items')) : [];

        // Load cart
        $cart = Cart::with(['items' => function($q) use ($selectedItemIds) {
            if (!empty($selectedItemIds)) {
                $q->whereIn('id', $selectedItemIds);
            }
        }, 'items.product.images', 'items.variant.attributeValues.attribute'])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $allPayments  = Payment::where('is_active', true)->get();
        $payments = collect();
        foreach ($allPayments as $payment) {
            $name = strtolower($payment->name);
            if (str_contains($name, 'cod') && \App\Models\Setting::get('payment_cod', '1') == '1') {
                $payments->push($payment);
            } elseif (str_contains($name, 'vnpay') && \App\Models\Setting::get('payment_vnpay', '1') == '1') {
                $payments->push($payment);
            } elseif (!str_contains($name, 'cod') && !str_contains($name, 'vnpay')) {
                // For any other active payments in DB, though we only handle these two currently
                $payments->push($payment);
            }
        }

        $allAddresses = $user->addresses()->latest()->get();
        $addresses    = $allAddresses->where('is_default', true)->first()
                     ?? $allAddresses->first();

        $allowNationalShipping = \App\Models\Setting::get('allow_national_shipping', '1') == '1';

        return view('client.checkout.index', compact('cart', 'payments', 'addresses', 'allAddresses', 'user', 'allowNationalShipping'));
    }

    /**
     * Trang thêm địa chỉ mới từ Checkout
     */
    public function createAddress()
    {
        $allowNationalShipping = \App\Models\Setting::get('allow_national_shipping', '1') == '1';
        return view('client.checkout.create-address', compact('allowNationalShipping'));
    }

    /**
     * Lưu địa chỉ mới từ Checkout
     */
    public function storeAddress(CreateAddressRequest $request)
    {
        $user = auth()->user();

        $validated = $request->validated();

        $isDefault = $request->boolean('is_default');

        if ($isDefault || $user->addresses()->count() === 0) {
            $user->addresses()->update(['is_default' => false]);
            $validated['is_default'] = true;
        }

        $validated['user_id'] = $user->id;

        \App\Models\UserAddress::create($validated);

        return redirect()->route('checkout')->with('success', 'Thêm địa chỉ giao hàng thành công!');
    }

    /**
     * Đặt hàng
     */
    public function store(CheckoutRequest $request)
    {
        $user = auth()->user();

        $validated = $request->validated();

        $selectedItemIds = $request->query('items') ? explode(',', $request->query('items')) : [];
        $cart = Cart::with(['items' => function($q) use ($selectedItemIds) {
            if (!empty($selectedItemIds)) {
                $q->whereIn('id', $selectedItemIds);
            }
        }, 'items.product', 'items.variant'])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Giỏ hàng trống.');
        }

        // Calculate totals
        $subtotal      = 0;
        $discountAmount = 0;
        
        // Calculate subtotal FIRST
        foreach ($cart->items as $item) {
            $price     = $item->price_at_time ?? ($item->variant ? (float) $item->variant->price : (float) $item->product->price);
            $subtotal += $price * $item->quantity;
        }

        $shippingService = app(\App\Services\ShippingService::class);
        $province = $request->input('province', 'Hà Nội'); // Fallback to Hanoi if not provided

        if (!$shippingService->isShippingAllowed($province)) {
            return redirect()->back()->with('error', 'Hiện tại cửa hàng chỉ hỗ trợ giao hàng tại khu vực Hà Nội. Vui lòng chọn địa chỉ nhận hàng tại Hà Nội.');
        }

        $baseShippingFee = $shippingService->calculateFee($province);
        
        $freeShippingMin = (int) \App\Models\Setting::get('free_shipping_min', 500000);

        if ($subtotal >= $freeShippingMin) {
            $baseShippingFee = 0;
        }
        
        $shippingFee = $request->shipping_type === 'express' ? $baseShippingFee + 20000 : $baseShippingFee;
        $couponId      = null;

        // Apply coupon
        if ($request->filled('coupon_code')) {
            $couponCode = trim($request->coupon_code);
            $coupon = Coupon::where('code', $couponCode)->first();
            if (!$coupon) {
                return back()->withInput()->with('error', 'Mã giảm giá không tồn tại. Vui lòng kiểm tra lại hoặc xóa mã trước khi đặt hàng.');
            }
            if (!$coupon->isValid()) {
                return back()->withInput()->with('error', 'Mã giảm giá đã hết hạn, bị vô hiệu hóa hoặc đã vượt quá lượt sử dụng. Vui lòng kiểm tra lại hoặc xóa mã trước khi đặt hàng.');
            }
            if ($coupon->discount_type === 'percent') {
                $discountAmount = $subtotal * ($coupon->discount_value / 100);
            } else {
                $discountAmount = min($coupon->discount_value, $subtotal);
            }
            $couponId = $coupon->id;
        }

        DB::beginTransaction();
        try {
            // Create order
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

            // Create order items
            foreach ($cart->items as $item) {
                $product = $item->product;
                $variant = $item->variant;
                $price   = $item->price_at_time ?? ($variant ? (float) $variant->price : (float) $product->price);

                OrderItem::create([
                    'order_id'            => $order->id,
                    'product_id'          => $product->id,
                    'product_variant_id'  => $variant?->id,
                    'name'                => $product->name,
                    'price'               => (float) $product->price,
                    'old_price'           => null,
                    'quantity'            => $item->quantity,
                    'name_variant'        => $variant ? ($variant->sku ?? null) : null,
                    'attributes_variant'  => $variant ? $this->getVariantAttributes($variant) : null,
                    'price_variant'       => $variant ? (float) $variant->price : null,
                    'quantity_variant'    => $variant ? $variant->stock : null,
                ]);

                // Trừ số lượng tồn kho
                if ($variant) {
                    $variant->decrement('stock', $item->quantity);
                    if ($variant->stock <= 5) {
                        app(\App\Services\AdminNotificationService::class)->sendLowStock($product, $variant);
                    }
                } else {
                    $product->decrement('stock', $item->quantity);
                    if ($product->stock <= 5) {
                        app(\App\Services\AdminNotificationService::class)->sendLowStock($product);
                    }
                }
            }

            // Set initial status: Chờ xác nhận (1)
            DB::table('order_order_status')->insert([
                'order_id'        => $order->id,
                'order_status_id' => 1,
                'modified_by'     => $user->id,
                'note'            => 'Đơn hàng mới được đặt',
                'is_current'      => true,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
            OrderStatusHistory::create([
                'order_id'        => $order->id,
                'order_status_id' => 1,
                'modifier_id'     => $user->id,
                'note'            => 'Đơn hàng mới được đặt',
                'is_current'      => true,
            ]);

            // Increment coupon usage
            if ($couponId) {
                Coupon::where('id', $couponId)->increment('usage_count');
            }

            // Mark cart as ordered if all items are ordered, else delete only the ordered items
            $totalCartItemsCount = DB::table('cart_items')->where('cart_id', $cart->id)->count();
            $orderedItemsCount = $cart->items->count();

            if ($totalCartItemsCount === $orderedItemsCount) {
                $cart->update(['status' => 'ordered']);
            } else {
                DB::table('cart_items')
                    ->where('cart_id', $cart->id)
                    ->whereIn('id', $cart->items->pluck('id'))
                    ->delete();
            }

            DB::commit();

            $payment = Payment::find($request->payment_id);

            // Redirect based on payment type
            if ($payment && stripos($payment->name, 'vnpay') !== false) {
                return $this->redirectToVnpay($order);
            }

            // Send order confirmation email
            try {
                $recipientEmail = $order->email ?? ($order->user->email ?? null);
                if ($recipientEmail) {
                    $order->load(['items.product.images', 'items.productVariant.images', 'payment']);
                    Mail::to($recipientEmail)->send(new OrderSuccessMail($order));
                }
            } catch (\Exception $e) {
                logger()->error('Không thể gửi email xác nhận đơn hàng: ' . $e->getMessage());
            }

            // Send admin notification
            app(\App\Services\AdminNotificationService::class)->sendNewOrder($order);

            return redirect()->route('checkout.success', ['code' => $order->code])
                ->with('success', 'Đặt hàng thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Đã xảy ra lỗi khi đặt hàng: ' . $e->getMessage());
        }
    }

    /**
     * Redirect to VNPay (mock implementation)
     */
    private function redirectToVnpay(Order $order)
    {
        return redirect()->route('checkout.payment.online', ['order_id' => $order->id]);
    }

    /**
     * Hiển thị trang thanh toán online giả lập
     */
    public function paymentOnline($order_id)
    {
        $order = Order::with(['items.product', 'items.productVariant'])->findOrFail($order_id);
        return view('client.checkout.online_payment', compact('order'));
    }

    /**
     * Xử lý thanh toán online giả lập
     */
    public function processOnlinePayment(Request $request, $order_id)
    {
        $order = Order::findOrFail($order_id);
        
        $request->validate([
            'card_number' => 'required|string',
            'cardholder_name' => 'required|string',
            'password' => 'required|string',
        ], [
            'card_number.required' => 'Vui lòng nhập số thẻ/tài khoản.',
            'cardholder_name.required' => 'Vui lòng nhập tên chủ thẻ.',
            'password.required' => 'Vui lòng nhập mật khẩu/OTP.',
        ]);

        if ($request->card_number === '123456789' && $request->password === '123456') {
            $params = [
                'order_id'  => $order->id,
                'vnp_TxnRef'=> $order->code,
                'vnp_Amount'=> ($order->total_amount - $order->discount_amount + $order->shipping_fee) * 100,
                'simulate'  => 'success',
            ];
            return redirect()->route('checkout.vnpay.return', $params);
        }

        return back()->with('error', 'Thông tin thanh toán không chính xác. Vui lòng sử dụng số thẻ 123456789 và mật khẩu 123456.');
    }

    /**
     * VNPay Return Handler
     */
    public function vnpayReturn(Request $request)
    {
        $orderId      = $request->input('order_id');
        $txnRef       = $request->input('vnp_TxnRef');
        $responseCode = $request->input('vnp_ResponseCode', '00'); // 00 = success in real VNPay
        $simulate     = $request->input('simulate', 'success');

        // For mock: simulate=success means payment ok
        if ($simulate === 'success') $responseCode = '00';

        $order = Order::findOrFail($orderId);

        // Log payment
        PaymentLog::create([
            'order_id'       => $order->id,
            'txn_ref'        => $txnRef,
            'response_code'  => $responseCode,
            'transaction_no' => $request->input('vnp_TransactionNo', 'MOCK-' . time()),
            'amount'         => $order->grand_total,
            'bank_code'      => $request->input('vnp_BankCode', 'VNPAY'),
            'response_data'  => json_encode($request->all()),
        ]);

        if ($responseCode === '00') {
            $order->update(['is_paid' => true]);

            // Send order confirmation email after VNPay payment
            try {
                $recipientEmail = $order->email ?? ($order->user->email ?? null);
                if ($recipientEmail) {
                    $order->load(['items.product', 'items.productVariant', 'payment']);
                    Mail::to($recipientEmail)->send(new OrderSuccessMail($order));
                }
            } catch (\Exception $e) {
                logger()->error('Không thể gửi email xác nhận đơn hàng (VNPay): ' . $e->getMessage());
            }

            return redirect()->route('checkout.success', ['code' => $order->code])
                ->with('success', 'Thanh toán VNPay thành công!');
        }

        return redirect()->route('my-orders')
            ->with('error', 'Thanh toán thất bại (Mã lỗi: ' . $responseCode . '). Vui lòng thử lại.');
    }

    /**
     * Trang thành công
     */
    public function success(Request $request)
    {
        $code  = $request->input('code');
        $order = Order::with(['items.product.images', 'payment'])
            ->where('code', $code)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('client.checkout.success', compact('order'));
    }

    private function getVariantAttributes($variant): ?string
    {
        if (!$variant) return null;
        // Try to get attribute values from the variant's pivot
        try {
            $attrs = $variant->attributeValues()->get()->map(fn($v) => $v->value)->implode(', ');
            return $attrs ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * AJAX: Apply coupon code - returns JSON with discount amount
     */
    public function applyCoupon(Request $request)
    {
        $code   = $request->input('code');
        $coupon = \App\Models\Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Mã giảm giá không tồn tại.']);
        }

        if (!$coupon->isValid()) {
            return response()->json(['success' => false, 'message' => 'Mã giảm giá đã hết hạn hoặc không còn hiệu lực.']);
        }

        // Calculate discount based on current cart
        $user    = auth()->user();
        $cart    = \App\Models\Cart::with(['items.product', 'items.variant'])
            ->where('user_id', $user->id)->where('status', 'active')->first();

        $subtotal = 0;
        if ($cart) {
            foreach ($cart->items as $item) {
                $price     = $item->price_at_time ?? ($item->variant ? (float) $item->variant->price : (float) $item->product->price);
                $subtotal += $price * $item->quantity;
            }
        }

        if ($coupon->discount_type === 'percent') {
            $discount = $subtotal * ($coupon->discount_value / 100);
            $label    = $coupon->discount_value . '%';
        } else {
            $discount = min((float) $coupon->discount_value, $subtotal);
            $label    = format_price($coupon->discount_value);
        }

        return response()->json([
            'success'  => true,
            'discount' => $discount,
            'message'  => "Áp dụng thành công! Giảm {$label}",
        ]);
    }

    /**
     * AJAX: Get shipping fee based on province
     */
    public function getShippingFee(Request $request, \App\Services\ShippingService $shippingService)
    {
        $province = $request->input('province');
        if (!$province) {
            return response()->json(['success' => false, 'message' => 'Vui lòng chọn tỉnh/thành.']);
        }

        if (!$shippingService->isShippingAllowed($province)) {
            return response()->json([
                'success' => false,
                'not_allowed' => true,
                'message' => 'Hiện tại cửa hàng chỉ hỗ trợ giao hàng tại khu vực Hà Nội. Vui lòng chọn địa chỉ nhận hàng tại Hà Nội.',
            ], 422);
        }

        $fee = $shippingService->calculateFee($province);

        // Apply free shipping logic here for the preview if needed
        // Assuming we need to know cart subtotal for accurate fee preview
        $user = auth()->user();
        $selectedItemIds = $request->query('items') ? explode(',', $request->query('items')) : [];
        $cart = Cart::with(['items' => function($q) use ($selectedItemIds) {
            if (!empty($selectedItemIds)) {
                $q->whereIn('id', $selectedItemIds);
            }
        }, 'items.product', 'items.variant'])
            ->where('user_id', $user->id)->where('status', 'active')->first();

        $subtotal = 0;
        if ($cart) {
            foreach ($cart->items as $item) {
                $price = $item->price_at_time ?? ($item->variant ? (float) $item->variant->price : (float) $item->product->price);
                $subtotal += $price * $item->quantity;
            }
        }

        $freeShippingMin = (int) \App\Models\Setting::get('free_shipping_min', 500000);
        if ($subtotal >= $freeShippingMin) {
            $fee = 0;
        }

        return response()->json([
            'success' => true,
            'fee' => $fee,
            'express_fee' => $fee == 0 ? 20000 : $fee + 20000,
        ]);
    }
}

