<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ClientReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $fullname = $this->user->fullname ?? 'Khách hàng';
        $isMine   = Auth::check() && $this->user_id === Auth::id();

        // Ẩn tên khách hàng bảo mật (trừ khi là chính mình)
        if ($isMine) {
            $displayName = $fullname . ' (Bạn)';
        } else {
            $displayName = mb_strlen($fullname) > 2
                ? mb_substr($fullname, 0, 1) . str_repeat('*', mb_strlen($fullname) - 2) . mb_substr($fullname, -1)
                : mb_substr($fullname, 0, 1) . '*';
        }

        $avatar = null;
        if ($this->user && $this->user->avatar) {
            $avatar = str_starts_with($this->user->avatar, 'http') ? $this->user->avatar : asset($this->user->avatar);
        }

        // Images
        $images = $this->images->map(function ($img) {
            $path = $img->image_path;
            $url  = str_starts_with($path, 'http') ? $path : asset($path);
            return [
                'id'         => $img->id,
                'image_path' => $path,
                'image_url'  => $url,
            ];
        });

        // Admin/Shop Replies
        $replies = $this->replies->map(function ($reply) {
            return [
                'id'               => $reply->id,
                'user_name'        => $reply->user->fullname ?? 'Cửa hàng Veloce',
                'reply_text'       => $reply->review_text,
                'created_at'       => $reply->created_at?->format('H:i d/m/Y'),
                'created_at_human' => $reply->created_at?->diffForHumans(),
            ];
        });

        // Order item variant info
        $variantText = null;
        if ($this->orderItem) {
            if ($this->orderItem->name_variant) {
                $variantText = $this->orderItem->name_variant . ': ' . $this->orderItem->attributes_variant;
            } elseif ($this->orderItem->attributes_variant) {
                $variantText = $this->orderItem->attributes_variant;
            }
        }

        return [
            'id'               => $this->id,
            'product_id'       => $this->product_id,
            'rating'           => (int) $this->rating,
            'review_text'      => $this->review_text,
            'is_active'        => (bool) $this->is_active,
            'is_mine'          => $isMine,
            'can_edit'         => $isMine,
            'can_delete'       => $isMine,
            'user'             => [
                'id'           => $this->user_id,
                'display_name' => $displayName,
                'avatar_url'   => $avatar,
                'initial'      => mb_strtoupper(mb_substr($fullname, 0, 1)),
            ],
            'variant'          => $variantText,
            'images'           => $images,
            'replies'          => $replies,
            'replies_count'    => $replies->count(),
            'created_at'       => $this->created_at?->format('H:i d/m/Y'),
            'created_at_human' => $this->created_at?->diffForHumans(),
            'updated_at'       => $this->updated_at?->format('H:i d/m/Y'),
        ];
    }
}
