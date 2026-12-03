<?php

namespace App\Http\Resources\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderStatusHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $colors = Order::statusColors()[$this->order_status_id] ?? [
            'bg'     => 'bg-slate-100',
            'text'   => 'text-slate-600',
            'border' => 'border-slate-200'
        ];

        return [
            'id'              => $this->id,
            'order_id'        => $this->order_id,
            'order_status_id' => $this->order_status_id,
            'status_name'     => $this->status ? $this->status->name : null,
            'color'           => $colors,
            'modifier_id'     => $this->modifier_id,
            'modifier_name'   => $this->modifier ? ($this->modifier->fullname ?? $this->modifier->email) : 'Hệ thống',
            'note'            => $this->note,
            'is_current'      => (bool) $this->is_current,
            'created_at'      => $this->created_at?->toIso8601String(),
        ];
    }
}

