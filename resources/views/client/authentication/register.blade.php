@extends('layouts.app')

@section('title', 'Đăng ký tài khoản - Veloce Store')

@section('content')
<div class="w-full max-w-md mx-auto my-6 sm:my-10">
    <div class="bg-white p-6 sm:p-8 rounded-lg border border-[#E5E5E0] shadow-sm space-y-6">

        {{-- Logo & Header --}}
        <div class="text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-[#171717]">
                <span class="flex h-8 w-8 items-center justify-center rounded bg-[#171717] text-xs font-black text-white">V</span>
                <span class="text-base font-extrabold tracking-tight uppercase">Veloce<span class="text-[#D97745]">.</span></span>
            </a>
            <h1 class="text-xl sm:text-2xl font-bold text-[#171717] tracking-tight pt-1">Tạo tài khoản mới</h1>
            <p class="text-xs sm:text-sm text-[#737373]">Đăng ký để trải nghiệm mua sắm tại Veloce Store</p>
        </div>

        {{-- Dynamic JS Alert --}}
        <div id="register-alert" class="hidden"></div>

        {{-- Session Flash Alerts --}}
        @if(session('error'))
            <div class="p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs flex items-start gap-2.5">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-[#D97745] mt-0.5"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- Success State Box --}}
        <div id="register-success-box" class="hidden p-6 bg-emerald-50 border border-emerald-200 rounded-lg text-center space-y-4">
            <div class="w-12 h-12 bg-white border border-emerald-200 text-emerald-700 rounded-full flex items-center justify-center mx-auto">
                <i data-lucide="mail-check" class="w-6 h-6"></i>
            </div>
            <div class="space-y-1">
                <h3 class="text-base font-bold text-[#171717]">Đăng ký tài khoản thành công</h3>
                <p id="register-success-msg" class="text-xs text-[#737373] leading-relaxed">
                    Tài khoản của bạn đã được xác thực thành công. Bạn có thể đăng nhập ngay bây giờ.
                </p>
            </div>
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 w-full h-11 bg-[#D97745] hover:bg-[#171717] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors">
                <span>Chuyển đến trang Đăng nhập</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        {{-- OTP Verification Box --}}
        <div id="register-otp-box" class="hidden space-y-4">
            <div class="p-4 bg-[#F1F1EF] border border-[#E5E5E0] rounded-md text-center space-y-2">
                <h3 class="text-sm font-bold text-[#171717]">Nhập mã xác thực OTP</h3>
                <p class="text-xs text-[#737373] leading-relaxed">
                    Chúng tôi đã gửi mã gồm 6 chữ số đến <strong id="otp-target-email" class="text-[#171717]"></strong>
                </p>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded bg-white border border-[#E5E5E0] text-[#D97745] text-xs font-semibold">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                    <span>Hiệu lực còn: <span id="otp-countdown" class="font-bold tabular-nums">60s</span></span>
                </div>
            </div>

            <form id="register-otp-form" novalidate class="space-y-4">
                <div>
                    <label for="otp-code" class="block text-xs font-semibold text-[#171717] mb-1.5">Mã OTP (6 chữ số)</label>
                    <input type="text" id="otp-code" maxlength="6" inputmode="numeric"
                        placeholder="••••••"
                        class="w-full h-12 px-4 rounded-md border border-[#E5E5E0] text-center text-xl font-bold tracking-[0.5em] text-[#171717] placeholder-[#737373] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 transition-colors">
                </div>

                <button type="submit" id="btn-verify-otp"
                    class="w-full h-11 bg-[#D97745] hover:bg-[#171717] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors flex items-center justify-center gap-2">
                    <span id="btn-verify-text">Xác nhận &amp; Hoàn tất đăng ký</span>
                    <svg id="btn-verify-spinner" class="hidden animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                </button>
            </form>

            <div class="flex items-center justify-between pt-2 text-xs">
                <button type="button" id="btn-back-to-register" class="font-medium text-[#737373] hover:text-[#171717] flex items-center gap-1">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Sửa thông tin
                </button>
                <button type="button" id="btn-resend-otp" disabled
                    class="font-semibold text-[#D97745] hover:text-[#171717] disabled:text-[#737373] disabled:cursor-not-allowed">
                    Gửi lại mã (<span id="resend-timer">60s</span>)
                </button>
            </div>
        </div>

        {{-- Register Form --}}
        <form id="register-form" action="{{ route('register') }}" method="POST" novalidate class="space-y-4">
            @csrf

            {{-- Fullname --}}
            <div>
                <label for="fullname" class="block text-xs font-semibold text-[#171717] mb-1.5">Họ và tên</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#737373] pointer-events-none">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </span>
                    <input type="text" id="fullname" name="fullname" value="{{ old('fullname') }}" placeholder="Nguyễn Văn A" autocomplete="name"
                        class="w-full h-11 pl-10 pr-4 rounded-md border border-[#E5E5E0] bg-white text-sm text-[#171717] placeholder-[#737373] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 transition-colors">
                </div>
                <p id="fullname-error" class="hidden mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                    <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> <span></span>
                </p>
                @error('fullname')
                    <p class="server-error mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                        <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Email --}}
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

            {{-- Phone Number --}}
            <div>
                <label for="phone_number" class="block text-xs font-semibold text-[#171717] mb-1.5">Số điện thoại</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#737373] pointer-events-none">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                    </span>
                    <input type="tel" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" placeholder="0912345678" autocomplete="tel"
                        class="w-full h-11 pl-10 pr-4 rounded-md border border-[#E5E5E0] bg-white text-sm text-[#171717] placeholder-[#737373] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 transition-colors">
                </div>
                <p id="phone_number-error" class="hidden mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                    <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> <span></span>
                </p>
                @error('phone_number')
                    <p class="server-error mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                        <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-xs font-semibold text-[#171717] mb-1.5">Mật khẩu</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#737373] pointer-events-none">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>
                    <input type="password" id="password" name="password" placeholder="Tối thiểu 6 ký tự" autocomplete="new-password"
                        class="w-full h-11 pl-10 pr-11 rounded-md border border-[#E5E5E0] bg-white text-sm text-[#171717] placeholder-[#737373] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 transition-colors">
                    <button type="button" onclick="togglePasswordVisibility('password', 'togglePasswordIcon1')" aria-label="Hiện mật khẩu"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#737373] hover:text-[#171717] focus:outline-none">
                        <i data-lucide="eye" id="togglePasswordIcon1" class="w-4 h-4"></i>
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

            {{-- Confirm Password --}}
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-[#171717] mb-1.5">Xác nhận mật khẩu</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#737373] pointer-events-none">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                    </span>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Nhập lại mật khẩu" autocomplete="new-password"
                        class="w-full h-11 pl-10 pr-11 rounded-md border border-[#E5E5E0] bg-white text-sm text-[#171717] placeholder-[#737373] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 transition-colors">
                    <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'togglePasswordIcon2')" aria-label="Hiện mật khẩu xác nhận"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-[#737373] hover:text-[#171717] focus:outline-none">
                        <i data-lucide="eye" id="togglePasswordIcon2" class="w-4 h-4"></i>
                    </button>
                </div>
                <p id="password_confirmation-error" class="hidden mt-1.5 text-xs text-[#D97745] font-medium flex items-center gap-1">
                    <i data-lucide="info" class="w-3.5 h-3.5 shrink-0"></i> <span></span>
                </p>
            </div>

            {{-- Submit Button --}}
            <button type="submit" id="btn-register-submit"
                class="w-full h-11 bg-[#D97745] hover:bg-[#171717] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors flex items-center justify-center gap-2">
                <span id="btn-register-text">Đăng ký tài khoản</span>
                <svg id="btn-register-spinner" class="hidden animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
            </button>
        </form>

        {{-- Footer --}}
        <div id="register-footer" class="pt-4 text-center border-t border-[#E5E5E0]">
            <p class="text-xs text-[#737373]">
                Đã có tài khoản?
                <a href="{{ route('login') }}" class="font-semibold text-[#D97745] hover:text-[#171717] transition-colors">Đăng nhập ngay</a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.setAttribute('data-lucide', 'eye-off');
        } else {
            input.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        }
        if (window.lucide) lucide.createIcons();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('register-form');
        const btnSubmit = document.getElementById('btn-register-submit');
        const btnText = document.getElementById('btn-register-text');
        const btnSpinner = document.getElementById('btn-register-spinner');
        const alertBox = document.getElementById('register-alert');
        const successBox = document.getElementById('register-success-box');
        const successMsg = document.getElementById('register-success-msg');
        const otpBox = document.getElementById('register-otp-box');
        const otpForm = document.getElementById('register-otp-form');
        const otpCodeInput = document.getElementById('otp-code');
        const otpTargetEmailEl = document.getElementById('otp-target-email');
        const otpCountdownEl = document.getElementById('otp-countdown');
        const btnResendOtp = document.getElementById('btn-resend-otp');
        const btnBackRegister = document.getElementById('btn-back-to-register');
        const btnVerifyOtp = document.getElementById('btn-verify-otp');
        const btnVerifyText = document.getElementById('btn-verify-text');
        const btnVerifySpinner = document.getElementById('btn-verify-spinner');
        const footer = document.getElementById('register-footer');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
            || document.querySelector('input[name="_token"]')?.value
            || '';
        let pendingEmail = '';
        let otpTimer = null;

        function startOtpCountdown(seconds) {
            if (otpTimer) clearInterval(otpTimer);
            let remaining = parseInt(seconds, 10) || 60;

            const updateUI = () => {
                if (remaining > 0) {
                    otpCountdownEl.textContent = remaining + 's';
                    btnResendOtp.disabled = true;
                    btnResendOtp.innerHTML = `Gửi lại mã (${remaining}s)`;
                } else {
                    clearInterval(otpTimer);
                    otpTimer = null;
                    otpCountdownEl.textContent = 'Hết hạn';
                    btnResendOtp.disabled = false;
                    btnResendOtp.textContent = 'Gửi lại mã OTP';
                }
            };

            updateUI();
            otpTimer = setInterval(() => {
                remaining -= 1;
                updateUI();
            }, 1000);
        }

        const fields = ['fullname', 'email', 'phone_number', 'password', 'password_confirmation'];

        function clearErrors() {
            alertBox.className = 'hidden';
            alertBox.innerHTML = '';
            document.querySelectorAll('.server-error').forEach(el => el.remove());
            fields.forEach(field => {
                const errEl = document.getElementById(field + '-error');
                if (errEl) {
                    errEl.classList.add('hidden');
                    const span = errEl.querySelector('span');
                    if (span) span.textContent = '';
                }
                const inputEl = document.getElementById(field);
                if (inputEl) {
                    inputEl.classList.remove('border-[#D97745]');
                }
            });
        }

        function showFieldError(field, message) {
            const errEl = document.getElementById(field + '-error');
            if (errEl) {
                const span = errEl.querySelector('span');
                if (span) span.textContent = message;
                errEl.classList.remove('hidden');
            }
            const inputEl = document.getElementById(field);
            if (inputEl) {
                inputEl.classList.add('border-[#D97745]');
            }
        }

        function showAlert(message, type) {
            const isSuccess = type === 'success';
            alertBox.className = 'p-3.5 rounded-md text-xs flex items-start gap-2.5 ' +
                (isSuccess ? 'bg-emerald-50 border border-emerald-200 text-emerald-700' : 'bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717]');
            alertBox.innerHTML = '<i data-lucide="' + (isSuccess ? 'check-circle' : 'alert-circle') + '" class="w-4 h-4 shrink-0 ' +
                (isSuccess ? 'text-emerald-600' : 'text-[#D97745]') + ' mt-0.5"></i><div>' + message + '</div>';
            alertBox.classList.remove('hidden');
            if (window.lucide) lucide.createIcons();
        }

        function setLoading(isLoading) {
            btnSubmit.disabled = isLoading;
            if (isLoading) {
                btnText.textContent = 'Đang xử lý đăng ký...';
                btnSpinner.classList.remove('hidden');
                btnSubmit.classList.add('opacity-75', 'cursor-not-allowed');
            } else {
                btnText.textContent = 'Đăng ký tài khoản';
                btnSpinner.classList.add('hidden');
                btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
            }
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            clearErrors();
            setLoading(true);

            const payload = {
                fullname: document.getElementById('fullname').value.trim(),
                email: document.getElementById('email').value.trim(),
                phone_number: document.getElementById('phone_number').value.trim() || null,
                password: document.getElementById('password').value,
                password_confirmation: document.getElementById('password_confirmation').value,
            };

            fetch('/api/client/auth/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            })
            .then(async (response) => {
                const data = await response.json();
                if (!response.ok) {
                    throw { status: response.status, data: data };
                }
                return data;
            })
            .then((result) => {
                setLoading(false);
                if (result.requires_otp) {
                    pendingEmail = result.data?.email || payload.email;
                    otpTargetEmailEl.textContent = pendingEmail;
                    form.classList.add('hidden');
                    if (footer) footer.classList.add('hidden');
                    otpBox.classList.remove('hidden');
                    otpCodeInput.value = '';
                    otpCodeInput.focus();
                    startOtpCountdown(result.data?.expires_in || 60);
                    showAlert(result.message, 'success');
                } else {
                    form.classList.add('hidden');
                    if (footer) footer.classList.add('hidden');
                    if (successMsg && result.message) {
                        successMsg.textContent = result.message;
                    }
                    successBox.classList.remove('hidden');
                }
                if (window.lucide) lucide.createIcons();
            })
            .catch((err) => {
                setLoading(false);
                const resp = err.data || {};

                if (err.status === 422 && resp.errors) {
                    Object.keys(resp.errors).forEach(key => {
                        const firstMsg = resp.errors[key][0];
                        showFieldError(key, firstMsg);
                    });
                    if (window.lucide) lucide.createIcons();
                } else {
                    const msg = resp.message || 'Đăng ký thất bại. Vui lòng thử lại sau.';
                    showAlert(msg, 'error');
                }
            });
        });

        otpForm.addEventListener('submit', function (e) {
            e.preventDefault();
            clearErrors();
            const otp = otpCodeInput.value.trim();
            if (!/^\d{6}$/.test(otp)) {
                showAlert('Vui lòng nhập đủ 6 chữ số OTP.', 'error');
                return;
            }

            btnVerifyOtp.disabled = true;
            btnVerifyText.textContent = 'Đang xác thực...';
            btnVerifySpinner.classList.remove('hidden');

            fetch('/api/client/auth/register/verify-otp', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ email: pendingEmail, otp }),
            })
            .then(async (response) => {
                const data = await response.json();
                if (!response.ok) throw { status: response.status, data };
                return data;
            })
            .then((result) => {
                if (otpTimer) clearInterval(otpTimer);
                otpBox.classList.add('hidden');
                if (successMsg && result.message) successMsg.textContent = result.message;
                successBox.classList.remove('hidden');
                if (window.lucide) lucide.createIcons();
            })
            .catch((err) => {
                btnVerifyOtp.disabled = false;
                btnVerifyText.textContent = 'Xác nhận & Hoàn tất đăng ký';
                btnVerifySpinner.classList.add('hidden');
                const resp = err.data || {};
                showAlert(resp.message || 'Mã OTP không đúng hoặc đã hết hạn.', 'error');
            });
        });

        btnResendOtp.addEventListener('click', function () {
            if (!pendingEmail || btnResendOtp.disabled) return;
            clearErrors();
            btnResendOtp.disabled = true;
            btnResendOtp.textContent = 'Đang gửi lại...';

            fetch('/api/client/auth/register/resend-otp', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ email: pendingEmail }),
            })
            .then(async (response) => {
                const data = await response.json();
                if (!response.ok) throw { status: response.status, data };
                return data;
            })
            .then((result) => {
                otpCodeInput.value = '';
                otpCodeInput.focus();
                startOtpCountdown(result.data?.expires_in || 60);
                showAlert(result.message || 'Mã OTP mới đã được gửi.', 'success');
            })
            .catch((err) => {
                btnResendOtp.disabled = false;
                btnResendOtp.textContent = 'Gửi lại mã OTP';
                showAlert(err.data?.message || 'Không thể gửi lại mã OTP.', 'error');
            });
        });

        btnBackRegister.addEventListener('click', function () {
            if (otpTimer) clearInterval(otpTimer);
            clearErrors();
            otpBox.classList.add('hidden');
            form.classList.remove('hidden');
            if (footer) footer.classList.remove('hidden');
        });
    });
</script>
@endpush
