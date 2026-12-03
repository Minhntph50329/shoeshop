@extends('layouts.admin')

@section('title', 'Thêm mới nhân viên - Veloce Admin')
@section('page_title', 'Thêm mới nhân sự')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Thêm mới nhân sự & Quản trị</h2>
            <p class="text-sm text-slate-500">Tạo tài khoản Super Admin, Admin hoặc Nhân viên mới</p>
        </div>
        <a href="{{ route('admin.staffs.index') }}" class="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <form id="staff-create-form" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Personal Info Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider border-b pb-3 border-slate-100">Thông tin cá nhân & Tài khoản</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Họ và tên <span class="text-rose-500">*</span></label>
                    <input type="text" name="fullname" value="{{ old('fullname') }}" placeholder="Nguyễn Văn A"
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <p data-error-for="fullname" class="hidden text-xs text-rose-500 mt-1"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Địa chỉ Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="staff@example.com"
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <p data-error-for="email" class="hidden text-xs text-rose-500 mt-1"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Số điện thoại</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" placeholder="0912345678"
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <p data-error-for="phone_number" class="hidden text-xs text-rose-500 mt-1"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Mật khẩu <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" placeholder="••••••••"
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <p data-error-for="password" class="hidden text-xs text-rose-500 mt-1"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Giới tính</label>
                    <select name="gender" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                        <option value="">-- Chọn giới tính --</option>
                        <option value="male">Nam</option>
                        <option value="female">Nữ</option>
                        <option value="other">Khác</option>
                    </select>
                    <p data-error-for="gender" class="hidden text-xs text-rose-500 mt-1"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Ngày sinh</label>
                    <input type="date" name="birthday" value="{{ old('birthday') }}"
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <p data-error-for="birthday" class="hidden text-xs text-rose-500 mt-1"></p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Ảnh đại diện (Avatar)</label>
                <input type="file" name="avatar" accept="image/*" class="w-full py-2 px-3 border border-slate-200 rounded-xl text-xs text-slate-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <p data-error-for="avatar" class="hidden text-xs text-rose-500 mt-1"></p>
            </div>
        </div>

        <!-- Role & Status Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider border-b pb-3 border-slate-100">Phân quyền & Trạng thái</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Vai trò (Role) <span class="text-rose-500">*</span></label>
                    <select name="role" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role', 'Staff') == $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @if(auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('Super Admin'))
                        <p class="text-[10px] text-slate-500 mt-1 italic">* Admin chỉ có quyền tạo tài khoản Nhân viên (Staff).</p>
                    @endif
                    <p data-error-for="role" class="hidden text-xs text-rose-500 mt-1"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Trạng thái <span class="text-rose-500">*</span></label>
                    <select name="status" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                        <option value="active">Hoạt động</option>
                        <option value="locked">Khóa tài khoản</option>
                    </select>
                    <p data-error-for="status" class="hidden text-xs text-rose-500 mt-1"></p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Lý do khóa (Nếu chọn Đã khóa)</label>
                <textarea name="reason_lock" rows="2" placeholder="Nhập lý do tại sao tài khoản này bị khóa..."
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition"></textarea>
                <p data-error-for="reason_lock" class="hidden text-xs text-rose-500 mt-1"></p>
            </div>
        </div>

        <!-- Bank Details Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider border-b pb-3 border-slate-100">Thông tin Ngân hàng (Dùng để trả lương / giao dịch)</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tên ngân hàng</label>
                    <input type="text" name="bank_name" placeholder="Vietcombank, MB Bank..."
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tên chủ tài khoản</label>
                    <input type="text" name="user_bank_name" placeholder="NGUYEN VAN A"
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Số tài khoản</label>
                    <input type="text" name="bank_account" placeholder="123456789"
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.staffs.index') }}" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">Hủy bỏ</a>
            <button type="submit" id="btn-submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-200 transition">
                <span>Thêm nhân viên</span>
            </button>
        </div>
    </form>
</div>

<script>
(function() {
    const API_URL = "{{ url('/api/staffs') }}";
    const CSRF_TOKEN = '{{ csrf_token() }}';
    const form = document.getElementById('staff-create-form');
    const btnSubmit = document.getElementById('btn-submit');

    function showToast(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'
        }`;
        toast.innerHTML = `<i data-lucide="${type === 'success' ? 'check-circle' : 'alert-circle'}" class="w-4 h-4 shrink-0"></i><span>${message}</span>`;
        container.appendChild(toast);
        if (window.lucide) lucide.createIcons();
        setTimeout(() => toast.classList.remove('translate-y-2', 'opacity-0'), 10);
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    }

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

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        clearErrors();

        const btnSpan = btnSubmit.querySelector('span');
        btnSubmit.disabled = true;
        btnSubmit.style.opacity = '0.7';
        btnSpan.textContent = 'Đang lưu...';

        try {
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: new FormData(form)
            });
            const json = await res.json();

            if (res.ok && json.success) {
                showToast('success', json.message);
                setTimeout(() => {
                    window.location.href = "{{ route('admin.staffs.index') }}";
                }, 800);
            } else if (res.status === 422 && json.errors) {
                showErrors(json.errors);
                showToast('error', json.message || 'Vui lòng kiểm tra lại thông tin nhập.');
            } else {
                showToast('error', json.message || 'Không thể tạo nhân viên.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối đến máy chủ.');
        } finally {
            btnSubmit.disabled = false;
            btnSubmit.style.opacity = '1';
            btnSpan.textContent = 'Thêm nhân viên';
        }
    });
})();
</script>
@endsection
