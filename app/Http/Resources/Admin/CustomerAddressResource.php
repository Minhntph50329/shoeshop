<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerAddressResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'fullname'     => $this->fullname,
            'phone_number' => $this->phone_number,
            'email'        => $this->email,
            'address'      => $this->address,
            'street'       => $this->street,
            'ward'         => $this->ward,
            'district'     => $this->district,
            'province'     => $this->province,
            'full_address' => $this->full_address,
            'address_type' => $this->address_type,
            'is_default'   => (bool) $this->is_default,
            'created_at'   => $this->created_at?->toIso8601String(),
        ];
    }
}

