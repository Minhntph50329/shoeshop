<?php

namespace App\Http\Resources\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $currentStatus = $this->getCurrentStatus();
        $statusColors = Order::statusColors();
        $colorInfo = ($currentStatus && isset($statusColors[$currentStatus->id]))
            ? $statusColors[$currentStatus->id]
            : ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'border' => 'border-slate-200'];

        return [
            'id'              => $this->id,
            'code'            => $this->code,
            'created_at'      => $this->created_at?->toIso8601String(),
            'created_at_fmt'  => $this->created_at?->format('d/m/Y H:i'),
            'total_amount'    => (float) $this->total_amount,
            'discount_amount' => (float) $this->discount_amount,
            'shipping_fee'    => (float) $this->shipping_fee,
            'grand_total'     => (float) ($this->grand_total ?? (($this->total_amount - $this->discount_amount) + $this->shipping_fee)),
            'is_paid'         => (bool) $this->is_paid,
            'payment_name'    => $this->payment?->name ?? 'N/A',
            'status'          => $currentStatus ? [
                'id'     => $currentStatus->id,
                'name'   => $currentStatus->name,
                'colors' => $colorInfo,
            ] : null,
            'items_count'     => $this->items?->count() ?? 0,
        ];
    }
}

