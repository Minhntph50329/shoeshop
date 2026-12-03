<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Http\Requests\Api\Admin\Review\ReplyReviewRequest;
use App\Http\Resources\Admin\ReviewResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Display a listing of reviews with search, filter, sort and statistics.
     */
    public function index(Request $request)
    {
        // Admin authorization check
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.',
            ], 403);
        }

        $query = Review::with(['user', 'product', 'images', 'adminReplies.user', 'orderItem', 'order'])
            ->whereNull('review_id'); // Main reviews only

        // Filter by keyword (user fullname, email, product name, review text, order code)
        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);
            $query->where(function ($q) use ($keyword) {
                $q->where('review_text', 'like', "%{$keyword}%")
                  ->orWhereHas('user', function ($uq) use ($keyword) {
                      $uq->where('fullname', 'like', "%{$keyword}%")
                         ->orWhere('email', 'like', "%{$keyword}%");
                  })
                  ->orWhereHas('product', function ($pq) use ($keyword) {
                      $pq->where('name', 'like', "%{$keyword}%");
                  })
                  ->orWhereHas('order', function ($oq) use ($keyword) {
                      $oq->where('code', 'like', "%{$keyword}%");
                  });
            });
        }

        // Filter by rating (1 - 5 stars)
        if ($request->filled('rating') && is_numeric($request->rating)) {
            $query->where('rating', (int)$request->rating);
        }

        // Filter by status (active/inactive)
        if ($request->filled('status') && $request->status !== '') {
            $statusVal = in_array($request->status, ['1', 1, 'true', true], true) ? 1 : 0;
            $query->where('is_active', $statusVal);
        }

        // Filter by reply status
        if ($request->filled('has_replies')) {
            if ($request->has_replies === 'yes' || $request->has_replies === '1') {
                $query->where('has_replies', true);
            } elseif ($request->has_replies === 'no' || $request->has_replies === '0') {
                $query->where('has_replies', false);
            }
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = strtolower($request->get('sort_order', 'desc')) === 'asc' ? 'asc' : 'desc';
        $allowedSorts = ['id', 'created_at', 'rating', 'is_active'];

        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->latest('id');
        }

        // Pagination
        $perPage = max(1, min(100, (int) $request->get('per_page', 10)));
        $reviews = $query->paginate($perPage);

        // Calculate statistics
        $stats = [
            'total'       => Review::whereNull('review_id')->count(),
            'active'      => Review::whereNull('review_id')->where('is_active', true)->count(),
            'inactive'    => Review::whereNull('review_id')->where('is_active', false)->count(),
            'has_replies' => Review::whereNull('review_id')->where('has_replies', true)->count(),
            'avg_rating'  => round(Review::whereNull('review_id')->avg('rating') ?? 0, 1),
            'star_counts' => [
                5 => Review::whereNull('review_id')->where('rating', 5)->count(),
                4 => Review::whereNull('review_id')->where('rating', 4)->count(),
                3 => Review::whereNull('review_id')->where('rating', 3)->count(),
                2 => Review::whereNull('review_id')->where('rating', 2)->count(),
                1 => Review::whereNull('review_id')->where('rating', 1)->count(),
            ],
        ];

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách đánh giá thành công.',
            'data'    => ReviewResource::collection($reviews),
            'meta'    => [
                'current_page' => $reviews->currentPage(),
                'last_page'    => $reviews->lastPage(),
                'per_page'     => $reviews->perPage(),
                'total'        => $reviews->total(),
                'from'         => $reviews->firstItem(),
                'to'           => $reviews->lastItem(),
            ],
            'stats'   => $stats,
        ]);
    }

    /**
     * Display the specified review.
     */
    public function show($id)
    {
        // Admin authorization check
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.',
            ], 403);
        }

        $review = Review::with(['user', 'product', 'images', 'adminReplies.user', 'orderItem', 'order'])
            ->find($id);

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đánh giá.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy thông tin đánh giá thành công.',
            'data'    => new ReviewResource($review),
        ]);
    }

    /**
     * Toggle active status of a review.
     */
    public function toggleStatus($id)
    {
        // Admin authorization check
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.',
            ], 403);
        }

        $review = Review::find($id);
        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đánh giá.',
            ], 404);
        }

        $review->is_active = !$review->is_active;
        $review->save();

        $statusStr = $review->is_active ? 'hiển thị' : 'ẩn';

        return response()->json([
            'success'   => true,
            'message'   => "Đã thay đổi trạng thái đánh giá thành: {$statusStr}.",
            'is_active' => $review->is_active,
            'data'      => new ReviewResource($review->load(['user', 'product', 'images', 'adminReplies.user'])),
        ]);
    }

    /**
     * Reply to a review by admin.
     */
    public function reply(ReplyReviewRequest $request, $id)
    {
        // Admin authorization check
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.',
            ], 403);
        }

        $parentReview = Review::find($id);
        if (!$parentReview) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đánh giá để phản hồi.',
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Create reply record
            $reply = Review::create([
                'product_id'    => $parentReview->product_id,
                'user_id'       => Auth::id() ?? 1,
                'review_id'     => $parentReview->id,
                'review_text'   => $request->reply_text,
                'is_active'     => true,
            ]);

            // Mark parent as having replies
            $parentReview->update(['has_replies' => true]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Đã gửi câu trả lời đánh giá thành công.',
                'data'    => [
                    'reply'  => [
                        'id'         => $reply->id,
                        'user_name'  => Auth::user()?->fullname ?? 'Admin',
                        'reply_text' => $reply->review_text,
                        'created_at' => $reply->created_at?->format('H:i d/m/Y'),
                    ],
                    'parent' => new ReviewResource($parentReview->fresh(['user', 'product', 'images', 'adminReplies.user'])),
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi gửi phản hồi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified review or reply.
     */
    public function destroy($id)
    {
        // Admin authorization check
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện chức năng này.',
            ], 403);
        }

        $review = Review::find($id);
        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đánh giá.',
            ], 404);
        }

        DB::beginTransaction();
        try {
            $parentId = $review->review_id;

            // If it's a parent review, delete replies and images as well
            if (is_null($parentId)) {
                // Delete child replies
                $review->replies()->delete();
                // Delete review images
                $review->images()->delete();
                // Delete parent review
                $review->delete();
            } else {
                // It's a reply
                $review->delete();

                // Check if parent still has any other replies
                $parent = Review::find($parentId);
                if ($parent) {
                    $remainingRepliesCount = Review::where('review_id', $parentId)->count();
                    if ($remainingRepliesCount === 0) {
                        $parent->update(['has_replies' => false]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Đã xóa đánh giá thành công.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi xóa đánh giá: ' . $e->getMessage(),
            ], 500);
        }
    }
}
