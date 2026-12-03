<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\News\StoreNewsRequest;
use App\Http\Requests\Api\Admin\News\UpdateNewsRequest;
use App\Http\Resources\Admin\NewsResource;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Danh sách bài viết Tin tức (với tìm kiếm, lọc, sắp xếp, phân trang)
     */
    public function index(Request $request): JsonResponse
    {
        $query = BlogPost::with(['category', 'author']);

        // 1. Tìm kiếm theo tiêu đề hoặc nội dung
        if ($request->filled('keyword') || $request->filled('search') || $request->filled('q')) {
            $search = trim($request->input('keyword', $request->input('search', $request->input('q'))));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // 2. Lọc theo danh mục
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 3. Lọc theo trạng thái xuất bản
        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === '1' || $status === 'active' || $status === 'published') {
                $query->where('is_active', true);
            } elseif ($status === '0' || $status === 'draft' || $status === 'hidden') {
                $query->where('is_active', false);
            }
        } elseif ($request->has('is_active')) {
            $val = $request->input('is_active');
            if ($val !== '' && $val !== null) {
                $query->where('is_active', (bool)$val);
            }
        }

        // 4. Lọc theo khoảng thời gian tạo
        if ($request->filled('start_date')) {
            $query->where('created_at', '>=', Carbon::parse($request->start_date)->startOfDay());
        }
        if ($request->filled('end_date')) {
            $query->where('created_at', '<=', Carbon::parse($request->end_date)->endOfDay());
        }

        // 5. Thống kê tổng quan nhanh (stats)
        $stats = [
            'total' => BlogPost::count(),
            'published' => BlogPost::where('is_active', true)->count(),
            'draft' => BlogPost::where('is_active', false)->count(),
            'trashed' => BlogPost::onlyTrashed()->count(),
            'total_views' => (int) BlogPost::sum('views'),
        ];

        // 6. Sắp xếp
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = strtolower($request->input('sort_order', 'desc')) === 'asc' ? 'asc' : 'desc';
        $allowedSorts = ['id', 'title', 'views', 'created_at', 'updated_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->latest();
        }

        // 7. Phân trang
        $perPage = (int) $request->input('per_page', 10);
        $posts = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách bài viết tin tức thành công.',
            'data' => NewsResource::collection($posts),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
            ],
            'stats' => $stats
        ]);
    }

    /**
     * Xem chi tiết một bài viết tin tức theo ID hoặc Slug
     */
    public function show($id): JsonResponse
    {
        $post = BlogPost::with(['category', 'author'])
            ->where(function ($q) use ($id) {
                if (is_numeric($id)) {
                    $q->where('id', $id);
                } else {
                    $q->where('slug', $id);
                }
            })
            ->first();

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy bài viết tin tức.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin bài viết thành công.',
            'data' => new NewsResource($post)
        ]);
    }

    /**
     * Tạo bài viết tin tức mới
     */
    public function store(StoreNewsRequest $request): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $validated = $request->validated();

        // Xử lý slug
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        // Tác giả
        $validated['author_id'] = Auth::id() ?? 1;

        // Cho phép bình luận
        $validated['alow_comments'] = $request->boolean('alow_comments', true);

        // Upload ảnh đại diện nếu có
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('news', 'public');
            $validated['thumbnail'] = 'storage/' . $path;
        }

        $post = BlogPost::create($validated);
        $post->load(['category', 'author']);

        return response()->json([
            'success' => true,
            'message' => 'Tạo bài viết tin tức mới thành công.',
            'data' => new NewsResource($post)
        ], 201);
    }

    /**
     * Cập nhật bài viết tin tức
     */
    public function update(UpdateNewsRequest $request, $id): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $post = BlogPost::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy bài viết tin tức để cập nhật.'
            ], 404);
        }

        $validated = $request->validated();

        // Xử lý slug nếu có gửi lên
        if (!empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        // Xử lý checkbox alow_comments nếu có trong request
        if ($request->has('alow_comments')) {
            $validated['alow_comments'] = $request->boolean('alow_comments');
        }

        // Xử lý ảnh thumbnail mới nếu có upload
        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail && str_contains($post->thumbnail, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $post->thumbnail));
            }
            $path = $request->file('thumbnail')->store('news', 'public');
            $validated['thumbnail'] = 'storage/' . $path;
        }

        $post->update($validated);
        $post->load(['category', 'author']);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật bài viết tin tức thành công.',
            'data' => new NewsResource($post)
        ]);
    }

    /**
     * Xóa mềm bài viết (chuyển vào thùng rác)
     */
    public function destroy($id): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $post = BlogPost::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy bài viết tin tức.'
            ], 404);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã chuyển bài viết vào thùng rác.'
        ]);
    }

    /**
     * Bật/Tắt trạng thái xuất bản bài viết
     */
    public function toggleStatus($id): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $post = BlogPost::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy bài viết tin tức.'
            ], 404);
        }

        $post->is_active = !$post->is_active;
        $post->save();

        $statusText = $post->is_active ? 'Xuất bản' : 'Chuyển về Bản nháp / Ẩn';

        return response()->json([
            'success' => true,
            'message' => "Đã chuyển trạng thái bài viết thành công ({$statusText}).",
            'data' => new NewsResource($post)
        ]);
    }

    /**
     * Danh sách bài viết trong thùng rác
     */
    public function trash(Request $request): JsonResponse
    {
        $query = BlogPost::onlyTrashed()->with(['category', 'author']);

        if ($request->filled('keyword') || $request->filled('search')) {
            $search = trim($request->input('keyword', $request->input('search')));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $perPage = (int) $request->input('per_page', 10);
        $trashed = $query->latest('deleted_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách bài viết trong thùng rác thành công.',
            'data' => NewsResource::collection($trashed),
            'meta' => [
                'current_page' => $trashed->currentPage(),
                'last_page' => $trashed->lastPage(),
                'per_page' => $trashed->perPage(),
                'total' => $trashed->total(),
            ]
        ]);
    }

    /**
     * Khôi phục bài viết từ thùng rác
     */
    public function restore($id): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $post = BlogPost::onlyTrashed()->find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy bài viết trong thùng rác.'
            ], 404);
        }

        $post->restore();
        $post->load(['category', 'author']);

        return response()->json([
            'success' => true,
            'message' => "Đã khôi phục bài viết \"{$post->title}\" thành công.",
            'data' => new NewsResource($post)
        ]);
    }

    /**
     * Xóa vĩnh viễn bài viết
     */
    public function forceDelete($id): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $post = BlogPost::onlyTrashed()->find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy bài viết trong thùng rác.'
            ], 404);
        }

        // Xóa file ảnh thumbnail nếu có
        if ($post->thumbnail && str_contains($post->thumbnail, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $post->thumbnail));
        }

        $title = $post->title;
        $post->forceDelete();

        return response()->json([
            'success' => true,
            'message' => "Đã xóa vĩnh viễn bài viết \"{$title}\"."
        ]);
    }

    /**
     * Lấy danh sách danh mục tin tức (dùng cho filter & select box)
     */
    public function categories(): JsonResponse
    {
        $categories = BlogCategory::where('is_active', true)
            ->withCount('posts')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách danh mục tin tức thành công.',
            'data' => $categories
        ]);
    }

    /**
     * Thêm nhanh danh mục tin tức qua API
     */
    public function storeCategory(Request $request): JsonResponse
    {
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.'
            ], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ], [
            'name.required' => 'Vui lòng nhập tên danh mục.',
            'name.max' => 'Tên danh mục không được vượt quá 255 ký tự.'
        ]);

        $category = BlogCategory::create([
            'name' => trim($request->name),
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Thêm danh mục tin tức \"{$category->name}\" thành công.",
            'data' => $category
        ], 201);
    }
}
