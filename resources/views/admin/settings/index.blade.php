@extends('layouts.admin')

@section('title', 'Cấu hình hệ thống - Veloce')
@section('page_title', 'Cài đặt hệ thống')

@section('content')
<div class="w-full max-w-full space-y-3.5 overflow-x-hidden">
    <!-- Top Section: Breadcrumb & Title -->
    <div class="min-w-0">
        <div class="flex flex-wrap items-center gap-1 text-[10px] font-semibold tracking-wider text-[#D97745] uppercase">
            <span>VELOCE</span>
            <span>/</span>
            <span>HỆ THỐNG</span>
        </div>
        <h2 class="mt-0.5 text-lg font-bold tracking-tight text-[#171717]">Cài đặt hệ thống</h2>
        <p class="text-xs text-[#737373]">Quản lý và cấu hình các thiết lập vận hành của hệ thống Veloce.</p>
    </div>

    <!-- Settings Cards Grid -->
    <div class="grid grid-cols-1 gap-3.5 lg:grid-cols-2">

        {{-- Card 1: Website --}}
        <a href="{{ route('admin.settings.website') }}" class="group flex items-start gap-3.5 rounded-lg border border-[#EAEAE7] bg-white p-5 transition-colors hover:border-[#D97745] hover:bg-[#FAFAF8]/50">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[#737373] transition-colors group-hover:border-[#D97745]/30 group-hover:bg-[#FDF6F2] group-hover:text-[#D97745]">
                <i data-lucide="globe" class="h-4 w-4"></i>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-sm font-semibold text-[#171717] transition-colors group-hover:text-[#D97745]">Website</h3>
                <p class="mt-0.5 text-xs text-[#737373]">Quản lý thông tin, nhận diện và trạng thái hoạt động của website.</p>
            </div>
            <div class="mt-1 shrink-0 text-[#737373] transition-transform group-hover:translate-x-0.5 group-hover:text-[#D97745]">
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
        </a>

        {{-- Card 2: Bán hàng --}}
        <a href="{{ route('admin.settings.store') }}" class="group flex items-start gap-3.5 rounded-lg border border-[#EAEAE7] bg-white p-5 transition-colors hover:border-[#D97745] hover:bg-[#FAFAF8]/50">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[#737373] transition-colors group-hover:border-[#D97745]/30 group-hover:bg-[#FDF6F2] group-hover:text-[#D97745]">
                <i data-lucide="shopping-cart" class="h-4 w-4"></i>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-sm font-semibold text-[#171717] transition-colors group-hover:text-[#D97745]">Bán hàng</h3>
                <p class="mt-0.5 text-xs text-[#737373]">Cấu hình sản phẩm, đơn hàng và các quy tắc bán hàng.</p>
            </div>
            <div class="mt-1 shrink-0 text-[#737373] transition-transform group-hover:translate-x-0.5 group-hover:text-[#D97745]">
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
        </a>

        {{-- Card 3: Thanh toán --}}
        <a href="{{ route('admin.settings.payment') }}" class="group flex items-start gap-3.5 rounded-lg border border-[#EAEAE7] bg-white p-5 transition-colors hover:border-[#D97745] hover:bg-[#FAFAF8]/50">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[#737373] transition-colors group-hover:border-[#D97745]/30 group-hover:bg-[#FDF6F2] group-hover:text-[#D97745]">
                <i data-lucide="credit-card" class="h-4 w-4"></i>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-sm font-semibold text-[#171717] transition-colors group-hover:text-[#D97745]">Thanh toán</h3>
                <p class="mt-0.5 text-xs text-[#737373]">Quản lý các phương thức thanh toán và cổng giao dịch của Veloce.</p>
            </div>
            <div class="mt-1 shrink-0 text-[#737373] transition-transform group-hover:translate-x-0.5 group-hover:text-[#D97745]">
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
        </a>

        {{-- Card 4: Vận chuyển --}}
        <a href="{{ route('admin.settings.shipping') }}" class="group flex items-start gap-3.5 rounded-lg border border-[#EAEAE7] bg-white p-5 transition-colors hover:border-[#D97745] hover:bg-[#FAFAF8]/50">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[#737373] transition-colors group-hover:border-[#D97745]/30 group-hover:bg-[#FDF6F2] group-hover:text-[#D97745]">
                <i data-lucide="truck" class="h-4 w-4"></i>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-sm font-semibold text-[#171717] transition-colors group-hover:text-[#D97745]">Vận chuyển</h3>
                <p class="mt-0.5 text-xs text-[#737373]">Cấu hình phí vận chuyển, đối tác và chính sách giao hàng.</p>
            </div>
            <div class="mt-1 shrink-0 text-[#737373] transition-transform group-hover:translate-x-0.5 group-hover:text-[#D97745]">
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
        </a>

        {{-- Card 5: Thông báo --}}
        <a href="{{ route('admin.settings.notification') }}" class="group flex items-start gap-3.5 rounded-lg border border-[#EAEAE7] bg-white p-5 transition-colors hover:border-[#D97745] hover:bg-[#FAFAF8]/50">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[#737373] transition-colors group-hover:border-[#D97745]/30 group-hover:bg-[#FDF6F2] group-hover:text-[#D97745]">
                <i data-lucide="bell" class="h-4 w-4"></i>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-sm font-semibold text-[#171717] transition-colors group-hover:text-[#D97745]">Thông báo</h3>
                <p class="mt-0.5 text-xs text-[#737373]">Quản lý các loại thông báo và cảnh báo dành cho Admin.</p>
            </div>
            <div class="mt-1 shrink-0 text-[#737373] transition-transform group-hover:translate-x-0.5 group-hover:text-[#D97745]">
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
        </a>

        {{-- Card 6: Tài khoản & bảo mật --}}
        <a href="{{ route('admin.settings.account') }}" class="group flex items-start gap-3.5 rounded-lg border border-[#EAEAE7] bg-white p-5 transition-colors hover:border-[#D97745] hover:bg-[#FAFAF8]/50">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[#737373] transition-colors group-hover:border-[#D97745]/30 group-hover:bg-[#FDF6F2] group-hover:text-[#D97745]">
                <i data-lucide="shield" class="h-4 w-4"></i>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-sm font-semibold text-[#171717] transition-colors group-hover:text-[#D97745]">Tài khoản &amp; bảo mật</h3>
                <p class="mt-0.5 text-xs text-[#737373]">Quản lý thông tin tài khoản Admin, mật khẩu và bảo mật.</p>
            </div>
            <div class="mt-1 shrink-0 text-[#737373] transition-transform group-hover:translate-x-0.5 group-hover:text-[#D97745]">
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
        </a>

    </div>
</div>
@endsection