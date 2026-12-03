<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Category\StoreCategoryRequest;
use App\Http\Requests\Api\Admin\Category\UpdateCategoryRequest;
use App\Http\Resources\Admin\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Danh sách danh mục sản phẩm
     */
    public function index(Request $request): JsonResponse
    {
        $query = Category::with('parent')->withCount('products');

        // Tìm kiếm theo tên hoặc slug (hỗ trợ cả search và keyword)
        if ($request->filled('search') || $request->filled('keyword')) {
            $search = $request->input('search', $request->input('keyword'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái hoạt động (chỉ lọc khi có giá trị cụ thể '1' hoặc '0')
        if ($request->filled('is_active')) {
            $val = $request->input('is_active');
            if ($val === '1' || $val === 1 || $val === 'true' || $val === true) {
                $query->where('is_active', 1);
            } elseif ($val === '0' || $val === 0 || $val === 'false' || $val === false) {
                $query->where('is_active', 0);
            }
        }

        // Lọc theo danh mục cha
        if ($request->filled('parent_id')) {
            $parentId = $request->parent_id;
            if ($parentId === 'null' || $parentId === 'root' || $parentId === '0') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $parentId);
            }
        }

        // Lấy theo dạng cây danh mục phân cấp (tree = true)
        if ($request->boolean('tree')) {
            $treeCategories = Category::whereNull('parent_id')
                ->with(['children' => function ($q) {
                    $q->withCount('products');
                }])
                ->withCount('products')
                ->latest()
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy cây danh mục thành công.',
                'data'    => CategoryResource::collection($treeCategories)
            ]);
        }

        // Lấy tất cả (không phân trang nếu all = true)
        if ($request->boolean('all')) {
            $categories = $query->latest()->get();
            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách danh mục thành công.',
                'data'    => CategoryResource::collection($categories)
            ]);
        }

        // Mặc định phân trang
        $perPage = (int) $request->input('per_page', 10);
        $categories = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách danh mục thành công.',
            'data'    => CategoryResource::collection($categories),
            'meta'    => [
                'current_page' => $categories->currentPage(),
                'last_page'    => $categories->lastPage(),
                'per_page'     => $categories->perPage(),
                'total'        => $categories->total(),
            ]
        ]);
    }

    /**
     * Chi tiết một danh mục
     */
    public function show($id): JsonResponse
    {
        $category = Category::with(['parent', 'children' => function ($q) {
            $q->withCount('products');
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

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy danh mục yêu cầu.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin danh mục thành công.',
            'data'    => new CategoryResource($category)
        ]);
    }

    /**
     * Tạo danh mục mới
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $data = $request->validated();
        
        // Tự sinh slug
        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }
        $data['slug'] = $slug;
        $data['is_active'] = $request->boolean('is_active', true);

        $category = Category::create($data);
        $category->load('parent');

        return response()->json([
            'success' => true,
            'message' => 'Tạo danh mục mới thành công.',
            'data'    => new CategoryResource($category)
        ], 201);
    }

    /**
     * Cập nhật danh mục
     */
    public function update(UpdateCategoryRequest $request, $id): JsonResponse
    {
        $category = Category::where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('id', $id);
            } else {
                $q->where('slug', $id);
            }
        })->first();

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy danh mục cần cập nhật.'
            ], 404);
        }

        $data = $request->validated();

        if (isset($data['name']) && $data['name'] !== $category->name) {
            $baseSlug = Str::slug($data['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $data['slug'] = $slug;
        }

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $category->update($data);
        $category->load('parent');

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật danh mục thành công.',
            'data'    => new CategoryResource($category)
        ]);
    }

    /**
     * Xóa mềm danh mục
     */
    public function destroy($id): JsonResponse
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy danh mục để xóa.'
            ], 404);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã chuyển danh mục vào thùng rác.'
        ]);
    }

    /**
     * Danh sách danh mục trong thùng rác
     */
    public function trash(Request $request): JsonResponse
    {
        $query = Category::onlyTrashed()->with('parent');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $trashed = $query->latest('deleted_at')->paginate((int)$request->input('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách danh mục đã xóa thành công.',
            'data'    => CategoryResource::collection($trashed),
            'meta'    => [
                'current_page' => $trashed->currentPage(),
                'last_page'    => $trashed->lastPage(),
                'per_page'     => $trashed->perPage(),
                'total'        => $trashed->total(),
            ]
        ]);
    }

    /**
     * Khôi phục danh mục đã xóa mềm
     */
    public function restore($id): JsonResponse
    {
        $category = Category::onlyTrashed()->find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy danh mục trong thùng rác.'
            ], 404);
        }

        $category->restore();

        return response()->json([
            'success' => true,
            'message' => 'Khôi phục danh mục thành công.',
            'data'    => new CategoryResource($category)
        ]);
    }

    /**
     * Xóa vĩnh viễn danh mục khỏi database
     */
    public function forceDelete($id): JsonResponse
    {
        $category = Category::onlyTrashed()->find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy danh mục để xóa vĩnh viễn.'
            ], 404);
        }

        $category->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa vĩnh viễn danh mục thành công.'
        ]);
    }
}

