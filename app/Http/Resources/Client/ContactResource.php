<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $statusLabels = [
            'pending'  => 'Chờ phản hồi',
            'replied'  => 'Đã phản hồi',
            'resolved' => 'Đã giải quyết',
            'spam'     => 'Spam',
        ];

        $statusColors = [
            'pending'  => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200'],
            'replied'  => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200'],
            'resolved' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200'],
            'spam'     => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200'],
        ];

        $status = $this->status ?? 'pending';

        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'email'         => $this->email,
            'phone'         => $this->phone,
            'message'       => $this->message,
            'reply_message' => $this->reply_message,
            'replied_at'    => $this->replied_at ? $this->replied_at->format('d/m/Y H:i') : null,
            'status'        => $status,
            'status_label'  => $statusLabels[$status] ?? 'Chờ phản hồi',
            'status_colors' => $statusColors[$status] ?? ['bg' => 'bg-slate-50', 'text' => 'text-slate-700', 'border' => 'border-slate-200'],
            'created_at'    => $this->created_at ? $this->created_at->format('d/m/Y H:i') : null,
        ];
    }
}
