@extends('layouts.app')

@section('title', '403 - Không có quyền truy cập | Veloce Store')

@section('content')
<div class="max-w-xl mx-auto py-16 sm:py-24 px-4 text-center space-y-6">
    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97745]">Lỗi 403</p>
    <h1 class="text-4xl sm:text-5xl font-bold tracking-tight text-[#171717]">Không có quyền truy cập</h1>
    <p class="text-xs sm:text-sm leading-relaxed text-[#737373]">
        Bạn không có quyền truy cập vào khu vực này. Nếu bạn cho rằng đây là nhầm lẫn, vui lòng đăng nhập bằng tài khoản phù hợp hoặc liên hệ hỗ trợ.
    </p>
    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
        <a href="{{ route('home') }}"
            class="w-full sm:w-auto h-11 px-6 inline-flex items-center justify-center rounded-md bg-[#171717] hover:bg-[#D97745] text-xs sm:text-sm font-semibold text-white transition-colors">
            Về trang chủ
        </a>
        <a href="{{ route('contact') }}"
            class="w-full sm:w-auto h-11 px-6 inline-flex items-center justify-center rounded-md border border-[#E5E5E0] bg-white hover:border-[#171717] text-xs sm:text-sm font-semibold text-[#171717] transition-colors">
            Liên hệ hỗ trợ
        </a>
    </div>
</div>
@endsection
