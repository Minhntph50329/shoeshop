<?php

namespace App\Http\Resources\Admin;

use App\Models\Order;
use App\Models\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Get current status
        $currentStatus = $this->getCurrentStatus();
        $currentStatusData = null;
        if ($currentStatus) {
            $colors = Order::statusColors()[$currentStatus->id] ?? [
                'bg'     => 'bg-slate-100',
                'text'   => 'text-slate-600',
                'border' => 'border-slate-200'
            ];
            $currentStatusData = [
                'id'         => $currentStatus->id,
                'name'       => $currentStatus->name,
                'color'      => $colors,
                'note'       => $currentStatus->pivot ? $currentStatus->pivot->note : null,
                'updated_at' => $currentStatus->pivot && $currentStatus->pivot->updated_at ? $currentStatus->pivot->updated_at->toIso8601String() : null,
            ];
        }

        // Allowed next transitions
        $currentStatusId = $currentStatus ? (int) $currentStatus->id : null;
        $allowedNextStatusIds = $currentStatusId ? (Order::getTransitionMap()[$currentStatusId] ?? []) : [1];

        return [
            'id'                     => $this->id,
            'code'                   => $this->code,
            'user_id'                => $this->user_id,
            'user'                   => $this->whenLoaded('user', function () {
                return $this->user ? [
                    'id'       => $this->user->id,
                    'fullname' => $this->user->fullname,
                    'email'    => $this->user->email,
                    'phone'    => $this->user->phone,
                ] : null;
            }),
            'fullname'               => $this->fullname,
            'email'                  => $this->email,
            'phone_number'           => $this->phone_number,
            'address'                => $this->address,
            'note'                   => $this->note,
            'shipping_type'          => $this->shipping_type,
            'shipping_fee'           => (float) $this->shipping_fee,
            'total_amount'           => (float) $this->total_amount,
            'discount_amount'        => (float) $this->discount_amount,
            'grand_total'            => (float) $this->grand_total,
            'is_paid'                => (bool) $this->is_paid,
            'payment_id'             => $this->payment_id,
            'payment_name'           => $this->payment ? $this->payment->name : null,
            'coupon_id'              => $this->coupon_id,
            'coupon_code'            => $this->coupon ? $this->coupon->code : null,
            'cancel_reason'          => $this->cancel_reason,
            'cancel_note'            => $this->cancel_note,
            'cancelled_at'           => $this->cancelled_at?->toIso8601String(),
            'current_status'         => $currentStatusData,
            'allowed_next_status_ids'=> $allowedNextStatusIds,
            'items_count'            => $this->whenCounted('items'),
            'items'                  => OrderItemResource::collection($this->whenLoaded('items')),
            'status_histories'       => OrderStatusHistoryResource::collection(
                $this->whenLoaded('statusHistories', function () {
                    return $this->statusHistories->sortByDesc('created_at');
                })
            ),
            'payment_logs'           => PaymentLogResource::collection($this->whenLoaded('paymentLogs')),
            'created_at'             => $this->created_at?->toIso8601String(),
            'updated_at'             => $this->updated_at?->toIso8601String(),
        ];
    }
}

