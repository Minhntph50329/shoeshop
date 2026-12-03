@extends('layouts.admin')

@section('title', 'Chỉnh sửa Voucher - Veloce Admin')
@section('page_title', 'Chỉnh sửa mã giảm giá')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Chỉnh sửa Voucher: <span class="text-indigo-600 font-mono">{{ $coupon->code }}</span></h2>
            <p class="text-sm text-slate-500">Cập nhật giá trị và thời gian áp dụng qua RESTful API</p>
        </div>
        <a href="{{ route('admin.voucher.index') }}" class="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <form id="edit-voucher-form" class="space-y-6 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm" onsubmit="event.preventDefault(); window.submitUpdateVoucher();">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Mã Voucher -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Mã Voucher (Code) <span class="text-rose-500">*</span></label>
                <input type="text" id="voucher-code" name="code" value="{{ $coupon->code }}" 
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs font-mono font-bold text-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 uppercase transition">
                <p id="err-code" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Tiêu đề Voucher -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tiêu đề Voucher</label>
                <input type="text" id="voucher-title" name="title" value="{{ $coupon->title }}" 
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                <p id="err-title" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Loại giảm giá -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Loại giảm giá <span class="text-rose-500">*</span></label>
                <select id="voucher-discount-type" name="discount_type" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <option value="fixed" {{ $coupon->discount_type === 'fixed' ? 'selected' : '' }}>Giảm số tiền cố định (VNĐ)</option>
                    <option value="percent" {{ $coupon->discount_type === 'percent' ? 'selected' : '' }}>Giảm theo phần trăm (%)</option>
                </select>
                <p id="err-discount_type" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Giá trị giảm -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Giá trị giảm <span class="text-rose-500">*</span></label>
                <input type="number" id="voucher-discount-value" name="discount_value" value="{{ (float)$coupon->discount_value }}" min="0" step="any" 
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs font-bold focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                <p id="err-discount_value" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Giới hạn số lần dùng -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Giới hạn số lần dùng (Tối đa)</label>
                <input type="number" id="voucher-usage-limit" name="usage_limit" value="{{ $coupon->usage_limit }}" placeholder="Đã dùng: {{ $coupon->usage_count }}" min="1" 
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                <p class="text-[11px] text-slate-400 mt-1">Đã sử dụng trong đơn hàng: <strong class="text-slate-700">{{ $coupon->usage_count }}</strong> lần</p>
                <p id="err-usage_limit" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Trạng thái kích hoạt -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Trạng thái kích hoạt <span class="text-rose-500">*</span></label>
                <select id="voucher-is-active" name="is_active" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <option value="1" {{ $coupon->is_active ? 'selected' : '' }}>Kích hoạt (Active)</option>
                    <option value="0" {{ !$coupon->is_active ? 'selected' : '' }}>Khóa (Inactive)</option>
                </select>
                <p id="err-is_active" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Ngày bắt đầu -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Ngày bắt đầu</label>
                <input type="datetime-local" id="voucher-start-date" name="start_date" 
                    value="{{ $coupon->start_date ? $coupon->start_date->format('Y-m-d\TH:i') : '' }}" 
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                <p id="err-start_date" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Ngày kết thúc -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Ngày kết thúc</label>
                <input type="datetime-local" id="voucher-end-date" name="end_date" 
                    value="{{ $coupon->end_date ? $coupon->end_date->format('Y-m-d\TH:i') : '' }}" 
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                <p id="err-end_date" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>
        </div>

        <!-- Mô tả -->
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Mô tả điều kiện sử dụng</label>
            <textarea id="voucher-description" name="description" rows="3" 
                class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">{{ $coupon->description }}</textarea>
            <p id="err-description" class="text-xs text-rose-500 mt-1 hidden"></p>
        </div>

        <!-- Gửi thông báo -->
        <div class="flex items-center gap-2">
            <input type="checkbox" id="voucher-is-notified" name="is_notified" value="1" {{ $coupon->is_notified ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 rounded">
            <label for="voucher-is-notified" class="text-xs font-bold text-slate-700 cursor-pointer">Đã gửi thông báo cho người dùng</label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.voucher.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">Hủy bỏ</a>
            <button type="submit" id="btn-submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-200 transition flex items-center gap-2">
                <span id="btn-text">Cập nhật Voucher</span>
                <div id="btn-spinner" class="hidden w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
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
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'
        }`;
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        toast.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 shrink-0"></i><span>${message}</span>`;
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
