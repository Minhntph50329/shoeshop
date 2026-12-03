<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $imageUrl = null;
        if ($this->image) {
            $imageUrl = str_starts_with($this->image, 'http')
                ? $this->image
                : asset($this->image);
        }

        $positionTextMap = [
            'home_hero' => 'Trang chủ - Hero Slider',
            'home_sidebar' => 'Trang chủ - Sidebar Banner',
            'shop_top' => 'Trang Cửa hàng - Top Banner',
        ];

        $pos = $this->poisition ?? 'home_hero';
        $positionText = $positionTextMap[$pos] ?? ucfirst(str_replace('_', ' ', $pos));

        return [
            'id' => $this->id,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'image' => $this->image,
            'image_url' => $imageUrl,
            'link' => $this->link,
            'poisition' => $pos,
            'position' => $pos,
            'position_text' => $positionText,
            'sort_order' => (int)$this->sort_order,
            'is_active' => (bool)$this->is_active,
            'status_label' => $this->is_active ? 'Hiển thị' : 'Ẩn',
            'status_badge' => $this->is_active ? 'success' : 'secondary',
            'created_at' => $this->created_at ? $this->created_at->format('d/m/Y H:i') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('d/m/Y H:i') : null,
            'deleted_at' => $this->deleted_at ? $this->deleted_at->format('d/m/Y H:i:s') : null,
        ];
    }
}
