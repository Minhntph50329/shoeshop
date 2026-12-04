@extends('layouts.admin')

@section('title', 'Chỉnh sửa nhân viên - Veloce Admin')
@section('page_title', 'Chỉnh sửa nhân sự')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#D97745] mb-2">Quản lý nhân sự</p>
            <h2 class="text-2xl font-semibold tracking-tight text-[#171717]">Chỉnh sửa nhân sự</h2>
            <p class="text-sm text-[#737373] mt-1">Cập nhật thông tin, phân quyền và trạng thái hoạt động</p>
        </div>
        <a href="{{ route('admin.staffs.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white border border-[#EAEAE7] hover:bg-[#F5F5F2] text-[#404040] rounded-lg text-xs font-semibold transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <form id="staff-edit-form" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <section class="bg-white border border-[#EAEAE7] rounded-xl overflow-hidden">
            <div class="px-6 py-5 border-b border-[#EAEAE7]">
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#D97745]">01 / Hồ sơ</p>
                <h3 class="text-base font-semibold text-[#171717] mt-1">Thông tin cá nhân & Tài khoản</h3>
                <p class="text-xs text-[#737373] mt-1">Thông tin cơ bản và thông tin đăng nhập của nhân sự</p>
            </div>

            <div class="p-6 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4 py-1">
                    <div class="shrink-0">
                        @if($staff->avatar)
                            <img id="avatar-preview" src="{{ asset($staff->avatar) }}" alt="{{ $staff->fullname }}" class="w-16 h-16 rounded-full object-cover border border-[#EAEAE7]">
                        @else
                            <img id="avatar-preview" src="" alt="" class="hidden w-16 h-16 rounded-full object-cover border border-[#EAEAE7]">
                            <div id="avatar-placeholder" class="w-16 h-16 rounded-full bg-[#F5F5F2] text-[#D97745] font-semibold flex items-center justify-center text-xl uppercase border border-[#EAEAE7]">
                                {{ substr($staff->fullname ?? $staff->email, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <h4 class="font-semibold text-[#171717]">{{ $staff->fullname ?? 'Chưa đặt tên' }}</h4>
                        <p class="text-xs text-[#737373] mt-1">ID: #{{ $staff->id }} <span class="mx-1.5 text-[#D4D4D0]">|</span> Ngày tham gia: {{ $staff->created_at ? $staff->created_at->format('d/m/Y') : 'N/A' }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#404040] mb-2">Họ và tên <span class="text-[#D97745]">*</span></label>
                        <input type="text" name="fullname" value="{{ old('fullname', $staff->fullname) }}"
                            class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#171717] placeholder:text-[#A3A3A3] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition">
                        <p data-error-for="fullname" class="hidden text-xs text-rose-600 mt-1.5"></p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#404040] mb-2">Địa chỉ Email <span class="text-[#D97745]">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $staff->email) }}"
                            class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#171717] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition">
                        <p data-error-for="email" class="hidden text-xs text-rose-600 mt-1.5"></p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#404040] mb-2">Số điện thoại</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number', $staff->phone_number) }}"
                            class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#171717] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition">
                        <p data-error-for="phone_number" class="hidden text-xs text-rose-600 mt-1.5"></p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#404040] mb-2">Đổi mật khẩu <span class="font-normal text-[#A3A3A3]">(Bỏ trống nếu không đổi)</span></label>
                        <input type="password" name="password" placeholder="••••••••"
                            class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#171717] placeholder:text-[#A3A3A3] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition">
                        <p data-error-for="password" class="hidden text-xs text-rose-600 mt-1.5"></p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#404040] mb-2">Giới tính</label>
                        <select name="gender" class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#404040] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition">
                            <option value="">-- Chọn giới tính --</option>
                            <option value="male" {{ old('gender', $staff->gender) == 'male' ? 'selected' : '' }}>Nam</option>
                            <option value="female" {{ old('gender', $staff->gender) == 'female' ? 'selected' : '' }}>Nữ</option>
                            <option value="other" {{ old('gender', $staff->gender) == 'other' ? 'selected' : '' }}>Khác</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#404040] mb-2">Ngày sinh</label>
                        <input type="date" name="birthday" value="{{ old('birthday', $staff->birthday ? $staff->birthday->format('Y-m-d') : '') }}"
                            class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#404040] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition">
                    </div>
                </div>

                <div class="pt-1">
                    <label class="block text-xs font-semibold text-[#404040] mb-2">Thay đổi Avatar</label>
                    <input type="file" id="avatar" name="avatar" accept="image/*" class="w-full py-2.5 px-3 border border-[#E5E5E2] rounded-lg text-xs text-[#737373] file:mr-4 file:py-2 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#F5F5F2] file:text-[#404040] hover:file:bg-[#ECECE8]">
                    <p data-error-for="avatar" class="hidden text-xs text-rose-600 mt-1.5"></p>
                </div>
            </div>
        </section>

        <section class="bg-white border border-[#EAEAE7] rounded-xl overflow-hidden">
            <div class="px-6 py-5 border-b border-[#EAEAE7]">
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#D97745]">02 / Quyền truy cập</p>
                <h3 class="text-base font-semibold text-[#171717] mt-1">Phân quyền & Trạng thái</h3>
                <p class="text-xs text-[#737373] mt-1">Thiết lập vai trò và tình trạng tài khoản</p>
            </div>

            <div class="p-6 space-y-5">
                @php
                    $currentUser = auth()->user();
                    $isCurrentUser = ($currentUser->id === $staff->id);
                    $targetRole = $staff->roles->first()->name ?? $staff->role ?? 'Staff';

                    $canEditRole = false;
                    if (!$isCurrentUser && $currentUser->hasAnyRole(['Super Admin', 'Admin'])) {
                        if ($currentUser->hasRole('Super Admin')) {
                            $canEditRole = true;
                        } elseif ($currentUser->hasRole('Admin') && !in_array($targetRole, ['Super Admin', 'Admin'])) {
                            $canEditRole = true;
                        }
                    }
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-[#404040] mb-2">Vai trò (Role) <span class="text-[#D97745]">*</span></label>
                        <select name="role" class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#404040] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition"
                            @if(!$canEditRole) disabled @endif>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ old('role', $targetRole) == $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                            @endforeach
                        </select>

                        @if(!$canEditRole)
                            <input type="hidden" name="role" value="{{ $targetRole }}">
                            @if($isCurrentUser)
                                <p class="text-[11px] text-[#737373] mt-2">* Bạn không thể tự đổi vai trò của chính mình</p>
                            @else
                                <p class="text-[11px] text-[#737373] mt-2">* Bạn không có quyền thay đổi vai trò của tài khoản này</p>
                            @endif
                        @endif
                        <p data-error-for="role" class="hidden text-xs text-rose-600 mt-1.5"></p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#404040] mb-2">Trạng thái <span class="text-[#D97745]">*</span></label>
                        <select name="status" class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#404040] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition">
                            <option value="active" {{ old('status', $staff->status) == 'active' ? 'selected' : '' }}>Hoạt động</option>
                            <option value="locked" {{ old('status', $staff->status) == 'locked' ? 'selected' : '' }}>Khóa tài khoản</option>
                        </select>
                        <p data-error-for="status" class="hidden text-xs text-rose-600 mt-1.5"></p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#404040] mb-2">Lý do khóa <span class="font-normal text-[#A3A3A3]">(Nếu chọn Đã khóa)</span></label>
                    <textarea name="reason_lock" rows="3" placeholder="Nhập lý do khóa tài khoản..."
                        class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#171717] placeholder:text-[#A3A3A3] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition resize-y">{{ old('reason_lock', $staff->reason_lock) }}</textarea>
                </div>
            </div>
        </section>

        <section class="bg-white border border-[#EAEAE7] rounded-xl overflow-hidden">
            <div class="px-6 py-5 border-b border-[#EAEAE7]">
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#D97745]">03 / Thanh toán</p>
                <h3 class="text-base font-semibold text-[#171717] mt-1">Thông tin ngân hàng</h3>
                <p class="text-xs text-[#737373] mt-1">Thông tin phục vụ trả lương và giao dịch</p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-[#404040] mb-2">Tên ngân hàng</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $staff->bank_name) }}"
                        class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#171717] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#404040] mb-2">Tên chủ tài khoản</label>
                    <input type="text" name="user_bank_name" value="{{ old('user_bank_name', $staff->user_bank_name) }}"
                        class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#171717] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#404040] mb-2">Số tài khoản</label>
                    <input type="text" name="bank_account" value="{{ old('bank_account', $staff->bank_account) }}"
                        class="w-full py-3 px-3.5 bg-white border border-[#E5E5E2] rounded-lg text-sm text-[#171717] focus:outline-none focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10 transition">
                </div>
            </div>
        </section>

        <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-1">
            <a href="{{ route('admin.staffs.index') }}" class="inline-flex items-center justify-center px-5 py-3 bg-white border border-[#E5E5E2] hover:bg-[#F5F5F2] text-[#525252] rounded-lg text-xs font-semibold transition">Hủy bỏ</a>
            <button type="submit" id="btn-submit" class="inline-flex items-center justify-center px-6 py-3 bg-[#171717] hover:bg-[#333333] text-white rounded-lg text-xs font-semibold transition disabled:cursor-not-allowed">
                <span>Cập nhật thông tin</span>
            </button>
        </div>
    </form>
</div>

<script>
(function() {
    const STAFF_ID = {{ $staff->id }};
    const API_URL = "{{ url('/api/staffs') }}/" + STAFF_ID;
    const CSRF_TOKEN = '{{ csrf_token() }}';
    const form = document.getElementById('staff-edit-form');
    const btnSubmit = document.getElementById('btn-submit');

    function showToast(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-lg shadow-lg border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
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
                    if (placeholder) placeholder.classList.add('hidden');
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
                showToast('error', json.message || 'Không thể cập nhật thông tin.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối đến máy chủ.');
        } finally {
            btnSubmit.disabled = false;
            btnSubmit.style.opacity = '1';
            btnSpan.textContent = 'Cập nhật thông tin';
        }
    });
})();
</script>
@endsection
