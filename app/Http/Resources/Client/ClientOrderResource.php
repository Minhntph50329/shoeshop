<?php

namespace App\Http\Resources\Client;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $cs = $this->statuses->first();
        $csId = $cs ? (int) $cs->id : null;
        $colors = Order::statusColors()[$csId] ?? ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'border' => 'border-slate-200'];
        $firstItem = $this->items->first();

        $img = null;
        if ($firstItem) {
            if ($firstItem->productVariant && $firstItem->productVariant->image) {
                $img = asset($firstItem->productVariant->image);
            } elseif ($firstItem->product && $firstItem->product->image) {
                $img = asset($firstItem->product->image);
            } elseif ($firstItem->product && $firstItem->product->images && $firstItem->product->images->first()) {
                $img = asset('storage/' . $firstItem->product->images->first()->url);
            }
        }

        $data = [
            'id'                  => $this->id,
            'code'                => $this->code,
            'created_at'          => $this->created_at->format('d/m/Y H:i'),
            'created_at_raw'      => $this->created_at->toIso8601String(),
            'cancelled_at'        => $this->cancelled_at ? $this->cancelled_at->format('d/m/Y H:i') : null,
            'cancel_reason'       => $this->cancel_reason,
            'status_id'           => $csId,
            'status_name'         => $cs ? $cs->name : 'Không xác định',
            'status_colors'       => $colors,
            'is_paid'             => (bool) $this->is_paid,
            'payment_name'        => $this->payment->name ?? 'N/A',
            'payment_id'          => $this->payment_id,
            'shipping_type'       => $this->shipping_type,
            'shipping_fee'        => (float) $this->shipping_fee,
            'shipping_fee_fmt'    => format_price($this->shipping_fee),
            'total_amount'        => (float) $this->total_amount,
            'total_amount_fmt'    => format_price($this->total_amount),
            'discount_amount'     => (float) $this->discount_amount,
            'discount_amount_fmt' => format_price($this->discount_amount),
            'grand_total'         => (float) $this->grand_total,
            'grand_total_fmt'     => format_price($this->grand_total),
            'coupon_code'         => $this->coupon ? $this->coupon->code : null,
            'items_count'         => $this->items->sum('quantity'),
            'more_items'          => max(0, $this->items->count() - 1),
            'first_item_name'     => $firstItem ? $firstItem->name : null,
            'first_item_variant'  => ($firstItem && $firstItem->name_variant)
                ? $firstItem->name_variant . ': ' . $firstItem->attributes_variant
                : null,
            'first_item_image'    => $img,
            'can_cancel'          => $csId === 1,
            'can_confirm'         => $csId === 4,
        ];

        // Nếu load chi tiết
        if ($this->relationLoaded('statusHistories')) {
            $allColors = Order::statusColors();
            $data['fullname']      = $this->fullname;
            $data['email']         = $this->email;
            $data['phone_number']  = $this->phone_number;
            $data['address']       = $this->address;
            $data['note']          = $this->note;
            $data['cancel_note']   = $this->cancel_note;
            $data['img_refunded']  = $this->img_refunded_money ? asset('storage/' . $this->img_refunded_money) : null;
            $data['items']         = $this->items->map(function ($item) {
                $itemImg = null;
                if ($item->productVariant && $item->productVariant->image) {
                    $itemImg = asset($item->productVariant->image);
                } elseif ($item->product && $item->product->image) {
                    $itemImg = asset($item->product->image);
                } elseif ($item->product && $item->product->images && $item->product->images->first()) {
                    $itemImg = asset('storage/' . $item->product->images->first()->url);
                }

                return [
                    'id'                 => $item->id,
                    'product_id'         => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'name'               => $item->name,
                    'name_variant'       => $item->name_variant,
                    'attributes_variant' => $item->attributes_variant,
                    'quantity'           => $item->quantity,
                    'price'              => (float) $item->effective_price,
                    'price_fmt'          => format_price($item->effective_price),
                    'line_total'         => (float) $item->line_total,
                    'line_total_fmt'     => format_price($item->line_total),
                    'image'              => $itemImg,
                    'has_review'         => $item->relationLoaded('review') ? ($item->review !== null) : false,
                    'product_url'        => $item->product_id ? url('/products/' . $item->product_id) : null,
                ];
            });

            $data['status_histories'] = $this->statusHistories ? $this->statusHistories->map(function ($h) use ($allColors) {
                $c = $allColors[$h->order_status_id] ?? ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'border' => 'border-slate-200'];
                return [
                    'status_id'   => $h->order_status_id,
                    'status_name' => $h->status ? $h->status->name : '',
                    'note'        => $h->note,
                    'created_at'  => $h->created_at ? $h->created_at->format('d/m/Y H:i') : null,
                    'colors'      => $c,
                ];
            }) : [];

            if ($this->relationLoaded('paymentLogs') && $this->paymentLogs) {
                $data['payment_logs'] = $this->paymentLogs->map(fn($l) => [
                    'amount'     => format_price($l->amount ?? 0),
                    'status'     => $l->status ?? '',
                    'created_at' => $l->created_at ? $l->created_at->format('d/m/Y H:i') : null,
                ]);
            }

            if ($this->relationLoaded('refunds') && $this->refunds) {
                $data['has_refund'] = $this->refunds->whereIn('status', ['pending', 'approved', 'completed'])->isNotEmpty();
                $data['refund_url'] = url('/my-orders/' . $this->id . '/refund');
            }
        }

        return $data;
    }
}
