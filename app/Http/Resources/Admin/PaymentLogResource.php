<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'order_id'       => $this->order_id,
            'txn_ref'        => $this->txn_ref,
            'response_code'  => $this->response_code,
            'is_success'     => $this->response_code === '00',
            'transaction_no' => $this->transaction_no,
            'amount'         => (float) $this->amount,
            'bank_code'      => $this->bank_code,
            'created_at'     => $this->created_at?->toIso8601String(),
        ];
    }
}

