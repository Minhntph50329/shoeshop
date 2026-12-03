<?php

namespace App\Http\Resources\Admin;

use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RefundResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $statusLabels = Refund::statusLabels();
        $statusColors = Refund::statusColors();
        $colorInfo = $statusColors[$this->status] ?? ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'border' => 'border-slate-200'];

        $reasonImageUrl = null;
        if ($this->reason_image) {
            $reasonImageUrl = str_starts_with($this->reason_image, 'http')
                ? $this->reason_image
                : asset('storage/' . $this->reason_image);
        }

        $proofRefundImageUrl = null;
        if ($this->order && $this->order->img_refunded_money) {
            $path = $this->order->img_refunded_money;
            $proofRefundImageUrl = str_starts_with($path, 'http')
                ? $path
                : asset('storage/' . $path);
        }

        return [
            'id'                     => $this->id,
            'order_id'               => $this->order_id,
            'order_code'             => $this->order?->code ?? 'N/A',
            'order_created_at_fmt'   => $this->order?->created_at?->format('d/m/Y H:i'),
            'user_id'                => $this->user_id,
            'customer_name'          => $this->user?->fullname ?? 'N/A',
            'customer_email'         => $this->user?->email ?? 'N/A',
            'customer_phone'         => $this->order?->phone_number ?? ($this->user?->phone_number ?? 'N/A'),
            'total_amount'           => (float) $this->total_amount,
            'bank_account'           => $this->bank_account,
            'user_bank_name'         => $this->user_bank_name,
            'bank_name'              => $this->bank_name,
            'reason'                 => $this->reason,
            'aadmin_reason'          => $this->aadmin_reason,
            'reason_image'           => $this->reason_image,
            'reason_image_url'       => $reasonImageUrl,
            'img_refunded_money_url' => $proofRefundImageUrl,
            'status'                 => $this->status,
            'status_label'           => $statusLabels[$this->status] ?? $this->status,
            'status_colors'          => $colorInfo,
            'is_send_money'          => (bool) $this->is_send_money,
            'items_count'            => $this->items?->count() ?? 0,
            'items'                  => RefundItemResource::collection($this->whenLoaded('items')),
            'created_at'             => $this->created_at?->toIso8601String(),
            'created_at_fmt'         => $this->created_at?->format('H:i d/m/Y'),
            'updated_at'             => $this->updated_at?->toIso8601String(),
        ];
    }
}
