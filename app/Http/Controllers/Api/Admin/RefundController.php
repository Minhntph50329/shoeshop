<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Refund\HandleRefundActionRequest;
use App\Http\Resources\Admin\RefundResource;
use App\Mail\RefundSuccessfulMail;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Refund;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class RefundController extends Controller
{
    /**
     * 1. Lấy danh sách yêu cầu trả hàng (tìm kiếm, lọc trạng thái, ngày yêu cầu, phân trang, thống kê)
     */
    public function index(Request $request): JsonResponse
    {
        $query = Refund::with(['order', 'user', 'items'])->latest();

        // Tìm kiếm theo mã đơn hàng, tên khách hàng, email hoặc số điện thoại
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('order', function ($o) use ($search) {
                    $o->where('code', 'like', "%{$search}%")
                      ->orWhere('phone_number', 'like', "%{$search}%");
                })->orWhereHas('user', function ($u) use ($search) {
                    $u->where('fullname', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone_number', 'like', "%{$search}%");
                });
            });
        }

        // Lọc theo trạng thái yêu cầu trả hàng (pending, approved, rejected, completed)
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Lọc theo ngày yêu cầu (from, to)
        if ($from = $request->input('from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        // Lọc theo ID khách hàng
        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        // Thống kê số lượng theo từng trạng thái
        $stats = [
            'total'     => Refund::count(),
            'pending'   => Refund::where('status', Refund::STATUS_PENDING)->count(),
            'approved'  => Refund::where('status', Refund::STATUS_APPROVED)->count(),
            'completed' => Refund::where('status', Refund::STATUS_COMPLETED)->count(),
            'rejected'  => Refund::where('status', Refund::STATUS_REJECTED)->count(),
        ];

        $perPage = min(max((int) $request->input('per_page', 10), 1), 100);
        $refunds = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách yêu cầu trả hàng thành công.',
            'data'    => RefundResource::collection($refunds->items()),
            'stats'   => $stats,
            'meta'    => [
                'current_page' => $refunds->currentPage(),
                'last_page'    => $refunds->lastPage(),
                'per_page'     => $refunds->perPage(),
                'total'        => $refunds->total(),
                'from'         => $refunds->firstItem(),
                'to'           => $refunds->lastItem(),
            ],
        ]);
    }

    /**
     * 2. Xem chi tiết một yêu cầu trả hàng
     */
    public function show($id): JsonResponse
    {
        $refund = Refund::with([
            'order.items',
            'user',
            'items.product.images',
            'items.productVariant.attributeValues',
        ])->find($id);

        if (!$refund) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy yêu cầu trả hàng.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin chi tiết yêu cầu trả hàng thành công.',
            'data'    => new RefundResource($refund),
        ]);
    }

    /**
     * 3. Xử lý hành động duyệt, từ chối hoặc hoàn thành yêu cầu trả hàng & hoàn tiền
     */
    public function handleAction(HandleRefundActionRequest $request, $id): JsonResponse
    {
        $refund = Refund::find($id);

        if (!$refund) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy yêu cầu trả hàng cần xử lý.',
            ], 404);
        }

        $order = Order::find($refund->order_id);
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng gốc liên quan.',
            ], 404);
        }

        $action = $request->input('action');
        $aadminReason = $request->input('aadmin_reason');
        $userId = auth()->id();

        // Ánh xạ action sang trạng thái mục tiêu
        $nextStatus = match ($action) {
            'approve'  => Refund::STATUS_APPROVED,
            'reject'   => Refund::STATUS_REJECTED,
            'complete' => Refund::STATUS_COMPLETED,
            default    => null,
        };

        // Kiểm tra tính hợp lệ của chuyển đổi trạng thái
        if (!$refund->canTransitionTo($nextStatus)) {
            $currentStatusLabel = Refund::statusLabels()[$refund->status] ?? $refund->status;
            return response()->json([
                'success' => false,
                'message' => "Không thể thực hiện hành động này khi yêu cầu đang ở trạng thái '{$currentStatusLabel}'.",
            ], 422);
        }

        // Upload ảnh minh chứng giao dịch hoàn tiền nếu có
        $proofImagePath = null;
        if ($request->hasFile('img_refunded_money')) {
            $proofImagePath = $request->file('img_refunded_money')->store('refunds', 'public');
        }

        try {
            DB::transaction(function () use ($refund, $order, $nextStatus, $aadminReason, $userId, $proofImagePath) {
                $refund->status = $nextStatus;
                if ($aadminReason) {
                    $refund->aadmin_reason = $aadminReason;
                }

                // Xử lý logic cụ thể theo từng trạng thái
                if ($nextStatus === Refund::STATUS_APPROVED) {
                    // Phê duyệt yêu cầu trả hàng:
                    // Đơn hàng giữ nguyên trạng thái 5 (Chờ trả hàng) để chờ khách gửi sản phẩm về kho
                    // KHÔNG cộng tồn kho tại bước này, KHÔNG đánh dấu đã gửi tiền
                    $this->updateOrderStatus($order->id, 5, $userId, 'Quản trị viên đã phê duyệt yêu cầu trả hàng. Khách hàng hãy gửi lại sản phẩm.');

                } elseif ($nextStatus === Refund::STATUS_REJECTED) {
                    // Từ chối yêu cầu trả hàng:
                    // Trả đơn hàng về trạng thái 4 (Giao hàng thành công) kèm lý do từ chối
                    // KHÔNG đổi tồn kho, KHÔNG hoàn tiền
                    $this->updateOrderStatus($order->id, 4, $userId, 'Quản trị viên đã từ chối yêu cầu trả hàng với lý do: ' . $aadminReason);

                } elseif ($nextStatus === Refund::STATUS_COMPLETED) {
                    // Hoàn thành xử lý: Quản trị viên xác nhận đã nhận lại sản phẩm và hoàn tiền thành công
                    // Đánh dấu đã hoàn tiền
                    $refund->is_send_money = true;

                    // Lưu ảnh minh chứng chuyển khoản vào order nếu có
                    if ($proofImagePath) {
                        $order->img_refunded_money = $proofImagePath;
                        $order->save();
                    }

                    // Chuyển trạng thái đơn hàng sang 7 (Hoàn tiền)
                    $this->updateOrderStatus($order->id, 7, $userId, 'Đã nhận sản phẩm trả lại và thực hiện hoàn tiền thành công.');

                    // CỘNG LẠI TỒN KHO cho các sản phẩm/biến thể được hoàn trả
                    foreach ($refund->items as $item) {
                        if ($item->variant_id) {
                            $variant = ProductVariant::find($item->variant_id);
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

                $refund->save();

                // Gửi email thông báo cho khách hàng khi hoàn tất hoàn tiền
                if ($nextStatus === Refund::STATUS_COMPLETED) {
                    try {
                        $recipientEmail = $order->email ?? ($refund->user->email ?? null);
                        if ($recipientEmail) {
                            Mail::to($recipientEmail)->send(new RefundSuccessfulMail($refund));
                        }
                    } catch (\Exception $e) {
                        logger()->error('Lỗi gửi email hoàn tiền: ' . $e->getMessage());
                    }
                }
            });

            // Tải lại các quan hệ để trả về đầy đủ dữ liệu
            $refund->load([
                'order.items',
                'user',
                'items.product.images',
                'items.productVariant.attributeValues',
            ]);

            $successMessage = match ($nextStatus) {
                Refund::STATUS_APPROVED  => 'Đã phê duyệt yêu cầu trả hàng thành công!',
                Refund::STATUS_REJECTED  => 'Đã từ chối yêu cầu trả hàng.',
                Refund::STATUS_COMPLETED => 'Đã xác nhận nhận lại hàng và hoàn tiền thành công!',
                default                  => 'Cập nhật trạng thái thành công!',
            };

            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'data'    => new RefundResource($refund),
            ]);

        } catch (\Exception $e) {
            logger()->error('Lỗi xử lý yêu cầu hoàn tiền: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra trong quá trình xử lý: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Helper cập nhật trạng thái đơn hàng đồng bộ State Machine
     */
    private function updateOrderStatus(int $orderId, int $statusId, ?int $userId, string $note): void
    {
        // Đặt tất cả is_current của trạng thái cũ = false
        DB::table('order_order_status')->where('order_id', $orderId)->update(['is_current' => false]);
        OrderStatusHistory::where('order_id', $orderId)->update(['is_current' => false]);

        // Cập nhật hoặc thêm mới vào bảng pivot
        $exists = DB::table('order_order_status')
            ->where('order_id', $orderId)
            ->where('order_status_id', $statusId)
            ->exists();

        if ($exists) {
            DB::table('order_order_status')
                ->where('order_id', $orderId)
                ->where('order_status_id', $statusId)
                ->update([
                    'is_current'  => true,
                    'modified_by' => $userId,
                    'note'        => $note,
                    'updated_at'  => now(),
                ]);
        } else {
            DB::table('order_order_status')->insert([
                'order_id'        => $orderId,
                'order_status_id' => $statusId,
                'modified_by'     => $userId,
                'note'            => $note,
                'is_current'      => true,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        // Ghi lại lịch sử trạng thái
        OrderStatusHistory::create([
            'order_id'        => $orderId,
            'order_status_id' => $statusId,
            'modifier_id'     => $userId,
            'note'            => $note,
            'is_current'      => true,
        ]);
    }
}
