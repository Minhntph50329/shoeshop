<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientNewsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $thumbnailUrl = null;
        if ($this->thumbnail) {
            $thumbnailUrl = str_starts_with($this->thumbnail, 'http')
                ? $this->thumbnail
                : asset($this->thumbnail);
        }

        $authorAvatar = null;
        if ($this->author && $this->author->avatar) {
            $authorAvatar = str_starts_with($this->author->avatar, 'http')
                ? $this->author->avatar
                : asset($this->author->avatar);
        }

        // Tạo tóm tắt bài viết tự động
        $summary = mb_substr(trim(strip_tags($this->content ?? '')), 0, 150);
        if (mb_strlen(trim(strip_tags($this->content ?? ''))) > 150) {
            $summary .= '...';
        }

        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'slug'           => $this->slug,
            'summary'        => $summary,
            'content'        => $this->content,
            'thumbnail'      => $this->thumbnail,
            'thumbnail_url'  => $thumbnailUrl,
            'views'          => (int) $this->views,
            'views_fmt'      => number_format((int) $this->views),
            'allow_comments' => (bool) $this->alow_comments,
            'category'       => $this->category ? [
                'id'   => $this->category->id,
                'name' => $this->category->name,
            ] : null,
            'author'         => $this->author ? [
                'id'         => $this->author->id,
                'name'       => $this->author->fullname ?? 'Ban Biên Tập Veloce',
                'avatar_url' => $authorAvatar,
            ] : [
                'id'         => null,
                'name'       => 'Ban Biên Tập Veloce',
                'avatar_url' => null,
            ],
            'comments_count' => $this->relationLoaded('comments')
                ? $this->comments->where('is_active', true)->count()
                : ($this->comments_count ?? 0),
            'created_at'     => $this->created_at ? $this->created_at->format('d/m/Y') : null,
            'created_at_fmt' => $this->created_at ? $this->created_at->format('H:i d/m/Y') : null,
            'created_at_human' => $this->created_at ? $this->created_at->diffForHumans() : null,
            'detail_url'     => route('blog.show', $this->slug ?? $this->id),
        ];
    }
}
