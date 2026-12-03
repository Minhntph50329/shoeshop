<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $thumbnailUrl = null;
        if ($this->thumbnail) {
            $thumbnailUrl = str_starts_with($this->thumbnail, 'http')
                ? $this->thumbnail
                : asset($this->thumbnail);
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'thumbnail' => $this->thumbnail,
            'thumbnail_url' => $thumbnailUrl,
            'author_id' => $this->author_id,
            'author_name' => $this->author->fullname ?? 'Admin',
            'category_id' => $this->category_id,
            'category_name' => $this->category->name ?? 'Chưa phân loại',
            'category' => $this->category ? [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ] : null,
            'views' => (int)$this->views,
            'views_fmt' => number_format((int)$this->views),
            'is_active' => (bool)$this->is_active,
            'status_label' => $this->is_active ? 'Xuất bản' : 'Bản nháp / Ẩn',
            'status_badge' => $this->is_active ? 'success' : 'secondary',
            'alow_comments' => (bool)$this->alow_comments,
            'created_at' => $this->created_at ? $this->created_at->format('d/m/Y H:i') : null,
            'created_at_iso' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('d/m/Y H:i') : null,
            'deleted_at' => $this->deleted_at ? $this->deleted_at->format('d/m/Y H:i:s') : null,
        ];
    }
}
