@extends('layouts.app')

@section('title', 'Liên hệ với Veloce Store')

@section('content')
<div class="max-w-7xl mx-auto space-y-8 sm:space-y-10">

    {{-- Header --}}
    <div class="border-b border-[#E5E5E0] pb-6">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#D97745]">Veloce Support</p>
        <h1 class="mt-1.5 text-2xl sm:text-4xl font-bold tracking-tight text-[#171717]">Liên hệ với chúng tôi</h1>
        <p class="mt-2 max-w-xl text-xs sm:text-sm leading-relaxed text-[#737373]">
            Đội ngũ Veloce Store luôn sẵn sàng hỗ trợ tư vấn chọn size, kiểm tra đơn hàng và giải đáp thắc mắc của bạn.
        </p>
    </div>

    {{-- Session Alerts --}}
    @if(session('success'))
        <div class="flex items-center gap-2.5 rounded-md border border-emerald-200 bg-emerald-50 p-3.5 text-xs sm:text-sm text-emerald-700">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0 text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-md border border-[#D97745]/40 bg-[#D97745]/10 p-4 text-xs sm:text-sm text-[#171717] space-y-1.5">
            <p class="font-semibold flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 text-[#D97745]"></i>
                Vui lòng kiểm tra lại thông tin:
            </p>
            <ul class="list-disc pl-6 space-y-1 text-xs text-[#737373]">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 items-start">

        {{-- LEFT: Store Info & Map (5 cols) --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-lg border border-[#E5E5E0] bg-white p-6 space-y-5">
                <h2 class="text-base sm:text-lg font-bold text-[#171717] border-b border-[#E5E5E0] pb-3.5">Thông tin cửa hàng</h2>

                <div class="space-y-4 text-xs sm:text-sm">
                    <div class="flex items-start gap-3">
                        <i data-lucide="phone" class="w-4 h-4 text-[#171717] shrink-0 mt-0.5"></i>
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#737373]">Hotline</p>
                            <p id="contactStorePhone" class="mt-0.5 font-semibold text-[#171717]">
                                {{ \App\Models\Setting::get('site_phone', '0123456789') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i data-lucide="mail" class="w-4 h-4 text-[#171717] shrink-0 mt-0.5"></i>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#737373]">Email</p>
                            <p id="contactStoreEmail" class="mt-0.5 truncate font-semibold text-[#171717]">
                                {{ \App\Models\Setting::get('site_email', 'contact@veloce.vn') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-4 h-4 text-[#171717] shrink-0 mt-0.5"></i>
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#737373]">Địa chỉ / Khu vực hỗ trợ</p>
                            <p id="contactStoreAddress" class="mt-0.5 font-semibold text-[#171717]">
                                {{ \App\Models\Setting::get('site_address', 'Hà Nội') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i data-lucide="clock" class="w-4 h-4 text-[#171717] shrink-0 mt-0.5"></i>
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#737373]">Giờ hoạt động</p>
                            <p class="mt-0.5 font-medium text-[#171717]">08:30 – 21:30 (Thứ 2 – Chủ nhật)</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Map --}}
            <div class="overflow-hidden rounded-lg border border-[#E5E5E0] bg-white">
                <div class="flex items-center justify-between border-b border-[#E5E5E0] bg-[#FAFAF8] px-4 py-3">
                    <span class="text-xs font-semibold text-[#171717]">Bản đồ cửa hàng</span>
                    <span id="contactStoreAddressSub" class="text-[11px] text-[#737373] truncate max-w-[200px]">
                        {{ \App\Models\Setting::get('site_address', 'Hà Nội') }}
                    </span>
                </div>
                <div class="h-64 w-full sm:h-72 bg-[#F1F1EF]">
                    <iframe
                        src="https://www.google.com/maps?q={{ urlencode(\App\Models\Setting::get('site_address', 'Hà Nội')) }}&output=embed"
                        class="h-full w-full border-0"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>

        {{-- RIGHT: Contact Form (7 cols) --}}
        <div class="lg:col-span-7 rounded-lg border border-[#E5E5E0] bg-white p-6 sm:p-8 space-y-6">
            <div class="border-b border-[#E5E5E0] pb-4">
                <h2 class="text-lg sm:text-xl font-bold text-[#171717]">Gửi lời nhắn cho Veloce</h2>
                <p class="mt-1 text-xs sm:text-sm text-[#737373]">
                    Điền thông tin bên dưới, chúng tôi sẽ phản hồi qua email hoặc số điện thoại trong thời gian sớm nhất.
                </p>
            </div>

            {{-- Async Alert Container --}}
            <div id="contactFormAlert" class="hidden rounded-md p-3.5 text-xs sm:text-sm transition-all"></div>

            <form id="clientContactForm" action="{{ route('contact.store') }}" method="POST" novalidate class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="contact_name" class="mb-1.5 block text-xs font-semibold text-[#171717]">
                            Họ và tên <span class="text-[#D97745]">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="contact_name"
                            value="{{ old('name', auth()->user()->fullname ?? '') }}"
                            placeholder="Nguyễn Văn A"
                            class="w-full h-11 rounded-md border border-[#E5E5E0] bg-white px-3.5 text-sm text-[#171717] placeholder:text-[#737373] focus:border-[#171717] focus:outline-none transition-colors">
                        <p id="error-name" class="hidden mt-1 text-[11px] text-[#D97745] font-medium"></p>
                    </div>

                    <div>
                        <label for="contact_phone" class="mb-1.5 block text-xs font-semibold text-[#171717]">
                            Số điện thoại
                        </label>
                        <input
                            type="text"
                            name="phone"
                            id="contact_phone"
                            value="{{ old('phone', auth()->user()->phone_number ?? '') }}"
                            placeholder="0901234567"
                            class="w-full h-11 rounded-md border border-[#E5E5E0] bg-white px-3.5 text-sm text-[#171717] placeholder:text-[#737373] focus:border-[#171717] focus:outline-none transition-colors">
                        <p id="error-phone" class="hidden mt-1 text-[11px] text-[#D97745] font-medium"></p>
                    </div>
                </div>

                <div>
                    <label for="contact_email" class="mb-1.5 block text-xs font-semibold text-[#171717]">
                        Địa chỉ Email <span class="text-[#D97745]">*</span>
                    </label>
                    <input
                        type="email"
                        name="email"
                        id="contact_email"
                        value="{{ old('email', auth()->user()->email ?? '') }}"
                        placeholder="example@email.com"
                        class="w-full h-11 rounded-md border border-[#E5E5E0] bg-white px-3.5 text-sm text-[#171717] placeholder:text-[#737373] focus:border-[#171717] focus:outline-none transition-colors">
                    <p id="error-email" class="hidden mt-1 text-[11px] text-[#D97745] font-medium"></p>
                </div>

                <div>
                    <label for="contact_message" class="mb-1.5 block text-xs font-semibold text-[#171717]">
                        Nội dung lời nhắn <span class="text-[#D97745]">*</span>
                    </label>
                    <textarea
                        name="message"
                        id="contact_message"
                        rows="5"
                        placeholder="Nhập lời nhắn, câu hỏi về sản phẩm, size hoặc đơn hàng của bạn..."
                        class="w-full resize-none rounded-md border border-[#E5E5E0] bg-white px-3.5 py-3 text-sm leading-relaxed text-[#171717] placeholder:text-[#737373] focus:border-[#171717] focus:outline-none transition-colors">{{ old('message') }}</textarea>
                    <p id="error-message" class="hidden mt-1 text-[11px] text-[#D97745] font-medium"></p>
                </div>

                <button
                    type="submit"
                    id="submitContactBtn"
                    class="flex w-full h-11 items-center justify-center gap-2 rounded-md bg-[#171717] hover:bg-[#D97745] text-xs sm:text-sm font-semibold text-white transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                    <svg class="btn-icon h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="btn-text">Gửi liên hệ</span>
                </button>
            </form>
        </div>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const contactForm   = document.getElementById('clientContactForm');
    const submitBtn     = document.getElementById('submitContactBtn');
    const alertBox      = document.getElementById('contactFormAlert');
    const nameInput     = document.getElementById('contact_name');
    const emailInput    = document.getElementById('contact_email');
    const phoneInput    = document.getElementById('contact_phone');
    const messageInput  = document.getElementById('contact_message');

    if (!contactForm) return;

    const errorFields = {
        name:    document.getElementById('error-name'),
        email:   document.getElementById('error-email'),
        phone:   document.getElementById('error-phone'),
        message: document.getElementById('error-message'),
    };

    const inputs = {
        name:    nameInput,
        email:   emailInput,
        phone:   phoneInput,
        message: messageInput,
    };

    fetch('{{ route("api.client.contact.index") }}', {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(res => {
        if (res.success && res.data) {
            const info = res.data.store_info;
            if (info) {
                const phoneEl = document.getElementById('contactStorePhone');
                const emailEl = document.getElementById('contactStoreEmail');
                const addrEl  = document.getElementById('contactStoreAddress');
                const addrSub = document.getElementById('contactStoreAddressSub');
                if (phoneEl && info.phone) phoneEl.textContent = info.phone;
                if (emailEl && info.email) emailEl.textContent = info.email;
                if (addrEl && info.address) addrEl.textContent = info.address;
                if (addrSub && info.address) addrSub.textContent = info.address;
            }
            if (res.data.user) {
                if (nameInput && !nameInput.value) nameInput.value = res.data.user.name || '';
                if (emailInput && !emailInput.value) emailInput.value = res.data.user.email || '';
                if (phoneInput && !phoneInput.value) phoneInput.value = res.data.user.phone || '';
            }
        }
    })
    .catch(err => console.warn('[Contact API Error]:', err));

    function clearErrors() {
        Object.keys(errorFields).forEach(key => {
            if (errorFields[key]) {
                errorFields[key].textContent = '';
                errorFields[key].classList.add('hidden');
            }
            if (inputs[key]) {
                inputs[key].classList.remove('border-[#D97745]');
            }
        });
        if (alertBox) {
            alertBox.className = 'hidden rounded-md p-3.5 text-xs sm:text-sm transition-all';
            alertBox.innerHTML = '';
        }
    }

    function showAlert(type, message) {
        if (!alertBox) return;
        alertBox.classList.remove('hidden');
        if (type === 'success') {
            alertBox.className = 'flex items-center gap-2 rounded-md border border-emerald-200 bg-emerald-50 p-3.5 text-xs sm:text-sm text-emerald-800';
            alertBox.innerHTML = `
                <svg class="h-4 w-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>${message}</span>
            `;
        } else {
            alertBox.className = 'flex items-center gap-2 rounded-md border border-[#D97745]/40 bg-[#D97745]/10 p-3.5 text-xs sm:text-sm text-[#171717]';
            alertBox.innerHTML = `
                <svg class="h-4 w-4 text-[#D97745] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span>${message}</span>
            `;
        }
    }

    function setBtnLoading(isLoading) {
        if (!submitBtn) return;
        const btnText = submitBtn.querySelector('.btn-text');
        const btnIcon = submitBtn.querySelector('.btn-icon');

        if (isLoading) {
            submitBtn.disabled = true;
            if (btnText) btnText.textContent = 'Đang gửi liên hệ...';
            if (btnIcon) {
                btnIcon.outerHTML = `
                    <svg class="btn-icon h-4 w-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                `;
            }
        } else {
            submitBtn.disabled = false;
            if (btnText) btnText.textContent = 'Gửi liên hệ';
            const spinIcon = submitBtn.querySelector('.btn-icon');
            if (spinIcon) {
                spinIcon.outerHTML = `
                    <svg class="btn-icon h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                `;
            }
        }
    }

    contactForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        clearErrors();

        const name    = nameInput ? nameInput.value.trim() : '';
        const email   = emailInput ? emailInput.value.trim() : '';
        const phone   = phoneInput ? phoneInput.value.trim() : '';
        const message = messageInput ? messageInput.value.trim() : '';

        if (!name) {
            showFieldError('name', 'Vui lòng nhập họ và tên của bạn.');
            return;
        }
        if (!email) {
            showFieldError('email', 'Vui lòng nhập địa chỉ email.');
            return;
        }
        if (!message || message.length < 10) {
            showFieldError('message', 'Lời nhắn phải có ít nhất 10 ký tự.');
            return;
        }

        setBtnLoading(true);

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            || document.querySelector('input[name="_token"]')?.value
            || '';

        try {
            const res = await fetch('{{ route("api.client.contact.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    name: name,
                    email: email,
                    phone: phone,
                    message: message,
                })
            });

            const data = await res.json();

            if (res.ok && data.success) {
                showAlert('success', data.message || 'Lời nhắn của bạn đã được gửi thành công!');
                if (messageInput) messageInput.value = '';
                setTimeout(() => setBtnLoading(false), 2000);
            } else if (res.status === 422) {
                setBtnLoading(false);
                showAlert('error', data.message || 'Vui lòng kiểm tra lại thông tin bên dưới.');
                if (data.errors) {
                    Object.keys(data.errors).forEach(key => {
                        const errMsg = Array.isArray(data.errors[key]) ? data.errors[key][0] : data.errors[key];
                        showFieldError(key, errMsg);
                    });
                }
            } else if (res.status === 429) {
                setBtnLoading(false);
                showAlert('error', data.message || 'Bạn gửi yêu cầu quá thường xuyên. Vui lòng thử lại sau.');
            } else {
                setBtnLoading(false);
                showAlert('error', data.message || 'Có lỗi xảy ra khi gửi liên hệ. Vui lòng thử lại.');
            }
        } catch (err) {
            console.error('Lỗi gửi API contact:', err);
            contactForm.submit();
        }
    });

    function showFieldError(field, text) {
        if (errorFields[field]) {
            errorFields[field].textContent = text;
            errorFields[field].classList.remove('hidden');
        }
        if (inputs[field]) {
            inputs[field].classList.add('border-[#D97745]');
            inputs[field].focus();
        }
    }
});
</script>
@endpush
@endsection
