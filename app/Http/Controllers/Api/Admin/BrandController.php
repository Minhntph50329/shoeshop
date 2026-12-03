<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Brand\StoreBrandRequest;
use App\Http\Requests\Api\Admin\Brand\UpdateBrandRequest;
use App\Http\Resources\Admin\BrandResource;
use App\Models\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Danh sách thương hiệu (phân trang, tìm kiếm, lọc)
     */
    public function index(Request $request): JsonResponse
    {
        $query = Brand::withCount('products');

        // Tìm kiếm theo tên hoặc slug
        if ($request->filled('search') || $request->filled('keyword')) {
            $search = $request->input('search', $request->input('keyword'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái hoạt động (is_active: 1/0)
        if ($request->filled('is_active')) {
            $val = $request->input('is_active');
            if ($val === '1' || $val === 1 || $val === 'true' || $val === true) {
                $query->where('is_active', 1);
            } elseif ($val === '0' || $val === 0 || $val === 'false' || $val === false) {
                $query->where('is_active', 0);
            }
        }

        // Lọc theo trạng thái hiển thị (is_visible: 1/0)
        if ($request->filled('is_visible')) {
            $val = $request->input('is_visible');
            if ($val === '1' || $val === 1 || $val === 'true' || $val === true) {
                $query->where('is_visible', 1);
            } elseif ($val === '0' || $val === 0 || $val === 'false' || $val === false) {
                $query->where('is_visible', 0);
            }
        }

        // Lấy tất cả nếu all = true (dùng cho dropdown/selects)
        if ($request->boolean('all')) {
            $brands = $query->latest()->get();
            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách thương hiệu thành công.',
                'data'    => BrandResource::collection($brands)
            ]);
        }

        // Phân trang mặc định
        $perPage = (int) $request->input('per_page', 10);
        $brands = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách thương hiệu thành công.',
            'data'    => BrandResource::collection($brands),
            'meta'    => [
                'current_page' => $brands->currentPage(),
                'last_page'    => $brands->lastPage(),
                'per_page'     => $brands->perPage(),
                'total'        => $brands->total(),
            ]
        ]);
    }

    /**
     * Chi tiết một thương hiệu
     */
    public function show($id): JsonResponse
    {
        $brand = Brand::with(['products' => function ($q) {
            $q->latest();
        }])
        ->withCount('products')
        ->where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('id', $id);
            } else {
                $q->where('slug', $id);
            }
        })
        ->first();

        if (!$brand) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thương hiệu yêu cầu.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin thương hiệu thành công.',
            'data'    => new BrandResource($brand)
        ]);
    }

    /**
     * Tạo thương hiệu mới
     */
    public function store(StoreBrandRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Tự sinh slug duy nhất
        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Brand::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }
        $data['slug'] = $slug;

        // Xử lý upload file logo
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('brands', 'public');
            $data['logo'] = 'storage/' . $path;
        }

        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_visible'] = $request->boolean('is_visible', true);

        $brand = Brand::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Tạo thương hiệu mới thành công.',
            'data'    => new BrandResource($brand)
        ], 201);
    }

    /**
     * Cập nhật thương hiệu
     */
    public function update(UpdateBrandRequest $request, $id): JsonResponse
    {
        $brand = Brand::where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('id', $id);
            } else {
                $q->where('slug', $id);
            }
        })->first();

        if (!$brand) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thương hiệu cần cập nhật.'
            ], 404);
        }

        $data = $request->validated();

        // Cập nhật slug nếu tên thay đổi
        if (isset($data['name']) && $data['name'] !== $brand->name) {
            $baseSlug = Str::slug($data['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Brand::where('slug', $slug)->where('id', '!=', $brand->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $data['slug'] = $slug;
        }

        // Xử lý upload file logo mới
        if ($request->hasFile('logo')) {
            // Xóa logo cũ nếu có trong storage
            if ($brand->logo && str_starts_with($brand->logo, 'storage/')) {
                $oldFile = str_replace('storage/', '', $brand->logo);
                Storage::disk('public')->delete($oldFile);
            }
            $path = $request->file('logo')->store('brands', 'public');
            $data['logo'] = 'storage/' . $path;
        }

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }
        if ($request->has('is_visible')) {
            $data['is_visible'] = $request->boolean('is_visible');
        }

        $brand->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thương hiệu thành công.',
            'data'    => new BrandResource($brand)
        ]);
    }

    /**
     * Xóa mềm thương hiệu (kiểm tra ràng buộc sản phẩm)
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thương hiệu để xóa.'
            ], 404);
        }

        // Kiểm tra ràng buộc sản phẩm
        $productCount = $brand->products()->count();
        if ($productCount > 0 && !$request->boolean('force')) {
            return response()->json([
                'success' => false,
                'has_products' => true,
                'products_count' => $productCount,
                'message' => "Không thể xóa thương hiệu '{$brand->name}' vì đang có {$productCount} sản phẩm liên kết."
            ], 422);
        }

        $brand->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã chuyển thương hiệu vào thùng rác.'
        ]);
    }

    /**
     * Danh sách thương hiệu trong thùng rác
     */
    public function trash(Request $request): JsonResponse
    {
        $query = Brand::onlyTrashed()->withCount('products');

        if ($request->filled('search') || $request->filled('keyword')) {
            $search = $request->input('search', $request->input('keyword'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $perPage = (int) $request->input('per_page', 10);
        $trashed = $query->latest('deleted_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách thương hiệu đã xóa thành công.',
            'data'    => BrandResource::collection($trashed),
            'meta'    => [
                'current_page' => $trashed->currentPage(),
                'last_page'    => $trashed->lastPage(),
                'per_page'     => $trashed->perPage(),
                'total'        => $trashed->total(),
            ]
        ]);
    }

    /**
     * Khôi phục thương hiệu đã xóa mềm
     */
    public function restore($id): JsonResponse
    {
        $brand = Brand::onlyTrashed()->find($id);

        if (!$brand) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thương hiệu trong thùng rác.'
            ], 404);
        }

        $brand->restore();

        return response()->json([
            'success' => true,
            'message' => 'Khôi phục thương hiệu thành công.',
            'data'    => new BrandResource($brand)
        ]);
    }

    /**
     * Xóa vĩnh viễn thương hiệu (kiểm tra ràng buộc sản phẩm)
     */
    public function forceDelete($id): JsonResponse
    {
        $brand = Brand::onlyTrashed()->find($id);

        if (!$brand) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thương hiệu để xóa vĩnh viễn.'
            ], 404);
        }

        // Kiểm tra ràng buộc sản phẩm
        $productCount = $brand->products()->count();
        if ($productCount > 0) {
            return response()->json([
                'success' => false,
                'has_products' => true,
                'products_count' => $productCount,
                'message' => "Không thể xóa vĩnh viễn thương hiệu '{$brand->name}' vì vẫn còn {$productCount} sản phẩm liên kết."
            ], 422);
        }

        // Xóa logo file nếu có trong storage
        if ($brand->logo && str_starts_with($brand->logo, 'storage/')) {
            $oldFile = str_replace('storage/', '', $brand->logo);
            Storage::disk('public')->delete($oldFile);
        }

        $brand->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa vĩnh viễn thương hiệu thành công.'
        ]);
    }
}

