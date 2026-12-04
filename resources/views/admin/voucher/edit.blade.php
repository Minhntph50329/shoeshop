@extends('layouts.admin')

@section('title', 'Chỉnh sửa Voucher - Veloce Admin')
@section('page_title', 'Chỉnh sửa mã giảm giá')

@section('content')
<div class="w-full max-w-full space-y-6">
    <!-- Header Actions -->
    <div class="max-w-3xl mx-auto flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-widest text-[#D97745]">VELOCE / MARKETING</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-[#171717]">
                Chỉnh sửa Voucher: <span class="font-mono text-[#D97745]">{{ $coupon->code }}</span>
            </h2>
            <p class="mt-1 text-xs text-[#737373]">Cập nhật giá trị và thời gian áp dụng qua RESTful API.</p>
        </div>
        <a href="{{ route('admin.voucher.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-4 py-2 text-xs font-medium text-[#171717] transition hover:bg-[#FAFAF8] self-start sm:self-auto shrink-0">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5 text-[#737373]"></i>
            <span>Quay lại</span>
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="pointer-events-none fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    <form id="edit-voucher-form" class="max-w-3xl mx-auto space-y-6 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-5 sm:p-6" onsubmit="event.preventDefault(); window.submitUpdateVoucher();">
        @csrf

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <!-- Mã Voucher -->
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">
                    Mã Voucher (Code) <span class="text-[#D97745]">*</span>
                </label>
                <input type="text" id="voucher-code" name="code" value="{{ $coupon->code }}"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-xs font-mono font-semibold uppercase text-[#171717] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
                <p id="err-code" class="mt-1 hidden text-xs text-[#D97745]"></p>
            </div>

            <!-- Tiêu đề Voucher -->
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">Tiêu đề Voucher</label>
                <input type="text" id="voucher-title" name="title" value="{{ $coupon->title }}"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
                <p id="err-title" class="mt-1 hidden text-xs text-[#D97745]"></p>
            </div>

            <!-- Loại giảm giá -->
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">
                    Loại giảm giá <span class="text-[#D97745]">*</span>
                </label>
                <select id="voucher-discount-type" name="discount_type"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3.5 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="fixed" {{ $coupon->discount_type === 'fixed' ? 'selected' : '' }}>Giảm số tiền cố định (VNĐ)</option>
                    <option value="percent" {{ $coupon->discount_type === 'percent' ? 'selected' : '' }}>Giảm theo phần trăm (%)</option>
                </select>
                <p id="err-discount_type" class="mt-1 hidden text-xs text-[#D97745]"></p>
            </div>

            <!-- Giá trị giảm -->
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">
                    Giá trị giảm <span class="text-[#D97745]">*</span>
                </label>
                <input type="number" id="voucher-discount-value" name="discount_value" value="{{ (float)$coupon->discount_value }}" min="0" step="any"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-xs font-semibold text-[#171717] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
                <p id="err-discount_value" class="mt-1 hidden text-xs text-[#D97745]"></p>
            </div>

            <!-- Giới hạn số lần dùng -->
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">Giới hạn số lần dùng (Tối đa)</label>
                <input type="number" id="voucher-usage-limit" name="usage_limit" value="{{ $coupon->usage_limit }}" placeholder="Đã dùng: {{ $coupon->usage_count }}" min="1"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-xs text-[#171717] placeholder-[#737373] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
                <p class="mt-1 text-[11px] text-[#737373]">Đã sử dụng trong đơn hàng: <span class="font-semibold text-[#171717]">{{ $coupon->usage_count }}</span> lần</p>
                <p id="err-usage_limit" class="mt-1 hidden text-xs text-[#D97745]"></p>
            </div>

            <!-- Trạng thái kích hoạt -->
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">
                    Trạng thái kích hoạt <span class="text-[#D97745]">*</span>
                </label>
                <select id="voucher-is-active" name="is_active"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3.5 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="1" {{ $coupon->is_active ? 'selected' : '' }}>Kích hoạt (Active)</option>
                    <option value="0" {{ !$coupon->is_active ? 'selected' : '' }}>Khóa (Inactive)</option>
                </select>
                <p id="err-is_active" class="mt-1 hidden text-xs text-[#D97745]"></p>
            </div>

            <!-- Ngày bắt đầu -->
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">Ngày bắt đầu</label>
                <input type="datetime-local" id="voucher-start-date" name="start_date"
                    value="{{ $coupon->start_date ? $coupon->start_date->format('Y-m-d\TH:i') : '' }}"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
                <p id="err-start_date" class="mt-1 hidden text-xs text-[#D97745]"></p>
            </div>

            <!-- Ngày kết thúc -->
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">Ngày kết thúc</label>
                <input type="datetime-local" id="voucher-end-date" name="end_date"
                    value="{{ $coupon->end_date ? $coupon->end_date->format('Y-m-d\TH:i') : '' }}"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
                <p id="err-end_date" class="mt-1 hidden text-xs text-[#D97745]"></p>
            </div>
        </div>

        <!-- Mô tả -->
        <div>
            <label class="mb-1.5 block text-xs font-semibold text-[#171717]">Mô tả điều kiện sử dụng</label>
            <textarea id="voucher-description" name="description" rows="3"
                class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">{{ $coupon->description }}</textarea>
            <p id="err-description" class="mt-1 hidden text-xs text-[#D97745]"></p>
        </div>

        <!-- Gửi thông báo -->
        <div class="flex items-center gap-2.5 pt-1">
            <input type="checkbox" id="voucher-is-notified" name="is_notified" value="1" {{ $coupon->is_notified ? 'checked' : '' }} class="h-4 w-4 rounded border-[#EAEAE7] text-[#D97745] accent-[#D97745] focus:ring-[#D97745]">
            <label for="voucher-is-notified" class="cursor-pointer text-xs font-medium text-[#171717]">Đã gửi thông báo cho người dùng</label>
        </div>

        <div class="flex flex-col-reverse gap-2.5 border-t border-[#EAEAE7] pt-4 sm:flex-row sm:items-center sm:justify-end sm:gap-3">
            <a href="{{ route('admin.voucher.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-5 py-2 text-xs font-medium text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]">
                Hủy bỏ
            </a>
            <button type="submit" id="btn-submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#D97745] px-5 py-2 text-xs font-medium text-[#FFFFFF] transition hover:bg-[#C66838] disabled:opacity-60">
                <span id="btn-text">Cập nhật Voucher</span>
                <div id="btn-spinner" class="hidden h-3.5 w-3.5 animate-spin rounded-full border-2 border-[#FFFFFF] border-t-transparent"></div>
            </button>
        </div>
    </form>
</div>

<script>
(function() {
    const VOUCHER_ID = {{ $coupon->id }};
    const API_URL = "{{ url('/api/vouchers') }}/" + VOUCHER_ID;

    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-lg border text-xs font-medium transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success'
                ? 'bg-[#FFFFFF] border-[#EAEAE7] text-[#171717]'
                : 'bg-[#FFFFFF] border-[#D97745] text-[#D97745]'
        }`;
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        const iconColor = type === 'success' ? 'text-emerald-600' : 'text-[#D97745]';
        toast.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 shrink-0 ${iconColor}"></i><span class="text-[#171717]">${message}</span>`;
        container.appendChild(toast);
        if (window.lucide) lucide.createIcons();

        setTimeout(() => toast.classList.remove('translate-y-2', 'opacity-0'), 10);
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    };

    function clearErrors() {
        document.querySelectorAll('[id^="err-"]').forEach(el => {
            el.textContent = '';
            el.classList.add('hidden');
        });
    }

    function showErrors(errors) {
        clearErrors();
        for (const [key, msgs] of Object.entries(errors)) {
            const errEl = document.getElementById(`err-${key}`);
            if (errEl) {
                errEl.textContent = Array.isArray(msgs) ? msgs[0] : msgs;
                errEl.classList.remove('hidden');
            }
        }
    }

    window.submitUpdateVoucher = async function() {
        clearErrors();
        const btnSubmit = document.getElementById('btn-submit');
        const btnText = document.getElementById('btn-text');
        const btnSpinner = document.getElementById('btn-spinner');

        const payload = {
            code: document.getElementById('voucher-code').value.trim().toUpperCase(),
            title: document.getElementById('voucher-title').value.trim(),
            discount_type: document.getElementById('voucher-discount-type').value,
            discount_value: parseFloat(document.getElementById('voucher-discount-value').value) || 0,
            usage_limit: document.getElementById('voucher-usage-limit').value ? parseInt(document.getElementById('voucher-usage-limit').value) : null,
            is_active: document.getElementById('voucher-is-active').value === '1' ? 1 : 0,
            start_date: document.getElementById('voucher-start-date').value || null,
            end_date: document.getElementById('voucher-end-date').value || null,
            description: document.getElementById('voucher-description').value.trim(),
            is_notified: document.getElementById('voucher-is-notified').checked ? 1 : 0
        };

        btnSubmit.disabled = true;
        btnText.textContent = 'Đang cập nhật...';
        btnSpinner.classList.remove('hidden');

        try {
            const res = await fetch(API_URL, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            });

            const result = await res.json();

            btnSubmit.disabled = false;
            btnText.textContent = 'Cập nhật Voucher';
            btnSpinner.classList.add('hidden');

            if (res.ok || result.success) {
                showToast('success', result.message || 'Cập nhật mã Voucher thành công!');
                setTimeout(() => {
                    window.location.href = "{{ route('admin.voucher.index') }}";
                }, 1000);
            } else if (res.status === 422 && result.errors) {
                showErrors(result.errors);
                showToast('error', result.message || 'Vui lòng kiểm tra lại các trường thông tin.');
            } else {
                showToast('error', result.message || 'Không thể cập nhật Voucher.');
            }
        } catch (e) {
            btnSubmit.disabled = false;
            btnText.textContent = 'Cập nhật Voucher';
            btnSpinner.classList.add('hidden');
            showToast('error', 'Lỗi kết nối khi gửi yêu cầu.');
            console.error(e);
        }
    };
})();
</script>
@endsection