<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Banner\StoreBannerRequest;
use App\Http\Requests\Api\Admin\Banner\UpdateBannerRequest;
use App\Http\Resources\Admin\BannerResource;
use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    /**
     * Danh sách Banner (với tìm kiếm, lọc theo vị trí, trạng thái và phân trang)
     */
    public function index(Request $request): JsonResponse
    {
        $query = Banner::query();

        // 1. Tìm kiếm theo tiêu đề hoặc phụ đề
        if ($request->filled('keyword') || $request->filled('search') || $request->filled('q')) {
            $search = trim($request->input('keyword', $request->input('search', $request->input('q'))));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%");
            });
        }

        // 2. Lọc theo vị trí (poisition / position)
        if ($request->filled('poisition') || $request->filled('position')) {
            $pos = $request->input('poisition', $request->input('position'));
            $query->where('poisition', $pos);
        }

        // 3. Lọc theo trạng thái hiển thị
        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === '1' || $status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === '0' || $status === 'inactive') {
                $query->where('is_active', false);
            }
        } elseif ($request->has('is_active')) {
            $val = $request->input('is_active');
            if ($val !== '' && $val !== null) {
                $query->where('is_active', (bool)$val);
            }
        }

        // 4. Thống kê tổng quan nhanh (stats)
        $stats = [
            'total' => Banner::count(),
            'active' => Banner::where('is_active', true)->count(),
            'inactive' => Banner::where('is_active', false)->count(),
            'trashed' => Banner::onlyTrashed()->count(),
        ];

        // 5. Sắp xếp
        $sortBy = $request->input('sort_by', 'sort_order');
        $sortOrder = strtolower($request->input('sort_order', 'asc')) === 'desc' ? 'desc' : 'asc';
        $allowedSorts = ['id', 'title', 'sort_order', 'created_at', 'updated_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('sort_order', 'asc')->latest();
        }

        // 6. Phân trang
        $perPage = (int) $request->input('per_page', 10);
        $banners = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách Banner thành công.',
            'data' => BannerResource::collection($banners),
            'meta' => [
                'current_page' => $banners->currentPage(),
                'last_page' => $banners->lastPage(),
                'per_page' => $banners->perPage(),
                'total' => $banners->total(),
            ],
            'stats' => $stats
        ]);
    }

    /**
     * Xem chi tiết một Banner
     */
    public function show($id): JsonResponse
    {
        $banner = Banner::find($id);

        if (!$banner) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy Banner.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin Banner thành công.',
            'data' => new BannerResource($banner)
        ]);
    }

    /**
     * Tạo mới Banner
     */
    public function store(StoreBannerRequest $request): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $validated = $request->validated();

        // Đồng bộ vị trí hiển thị (hỗ trợ cả position và poisition)
        $pos = $validated['poisition'] ?? ($validated['position'] ?? 'home_hero');
        $validated['poisition'] = $pos;
        unset($validated['position']);

        $validated['sort_order'] = (int)($validated['sort_order'] ?? 0);

        // Upload ảnh banner
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('banners', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $banner = Banner::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Thêm mới Banner thành công.',
            'data' => new BannerResource($banner)
        ], 201);
    }

    /**
     * Cập nhật Banner
     */
    public function update(UpdateBannerRequest $request, $id): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $banner = Banner::find($id);

        if (!$banner) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy Banner để cập nhật.'
            ], 404);
        }

        $validated = $request->validated();

        // Đồng bộ vị trí hiển thị nếu có
        if (isset($validated['position']) || isset($validated['poisition'])) {
            $validated['poisition'] = $validated['poisition'] ?? $validated['position'];
            unset($validated['position']);
        }

        if (isset($validated['sort_order'])) {
            $validated['sort_order'] = (int)$validated['sort_order'];
        }

        // Xử lý ảnh mới nếu có
        if ($request->hasFile('image')) {
            if ($banner->image && str_contains($banner->image, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $banner->image));
            }
            $path = $request->file('image')->store('banners', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $banner->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật Banner thành công.',
            'data' => new BannerResource($banner)
        ]);
    }

    /**
     * Xóa mềm Banner (chuyển vào thùng rác)
     */
    public function destroy($id): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $banner = Banner::find($id);

        if (!$banner) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy Banner.'
            ], 404);
        }

        $banner->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã chuyển Banner vào thùng rác.'
        ]);
    }

    /**
     * Bật / Tắt trạng thái hiển thị của Banner
     */
    public function toggleStatus($id): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $banner = Banner::find($id);

        if (!$banner) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy Banner.'
            ], 404);
        }

        $banner->is_active = !$banner->is_active;
        $banner->save();

        $statusText = $banner->is_active ? 'Hiển thị' : 'Ẩn';

        return response()->json([
            'success' => true,
            'message' => "Đã chuyển trạng thái Banner sang: {$statusText}.",
            'data' => new BannerResource($banner)
        ]);
    }

    /**
     * Danh sách Banner trong thùng rác
     */
    public function trash(Request $request): JsonResponse
    {
        $query = Banner::onlyTrashed();

        if ($request->filled('keyword') || $request->filled('search')) {
            $search = trim($request->input('keyword', $request->input('search')));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%");
            });
        }

        $perPage = (int) $request->input('per_page', 10);
        $trashed = $query->latest('deleted_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách Banner trong thùng rác thành công.',
            'data' => BannerResource::collection($trashed),
            'meta' => [
                'current_page' => $trashed->currentPage(),
                'last_page' => $trashed->lastPage(),
                'per_page' => $trashed->perPage(),
                'total' => $trashed->total(),
            ]
        ]);
    }

    /**
     * Khôi phục Banner từ thùng rác
     */
    public function restore($id): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $banner = Banner::onlyTrashed()->find($id);

        if (!$banner) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy Banner trong thùng rác.'
            ], 404);
        }

        $banner->restore();

        return response()->json([
            'success' => true,
            'message' => "Đã khôi phục Banner thành công.",
            'data' => new BannerResource($banner)
        ]);
    }

    /**
     * Xóa vĩnh viễn Banner
     */
    public function forceDelete($id): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $banner = Banner::onlyTrashed()->find($id);

        if (!$banner) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy Banner trong thùng rác.'
            ], 404);
        }

        // Xóa file ảnh vật lý nếu có
        if ($banner->image && str_contains($banner->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $banner->image));
        }

        $banner->forceDelete();

        return response()->json([
            'success' => true,
            'message' => "Đã xóa vĩnh viễn Banner."
        ]);
    }
}
