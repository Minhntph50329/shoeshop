<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Customer\StoreCustomerRequest;
use App\Http\Requests\Api\Admin\Customer\UpdateCustomerRequest;
use App\Http\Requests\Api\Admin\Customer\ToggleStatusRequest;
use App\Http\Resources\Admin\CustomerResource;
use App\Http\Resources\Admin\CustomerOrderResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    /**
     * Danh sách role nội bộ/nhân viên (không phải khách hàng)
     */
    protected array $staffRoleNames = ['Super Admin', 'Admin', 'Staff'];

    /**
     * Scope query chỉ lấy tài khoản khách hàng
     */
    protected function customerQuery()
    {
        return User::whereDoesntHave('roles', function ($q) {
            $q->whereIn('name', $this->staffRoleNames);
        })->whereNotIn('role', ['admin', 'staff', 'Super Admin', 'Admin', 'Staff']);
    }

    /**
     * 1. Lấy danh sách khách hàng (tìm kiếm, lọc trạng thái, phân trang, thống kê đơn)
     */
    public function index(Request $request): JsonResponse
    {
        $query = $this->customerQuery()
            ->withCount('orders')
            ->withSum('orders', 'total_amount');

        // Tìm kiếm theo tên, email, số điện thoại
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái tài khoản (active / locked)
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Sắp xếp
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = strtolower($request->input('sort_order', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['id', 'fullname', 'email', 'created_at', 'orders_count', 'orders_sum_total_amount'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->latest('id');
        }

        $perPage = min(max((int) $request->input('per_page', 10), 1), 100);
        $customers = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách khách hàng thành công.',
            'data'    => CustomerResource::collection($customers->items()),
            'meta'    => [
                'current_page' => $customers->currentPage(),
                'last_page'    => $customers->lastPage(),
                'per_page'     => $customers->perPage(),
                'total'        => $customers->total(),
                'from'         => $customers->firstItem(),
                'to'           => $customers->lastItem(),
            ],
        ]);
    }

    /**
     * 2. Xem chi tiết thông tin một khách hàng
     */
    public function show($id): JsonResponse
    {
        $customer = $this->customerQuery()
            ->with([
                'addresses',
                'carts.items.product',
                'carts.items.variant',
            ])
            ->withCount('orders')
            ->withSum('orders', 'total_amount')
            ->find($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông tin khách hàng.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin khách hàng thành công.',
            'data'    => new CustomerResource($customer),
        ]);
    }

    /**
     * 3. Thêm mới khách hàng
     */
    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('users', 'public');
            $validated['avatar'] = 'storage/' . $path;
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['role']     = 'Customer';

        $user = User::create($validated);

        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            try {
                $user->assignRole('Customer');
            } catch (\Exception $e) {
                // Ignore if role does not exist yet
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Thêm mới khách hàng thành công!',
            'data'    => new CustomerResource($user),
        ], 201);
    }

    /**
     * 4. Cập nhật thông tin khách hàng
     */
    public function update(UpdateCustomerRequest $request, $id): JsonResponse
    {
        $customer = $this->customerQuery()->find($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy khách hàng cần cập nhật.',
            ], 404);
        }

        $validated = $request->validated();

        if ($request->hasFile('avatar')) {
            if ($customer->avatar) {
                $oldPath = str_replace('storage/', '', $customer->avatar);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('avatar')->store('users', 'public');
            $validated['avatar'] = 'storage/' . $path;
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        unset($validated['role']); // Đảm bảo role luôn là Customer

        $customer->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thông tin khách hàng thành công!',
            'data'    => new CustomerResource($customer),
        ]);
    }

    /**
     * 5. Khóa / Mở khóa tài khoản khách hàng
     */
    public function toggleStatus(ToggleStatusRequest $request, $id): JsonResponse
    {
        $customer = $this->customerQuery()->find($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy khách hàng cần đổi trạng thái.',
            ], 404);
        }

        if ($customer->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không thể khóa tài khoản của chính mình!',
            ], 403);
        }

        $requestedStatus = $request->input('status');

        if ($requestedStatus) {
            $customer->status = $requestedStatus;
        } else {
            // Đảo trạng thái hiện tại
            $customer->status = ($customer->status === 'active') ? 'locked' : 'active';
        }

        if ($customer->status === 'locked') {
            $customer->reason_lock = $request->input('reason_lock', 'Vi phạm quy định của hệ thống.');
            $message = 'Đã khóa tài khoản khách hàng thành công!';
        } else {
            $customer->reason_lock = null;
            $message = 'Đã mở khóa tài khoản khách hàng thành công!';
        }

        $customer->save();

        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => [
                'id'          => $customer->id,
                'status'      => $customer->status,
                'reason_lock' => $customer->reason_lock,
            ],
        ]);
    }

    /**
     * 6. Xóa mềm khách hàng (đưa vào thùng rác)
     */
    public function destroy($id): JsonResponse
    {
        $customer = $this->customerQuery()->find($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy khách hàng cần xóa.',
            ], 404);
        }

        if ($customer->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không thể xóa tài khoản của chính mình!',
            ], 403);
        }

        $customer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã chuyển tài khoản khách hàng vào thùng rác!',
        ]);
    }

    /**
     * 7. Danh sách khách hàng trong thùng rác
     */
    public function trash(Request $request): JsonResponse
    {
        $query = User::onlyTrashed()->whereDoesntHave('roles', function ($q) {
            $q->whereIn('name', $this->staffRoleNames);
        })->whereNotIn('role', ['admin', 'staff', 'Super Admin', 'Admin', 'Staff']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        $perPage = min(max((int) $request->input('per_page', 10), 1), 100);
        $trashed = $query->latest('deleted_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách thùng rác thành công.',
            'data'    => CustomerResource::collection($trashed->items()),
            'meta'    => [
                'current_page' => $trashed->currentPage(),
                'last_page'    => $trashed->lastPage(),
                'per_page'     => $trashed->perPage(),
                'total'        => $trashed->total(),
                'from'         => $trashed->firstItem(),
                'to'           => $trashed->lastItem(),
            ],
        ]);
    }

    /**
     * 8. Khôi phục khách hàng từ thùng rác
     */
    public function restore($id): JsonResponse
    {
        $customer = User::onlyTrashed()->find($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy tài khoản cần khôi phục trong thùng rác.',
            ], 404);
        }

        $customer->restore();

        return response()->json([
            'success' => true,
            'message' => 'Khôi phục tài khoản khách hàng thành công!',
            'data'    => new CustomerResource($customer),
        ]);
    }

    /**
     * 9. Xóa vĩnh viễn khách hàng (Force Delete)
     */
    public function forceDelete($id): JsonResponse
    {
        $customer = User::onlyTrashed()->find($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy tài khoản trong thùng rác.',
            ], 404);
        }

        // Bảo toàn dữ liệu giao dịch: Không xóa vĩnh viễn khách hàng đã có đơn hàng
        if ($customer->orders()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa vĩnh viễn khách hàng đã có đơn hàng để bảo toàn lịch sử giao dịch.',
            ], 422);
        }

        if ($customer->avatar) {
            $oldPath = str_replace('storage/', '', $customer->avatar);
            Storage::disk('public')->delete($oldPath);
        }

        $customer->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa vĩnh viễn tài khoản khách hàng khỏi hệ thống!',
        ]);
    }

    /**
     * 10. Xem lịch sử đơn hàng của một khách hàng
     */
    public function orders(Request $request, $id): JsonResponse
    {
        $customer = $this->customerQuery()->find($id);

        if (!$customer) {
            // Cho phép xem cả khách hàng trong thùng rác
            $customer = User::withTrashed()->find($id);
        }

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy khách hàng.',
            ], 404);
        }

        $query = $customer->orders()
            ->with([
                'payment',
                'statuses' => function ($q) {
                    $q->where('order_order_status.is_current', true);
                },
                'items',
            ])
            ->latest();

        // Tìm kiếm theo mã đơn
        if ($search = $request->input('search')) {
            $query->where('code', 'like', "%{$search}%");
        }

        // Lọc theo trạng thái đơn
        if ($statusId = $request->input('status')) {
            $query->whereHas('statuses', function ($q) use ($statusId) {
                $q->where('order_statuses.id', $statusId)
                  ->where('order_order_status.is_current', true);
            });
        }

        $perPage = min(max((int) $request->input('per_page', 10), 1), 50);
        $orders = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy lịch sử mua hàng thành công.',
            'data'    => CustomerOrderResource::collection($orders->items()),
            'meta'    => [
                'current_page' => $orders->currentPage(),
                'last_page'    => $orders->lastPage(),
                'per_page'     => $orders->perPage(),
                'total'        => $orders->total(),
                'from'         => $orders->firstItem(),
                'to'           => $orders->lastItem(),
            ],
        ]);
    }
}

