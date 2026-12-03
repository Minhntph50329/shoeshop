<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\Client\ClientNewsResource;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class NewsController extends Controller
{
    /**
     * GET /api/client/news
     * Danh sách tin tức đang xuất bản (tìm kiếm, lọc danh mục, phân trang)
     */
    public function index(Request $request)
    {
        $query = BlogPost::where('is_active', '!=', 0)
            ->with(['category', 'author']);

        // 1. Tìm kiếm theo từ khóa
        $keyword = $request->input('q') ?? $request->input('keyword');
        if (!empty($keyword)) {
            $keyword = trim($keyword);
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('content', 'like', "%{$keyword}%");
            });
        }

        // 2. Lọc theo danh mục (ID hoặc tên)
        if ($request->filled('category')) {
            $catParam = $request->category;
            $query->whereHas('category', function ($q) use ($catParam) {
                if (is_numeric($catParam)) {
                    $q->where('id', (int) $catParam);
                } else {
                    $q->where('name', 'like', "%{$catParam}%");
                }
            });
        }

        // 3. Sắp xếp
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'views':
            case 'popular':
                $query->orderByDesc('views')->latest('id');
                break;
            case 'oldest':
                $query->oldest('id');
                break;
            case 'latest':
            default:
                $query->latest('id');
                break;
        }

        $perPage = max(1, min(30, (int) $request->input('per_page', 9)));
        $posts   = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách tin tức thành công.',
            'data'    => ClientNewsResource::collection($posts),
            'meta'    => [
                'current_page' => $posts->currentPage(),
                'last_page'    => $posts->lastPage(),
                'per_page'     => $posts->perPage(),
                'total'        => $posts->total(),
            ],
        ]);
    }

    /**
     * GET /api/client/news/{idOrSlug}
     * Chi tiết bài viết tin tức & Tăng lượt xem & Bài viết liên quan
     */
    public function show($idOrSlug, Request $request)
    {
        $post = BlogPost::where('is_active', '!=', 0)
            ->where(function ($q) use ($idOrSlug) {
                $q->where('slug', $idOrSlug)
                  ->orWhere('id', $idOrSlug);
            })
            ->with(['category', 'author'])
            ->first();

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy bài viết hoặc bài viết đã bị ẩn.',
            ], 404);
        }

        // Tăng lượt xem (mỗi phiên chỉ tăng 1 lần)
        $sessionKey = 'viewed_blog_' . $post->id;
        if (!Session::has($sessionKey)) {
            $post->increment('views');
            Session::put($sessionKey, true);
            $post->refresh();
        }

        // Bài viết liên quan (cùng danh mục, không tính bài hiện tại)
        $relatedPosts = [];
        if ($post->category_id) {
            $relatedPosts = BlogPost::where('is_active', '!=', 0)
                ->where('category_id', $post->category_id)
                ->where('id', '!=', $post->id)
                ->with(['category', 'author'])
                ->latest('id')
                ->take(4)
                ->get();
        }

        // Bài viết mới nhất
        $recentPosts = BlogPost::where('is_active', '!=', 0)
            ->where('id', '!=', $post->id)
            ->with(['category', 'author'])
            ->latest('id')
            ->take(5)
            ->get();

        // Danh sách bình luận hoạt động
        $comments = BlogComment::where('post_id', $post->id)
            ->whereNull('parent_id')
            ->where('is_active', '!=', 0)
            ->with(['user', 'replies.user'])
            ->latest('id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết bài viết thành công.',
            'data'    => [
                'post'          => new ClientNewsResource($post),
                'related_posts' => ClientNewsResource::collection($relatedPosts),
                'recent_posts'  => ClientNewsResource::collection($recentPosts),
                'comments'      => $comments->map(function ($c) {
                    return [
                        'id'         => $c->id,
                        'user_name'  => $c->user ? $c->user->fullname : $c->user_name,
                        'content'    => $c->content,
                        'created_at' => $c->created_at ? $c->created_at->format('d/m/Y H:i') : null,
                        'replies'    => $c->replies->map(function ($r) {
                            return [
                                'id'         => $r->id,
                                'user_name'  => $r->user ? $r->user->fullname : $r->user_name,
                                'content'    => $r->content,
                                'created_at' => $r->created_at ? $r->created_at->format('d/m/Y H:i') : null,
                            ];
                        }),
                    ];
                }),
                'comments_count' => $comments->count(),
            ],
        ]);
    }

    /**
     * GET /api/client/news/categories
     * Lấy danh sách danh mục tin tức kèm số lượng bài viết
     */
    public function categories()
    {
        $categories = BlogCategory::where('is_active', '!=', 0)
            ->withCount(['posts' => function ($q) {
                $q->where('is_active', '!=', 0);
            }])
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $categories->map(function ($cat) {
                return [
                    'id'          => $cat->id,
                    'name'        => $cat->name,
                    'posts_count' => $cat->posts_count,
                    'url'         => route('blog', ['category' => $cat->id]),
                ];
            }),
            'total'   => $categories->count(),
        ]);
    }

    /**
     * GET /api/client/news/recent
     * Lấy các bài viết mới nhất
     */
    public function recent(Request $request)
    {
        $limit = max(1, min(20, (int) $request->input('limit', 5)));

        $posts = BlogPost::where('is_active', '!=', 0)
            ->with(['category', 'author'])
            ->latest('id')
            ->take($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => ClientNewsResource::collection($posts),
            'total'   => $posts->count(),
        ]);
    }
}
