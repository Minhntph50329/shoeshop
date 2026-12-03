<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StaffResource extends JsonResource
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

        $primaryRole = $this->relationLoaded('roles') && $this->roles->isNotEmpty()
            ? $this->roles->first()->name
            : ($this->roles()->first()?->name ?? $this->role ?? 'Staff');

        $roleLabel = match ($primaryRole) {
            'Super Admin' => 'Super Admin',
            'Admin'       => 'Admin',
            'Staff'       => 'Nhân viên',
            default       => $primaryRole,
        };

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
            'role'           => $primaryRole,
            'role_label'     => $roleLabel,
            'roles'          => $this->relationLoaded('roles') ? $this->roles->pluck('name')->values() : [$primaryRole],
            'status'         => $this->status ?? 'active',
            'status_label'   => $this->status === 'active' ? 'Hoạt động' : 'Đã khóa',
            'reason_lock'    => $this->reason_lock,
            'bank_name'      => $this->bank_name,
            'user_bank_name' => $this->user_bank_name,
            'bank_account'   => $this->bank_account,
            'addresses'      => CustomerAddressResource::collection($this->whenLoaded('addresses')),
            'created_at'     => $this->created_at?->toIso8601String(),
            'created_at_fmt' => $this->created_at?->format('d/m/Y H:i'),
            'updated_at'     => $this->updated_at?->toIso8601String(),
            'deleted_at'     => $this->deleted_at?->toIso8601String(),
            'deleted_at_fmt' => $this->deleted_at?->format('d/m/Y H:i:s'),
        ];
    }
}
