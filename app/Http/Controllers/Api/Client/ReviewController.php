<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Client\Review\StoreReviewRequest;
use App\Http\Requests\Api\Client\Review\UpdateReviewRequest;
use App\Http\Resources\Client\ClientReviewResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\ReviewImage;
use App\Services\AdminNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    /**
     * GET /api/client/reviews/product/{productId}
     * Lấy danh sách đánh giá của sản phẩm kèm thống kê số sao & phân trang
     */
    public function getByProduct($productId, Request $request)
    {
        $product = Product::where('id', $productId)
            ->orWhere('slug', $productId)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm.',
            ], 404);
        }

        $baseQuery = Review::where('product_id', $product->id)
            ->whereNull('review_id')
            ->where('is_active', true);

        // Thống kê tổng số và phân bổ sao
        $totalReviews = (clone $baseQuery)->count();
        $avgRating    = round((clone $baseQuery)->avg('rating') ?? 0, 1);
        $starCounts   = [
            5 => (clone $baseQuery)->where('rating', 5)->count(),
            4 => (clone $baseQuery)->where('rating', 4)->count(),
            3 => (clone $baseQuery)->where('rating', 3)->count(),
            2 => (clone $baseQuery)->where('rating', 2)->count(),
            1 => (clone $baseQuery)->where('rating', 1)->count(),
        ];

        // Query danh sách đánh giá
        $query = (clone $baseQuery)->with(['user', 'images', 'replies.user', 'orderItem']);

        // Lọc theo số sao nếu có
        if ($request->filled('rating') && in_array((int)$request->rating, [1, 2, 3, 4, 5])) {
            $query->where('rating', (int)$request->rating);
        }

        // Sắp xếp
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->oldest('id');
                break;
            case 'rating_desc':
                $query->orderByDesc('rating')->latest('id');
                break;
            case 'rating_asc':
                $query->orderBy('rating')->latest('id');
                break;
            case 'latest':
            default:
                $query->latest('id');
                break;
        }

        $perPage = max(1, min(50, (int) $request->input('per_page', 5)));
        $reviews = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => ClientReviewResource::collection($reviews),
            'stats'   => [
                'product_id'    => $product->id,
                'avg_rating'    => $avgRating,
                'total_reviews' => $totalReviews,
                'star_counts'   => $starCounts,
            ],
            'meta'    => [
                'current_page' => $reviews->currentPage(),
                'last_page'    => $reviews->lastPage(),
                'per_page'     => $reviews->perPage(),
                'total'        => $reviews->total(),
            ],
        ]);
    }

    /**
     * GET /api/client/reviews/check-eligibility/{productId}
     * Kiểm tra điều kiện đánh giá sản phẩm của khách hàng đang đăng nhập
     */
    public function checkEligibility($productId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success'      => true,
                'is_logged_in' => false,
                'can_review'   => false,
                'message'      => 'Vui lòng đăng nhập để đánh giá sản phẩm.',
            ]);
        }

        $product = Product::where('id', $productId)->orWhere('slug', $productId)->first();
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm.',
            ], 404);
        }

        // Tìm các order items của sản phẩm này thuộc đơn hàng đã hoàn thành (status id=10)
        $eligibleItems = OrderItem::where('product_id', $product->id)
            ->whereHas('order', function ($q) {
                $q->where('user_id', Auth::id())
                  ->whereHas('statuses', function ($sq) {
                      $sq->where('order_statuses.id', 10)
                         ->where('order_order_status.is_current', true);
                  });
            })
            ->whereDoesntHave('review')
            ->with(['order', 'productVariant'])
            ->get();

        // Các đánh giá của chính mình cho sản phẩm này
        $myReviews = Review::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->whereNull('review_id')
            ->with(['images', 'orderItem'])
            ->latest('id')
            ->get();

        $canReview = $eligibleItems->isNotEmpty();

        $message = '';
        if ($canReview) {
            $message = 'Bạn đủ điều kiện để đánh giá sản phẩm này.';
        } elseif ($myReviews->isNotEmpty()) {
            $message = 'Bạn đã đánh giá sản phẩm này cho các đơn hàng đã mua.';
        } else {
            $message = 'Bạn cần mua và nhận hàng thành công sản phẩm này trước khi gửi đánh giá.';
        }

        return response()->json([
            'success'        => true,
            'is_logged_in'   => true,
            'can_review'     => $canReview,
            'message'        => $message,
            'eligible_items' => $eligibleItems->map(function ($item) {
                return [
                    'order_item_id' => $item->id,
                    'order_id'      => $item->order_id,
                    'order_code'    => $item->order ? $item->order->code : null,
                    'variant_name'  => $item->name_variant ?: ($item->attributes_variant ?: 'Mặc định'),
                ];
            }),
            'my_reviews'     => ClientReviewResource::collection($myReviews),
        ]);
    }

    /**
     * GET /api/client/reviews/{id}
     * Lấy chi tiết một đánh giá
     */
    public function show($id)
    {
        $review = Review::whereNull('review_id')
            ->with(['user', 'images', 'replies.user', 'orderItem'])
            ->find($id);

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đánh giá.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => new ClientReviewResource($review),
        ]);
    }

    /**
     * POST /api/client/reviews
     * Gửi đánh giá mới
     */
    public function store(StoreReviewRequest $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để gửi đánh giá.',
            ], 401);
        }

        $productId = $request->product_id;
        $orderItemId = $request->order_item_id;
        $orderId = $request->order_id;

        // Tìm order item hợp lệ
        if ($orderItemId) {
            $orderItem = OrderItem::where('id', $orderItemId)
                ->where('product_id', $productId)
                ->whereHas('order', function ($q) {
                    $q->where('user_id', Auth::id())
                      ->whereHas('statuses', function ($sq) {
                          $sq->where('order_statuses.id', 10)
                             ->where('order_order_status.is_current', true);
                      });
                })
                ->first();

            if (!$orderItem) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sản phẩm trong đơn hàng không hợp lệ hoặc đơn hàng chưa hoàn thành.',
                ], 422);
            }

            if (Review::where('order_item_id', $orderItem->id)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sản phẩm này trong đơn hàng đã được đánh giá trước đó.',
                ], 422);
            }

            $orderId = $orderItem->order_id;
        } else {
            // Tự động tìm order item chưa đánh giá thuộc đơn đã nhận hàng thành công
            $orderItem = OrderItem::where('product_id', $productId)
                ->whereHas('order', function ($q) {
                    $q->where('user_id', Auth::id())
                      ->whereHas('statuses', function ($sq) {
                          $sq->where('order_statuses.id', 10)
                             ->where('order_order_status.is_current', true);
                      });
                })
                ->whereDoesntHave('review')
                ->first();

            if (!$orderItem) {
                // Kiểm tra xem khách hàng đã từng mua sản phẩm này chưa
                $hasBought = OrderItem::where('product_id', $productId)
                    ->whereHas('order', function ($q) {
                        $q->where('user_id', Auth::id())
                          ->whereHas('statuses', function ($sq) {
                              $sq->where('order_statuses.id', 10)
                                 ->where('order_order_status.is_current', true);
                          });
                    })
                    ->exists();

                if (!$hasBought) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bạn chỉ có thể đánh giá sản phẩm sau khi đã mua và nhận hàng thành công.',
                    ], 422);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bạn đã đánh giá tất cả các lần mua sản phẩm này rồi.',
                    ], 422);
                }
            }

            $orderId = $orderItem->order_id;
            $orderItemId = $orderItem->id;
        }

        try {
            $createdReview = null;

            DB::transaction(function () use ($request, $productId, $orderId, $orderItemId, &$createdReview) {
                $review = Review::create([
                    'product_id'    => $productId,
                    'order_id'      => $orderId,
                    'order_item_id' => $orderItemId,
                    'user_id'       => Auth::id(),
                    'rating'        => $request->rating,
                    'review_text'   => $request->review_text,
                    'is_active'     => true,
                    'has_replies'   => false,
                ]);

                // Xử lý upload ảnh nếu có
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $file) {
                        $path = $file->store('reviews', 'public');
                        ReviewImage::create([
                            'review_id'  => $review->id,
                            'image_path' => 'storage/' . $path,
                        ]);
                    }
                }

                $createdReview = $review;
            });

            // Gửi thông báo cho Admin
            if ($createdReview) {
                $createdReview->load(['product', 'user']);
                try {
                    if (class_exists(AdminNotificationService::class)) {
                        app(AdminNotificationService::class)->sendNewReview($createdReview);
                    }
                } catch (\Throwable $e) {
                    // Không chặn nếu gửi notification lỗi
                }
            }

            $createdReview->load(['user', 'images', 'replies.user', 'orderItem']);

            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã gửi đánh giá sản phẩm!',
                'data'    => new ClientReviewResource($createdReview),
            ], 201);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gửi đánh giá thất bại. Vui lòng thử lại.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * POST /api/client/reviews/{id}/update hoặc PUT /api/client/reviews/{id}
     * Cập nhật đánh giá của chính mình
     */
    public function update(UpdateReviewRequest $request, $id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thực hiện.',
            ], 401);
        }

        $review = Review::whereNull('review_id')->find($id);

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đánh giá.',
            ], 404);
        }

        // Kiểm tra quyền sở hữu
        if ($review->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền chỉnh sửa đánh giá này.',
            ], 403);
        }

        try {
            DB::transaction(function () use ($request, $review) {
                $review->update([
                    'rating'      => $request->rating,
                    'review_text' => $request->review_text,
                ]);

                // Xóa ảnh cũ nếu được yêu cầu
                if ($request->filled('delete_image_ids') && is_array($request->delete_image_ids)) {
                    $imagesToDelete = ReviewImage::where('review_id', $review->id)
                        ->whereIn('id', $request->delete_image_ids)
                        ->get();

                    foreach ($imagesToDelete as $img) {
                        $rawPath = str_replace('storage/', '', $img->image_path);
                        Storage::disk('public')->delete($rawPath);
                        $img->delete();
                    }
                }

                // Thêm ảnh mới nếu có
                if ($request->hasFile('images')) {
                    $currentCount = $review->images()->count();
                    $newFiles     = $request->file('images');
                    $maxUpload    = max(0, 5 - $currentCount);

                    foreach (array_slice($newFiles, 0, $maxUpload) as $file) {
                        $path = $file->store('reviews', 'public');
                        ReviewImage::create([
                            'review_id'  => $review->id,
                            'image_path' => 'storage/' . $path,
                        ]);
                    }
                }
            });

            $review->refresh();
            $review->load(['user', 'images', 'replies.user', 'orderItem']);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật đánh giá thành công!',
                'data'    => new ClientReviewResource($review),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cập nhật đánh giá thất bại. Vui lòng thử lại.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * DELETE /api/client/reviews/{id}
     * Xóa đánh giá của chính mình
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thực hiện.',
            ], 401);
        }

        $review = Review::whereNull('review_id')->find($id);

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đánh giá.',
            ], 404);
        }

        // Kiểm tra quyền sở hữu
        if ($review->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền xóa đánh giá này.',
            ], 403);
        }

        try {
            DB::transaction(function () use ($review) {
                // Xóa câu trả lời phụ thuộc
                $review->replies()->delete();

                // Xóa ảnh vật lý và bản ghi
                foreach ($review->images as $img) {
                    $rawPath = str_replace('storage/', '', $img->image_path);
                    Storage::disk('public')->delete($rawPath);
                    $img->delete();
                }

                // Xóa review (soft-delete)
                $review->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Đã xóa đánh giá của bạn thành công.',
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Xóa đánh giá thất bại. Vui lòng thử lại.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
