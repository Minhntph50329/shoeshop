<?php

namespace App\Http\Resources\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VoucherResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $now = now();
        $isExpired = $this->end_date && $this->end_date < $now;
        $isUpcoming = $this->start_date && $this->start_date > $now;
        $isUsedUp = $this->usage_limit !== null && $this->usage_count >= $this->usage_limit;
        $isValid = $this->isValid();

        $statusLabel = 'Khả dụng';
        $statusBadge = 'success';

        if (!$this->is_active) {
            $statusLabel = 'Đã khóa';
            $statusBadge = 'danger';
        } elseif ($isExpired) {
            $statusLabel = 'Đã hết hạn';
            $statusBadge = 'danger';
        } elseif ($isUsedUp) {
            $statusLabel = 'Hết lượt dùng';
            $statusBadge = 'warning';
        } elseif ($isUpcoming) {
            $statusLabel = 'Chưa diễn ra';
            $statusBadge = 'info';
        }

        $formattedDiscount = $this->discount_type === 'percent'
            ? rtrim(rtrim(number_format((float)$this->discount_value, 2), '0'), '.') . '%'
            : number_format((float)$this->discount_value, 0, ',', '.') . ' đ';

        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->title,
            'description' => $this->description,
            'discount_type' => $this->discount_type,
            'discount_type_text' => $this->discount_type === 'percent' ? 'Giảm theo %' : 'Giảm số tiền cố định',
            'discount_value' => (float)$this->discount_value,
            'discount_value_fmt' => $formattedDiscount,
            'usage_limit' => $this->usage_limit,
            'usage_count' => (int)$this->usage_count,
            'usage_remaining' => $this->usage_limit !== null ? max(0, $this->usage_limit - $this->usage_count) : null,
            'is_active' => (bool)$this->is_active,
            'is_notified' => (bool)$this->is_notified,
            'start_date' => $this->start_date ? $this->start_date->toIso8601String() : null,
            'end_date' => $this->end_date ? $this->end_date->toIso8601String() : null,
            'start_date_fmt' => $this->start_date ? $this->start_date->format('d/m/Y H:i') : null,
            'end_date_fmt' => $this->end_date ? $this->end_date->format('d/m/Y H:i') : null,
            'start_date_input' => $this->start_date ? $this->start_date->format('Y-m-d\TH:i') : null,
            'end_date_input' => $this->end_date ? $this->end_date->format('Y-m-d\TH:i') : null,
            'is_valid' => $isValid,
            'status_label' => $statusLabel,
            'status_badge' => $statusBadge,
            'created_at' => $this->created_at ? $this->created_at->format('d/m/Y H:i:s') : null,
            'deleted_at' => $this->deleted_at ? $this->deleted_at->format('d/m/Y H:i:s') : null,
        ];
    }
}
