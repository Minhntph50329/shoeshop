<?php

namespace App\Http\Resources\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderStatusResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $colors = Order::statusColors()[$this->id] ?? [
            'bg'     => 'bg-slate-100',
            'text'   => 'text-slate-600',
            'border' => 'border-slate-200'
        ];

        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'color'      => $colors,
            'is_current' => $this->pivot ? (bool) $this->pivot->is_current : null,
            'note'       => $this->pivot ? $this->pivot->note : null,
            'updated_at' => $this->pivot && $this->pivot->updated_at ? $this->pivot->updated_at->toIso8601String() : null,
        ];
    }
}

