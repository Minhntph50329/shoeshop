<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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

        return [
            'id'                => $this->id,
            'fullname'          => $this->fullname,
            'email'             => $this->email,
            'phone_number'      => $this->phone_number,
            'avatar'            => $this->avatar,
            'avatar_url'        => $avatarUrl,
            'gender'            => $this->gender,
            'gender_label'      => $genderLabel,
            'birthday'          => $this->birthday?->format('Y-m-d'),
            'birthday_fmt'      => $this->birthday?->format('d/m/Y'),
            'role'              => $this->role ?? 'client',
            'is_admin'          => method_exists($this->resource, 'isAdmin') ? $this->isAdmin() : false,
            'status'            => $this->status ?? 'active',
            'status_label'      => $this->status === 'active' ? 'Hoạt động' : 'Đã khóa',
            'email_verified'    => !is_null($this->email_verified_at),
            'email_verified_at' => $this->email_verified_at?->toIso8601String(),
            'created_at'        => $this->created_at?->toIso8601String(),
            'created_at_fmt'    => $this->created_at?->format('d/m/Y H:i'),
        ];
    }
}
