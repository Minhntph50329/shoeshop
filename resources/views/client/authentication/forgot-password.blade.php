@extends('layouts.app')

@section('title', 'Quên mật khẩu - Veloce Store')

@section('content')
<div class="w-full max-w-md mx-auto my-6 sm:my-10">
    <div class="bg-white p-6 sm:p-8 rounded-lg border border-[#E5E5E0] shadow-sm space-y-6">
        <div class="text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-[#171717]">
                <span class="flex h-8 w-8 items-center justify-center rounded bg-[#171717] text-xs font-black text-white">V</span>
                <span class="text-base font-extrabold tracking-tight uppercase">Veloce<span class="text-[#D97745]">.</span></span>
            </a>
            <h1 class="text-xl sm:text-2xl font-bold text-[#171717] tracking-tight pt-1">Quên mật khẩu?</h1>
            <p class="text-xs sm:text-sm text-[#737373]">Nhập địa chỉ email của bạn, chúng tôi sẽ gửi liên kết khôi phục mật khẩu.</p>
        </div>

        @if(session('error'))
            <div class="p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs flex items-start gap-2.5">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-[#D97745] mt-0.5"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if(session('success'))
            <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-md text-xs flex items-start gap-2.5">
                <i data-lucide="check-circle" class="w-4 h-4 shrink-0 text-emerald-600 mt-0.5"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" novalidate class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-[#171717] mb-1.5">Địa chỉ Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#737373] pointer-events-none">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" autocomplete="email"
                        class="w-full h-11 pl-10 pr-4 rounded-md border border-[#E5E5E0] bg-white text-sm text-[#171717] placeholder-[#737373] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 transition-colors">
                </div>
                @error('email')
                    <p class="mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                        <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            <button type="submit" class="w-full h-11 bg-[#D97745] hover:bg-[#171717] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors">
                Gửi liên kết khôi phục
            </button>
        </form>

        <div class="pt-4 text-center border-t border-[#E5E5E0]">
            <p class="text-xs text-[#737373]">
                Nhớ mật khẩu rồi?
                <a href="{{ route('login') }}" class="font-semibold text-[#D97745] hover:text-[#171717] transition-colors">Quay lại đăng nhập</a>
            </p>
        </div>
    </div>
</div>
@endsection
