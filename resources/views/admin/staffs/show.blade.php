@extends('layouts.admin')

@section('title', 'Chi tiết nhân sự - Veloce Admin')
@section('page_title', 'Hồ sơ nhân sự')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    @php
        $currentUser = auth()->user();
        $isCurrentUser = ($currentUser->id === $staff->id);
        $targetRole = $staff->roles->first()->name ?? $staff->role ?? 'Staff';

        $canEditUser = false;
        if ($currentUser->hasRole('Super Admin')) {
            $canEditUser = true;
        } elseif ($currentUser->hasRole('Admin')) {
            if ($isCurrentUser || !in_array($targetRole, ['Super Admin', 'Admin'])) {
                $canEditUser = true;
            }
        }
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#D97745] mb-1">Quản lý nhân sự</p>
            <h2 class="text-xl font-bold text-[#171717]">Hồ sơ nhân sự #{{ $staff->id }}</h2>
            <p class="text-sm text-[#737373] mt-1">Thông tin cá nhân, quyền truy cập và tài khoản ngân hàng</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($canEditUser)
                <a href="{{ route('admin.staffs.edit', $staff->id) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#D97745] hover:bg-[#C56838] text-white rounded-lg text-xs font-semibold transition">
                    <i data-lucide="edit-3" class="w-4 h-4"></i> Chỉnh sửa
                </a>
            @endif
            <a href="{{ route('admin.staffs.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-[#F5F5F2] text-[#404040] border border-[#EAEAE7] rounded-lg text-xs font-semibold transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white p-6 rounded-xl border border-[#EAEAE7] space-y-5 flex flex-col items-center text-center">
            @if($staff->avatar)
                <img src="{{ asset($staff->avatar) }}" alt="{{ $staff->fullname }}" class="w-24 h-24 rounded-2xl object-cover border border-[#EAEAE7]">
            @else
                <div class="w-24 h-24 rounded-2xl bg-[#F4E8E1] text-[#B9653B] font-bold flex items-center justify-center text-3xl uppercase border border-[#EBD7CA]">
                    {{ substr($staff->fullname ?? $staff->email, 0, 1) }}
                </div>
            @endif

            <div class="min-w-0 w-full">
                <h3 class="text-lg font-bold text-[#171717] break-words">{{ $staff->fullname ?? 'Chưa cập nhật tên' }}</h3>
                <p class="text-xs text-[#737373] break-all mt-1">{{ $staff->email }}</p>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-2">
                @if($targetRole === 'Super Admin')
                    <span class="px-3 py-1 bg-[#FCE8E6] text-[#A33B32] rounded-full text-[11px] font-semibold inline-flex items-center gap-1.5">
                        <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i> Super Admin
                    </span>
                @elseif($targetRole === 'Admin')
                    <span class="px-3 py-1 bg-[#F1EAF7] text-[#704A91] rounded-full text-[11px] font-semibold inline-flex items-center gap-1.5">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Admin (Quản trị)
                    </span>
                @else
                    <span class="px-3 py-1 bg-[#EAF2F5] text-[#426B7A] rounded-full text-[11px] font-semibold inline-flex items-center gap-1.5">
                        <i data-lucide="user-check" class="w-3.5 h-3.5"></i> Nhân viên (Staff)
                    </span>
                @endif

                @if($staff->status === 'active')
                    <span class="px-3 py-1 bg-[#EAF3EC] text-[#477451] rounded-full text-[11px] font-semibold">Hoạt động</span>
                @else
                    <span class="px-3 py-1 bg-[#FCE8E6] text-[#A33B32] rounded-full text-[11px] font-semibold">Đã khóa</span>
                @endif
            </div>

            @if($staff->status === 'locked' && $staff->reason_lock)
                <div class="w-full p-3 bg-[#FDF2F0] border border-[#F2D9D4] rounded-lg text-left space-y-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#A33B32] block">Lý do khóa</span>
                    <p class="text-xs text-[#8F453D] leading-relaxed">{{ $staff->reason_lock }}</p>
                </div>
            @endif
        </div>

        <div class="md:col-span-2 bg-white p-6 rounded-xl border border-[#EAEAE7] space-y-5">
            <div class="flex items-center gap-2 border-b border-[#EAEAE7] pb-3">
                <i data-lucide="user-round" class="w-4 h-4 text-[#D97745]"></i>
                <h3 class="text-xs font-bold text-[#262626] uppercase tracking-[0.12em]">Thông tin chi tiết</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="p-3.5 bg-[#FAFAF8] rounded-lg space-y-1.5">
                    <span class="text-[#858585] font-medium block">Số điện thoại</span>
                    <span class="font-semibold text-[#262626]">{{ $staff->phone_number ?? 'Chưa cập nhật' }}</span>
                </div>
                <div class="p-3.5 bg-[#FAFAF8] rounded-lg space-y-1.5">
                    <span class="text-[#858585] font-medium block">Giới tính</span>
                    <span class="font-semibold text-[#262626]">
                        @if($staff->gender === 'male') Nam
                        @elseif($staff->gender === 'female') Nữ
                        @elseif($staff->gender === 'other') Khác
                        @else Chưa cập nhật @endif
                    </span>
                </div>
                <div class="p-3.5 bg-[#FAFAF8] rounded-lg space-y-1.5">
                    <span class="text-[#858585] font-medium block">Ngày sinh</span>
                    <span class="font-semibold text-[#262626]">{{ $staff->birthday ? $staff->birthday->format('d/m/Y') : 'Chưa cập nhật' }}</span>
                </div>
                <div class="p-3.5 bg-[#FAFAF8] rounded-lg space-y-1.5">
                    <span class="text-[#858585] font-medium block">Ngày tạo tài khoản</span>
                    <span class="font-semibold text-[#262626]">{{ $staff->created_at ? $staff->created_at->format('d/m/Y H:i:s') : 'N/A' }}</span>
                </div>
            </div>

            <div class="pt-1">
                <div class="flex items-center gap-2 mb-3">
                    <i data-lucide="landmark" class="w-4 h-4 text-[#D97745]"></i>
                    <h4 class="text-xs font-bold text-[#262626] uppercase tracking-[0.12em]">Tài khoản ngân hàng</h4>
                    <span class="text-[10px] text-[#858585]">Nhận lương</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div class="p-3.5 border border-[#EAEAE7] rounded-lg space-y-1.5 min-w-0">
                        <span class="text-[#858585] block text-[11px]">Ngân hàng</span>
                        <span class="font-semibold text-[#262626] break-words">{{ $staff->bank_name ?? 'N/A' }}</span>
                    </div>
                    <div class="p-3.5 border border-[#EAEAE7] rounded-lg space-y-1.5 min-w-0">
                        <span class="text-[#858585] block text-[11px]">Chủ tài khoản</span>
                        <span class="font-semibold text-[#262626] break-words">{{ $staff->user_bank_name ?? 'N/A' }}</span>
                    </div>
                    <div class="p-3.5 border border-[#EAEAE7] rounded-lg space-y-1.5 min-w-0">
                        <span class="text-[#858585] block text-[11px]">Số tài khoản</span>
                        <span class="font-semibold text-[#B9653B] break-all">{{ $staff->bank_account ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($staff->addresses && $staff->addresses->count() > 0)
        <div class="bg-white p-6 rounded-xl border border-[#EAEAE7] space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-[#EAEAE7] pb-3">
                <div class="flex items-center gap-2">
                    <i data-lucide="map-pin" class="w-4 h-4 text-[#D97745]"></i>
                    <h3 class="text-xs font-bold text-[#262626] uppercase tracking-[0.12em]">Danh sách địa chỉ</h3>
                </div>
                <span class="self-start sm:self-auto px-2.5 py-1 bg-[#F4E8E1] text-[#A85D3A] rounded-md text-[11px] font-semibold">{{ $staff->addresses->count() }} địa chỉ</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($staff->addresses as $addr)
                    <div class="p-4 rounded-lg relative space-y-2 {{ $addr->is_default ? 'border border-[#D97745] bg-[#FCF7F3]' : 'border border-[#EAEAE7] bg-white' }}">
                        @if($addr->is_default)
                            <span class="absolute top-3 right-3 px-2 py-1 bg-[#D97745] text-white rounded text-[10px] font-semibold">Mặc định</span>
                        @endif
                        <div class="flex items-center gap-2 pr-16">
                            <i data-lucide="map-pin" class="w-4 h-4 text-[#D97745] shrink-0"></i>
                            <span class="font-semibold text-xs text-[#262626]">{{ $addr->fullname ?? $staff->fullname }}</span>
                        </div>
                        <p class="text-xs text-[#737373]">{{ $addr->phone_number ?? $staff->phone_number }}</p>
                        <p class="text-xs text-[#404040] leading-relaxed">{{ $addr->address }}</p>
                        <div class="text-[11px] text-[#858585] pt-2 border-t border-[#EAEAE7]">
                            {{ $addr->ward ? $addr->ward . ', ' : '' }}{{ $addr->district ? $addr->district . ', ' : '' }}{{ $addr->province }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
