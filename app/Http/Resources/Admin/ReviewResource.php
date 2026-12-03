<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Product info
        $productData = null;
        if ($this->product) {
            $productImage = $this->product->thumbnail_image 
                ?? $this->product->image 
                ?? ($this->product->images->first()->image_path ?? null);
            $productData = [
                'id'              => $this->product->id,
                'name'            => $this->product->name,
                'slug'            => $this->product->slug,
                'price'           => $this->product->price,
                'formatted_price' => number_format($this->product->price ?? 0, 0, ',', '.') . ' đ',
                'image_url'       => $productImage ? (str_starts_with($productImage, 'http') ? $productImage : asset($productImage)) : null,
                'view_url'        => route('products.show', $this->product->slug ?? $this->product->id),
            ];
        }

        // Customer info
        $userData = null;
        if ($this->user) {
            $userData = [
                'id'         => $this->user->id,
                'fullname'   => $this->user->fullname ?? 'Khách hàng',
                'email'      => $this->user->email ?? '',
                'phone'      => $this->user->phone ?? '',
                'avatar_url' => $this->user->avatar ? (str_starts_with($this->user->avatar, 'http') ? $this->user->avatar : asset($this->user->avatar)) : null,
            ];
        }

        // Order item info
        $orderItemData = null;
        if ($this->orderItem) {
            $orderItemData = [
                'id'                 => $this->orderItem->id,
                'name_variant'       => $this->orderItem->name_variant,
                'attributes_variant' => $this->orderItem->attributes_variant,
            ];
        }

        // Order info
        $orderData = null;
        if ($this->order) {
            $orderData = [
                'id'   => $this->order->id,
                'code' => $this->order->code,
            ];
        }

        // Images collection
        $images = $this->images->map(function ($img) {
            return [
                'id'         => $img->id,
                'image_path' => $img->image_path,
                'image_url'  => str_starts_with($img->image_path, 'http') ? $img->image_path : asset($img->image_path),
            ];
        });

        // Admin replies collection
        $adminReplies = $this->adminReplies->map(function ($reply) {
            return [
                'id'                 => $reply->id,
                'user_id'            => $reply->user_id,
                'user_name'          => $reply->user->fullname ?? 'Admin',
                'reply_text'         => $reply->review_text,
                'created_at'         => $reply->created_at?->format('H:i d/m/Y'),
                'created_at_human'   => $reply->created_at?->diffForHumans(),
            ];
        });

        return [
            'id'                => $this->id,
            'product_id'        => $this->product_id,
            'product'           => $productData,
            'user_id'           => $this->user_id,
            'user'              => $userData,
            'order_id'          => $this->order_id,
            'order'             => $orderData,
            'order_item_id'     => $this->order_item_id,
            'order_item'        => $orderItemData,
            'rating'            => (int) $this->rating,
            'review_text'       => $this->review_text,
            'reason'            => $this->reason,
            'is_active'         => (bool) $this->is_active,
            'status_label'      => $this->is_active ? 'Hiển thị' : 'Đang ẩn',
            'status_badge'      => $this->is_active ? 'emerald' : 'rose',
            'has_replies'       => (bool) $this->has_replies,
            'images'            => $images,
            'admin_replies'     => $adminReplies,
            'replies_count'     => $adminReplies->count(),
            'created_at'        => $this->created_at?->format('H:i d/m/Y'),
            'created_at_human'  => $this->created_at?->diffForHumans(),
            'updated_at'        => $this->updated_at?->format('H:i d/m/Y'),
        ];
    }
}
