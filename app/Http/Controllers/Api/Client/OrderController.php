<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Client\Order\CancelOrderRequest;
use App\Http\Resources\Client\ClientOrderResource;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * GET /api/client/orders
     * Danh sách đơn hàng của khách hàng đang đăng nhập
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để xem đơn hàng.',
            ], 401);
        }

        $query = Order::with([
            'items.product.images',
            'items.productVariant',
            'payment',
            'coupon',
            'statuses' => function ($q) {
                $q->where('order_order_status.is_current', true);
            },
        ])
        ->where('user_id', Auth::id())
        ->latest();

        // Lọc theo trạng thái
        if ($statusId = $request->input('status_id')) {
            $query->whereHas('statuses', function ($q) use ($statusId) {
                $q->where('order_statuses.id', $statusId)
                  ->where('order_order_status.is_current', true);
            });
        }

        // Tìm kiếm theo mã đơn
        if ($search = $request->input('search')) {
            $query->where('code', 'like', "%{$search}%");
        }

        // Lọc theo ngày
        if ($fromDate = $request->input('from_date')) {
            $query->whereDate('created_at', '>=', $fromDate);
        }
        if ($toDate = $request->input('to_date')) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        $perPage = (int) $request->input('per_page', 10);
        $orders  = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => ClientOrderResource::collection($orders),
            'meta'    => [
                'current_page' => $orders->currentPage(),
                'last_page'    => $orders->lastPage(),
                'per_page'     => $orders->perPage(),
                'total'        => $orders->total(),
            ],
        ]);
    }

    /**
     * GET /api/client/orders/{id}
     * Chi tiết đơn hàng
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để xem đơn hàng.',
            ], 401);
        }

        $order = Order::with([
            'items.product.images',
            'items.productVariant',
            'items.review',
            'payment',
            'coupon',
            'statusHistories.status',
            'statuses',
            'paymentLogs',
            'refunds.items',
        ])
        ->where('user_id', Auth::id())
        ->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => new ClientOrderResource($order),
        ]);
    }

    /**
     * POST /api/client/orders/{id}/cancel
     * Hủy đơn hàng
     */
    public function cancel(CancelOrderRequest $request, $id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thực hiện hành động này.',
            ], 401);
        }

        $order = Order::where('user_id', Auth::id())->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng.',
            ], 404);
        }

        // Chỉ cho phép hủy khi đơn ở trạng thái Chờ xác nhận (id=1)
        if (!$order->canTransitionTo(8)) {
            return response()->json([
                'success' => false,
                'message' => 'Chỉ có thể hủy đơn hàng ở trạng thái Chờ xác nhận.',
            ], 422);
        }

        try {
            DB::transaction(function () use ($order, $request) {
                // Cập nhật thông tin hủy
                $order->update([
                    'cancel_reason' => $request->cancel_reason,
                    'cancel_note'   => $request->cancel_note,
                    'cancelled_at'  => now(),
                ]);

                // Đặt tất cả is_current = false
                DB::table('order_order_status')
                    ->where('order_id', $order->id)
                    ->update(['is_current' => false]);

                OrderStatusHistory::where('order_id', $order->id)
                    ->update(['is_current' => false]);

                // Chuyển sang trạng thái Đã hủy (id=8)
                $exists = DB::table('order_order_status')
                    ->where('order_id', $order->id)
                    ->where('order_status_id', 8)
                    ->exists();

                if ($exists) {
                    DB::table('order_order_status')
                        ->where('order_id', $order->id)
                        ->where('order_status_id', 8)
                        ->update([
                            'is_current'  => true,
                            'modified_by' => Auth::id(),
                            'note'        => $request->cancel_reason,
                            'updated_at'  => now(),
                        ]);
                } else {
                    DB::table('order_order_status')->insert([
                        'order_id'        => $order->id,
                        'order_status_id' => 8,
                        'modified_by'     => Auth::id(),
                        'note'            => $request->cancel_reason,
                        'is_current'      => true,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                }

                OrderStatusHistory::create([
                    'order_id'        => $order->id,
                    'order_status_id' => 8,
                    'modifier_id'     => Auth::id(),
                    'note'            => $request->cancel_reason,
                    'is_current'      => true,
                ]);

                // Hoàn lại tồn kho đúng 1 lần
                $order->load('items');
                foreach ($order->items as $item) {
                    if ($item->product_variant_id) {
                        $variant = ProductVariant::find($item->product_variant_id);
                        if ($variant) {
                            $variant->increment('stock', $item->quantity);
                        }
                    } else {
                        $product = Product::find($item->product_id);
                        if ($product) {
                            $product->increment('stock', $item->quantity);
                        }
                    }
                }
            });

            // Reload order
            $order->refresh();
            $order->load([
                'items.product.images',
                'items.productVariant',
                'payment',
                'coupon',
                'statuses' => function ($q) {
                    $q->where('order_order_status.is_current', true);
                },
            ]);

            $isPaidVnpay = $order->is_paid && $order->payment && stripos($order->payment->name, 'vnpay') !== false;

            return response()->json([
                'success' => true,
                'message' => 'Đơn hàng đã được hủy thành công.'
                    . ($isPaidVnpay ? ' Đơn hàng đã thanh toán qua VNPAY, yêu cầu hoàn tiền sẽ được xem xét và xử lý.' : ''),
                'data'    => new ClientOrderResource($order),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Hủy đơn hàng thất bại. Vui lòng thử lại.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * POST /api/client/orders/{id}/confirm
     * Khách hàng xác nhận đã nhận hàng
     */
    public function confirm($id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thực hiện hành động này.',
            ], 401);
        }

        $order = Order::where('user_id', Auth::id())->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng.',
            ], 404);
        }

        if (!$order->canTransitionTo(10)) {
            return response()->json([
                'success' => false,
                'message' => 'Chỉ có thể xác nhận khi đơn hàng đã được giao thành công.',
            ], 422);
        }

        try {
            DB::transaction(function () use ($order) {
                DB::table('order_order_status')
                    ->where('order_id', $order->id)
                    ->update(['is_current' => false]);

                OrderStatusHistory::where('order_id', $order->id)
                    ->update(['is_current' => false]);

                $exists = DB::table('order_order_status')
                    ->where('order_id', $order->id)
                    ->where('order_status_id', 10)
                    ->exists();

                if ($exists) {
                    DB::table('order_order_status')
                        ->where('order_id', $order->id)
                        ->where('order_status_id', 10)
                        ->update([
                            'is_current'  => true,
                            'modified_by' => Auth::id(),
                            'updated_at'  => now(),
                        ]);
                } else {
                    DB::table('order_order_status')->insert([
                        'order_id'        => $order->id,
                        'order_status_id' => 10,
                        'modified_by'     => Auth::id(),
                        'note'            => 'Khách hàng xác nhận đã nhận hàng',
                        'is_current'      => true,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                }

                OrderStatusHistory::create([
                    'order_id'        => $order->id,
                    'order_status_id' => 10,
                    'modifier_id'     => Auth::id(),
                    'note'            => 'Khách hàng xác nhận đã nhận hàng',
                    'is_current'      => true,
                ]);

                // Đánh dấu COD là đã thanh toán
                $payment = \App\Models\Payment::find($order->payment_id);
                if ($payment && stripos($payment->name, 'cod') !== false && !$order->is_paid) {
                    $order->update(['is_paid' => true]);
                }
            });

            $order->refresh();
            $order->load([
                'items.product.images',
                'items.productVariant',
                'payment',
                'coupon',
                'statuses' => function ($q) {
                    $q->where('order_order_status.is_current', true);
                },
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã xác nhận nhận hàng!',
                'data'    => new ClientOrderResource($order),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Xác nhận thất bại. Vui lòng thử lại.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * POST /api/client/orders/{id}/update-address
     * Cập nhật địa chỉ giao hàng (chỉ khi đơn ở trạng thái Chờ xác nhận)
     */
    public function updateAddress(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thực hiện.',
            ], 401);
        }

        $request->validate([
            'fullname'     => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email'        => 'required|email|max:255',
            'province'     => 'required|string|max:100',
            'address'      => 'required|string|max:500',
        ], [
            'fullname.required'     => 'Vui lòng nhập họ và tên.',
            'phone_number.required' => 'Vui lòng nhập số điện thoại.',
            'email.required'        => 'Vui lòng nhập email.',
            'email.email'           => 'Email không đúng định dạng.',
            'province.required'     => 'Vui lòng chọn tỉnh/thành phố.',
            'address.required'      => 'Vui lòng nhập địa chỉ.',
        ]);

        $order = Order::where('user_id', Auth::id())->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng.',
            ], 404);
        }

        $currentStatus = $order->getCurrentStatus();

        if (!$currentStatus || (int) $currentStatus->id !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Chỉ có thể thay đổi địa chỉ khi đơn hàng ở trạng thái Chờ xác nhận.',
            ], 422);
        }

        try {
            $shippingService = app(ShippingService::class);
            if (!$shippingService->isShippingAllowed($request->province)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hiện tại cửa hàng chỉ hỗ trợ giao hàng tại khu vực Hà Nội. Vui lòng chọn địa chỉ nhận hàng tại Hà Nội.',
                ], 422);
            }
            $baseShippingFee = $shippingService->calculateFee($request->province);

            $freeShippingMin = (int) \App\Models\Setting::get('free_shipping_min', 500000);
            if ($order->total_amount >= $freeShippingMin) {
                $baseShippingFee = 0;
            }

            $newShippingFee = $order->shipping_type === 'express'
                ? $baseShippingFee + 20000
                : $baseShippingFee;

            DB::transaction(function () use ($order, $request, $newShippingFee) {
                $order->update([
                    'fullname'     => $request->fullname,
                    'phone_number' => $request->phone_number,
                    'email'        => $request->email,
                    'address'      => $request->address,
                    'shipping_fee' => $newShippingFee,
                ]);

                OrderStatusHistory::create([
                    'order_id'        => $order->id,
                    'order_status_id' => 1,
                    'modifier_id'     => Auth::id(),
                    'note'            => 'Khách hàng thay đổi địa chỉ nhận hàng (Phí ship: ' . number_format($newShippingFee) . 'đ)',
                    'is_current'      => true,
                ]);
            });

            $order->load([
                'items.product.images',
                'items.productVariant',
                'items.review',
                'payment',
                'coupon',
                'statusHistories.status',
                'statuses',
                'paymentLogs',
                'refunds.items',
            ]);

            return response()->json([
                'success'      => true,
                'message'      => 'Cập nhật địa chỉ thành công. Phí ship mới: ' . number_format($newShippingFee) . 'đ',
                'shipping_fee' => $newShippingFee,
                'data'         => new ClientOrderResource($order),
            ]);

        } catch (\Throwable $e) {
            Log::error('Lỗi cập nhật địa chỉ đơn hàng API: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Cập nhật địa chỉ thất bại. Vui lòng thử lại.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
