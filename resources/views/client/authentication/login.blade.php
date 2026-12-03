@extends('layouts.app')

@section('title', 'Đăng nhập - Veloce Store')

@section('content')
<div class="w-full max-w-md mx-auto my-6 sm:my-10">
    <div class="bg-white p-6 sm:p-8 rounded-lg border border-[#E5E5E0] shadow-sm space-y-6">

        {{-- Logo & Header --}}
        <div class="text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-[#171717]">
                <span class="flex h-8 w-8 items-center justify-center rounded bg-[#171717] text-xs font-black text-white">V</span>
                <span class="text-base font-extrabold tracking-tight uppercase">Veloce<span class="text-[#D97745]">.</span></span>
            </a>
            <h1 class="text-xl sm:text-2xl font-bold text-[#171717] tracking-tight pt-1">Đăng nhập tài khoản</h1>
            <p class="text-xs sm:text-sm text-[#737373]">Chào mừng bạn quay trở lại với Veloce Store</p>
        </div>

        {{-- Dynamic JS Alert --}}
        <div id="login-alert" class="hidden"></div>

        {{-- Session Flash Alerts --}}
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

        {{-- Login Form --}}
        <form id="login-form" action="{{ route('login') }}" method="POST" novalidate class="space-y-4">
            @csrf

            {{-- Email Input --}}
            <div>
                <label for="email" class="block text-xs font-semibold text-[#171717] mb-1.5">Địa chỉ Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#737373] pointer-events-none">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" autocomplete="email"
                        class="w-full h-11 pl-10 pr-4 rounded-md border border-[#E5E5E0] bg-white text-sm text-[#171717] placeholder-[#737373] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 transition-colors">
                </div>
                <p id="email-error" class="hidden mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                    <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> <span></span>
                </p>
                @error('email')
                    <p class="server-error mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                        <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Password Input --}}
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-semibold text-[#171717]">Mật khẩu</label>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#737373] pointer-events-none">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>
                    <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password"
                        class="w-full h-11 pl-10 pr-11 rounded-md border border-[#E5E5E0] bg-white text-sm text-[#171717] placeholder-[#737373] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 transition-colors">
                    <button type="button" onclick="togglePassword()" aria-label="Hiện mật khẩu"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#737373] hover:text-[#171717] focus:outline-none">
                        <i data-lucide="eye" id="togglePasswordIcon" class="w-4 h-4"></i>
                    </button>
                </div>
                <p id="password-error" class="hidden mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                    <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> <span></span>
                </p>
                @error('password')
                    <p class="server-error mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                        <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Remember Me & Forgot Password --}}
            <div class="flex items-center justify-between pt-0.5">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded border-[#E5E5E0] accent-[#D97745] cursor-pointer">
                    <span class="text-xs font-medium text-[#737373]">Ghi nhớ đăng nhập</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#D97745] hover:text-[#171717] transition-colors">
                    Quên mật khẩu?
                </a>
            </div>

            {{-- Submit Button --}}
            <button type="submit" id="btn-submit"
                class="w-full h-11 bg-[#D97745] hover:bg-[#171717] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors flex items-center justify-center gap-2">
                <span id="btn-text">Đăng nhập</span>
                <svg id="btn-spinner" class="hidden animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
            </button>
        </form>

        {{-- Footer --}}
        <div class="pt-4 text-center border-t border-[#E5E5E0]">
            <p class="text-xs text-[#737373]">
                Chưa có tài khoản?
                <a href="{{ route('register') }}" class="font-semibold text-[#D97745] hover:text-[#171717] transition-colors">Tạo tài khoản mới</a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.setAttribute('data-lucide', 'eye-off');
        } else {
            passwordInput.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        }
        if (window.lucide) lucide.createIcons();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('login-form');
        const btnSubmit = document.getElementById('btn-submit');
        const btnText = document.getElementById('btn-text');
        const btnSpinner = document.getElementById('btn-spinner');
        const alertBox = document.getElementById('login-alert');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        let lockoutTimer = null;

        function clearErrors() {
            alertBox.className = 'hidden';
            alertBox.innerHTML = '';
            document.querySelectorAll('.server-error').forEach(el => el.remove());
            ['email', 'password'].forEach(field => {
                const errEl = document.getElementById(field + '-error');
                if (errEl) { errEl.classList.add('hidden'); const s = errEl.querySelector('span'); if (s) s.textContent = ''; }
                const inputEl = document.getElementById(field);
                if (inputEl) inputEl.classList.remove('border-[#D97745]');
            });
        }

        function showFieldError(field, message) {
            const errEl = document.getElementById(field + '-error');
            if (errEl) { const s = errEl.querySelector('span'); if (s) s.textContent = message; errEl.classList.remove('hidden'); }
            const inputEl = document.getElementById(field);
            if (inputEl) inputEl.classList.add('border-[#D97745]');
        }

        function showAlert(message, type) {
            const isSuccess = type === 'success';
            const isWarning = type === 'warning';
            let boxClass = 'p-3.5 rounded-md text-xs flex items-start gap-2.5 ';
            let iconName = 'alert-circle';
            let iconColor = 'text-[#D97745]';

            if (isSuccess) {
                boxClass += 'bg-emerald-50 border border-emerald-200 text-emerald-700';
                iconName = 'check-circle';
                iconColor = 'text-emerald-600';
            } else if (isWarning) {
                boxClass += 'bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717]';
                iconName = 'shield-alert';
                iconColor = 'text-[#D97745]';
            } else {
                boxClass += 'bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717]';
            }

            alertBox.className = boxClass;
            alertBox.innerHTML = '<i data-lucide="' + iconName + '" class="w-4 h-4 shrink-0 ' + iconColor + ' mt-0.5"></i><div class="flex-1 min-w-0 leading-relaxed">' + message + '</div>';
            alertBox.classList.remove('hidden');
            if (window.lucide) lucide.createIcons();
        }

        function setLoading(isLoading) {
            btnSubmit.disabled = isLoading;
            if (isLoading) {
                btnText.textContent = 'Đang đăng nhập...';
                btnSpinner.classList.remove('hidden');
                btnSubmit.classList.add('opacity-75', 'cursor-not-allowed');
            } else {
                btnText.textContent = 'Đăng nhập';
                btnSpinner.classList.add('hidden');
                btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
            }
        }

        function startLockoutCountdown(seconds) {
            if (lockoutTimer) {
                clearInterval(lockoutTimer);
                lockoutTimer = null;
            }

            let remaining = parseInt(seconds, 10) || 0;
            if (remaining <= 0) return;

            btnSpinner.classList.add('hidden');

            const renderCountdown = () => {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-60', 'cursor-not-allowed');
                btnText.textContent = `Tạm khóa (${remaining}s)`;

                showAlert(
                    `<div class="space-y-1">
                        <p class="font-semibold text-[#171717]">Tạm khóa đăng nhập do nhập sai nhiều lần</p>
                        <p class="text-[#737373]">Vui lòng thử lại sau <span class="inline-flex items-center px-2 py-0.5 rounded bg-white border border-[#E5E5E0] text-[#D97745] font-bold tabular-nums">${remaining} giây</span>.</p>
                    </div>`,
                    'warning'
                );
            };

            renderCountdown();

            lockoutTimer = setInterval(() => {
                remaining -= 1;
                if (remaining <= 0) {
                    clearInterval(lockoutTimer);
                    lockoutTimer = null;
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-60', 'cursor-not-allowed');
                    btnText.textContent = 'Đăng nhập';
                    showAlert('Hết thời gian tạm khóa. Bạn có thể thử đăng nhập lại ngay bây giờ.', 'success');
                } else {
                    renderCountdown();
                }
            }, 1000);
        }

        function doRedirect(url) {
            try { window.top.location.href = url; return; } catch(e) {}
            try { window.parent.location.href = url; return; } catch(e) {}
            try { window.location.replace(url); return; } catch(e) {}
            window.location.href = url;
        }

        const initialRetryAfter = {{ (int) session('login_retry_after', 0) }};
        if (initialRetryAfter > 0) {
            startLockoutCountdown(initialRetryAfter);
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (btnSubmit.disabled) return;

            clearErrors();
            setLoading(true);

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const remember = document.getElementById('remember').checked;

            fetch('/api/client/auth/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ email, password, remember }),
            })
            .then(async (response) => {
                const data = await response.json();
                if (!response.ok) throw { status: response.status, data };
                return data;
            })
            .then((result) => {
                showAlert(result.message || 'Đăng nhập thành công! Đang chuyển hướng...', 'success');
                const redirectUrl = result.data?.redirect_url || '/';
                setTimeout(() => { doRedirect(redirectUrl); }, 600);
            })
            .catch((err) => {
                setLoading(false);
                const resp = err.data || {};
                if (err.status === 429 && resp.retry_after) {
                    startLockoutCountdown(resp.retry_after);
                } else if (err.status === 422 && resp.errors) {
                    Object.keys(resp.errors).forEach(key => showFieldError(key, resp.errors[key][0]));
                    if (window.lucide) lucide.createIcons();
                } else if (err.status === 403 || err.status === 422) {
                    let msg = resp.message || 'Thông tin đăng nhập không chính xác.';
                    if (typeof resp.remaining_attempts === 'number' && resp.remaining_attempts > 0) {
                        msg = `<span>${msg}</span>`;
                    }
                    showAlert(msg, 'error');
                } else {
                    showAlert(resp.message || 'Đăng nhập thất bại. Vui lòng thử lại.', 'error');
                }
            });
        });
    });
</script>
@endpush
