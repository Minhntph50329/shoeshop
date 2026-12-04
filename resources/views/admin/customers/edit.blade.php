@extends('layouts.admin')

@section('title', 'Chỉnh sửa người dùng - Veloce Admin')
@section('page_title', 'Chỉnh sửa người dùng')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-[#171717]">Chỉnh sửa người dùng: {{ $customer->fullname ?? $customer->email }}</h2>
            <p class="text-sm text-[#737373]">Cập nhật thông tin tài khoản, phân quyền và lý do khóa tài khoản qua RESTful API</p>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-2 px-4 py-2 bg-[#F3F3F0] hover:bg-[#EAEAE7] text-[#404040] rounded-xl text-xs font-bold transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <form id="customer-edit-form" class="space-y-6">
        @csrf

        <!-- Personal Info Card -->
        <div class="bg-white p-6 rounded-xl border border-[#EAEAE7] shadow-none space-y-4">
            <h3 class="text-sm font-bold text-[#171717] uppercase tracking-wider border-b pb-3 border-[#EAEAE7]">Thông tin cá nhân & Tài khoản</h3>

            <div class="flex items-center gap-4 py-2">
                @if($customer->avatar)
                    <img id="avatar-preview" src="{{ asset($customer->avatar) }}" alt="{{ $customer->fullname }}" class="w-16 h-16 rounded-full object-cover border-2 border-[#F0C9B4]">
                @else
                    <div id="avatar-placeholder" class="w-16 h-16 rounded-full bg-[#FCEDE5] text-[#B85F35] font-black flex items-center justify-center text-xl uppercase border-2 border-[#EFC1A8]">
                        {{ substr($customer->fullname ?? $customer->email, 0, 1) }}
                    </div>
                    <img id="avatar-preview" src="" alt="Avatar preview" class="w-16 h-16 rounded-full object-cover border-2 border-[#F0C9B4] hidden">
                @endif
                <div>
                    <h4 class="font-bold text-[#171717]">{{ $customer->fullname }}</h4>
                    <p class="text-xs text-[#737373]">ID: #{{ $customer->id }} | Ngày tham gia: {{ $customer->created_at ? $customer->created_at->format('d/m/Y') : 'N/A' }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Họ và tên <span class="text-rose-500">*</span></label>
                    <input type="text" id="fullname" name="fullname" value="{{ $customer->fullname }}"
                        class="w-full py-2.5 px-3 border border-[#E2E2DE] rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition">
                    <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="fullname"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Địa chỉ Email <span class="text-rose-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ $customer->email }}"
                        class="w-full py-2.5 px-3 border border-[#E2E2DE] rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition">
                    <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="email"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Số điện thoại</label>
                    <input type="text" id="phone_number" name="phone_number" value="{{ $customer->phone_number }}"
                        class="w-full py-2.5 px-3 border border-[#E2E2DE] rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition">
                    <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="phone_number"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Đổi mật khẩu (Bỏ trống nếu không đổi)</label>
                    <input type="password" id="password" name="password" placeholder="••••••••"
                        class="w-full py-2.5 px-3 border border-[#E2E2DE] rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition">
                    <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="password"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Giới tính</label>
                    <select id="gender" name="gender" class="w-full py-2.5 px-3 border border-[#E2E2DE] rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition bg-white">
                        <option value="">-- Chọn giới tính --</option>
                        <option value="male" {{ $customer->gender == 'male' ? 'selected' : '' }}>Nam</option>
                        <option value="female" {{ $customer->gender == 'female' ? 'selected' : '' }}>Nữ</option>
                        <option value="other" {{ $customer->gender == 'other' ? 'selected' : '' }}>Khác</option>
                    </select>
                    <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="gender"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Ngày sinh</label>
                    <input type="date" id="birthday" name="birthday" value="{{ $customer->birthday ? $customer->birthday->format('Y-m-d') : '' }}"
                        class="w-full py-2.5 px-3 border border-[#E2E2DE] rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition">
                    <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="birthday"></p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Thay đổi Avatar</label>
                <input type="file" id="avatar" name="avatar" accept="image/*" class="w-full py-2 px-3 border border-[#E2E2DE] rounded-xl text-xs text-[#737373] file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#FCEDE5] file:text-[#B85F35] hover:file:bg-[#FCEDE5]">
                <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="avatar"></p>
            </div>
        </div>

        <!-- Role & Status Card -->
        <div class="bg-white p-6 rounded-xl border border-[#EAEAE7] shadow-none space-y-4">
            <h3 class="text-sm font-bold text-[#171717] uppercase tracking-wider border-b pb-3 border-[#EAEAE7]">Phân quyền & Trạng thái</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Vai trò (Role)</label>
                    <div class="flex items-center gap-2 py-2.5 px-3 bg-[#FAFAF8] border border-[#E2E2DE] rounded-xl text-xs text-[#404040] font-semibold">
                        <i data-lucide="user" class="w-4 h-4 text-[#737373]"></i>
                        <span>Khách hàng (Customer)</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Trạng thái <span class="text-rose-500">*</span></label>
                    <select id="status" name="status" class="w-full py-2.5 px-3 border border-[#E2E2DE] rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition bg-white">
                        <option value="active" {{ $customer->status == 'active' ? 'selected' : '' }}>Hoạt động</option>
                        <option value="locked" {{ $customer->status == 'locked' ? 'selected' : '' }}>Khóa tài khoản</option>
                    </select>
                    <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="status"></p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Lý do khóa (Nếu chọn Đã khóa)</label>
                <textarea id="reason_lock" name="reason_lock" rows="2" placeholder="Nhập lý do khóa tài khoản..."
                    class="w-full py-2.5 px-3 border border-[#E2E2DE] rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition">{{ $customer->reason_lock }}</textarea>
                <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="reason_lock"></p>
            </div>
        </div>

        <!-- Bank Details Card -->
        <div class="bg-white p-6 rounded-xl border border-[#EAEAE7] shadow-none space-y-4">
            <h3 class="text-sm font-bold text-[#171717] uppercase tracking-wider border-b pb-3 border-[#EAEAE7]">Thông tin Ngân hàng</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Tên ngân hàng</label>
                    <input type="text" id="bank_name" name="bank_name" value="{{ $customer->bank_name }}"
                        class="w-full py-2.5 px-3 border border-[#E2E2DE] rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition">
                    <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="bank_name"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Tên chủ tài khoản</label>
                    <input type="text" id="user_bank_name" name="user_bank_name" value="{{ $customer->user_bank_name }}"
                        class="w-full py-2.5 px-3 border border-[#E2E2DE] rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition">
                    <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="user_bank_name"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#404040] uppercase tracking-wider mb-2">Số tài khoản</label>
                    <input type="text" id="bank_account" name="bank_account" value="{{ $customer->bank_account }}"
                        class="w-full py-2.5 px-3 border border-[#E2E2DE] rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition">
                    <p class="text-xs text-rose-500 mt-1 hidden" data-error-for="bank_account"></p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.customers.index') }}" class="px-5 py-3 bg-[#F3F3F0] hover:bg-[#EAEAE7] text-[#404040] rounded-xl text-xs font-bold transition">Hủy bỏ</a>
            <button type="submit" id="btn-submit" class="px-6 py-3 bg-[#D97745] hover:bg-[#BD6339] text-white rounded-xl text-xs font-bold shadow-md shadow-[#D97745]/10 transition flex items-center gap-2">
                <span>Cập nhật thông tin</span>
            </button>
        </div>
    </form>
</div>

<script>
(function() {
    const CUSTOMER_ID = {{ $customer->id }};
    const API_URL = "{{ url('/api/customers') }}/" + CUSTOMER_ID;
    const CSRF_TOKEN = '{{ csrf_token() }}';
    const form = document.getElementById('customer-edit-form');
    const btnSubmit = document.getElementById('btn-submit');

    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-md border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-[#EFF6F0] border-[#D7E7D8] text-[#356343]' : 'bg-rose-50 border-rose-200 text-rose-800'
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
        document.querySelectorAll('[data-error-for]').forEach(el => {
            el.textContent = '';
            el.classList.add('hidden');
        });
    }

    function showErrors(errors) {
        for (const [field, messages] of Object.entries(errors)) {
            const errEl = document.querySelector(`[data-error-for="${field}"]`);
            if (errEl) {
                errEl.textContent = messages[0];
                errEl.classList.remove('hidden');
            }
        }
    }

    // Avatar preview when choosing file
    const avatarInput = document.getElementById('avatar');
    if (avatarInput) {
        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    const preview = document.getElementById('avatar-preview');
                    const placeholder = document.getElementById('avatar-placeholder');
                    if (preview) {
                        preview.src = evt.target.result;
                        preview.classList.remove('hidden');
                    }
                    if (placeholder) {
                        placeholder.classList.add('hidden');
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        clearErrors();

        const btnSpan = btnSubmit.querySelector('span');
        btnSubmit.disabled = true;
        btnSubmit.style.opacity = '0.7';
        btnSpan.textContent = 'Đang cập nhật...';

        const formData = new FormData(form);

        try {
            const res = await fetch(API_URL, {
                method: 'POST', // Gửi POST tới endpoint update (hỗ trợ multipart upload avatar)
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: formData
            });

            const json = await res.json();

            if (json.success) {
                showToast('success', json.message || 'Cập nhật thông tin khách hàng thành công!');
                setTimeout(() => {
                    window.location.href = "{{ route('admin.customers.index') }}";
                }, 1000);
            } else {
                btnSubmit.disabled = false;
                btnSubmit.style.opacity = '';
                btnSpan.textContent = 'Cập nhật thông tin';

                if (res.status === 422 && json.errors) {
                    showErrors(json.errors);
                    showToast('error', 'Vui lòng kiểm tra lại các trường thông tin.');
                } else {
                    showToast('error', json.message || 'Có lỗi xảy ra.');
                }
            }
        } catch (err) {
            btnSubmit.disabled = false;
            btnSubmit.style.opacity = '';
            btnSpan.textContent = 'Cập nhật thông tin';
            showToast('error', 'Lỗi kết nối đến máy chủ.');
        }
    });
})();
</script>
@endsection
