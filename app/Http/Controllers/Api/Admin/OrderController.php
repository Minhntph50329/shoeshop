<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Order\CancelOrderRequest;
use App\Http\Requests\Api\Admin\Order\UpdateOrderStatusRequest;
use App\Http\Resources\Admin\OrderResource;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Danh sách đơn hàng (tìm kiếm, lọc theo trạng thái, ngày đặt, khách hàng, phân trang)
     */
    public function index(Request $request): JsonResponse
    {
        $query = Order::with([
            'user',
            'payment',
            'statuses' => function ($q) {
                $q->where('order_order_status.is_current', true);
            }
        ])->latest();

        // 1. Tìm kiếm theo mã đơn, họ tên, email, số điện thoại
        if ($search = $request->input('search', $request->input('keyword'))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('fullname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        // 2. Lọc theo trạng thái đơn hàng (status_id)
        if ($request->filled('status')) {
            $statusId = (int) $request->input('status');
            $query->whereHas('statuses', function ($q) use ($statusId) {
                $q->where('order_statuses.id', $statusId)
                  ->where('order_order_status.is_current', true);
            });
        }

        // 3. Lọc theo khoảng ngày đặt hàng
        if ($from = $request->input('from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        // 4. Lọc theo khách hàng (user_id)
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        // 5. Lọc theo phương thức thanh toán
        if ($request->filled('payment_id')) {
            $query->where('payment_id', $request->input('payment_id'));
        }

        // 6. Lọc theo trạng thái thanh toán (is_paid: 1/0)
        if ($request->filled('is_paid')) {
            $val = $request->input('is_paid');
            if ($val === '1' || $val === 1 || $val === 'true' || $val === true) {
                $query->where('is_paid', 1);
            } elseif ($val === '0' || $val === 0 || $val === 'false' || $val === false) {
                $query->where('is_paid', 0);
            }
        }

        $perPage = (int) $request->input('per_page', 10);
        $orders = $query->paginate($perPage);

        // Thống kê nhanh
        $stats = [
            'total'     => Order::count(),
            'pending'   => $this->countByStatus(1),  // Chờ xác nhận
            'shipping'  => $this->countByStatus(3),  // Đang giao
            'done'      => $this->countByStatus(10), // Nhận hàng thành công
            'cancelled' => $this->countByStatus(8),  // Đã hủy
        ];

        // Danh sách trạng thái kèm mã màu chuẩn
        $allStatuses = OrderStatus::all()->map(function ($s) {
            return [
                'id'    => $s->id,
                'name'  => $s->name,
                'color' => Order::statusColors()[$s->id] ?? [
                    'bg'     => 'bg-slate-100',
                    'text'   => 'text-slate-600',
                    'border' => 'border-slate-200'
                ]
            ];
        });

        return response()->json([
            'success'  => true,
            'message'  => 'Lấy danh sách đơn hàng thành công.',
            'data'     => OrderResource::collection($orders),
            'meta'     => [
                'current_page' => $orders->currentPage(),
                'last_page'    => $orders->lastPage(),
                'per_page'     => $orders->perPage(),
                'total'        => $orders->total(),
            ],
            'stats'    => $stats,
            'statuses' => $allStatuses
        ]);
    }

    /**
     * Xem chi tiết một đơn hàng
     */
    public function show($id): JsonResponse
    {
        $order = Order::with([
            'user',
            'payment',
            'coupon',
            'items.product.images',
            'items.productVariant.attributeValues',
            'statuses',
            'statusHistories.status',
            'statusHistories.modifier',
            'paymentLogs',
        ])
        ->where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('id', $id);
            } else {
                $q->where('code', $id);
            }
        })
        ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng yêu cầu.'
            ], 404);
        }

        $currentStatus = $order->getCurrentStatus();
        $allowedNextStatusIds = $currentStatus ? (Order::getTransitionMap()[$currentStatus->id] ?? []) : [1];
        $allowedStatuses = OrderStatus::whereIn('id', array_merge($currentStatus ? [$currentStatus->id] : [], $allowedNextStatusIds))->get()->map(function ($s) {
            return [
                'id'    => $s->id,
                'name'  => $s->name,
                'color' => Order::statusColors()[$s->id] ?? [
                    'bg'     => 'bg-slate-100',
                    'text'   => 'text-slate-600',
                    'border' => 'border-slate-200'
                ]
            ];
        });

        return response()->json([
            'success'          => true,
            'message'          => 'Lấy thông tin chi tiết đơn hàng thành công.',
            'data'             => new OrderResource($order),
            'allowed_statuses' => $allowedStatuses
        ]);
    }

    /**
     * Cập nhật trạng thái đơn hàng (tuân theo State Machine và an toàn tồn kho)
     */
    public function updateStatus(UpdateOrderStatusRequest $request, $id): JsonResponse
    {
        $order = Order::where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('id', $id);
            } else {
                $q->where('code', $id);
            }
        })->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng.'
            ], 404);
        }

        $statusId = (int) $request->input('status_id');
        $note     = $request->input('note');
        $userId   = auth()->id();

        // 1. Kiểm tra tính hợp lệ của việc chuyển trạng thái theo quy trình State Machine
        if (!$order->canTransitionTo($statusId)) {
            $currentStatus = $order->getCurrentStatus();
            $currentName = $currentStatus ? $currentStatus->name : 'Chưa có';
            $targetStatus = OrderStatus::find($statusId);
            $targetName = $targetStatus ? $targetStatus->name : "ID #{$statusId}";

            return response()->json([
                'success' => false,
                'message' => "Không thể chuyển trạng thái từ '{$currentName}' sang '{$targetName}' theo quy trình bán hàng."
            ], 422);
        }

        $currentStatus = $order->getCurrentStatus();
        if ($currentStatus && $currentStatus->id === $statusId) {
            return response()->json([
                'success' => false,
                'message' => 'Đơn hàng hiện tại đang ở trạng thái này rồi.'
            ], 422);
        }

        DB::transaction(function () use ($order, $statusId, $note, $userId, $request) {
            // Đặt tất cả is_current = false trong bảng pivot
            DB::table('order_order_status')
                ->where('order_id', $order->id)
                ->update(['is_current' => false]);

            // Đặt tất cả is_current = false trong bảng lịch sử
            OrderStatusHistory::where('order_id', $order->id)
                ->update(['is_current' => false]);

            // Cập nhật hoặc thêm mới vào bảng pivot
            $exists = DB::table('order_order_status')
                ->where('order_id', $order->id)
                ->where('order_status_id', $statusId)
                ->exists();

            if ($exists) {
                DB::table('order_order_status')
                    ->where('order_id', $order->id)
                    ->where('order_status_id', $statusId)
                    ->update([
                        'is_current'  => true,
                        'modified_by' => $userId,
                        'note'        => $note,
                        'updated_at'  => now(),
                    ]);
            } else {
                DB::table('order_order_status')->insert([
                    'order_id'        => $order->id,
                    'order_status_id' => $statusId,
                    'modified_by'     => $userId,
                    'note'            => $note,
                    'is_current'      => true,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            // Ghi nhận vào lịch sử trạng thái
            OrderStatusHistory::create([
                'order_id'        => $order->id,
                'order_status_id' => $statusId,
                'modifier_id'     => $userId,
                'note'            => $note,
                'is_current'      => true,
            ]);

            // Xử lý khi trạng thái là ĐÃ HỦY (statusId == 8)
            if ($statusId === 8) {
                // Chỉ hoàn tồn kho 1 lần duy nhất nếu đơn chưa từng bị đánh dấu hủy
                if (is_null($order->cancelled_at)) {
                    $order->update([
                        'cancelled_at'  => now(),
                        'cancel_reason' => $request->input('cancel_reason', 'Quản trị viên cập nhật hủy đơn'),
                        'cancel_note'   => $request->input('cancel_note', $note),
                    ]);

                    // Hoàn lại số lượng tồn kho đúng cho biến thể hoặc sản phẩm
                    foreach ($order->items as $item) {
                        if ($item->product_variant_id) {
                            $variant = ProductVariant::find($item->product_variant_id);
                            if ($variant) {
                                $variant->increment('stock', $item->quantity);
                            }
                        } elseif ($item->product_id) {
                            $product = Product::find($item->product_id);
                            if ($product) {
                                $product->increment('stock', $item->quantity);
                            }
                        }
                    }
                }
            }

            // Tự động đánh dấu đơn COD là đã thanh toán khi Giao hàng thành công (4) hoặc Nhận hàng thành công (10)
            if (in_array($statusId, [4, 10])) {
                $payment = $order->payment;
                if ($payment && stripos($payment->name, 'cod') !== false && !$order->is_paid) {
                    $order->update(['is_paid' => true]);
                }
            }
        });

        // Load lại dữ liệu đơn hàng mới nhất
        $order->load([
            'user', 'payment', 'coupon',
            'items.product.images',
            'items.productVariant.attributeValues',
            'statuses',
            'statusHistories.status',
            'statusHistories.modifier',
            'paymentLogs',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái đơn hàng thành công.',
            'data'    => new OrderResource($order)
        ]);
    }

    /**
     * Hủy đơn hàng và hoàn lại tồn kho
     */
    public function cancel(CancelOrderRequest $request, $id): JsonResponse
    {
        $order = Order::where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('id', $id);
            } else {
                $q->where('code', $id);
            }
        })->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng cần hủy.'
            ], 404);
        }

        // Kiểm tra xem đơn hàng có được phép hủy không
        $currentStatus = $order->getCurrentStatus();
        $currentStatusId = $currentStatus ? (int) $currentStatus->id : null;

        if ($currentStatusId === 8) {
            return response()->json([
                'success' => false,
                'message' => 'Đơn hàng này đã được hủy trước đó.'
            ], 422);
        }

        // Không cho phép hủy khi đơn hàng đã hoàn thành hoặc đang trong quy trình trả/hoàn tiền
        if (in_array($currentStatusId, [3, 4, 5, 6, 7, 10])) {
            $statusName = $currentStatus ? $currentStatus->name : 'N/A';
            return response()->json([
                'success' => false,
                'message' => "Không thể hủy đơn hàng đã ở trạng thái '{$statusName}'."
            ], 422);
        }

        $userId = auth()->id();
        $reason = $request->input('cancel_reason');
        $note   = $request->input('cancel_note');

        DB::transaction(function () use ($order, $userId, $reason, $note) {
            // Đặt tất cả is_current = false
            DB::table('order_order_status')
                ->where('order_id', $order->id)
                ->update(['is_current' => false]);

            OrderStatusHistory::where('order_id', $order->id)
                ->update(['is_current' => false]);

            // Upsert trạng thái 8 (Đã hủy)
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
                        'modified_by' => $userId,
                        'note'        => $reason,
                        'updated_at'  => now(),
                    ]);
            } else {
                DB::table('order_order_status')->insert([
                    'order_id'        => $order->id,
                    'order_status_id' => 8,
                    'modified_by'     => $userId,
                    'note'            => $reason,
                    'is_current'      => true,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            OrderStatusHistory::create([
                'order_id'        => $order->id,
                'order_status_id' => 8,
                'modifier_id'     => $userId,
                'note'            => $reason . ($note ? " ({$note})" : ''),
                'is_current'      => true,
            ]);

            // Hoàn tồn kho an toàn (chỉ 1 lần)
            if (is_null($order->cancelled_at)) {
                $order->update([
                    'cancelled_at'  => now(),
                    'cancel_reason' => $reason,
                    'cancel_note'   => $note,
                ]);

                foreach ($order->items as $item) {
                    if ($item->product_variant_id) {
                        $variant = ProductVariant::find($item->product_variant_id);
                        if ($variant) {
                            $variant->increment('stock', $item->quantity);
                        }
                    } elseif ($item->product_id) {
                        $product = Product::find($item->product_id);
                        if ($product) {
                            $product->increment('stock', $item->quantity);
                        }
                    }
                }
            }
        });

        $order->load([
            'user', 'payment', 'coupon',
            'items.product.images',
            'items.productVariant.attributeValues',
            'statuses',
            'statusHistories.status',
            'statusHistories.modifier',
            'paymentLogs',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hủy đơn hàng thành công và đã hoàn lại tồn kho sản phẩm.',
            'data'    => new OrderResource($order)
        ]);
    }

    /**
     * Cập nhật trạng thái thanh toán (chỉ cho phép khi xác nhận thủ công)
     */
    public function updatePaymentStatus(Request $request, $id): JsonResponse
    {
        $order = Order::where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('id', $id);
            } else {
                $q->where('code', $id);
            }
        })->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng.'
            ], 404);
        }

        $isPaid = $request->boolean('is_paid');
        $order->update(['is_paid' => $isPaid]);

        return response()->json([
            'success' => true,
            'message' => $isPaid ? 'Đã đánh dấu đơn hàng là ĐÃ THANH TOÁN.' : 'Đã đánh dấu đơn hàng là CHƯA THANH TOÁN.',
            'data'    => new OrderResource($order)
        ]);
    }

    /**
     * Đếm số lượng đơn hàng theo trạng thái hiện tại
     */
    private function countByStatus(int $statusId): int
    {
        return Order::whereHas('statuses', function ($q) use ($statusId) {
            $q->where('order_statuses.id', $statusId)
              ->where('order_order_status.is_current', true);
        })->count();
    }
}

