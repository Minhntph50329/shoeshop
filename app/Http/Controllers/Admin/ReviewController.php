<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Http\Requests\Admin\Review\ReplyReviewRequest;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of reviews.
     * View will fetch data via /api/reviews.
     */
    public function index(Request $request)
    {
        return view('admin.reviews.index');
    }

    /**
     * Reply to a review (Fallback web route).
     */
    public function reply(ReplyReviewRequest $request, $id)
    {
        $parentReview = Review::findOrFail($id);

        Review::create([
            'product_id'    => $parentReview->product_id,
            'user_id'       => auth()->id(),
            'review_id'     => $parentReview->id,
            'review_text'   => $request->reply_text,
            'is_active'     => true,
        ]);

        $parentReview->update(['has_replies' => true]);

        return back()->with('success', 'Đã gửi câu trả lời đánh giá.');
    }

    /**
     * Toggle the active status of a review (Fallback web route).
     */
    public function toggleActive($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_active' => !$review->is_active]);

        $status = $review->is_active ? 'hiển thị' : 'ẩn';
        return back()->with('success', "Đã thay đổi trạng thái đánh giá thành: {$status}.");
    }

    /**
     * Remove the specified review from storage (Fallback web route).
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Đã xóa đánh giá thành công.');
    }
}
