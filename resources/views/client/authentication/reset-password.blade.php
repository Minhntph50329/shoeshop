@extends('layouts.app')

@section('title', 'Đặt lại mật khẩu - Veloce Store')

@section('content')
<div class="w-full max-w-md mx-auto my-6 sm:my-10">
    <div class="bg-white p-6 sm:p-8 rounded-lg border border-[#E5E5E0] shadow-sm space-y-6">
        <div class="text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-[#171717]">
                <span class="flex h-8 w-8 items-center justify-center rounded bg-[#171717] text-xs font-black text-white">V</span>
                <span class="text-base font-extrabold tracking-tight uppercase">Veloce<span class="text-[#D97745]">.</span></span>
            </a>
            <h1 class="text-xl sm:text-2xl font-bold text-[#171717] tracking-tight pt-1">Đặt lại mật khẩu</h1>
            <p class="text-xs sm:text-sm text-[#737373]">Vui lòng nhập mật khẩu mới cho tài khoản của bạn.</p>
        </div>

        @if(session('error'))
            <div class="p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs flex items-start gap-2.5">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-[#D97745] mt-0.5"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" novalidate class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-xs font-semibold text-[#171717] mb-1.5">Địa chỉ Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#737373] pointer-events-none">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}" readonly
                        class="w-full h-11 pl-10 pr-4 rounded-md border border-[#E5E5E0] bg-[#F1F1EF] text-sm text-[#737373] focus:outline-none cursor-not-allowed">
                </div>
                @error('email')
                    <p class="mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                        <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#171717] mb-1.5">Mật khẩu mới</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#737373] pointer-events-none">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>
                    <input type="password" id="password" name="password" placeholder="Tối thiểu 6 ký tự" autocomplete="new-password"
                        class="w-full h-11 pl-10 pr-11 rounded-md border border-[#E5E5E0] bg-white text-sm text-[#171717] placeholder-[#737373] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 transition-colors">
                    <button type="button" onclick="togglePassword('password', 'toggleIcon1')" aria-label="Hiện mật khẩu"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#737373] hover:text-[#171717] focus:outline-none">
                        <i data-lucide="eye" id="toggleIcon1" class="w-4 h-4"></i>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                        <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-[#171717] mb-1.5">Xác nhận mật khẩu</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#737373] pointer-events-none">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                    </span>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Nhập lại mật khẩu mới" autocomplete="new-password"
                        class="w-full h-11 pl-10 pr-11 rounded-md border border-[#E5E5E0] bg-white text-sm text-[#171717] placeholder-[#737373] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 transition-colors">
                    <button type="button" onclick="togglePassword('password_confirmation', 'toggleIcon2')" aria-label="Hiện mật khẩu xác nhận"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#737373] hover:text-[#171717] focus:outline-none">
                        <i data-lucide="eye" id="toggleIcon2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full h-11 bg-[#D97745] hover:bg-[#171717] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors">
                Cập nhật mật khẩu
            </button>
        </form>
    </div>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.setAttribute('data-lucide', 'eye-off');
        } else {
            passwordInput.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        }
        if (window.lucide) lucide.createIcons();
    }
</script>
@endsection
