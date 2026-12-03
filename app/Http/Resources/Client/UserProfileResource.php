<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $avatarUrl = null;
        if ($this->avatar) {
            $avatarUrl = str_starts_with($this->avatar, 'http') ? $this->avatar : asset($this->avatar);
        }

        $genderLabel = match ($this->gender) {
            'male'   => 'Nam',
            'female' => 'Nữ',
            'other'  => 'Khác',
            default  => 'Chưa cập nhật',
        };

        $addresses = $this->addresses ? $this->addresses->map(function ($addr) {
            $typeLabel = match ($addr->address_type) {
                'home'   => 'Nhà riêng',
                'office' => 'Văn phòng',
                default  => 'Khác',
            };
            return [
                'id'                 => $addr->id,
                'fullname'           => $addr->fullname,
                'phone_number'       => $addr->phone_number,
                'address'            => $addr->address,
                'province'           => $addr->province,
                'district'           => $addr->district,
                'ward'               => $addr->ward,
                'street'             => $addr->street,
                'address_type'       => $addr->address_type,
                'address_type_label' => $typeLabel,
                'is_default'         => (bool) $addr->is_default,
                'full_address'       => $addr->full_address,
            ];
        }) : [];

        return [
            'id'             => $this->id,
            'fullname'       => $this->fullname,
            'email'          => $this->email,
            'phone_number'   => $this->phone_number,
            'avatar'         => $this->avatar,
            'avatar_url'     => $avatarUrl,
            'gender'         => $this->gender,
            'gender_label'   => $genderLabel,
            'birthday'       => $this->birthday?->format('Y-m-d'),
            'birthday_fmt'   => $this->birthday?->format('d/m/Y'),
            'bank_name'      => $this->bank_name,
            'user_bank_name' => $this->user_bank_name,
            'bank_account'   => $this->bank_account,
            'role'           => $this->role ?? 'client',
            'is_admin'       => method_exists($this->resource, 'isAdmin') ? $this->isAdmin() : false,
            'status'         => $this->status ?? 'active',
            'status_label'   => $this->status === 'active' ? 'Hoạt động' : 'Đã khóa',
            'addresses'      => $addresses,
            'created_at'     => $this->created_at?->toIso8601String(),
            'created_at_fmt' => $this->created_at?->format('d/m/Y H:i'),
        ];
    }
}
