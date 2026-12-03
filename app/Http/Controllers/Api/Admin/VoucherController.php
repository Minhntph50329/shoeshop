<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Voucher\StoreVoucherRequest;
use App\Http\Requests\Api\Admin\Voucher\UpdateVoucherRequest;
use App\Http\Resources\Admin\VoucherResource;
use App\Models\Coupon;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    /**
     * Danh sách mã giảm giá (Vouchers) với tìm kiếm, lọc và phân trang
     */
    public function index(Request $request): JsonResponse
    {
        $query = Coupon::query();
        $now = now();

        // 1. Tìm kiếm theo mã hoặc tiêu đề
        if ($request->filled('keyword') || $request->filled('search') || $request->filled('q')) {
            $search = trim($request->input('keyword', $request->input('search', $request->input('q'))));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        // 2. Lọc theo loại giảm giá
        if ($request->filled('discount_type') && in_array($request->discount_type, ['fixed', 'percent'])) {
            $query->where('discount_type', $request->discount_type);
        }

        // 3. Lọc theo trạng thái
        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === '1' || $status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === '0' || $status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($status === 'valid') {
                $query->where('is_active', true)
                      ->where(function ($q) use ($now) {
                          $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
                      })
                      ->where(function ($q) use ($now) {
                          $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
                      })
                      ->where(function ($q) {
                          $q->whereNull('usage_limit')->orWhereRaw('usage_count < usage_limit');
                      });
            } elseif ($status === 'expired') {
                $query->whereNotNull('end_date')->where('end_date', '<', $now);
            } elseif ($status === 'used_up') {
                $query->whereNotNull('usage_limit')->whereRaw('usage_count >= usage_limit');
            } elseif ($status === 'upcoming') {
                $query->whereNotNull('start_date')->where('start_date', '>', $now);
            }
        }

        // 4. Lọc theo khoảng thời gian
        if ($request->filled('start_date')) {
            $query->where('start_date', '>=', Carbon::parse($request->start_date)->startOfDay());
        }
        if ($request->filled('end_date')) {
            $query->where('end_date', '<=', Carbon::parse($request->end_date)->endOfDay());
        }

        // 5. Thống kê tổng quan nhanh (stats)
        $stats = [
            'total' => Coupon::count(),
            'active' => Coupon::where('is_active', true)->count(),
            'expired' => Coupon::whereNotNull('end_date')->where('end_date', '<', $now)->count(),
            'trashed' => Coupon::onlyTrashed()->count(),
        ];

        // 6. Sắp xếp
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = strtolower($request->input('sort_order', 'desc')) === 'asc' ? 'asc' : 'desc';
        $allowedSorts = ['id', 'code', 'discount_value', 'usage_count', 'start_date', 'end_date', 'created_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->latest();
        }

        // 7. Phân trang
        $perPage = (int) $request->input('per_page', 10);
        $vouchers = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách mã giảm giá thành công.',
            'data' => VoucherResource::collection($vouchers),
            'meta' => [
                'current_page' => $vouchers->currentPage(),
                'last_page' => $vouchers->lastPage(),
                'per_page' => $vouchers->perPage(),
                'total' => $vouchers->total(),
            ],
            'stats' => $stats
        ]);
    }

    /**
     * Xem chi tiết một mã giảm giá
     */
    public function show($id): JsonResponse
    {
        $voucher = Coupon::where('id', $id)
            ->orWhere('code', $id)
            ->first();

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy mã giảm giá.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin mã giảm giá thành công.',
            'data' => new VoucherResource($voucher)
        ]);
    }

    /**
     * Tạo mã giảm giá mới
     */
    public function store(StoreVoucherRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_notified'] = $request->boolean('is_notified');
        $validated['usage_count'] = 0;

        $voucher = Coupon::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tạo mã giảm giá thành công.',
            'data' => new VoucherResource($voucher)
        ], 201);
    }

    /**
     * Cập nhật thông tin mã giảm giá
     */
    public function update(UpdateVoucherRequest $request, $id): JsonResponse
    {
        $voucher = Coupon::find($id);

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy mã giảm giá để cập nhật.'
            ], 404);
        }

        $validated = $request->validated();
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_notified'] = $request->boolean('is_notified');

        $voucher->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật mã giảm giá thành công.',
            'data' => new VoucherResource($voucher)
        ]);
    }

    /**
     * Xóa mềm mã giảm giá (chuyển vào thùng rác)
     */
    public function destroy($id): JsonResponse
    {
        $voucher = Coupon::find($id);

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy mã giảm giá.'
            ], 404);
        }

        $voucher->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã chuyển mã giảm giá vào thùng rác.'
        ]);
    }

    /**
     * Bật/Tắt trạng thái kích hoạt (Toggle Active Status)
     */
    public function toggleStatus($id): JsonResponse
    {
        $voucher = Coupon::find($id);

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy mã giảm giá.'
            ], 404);
        }

        $voucher->is_active = !$voucher->is_active;
        $voucher->save();

        $statusText = $voucher->is_active ? 'Kích hoạt' : 'Tạm khóa';

        return response()->json([
            'success' => true,
            'message' => "Đã {$statusText} mã giảm giá {$voucher->code} thành công.",
            'data' => new VoucherResource($voucher)
        ]);
    }

    /**
     * Danh sách mã giảm giá trong thùng rác
     */
    public function trash(Request $request): JsonResponse
    {
        $query = Coupon::onlyTrashed();

        if ($request->filled('keyword') || $request->filled('search')) {
            $search = trim($request->input('keyword', $request->input('search')));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        $perPage = (int) $request->input('per_page', 10);
        $trashed = $query->latest('deleted_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách mã giảm giá trong thùng rác thành công.',
            'data' => VoucherResource::collection($trashed),
            'meta' => [
                'current_page' => $trashed->currentPage(),
                'last_page' => $trashed->lastPage(),
                'per_page' => $trashed->perPage(),
                'total' => $trashed->total(),
            ]
        ]);
    }

    /**
     * Khôi phục mã giảm giá từ thùng rác
     */
    public function restore($id): JsonResponse
    {
        $voucher = Coupon::onlyTrashed()->find($id);

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy mã giảm giá trong thùng rác.'
            ], 404);
        }

        $voucher->restore();

        return response()->json([
            'success' => true,
            'message' => "Đã khôi phục mã giảm giá {$voucher->code} thành công.",
            'data' => new VoucherResource($voucher)
        ]);
    }

    /**
     * Xóa vĩnh viễn mã giảm giá
     */
    public function forceDelete($id): JsonResponse
    {
        $voucher = Coupon::onlyTrashed()->find($id);

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy mã giảm giá trong thùng rác.'
            ], 404);
        }

        // Kiểm tra an toàn: nếu mã đã từng được áp dụng trong đơn hàng thì không cho xóa vĩnh viễn để bảo vệ lịch sử hóa đơn
        $isUsedInOrders = Order::where('coupon_id', $voucher->id)->exists();
        if ($isUsedInOrders) {
            return response()->json([
                'success' => false,
                'message' => "Không thể xóa vĩnh viễn mã {$voucher->code} vì mã này đã được áp dụng trong lịch sử đơn hàng. Vui lòng giữ trong thùng rác để đảm bảo toàn vẹn dữ liệu đơn hàng."
            ], 422);
        }

        $code = $voucher->code;
        $voucher->forceDelete();

        return response()->json([
            'success' => true,
            'message' => "Đã xóa vĩnh viễn mã giảm giá {$code}."
        ]);
    }
}
