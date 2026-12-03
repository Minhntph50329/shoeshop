<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Staff\StoreStaffRequest;
use App\Http\Requests\Api\Admin\Staff\ToggleStatusRequest;
use App\Http\Requests\Api\Admin\Staff\UpdateRoleRequest;
use App\Http\Requests\Api\Admin\Staff\UpdateStaffRequest;
use App\Http\Resources\Admin\StaffResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{
    /**
     * Danh sách role nội bộ/nhân sự
     */
    protected array $staffRoleNames = ['Super Admin', 'Admin', 'Staff'];

    /**
     * Scope query chỉ lấy tài khoản nhân sự (Super Admin, Admin, Staff)
     */
    protected function staffQuery(bool $onlyTrashed = false)
    {
        $builder = $onlyTrashed ? User::onlyTrashed() : User::query();

        return $builder->where(function ($q) {
            $q->whereHas('roles', function ($sub) {
                $sub->whereIn('name', $this->staffRoleNames);
            })->orWhereIn('role', ['admin', 'staff', 'Super Admin', 'Admin', 'Staff']);
        });
    }

    /**
     * Lấy vai trò chính của một nhân sự
     */
    protected function getTargetRole(User $staff): string
    {
        return $staff->roles->first()->name ?? $staff->role ?? 'Staff';
    }

    /**
     * Kiểm tra người dùng hiện tại đã đăng nhập và có quyền quản trị (Super Admin / Admin)
     */
    protected function authorizeAdminManager(): ?JsonResponse
    {
        $currentUser = auth()->user();

        if (!$currentUser) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thực hiện thao tác này.',
            ], 401);
        }

        if (!$currentUser->hasAnyRole(['Super Admin', 'Admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Nhân viên không có quyền thực hiện thao tác này!',
            ], 403);
        }

        return null;
    }

    /**
     * Danh sách vai trò có thể gán dựa trên quyền của user hiện tại
     */
    protected function getAssignableRoles(?User $currentUser)
    {
        if (!$currentUser) {
            return collect([]);
        }

        if ($currentUser->hasRole('Super Admin')) {
            return Role::whereIn('name', $this->staffRoleNames)->pluck('name')->values();
        }

        if ($currentUser->hasRole('Admin')) {
            return Role::whereIn('name', ['Staff'])->pluck('name')->values();
        }

        return collect([]);
    }

    /**
     * 1. Danh sách tài khoản Super Admin, Admin, Nhân viên
     */
    public function index(Request $request): JsonResponse
    {
        $currentUser = auth()->user();
        if (!$currentUser) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để xem danh sách nhân sự.',
            ], 401);
        }

        $query = $this->staffQuery()->with('roles');

        // Tìm kiếm theo tên, email, số điện thoại
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        // Lọc theo vai trò
        if ($request->filled('role')) {
            $roleFilter = $request->input('role');
            $query->where(function ($q) use ($roleFilter) {
                $q->whereHas('roles', function ($sub) use ($roleFilter) {
                    $sub->where('name', $roleFilter);
                })->orWhere('role', $roleFilter);
            });
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Sắp xếp
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = strtolower($request->input('sort_order', 'desc')) === 'asc' ? 'asc' : 'desc';
        $allowedSorts = ['id', 'fullname', 'email', 'status', 'created_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->latest('id');
        }

        $perPage = min(max((int) $request->input('per_page', 10), 1), 100);
        $staffs = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách nhân sự thành công.',
            'data'    => StaffResource::collection($staffs->items()),
            'meta'    => [
                'current_page' => $staffs->currentPage(),
                'last_page'    => $staffs->lastPage(),
                'per_page'     => $staffs->perPage(),
                'total'        => $staffs->total(),
                'from'         => $staffs->firstItem(),
                'to'           => $staffs->lastItem(),
            ],
            'filters' => [
                'assignable_roles' => $this->getAssignableRoles($currentUser),
            ],
        ]);
    }

    /**
     * 2. Xem chi tiết thông tin một nhân viên (bao gồm trong thùng rác)
     */
    public function show($id): JsonResponse
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để xem thông tin nhân sự.',
            ], 401);
        }

        $staff = User::withTrashed()
            ->with(['roles', 'addresses'])
            ->find($id);

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông tin nhân sự.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin nhân sự thành công.',
            'data'    => new StaffResource($staff),
        ]);
    }

    /**
     * 3. Thêm mới nhân sự
     */
    public function store(StoreStaffRequest $request): JsonResponse
    {
        if ($errorResponse = $this->authorizeAdminManager()) {
            return $errorResponse;
        }

        $currentUser = auth()->user();
        $validated = $request->validated();

        // Admin chỉ được tạo nhân viên Staff, không được tạo Admin / Super Admin
        if ($currentUser->hasRole('Admin') && !$currentUser->hasRole('Super Admin')) {
            if (in_array($validated['role'], ['Admin', 'Super Admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền tạo tài khoản với vai trò Quản trị viên!',
                ], 403);
            }
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('users', 'public');
            $validated['avatar'] = 'storage/' . $path;
        }

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);
        $user->syncRoles([$validated['role']]);
        $user->load('roles');

        return response()->json([
            'success' => true,
            'message' => 'Thêm mới nhân viên thành công!',
            'data'    => new StaffResource($user),
        ], 201);
    }

    /**
     * 4. Cập nhật thông tin nhân sự
     */
    public function update(UpdateStaffRequest $request, $id): JsonResponse
    {
        if ($errorResponse = $this->authorizeAdminManager()) {
            return $errorResponse;
        }

        $currentUser = auth()->user();
        $staff = $this->staffQuery()->with('roles')->find($id);

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy nhân sự cần cập nhật.',
            ], 404);
        }

        $targetRole = $this->getTargetRole($staff);
        $validated = $request->validated();

        // Admin: không được sửa Super Admin, không được đổi quyền Admin khác, không được cấp quyền Admin/Super Admin
        if ($currentUser->hasRole('Admin') && !$currentUser->hasRole('Super Admin')) {
            if ($targetRole === 'Super Admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền chỉnh sửa tài khoản Super Admin!',
                ], 403);
            }

            if ($targetRole === 'Admin' && $staff->id !== $currentUser->id) {
                unset($validated['role']);
            }

            if (isset($validated['role']) && in_array($validated['role'], ['Admin', 'Super Admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền cấp vai trò Quản trị viên!',
                ], 403);
            }
        }

        if ($request->hasFile('avatar')) {
            if ($staff->avatar) {
                $oldPath = str_replace('storage/', '', $staff->avatar);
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

        $roleToAssign = $validated['role'] ?? null;

        $staff->update($validated);

        if ($roleToAssign) {
            $staff->syncRoles([$roleToAssign]);
        }

        $staff->load('roles');

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thông tin nhân viên thành công!',
            'data'    => new StaffResource($staff),
        ]);
    }

    /**
     * 5. Cập nhật nhanh vai trò nhân sự
     */
    public function updateRole(UpdateRoleRequest $request, $id): JsonResponse
    {
        if ($errorResponse = $this->authorizeAdminManager()) {
            return $errorResponse;
        }

        $currentUser = auth()->user();
        $staff = $this->staffQuery()->with('roles')->find($id);

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy nhân sự cần đổi vai trò.',
            ], 404);
        }

        if ($staff->id === $currentUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không thể tự thay đổi vai trò của chính mình!',
            ], 403);
        }

        $targetRole = $this->getTargetRole($staff);
        $newRole = $request->validated()['role'];

        if ($currentUser->hasRole('Admin') && !$currentUser->hasRole('Super Admin')) {
            if (in_array($targetRole, ['Super Admin', 'Admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền thay đổi vai trò của Quản trị viên!',
                ], 403);
            }
            if (in_array($newRole, ['Super Admin', 'Admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền cấp vai trò Quản trị viên!',
                ], 403);
            }
        }

        $staff->role = $newRole;
        $staff->save();
        $staff->syncRoles([$newRole]);
        $staff->load('roles');

        return response()->json([
            'success' => true,
            'message' => 'Đã cập nhật vai trò nhân sự thành công!',
            'data'    => new StaffResource($staff),
        ]);
    }

    /**
     * 6. Khóa / Mở khóa tài khoản nhân sự
     */
    public function toggleStatus(ToggleStatusRequest $request, $id): JsonResponse
    {
        if ($errorResponse = $this->authorizeAdminManager()) {
            return $errorResponse;
        }

        $currentUser = auth()->user();
        $staff = $this->staffQuery()->with('roles')->find($id);

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy nhân sự cần đổi trạng thái.',
            ], 404);
        }

        if ($staff->id === $currentUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không thể khóa tài khoản của chính mình!',
            ], 403);
        }

        $targetRole = $this->getTargetRole($staff);

        if ($currentUser->hasRole('Admin') && !$currentUser->hasRole('Super Admin')) {
            if (in_array($targetRole, ['Super Admin', 'Admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền khóa tài khoản của Quản trị viên khác!',
                ], 403);
            }
        }

        $requestedStatus = $request->input('status');
        if ($requestedStatus) {
            $staff->status = $requestedStatus;
        } else {
            $staff->status = ($staff->status === 'active') ? 'locked' : 'active';
        }

        if ($staff->status === 'locked') {
            $staff->reason_lock = $request->input('reason_lock', 'Bị tạm khóa bởi ban quản trị.');
            $message = 'Đã khóa tài khoản thành công!';
        } else {
            $staff->reason_lock = null;
            $message = 'Đã mở khóa tài khoản thành công!';
        }

        $staff->save();

        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => [
                'id'          => $staff->id,
                'status'      => $staff->status,
                'reason_lock' => $staff->reason_lock,
            ],
        ]);
    }

    /**
     * 7. Xóa mềm nhân sự (đưa vào thùng rác)
     */
    public function destroy($id): JsonResponse
    {
        if ($errorResponse = $this->authorizeAdminManager()) {
            return $errorResponse;
        }

        $currentUser = auth()->user();
        $staff = $this->staffQuery()->with('roles')->find($id);

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy nhân sự cần xóa.',
            ], 404);
        }

        if ($staff->id === $currentUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không thể tự xóa tài khoản của chính mình!',
            ], 403);
        }

        $targetRole = $this->getTargetRole($staff);

        if ($currentUser->hasRole('Admin') && !$currentUser->hasRole('Super Admin')) {
            if (in_array($targetRole, ['Super Admin', 'Admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền xóa tài khoản Quản trị viên!',
                ], 403);
            }
        }

        $staff->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã chuyển tài khoản nhân sự vào thùng rác!',
        ]);
    }

    /**
     * 8. Danh sách nhân sự trong thùng rác
     */
    public function trash(Request $request): JsonResponse
    {
        if ($errorResponse = $this->authorizeAdminManager()) {
            return $errorResponse;
        }

        $query = $this->staffQuery(true)->with('roles');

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
            'message' => 'Lấy danh sách thùng rác nhân sự thành công.',
            'data'    => StaffResource::collection($trashed->items()),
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
     * 9. Khôi phục tài khoản nhân sự từ thùng rác
     */
    public function restore($id): JsonResponse
    {
        if ($errorResponse = $this->authorizeAdminManager()) {
            return $errorResponse;
        }

        $currentUser = auth()->user();
        $staff = $this->staffQuery(true)->with('roles')->find($id);

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy tài khoản nhân sự cần khôi phục trong thùng rác.',
            ], 404);
        }

        $targetRole = $this->getTargetRole($staff);

        if ($currentUser->hasRole('Admin') && !$currentUser->hasRole('Super Admin')) {
            if (in_array($targetRole, ['Super Admin', 'Admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền khôi phục tài khoản Quản trị viên!',
                ], 403);
            }
        }

        $staff->restore();

        return response()->json([
            'success' => true,
            'message' => 'Khôi phục tài khoản thành công!',
            'data'    => new StaffResource($staff),
        ]);
    }

    /**
     * 10. Xóa vĩnh viễn tài khoản nhân sự
     */
    public function forceDelete($id): JsonResponse
    {
        if ($errorResponse = $this->authorizeAdminManager()) {
            return $errorResponse;
        }

        $currentUser = auth()->user();
        $staff = $this->staffQuery(true)->with('roles')->find($id);

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy tài khoản nhân sự trong thùng rác.',
            ], 404);
        }

        $targetRole = $this->getTargetRole($staff);

        if ($currentUser->hasRole('Admin') && !$currentUser->hasRole('Super Admin')) {
            if (in_array($targetRole, ['Super Admin', 'Admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn không có quyền xóa vĩnh viễn tài khoản Quản trị viên!',
                ], 403);
            }
        }

        if ($staff->avatar) {
            $oldPath = str_replace('storage/', '', $staff->avatar);
            Storage::disk('public')->delete($oldPath);
        }

        $staff->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa vĩnh viễn tài khoản thành công!',
        ]);
    }
}
