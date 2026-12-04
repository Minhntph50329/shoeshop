@extends('layouts.admin')

@section('title', 'Chỉnh sửa Thương hiệu')
@section('page_title', 'Chỉnh sửa Thương hiệu')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#D97745] mb-2">Quản lý thương hiệu</p>
            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#242424]" id="page-heading">Chỉnh sửa thương hiệu: {{ $brand->name }}</h2>
            <p class="text-sm text-[#737373] mt-1.5">Cập nhật thông tin thương hiệu thông qua RESTful API</p>
        </div>
        <a href="{{ route('admin.brand.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-[#F4F4F1] text-[#404040] border border-[#EAEAE7] rounded-xl text-sm font-semibold transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <!-- Loading State -->
    <div id="loading-state" class="w-full py-14 flex flex-col items-center justify-center bg-white border border-[#EAEAE7] rounded-2xl">
        <div class="w-8 h-8 border-[3px] border-[#D97745] border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-4 text-xs font-semibold text-[#737373]">Đang tải dữ liệu thương hiệu từ API...</span>
    </div>

    <!-- Alert Container -->
    <div id="form-alert" class="hidden p-4 rounded-xl text-xs font-semibold flex items-start gap-2"></div>

    <form id="edit-brand-form" class="hidden bg-white p-5 sm:p-7 rounded-2xl border border-[#EAEAE7] shadow-[0_8px_30px_rgba(0,0,0,0.035)] space-y-7">
        <div class="space-y-2">
            <label for="brand-name" class="block text-sm font-semibold text-[#404040]">Tên thương hiệu <span class="text-[#D97745]">*</span></label>
            <input type="text" name="name" id="brand-name" class="w-full px-4 py-3 rounded-xl border border-[#EAEAE7] bg-[#FAFAF8] text-sm text-[#242424] placeholder:text-[#A3A3A3] focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition">
            <div id="error-name" class="text-rose-600 text-xs mt-1 hidden flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
            </div>
        </div>

        <div class="space-y-3">
            <label for="brand-logo" class="block text-sm font-semibold text-[#404040]">Logo thương hiệu</label>
            <div id="current-logo-container" class="mb-3 hidden">
                <span class="text-xs font-medium text-[#737373] block mb-2">Logo hiện tại</span>
                <div class="inline-flex items-center justify-center w-28 h-28 bg-[#FAFAF8] border border-[#EAEAE7] rounded-xl p-3">
                    <img id="current-logo" src="#" alt="Logo hiện tại" class="w-full h-full object-contain">
                </div>
            </div>
            <label for="brand-logo" class="group flex flex-col sm:flex-row sm:items-center gap-3 p-4 rounded-xl border border-dashed border-[#D8D8D2] bg-[#FAFAF8] hover:border-[#D97745] hover:bg-[#FDF9F6] transition cursor-pointer">
                <span class="flex items-center justify-center w-11 h-11 rounded-xl bg-white border border-[#EAEAE7] text-[#D97745] shrink-0">
                    <i data-lucide="image-plus" class="w-5 h-5"></i>
                </span>
                <span class="min-w-0">
                    <span class="block text-sm font-semibold text-[#404040]">Chọn logo mới</span>
                    <span class="block text-xs text-[#858585] mt-1">Định dạng hình ảnh được hỗ trợ</span>
                </span>
                <span class="sm:ml-auto text-xs font-semibold text-[#D97745]">Duyệt tệp</span>
                <input type="file" name="logo" id="brand-logo" accept="image/*" class="sr-only">
            </label>
            <div id="new-logo-preview-container" class="mt-3 hidden">
                <span class="text-xs font-medium text-[#737373] block mb-2">Ảnh mới thay thế</span>
                <div class="inline-flex items-center justify-center w-28 h-28 bg-[#FAFAF8] border border-[#EAEAE7] rounded-xl p-3">
                    <img id="new-logo-preview" src="#" alt="Preview mới" class="w-full h-full object-contain">
                </div>
            </div>
            <div id="error-logo" class="text-rose-600 text-xs mt-1 hidden flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
            </div>
        </div>

        <div class="border-t border-[#EAEAE7] pt-6">
            <p class="text-sm font-semibold text-[#404040] mb-4">Trạng thái hiển thị</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="flex items-center gap-3 p-4 rounded-xl border border-[#EAEAE7] bg-[#FAFAF8] hover:border-[#D8B09B] cursor-pointer transition">
                    <input type="checkbox" name="is_active" id="brand-is-active" value="1" class="w-4 h-4 accent-[#D97745] rounded border-[#D4D4D0] focus:ring-[#D97745]">
                    <span>
                        <span class="block text-sm font-semibold text-[#404040]">Kích hoạt</span>
                        <span class="block text-xs text-[#858585] mt-0.5">Thương hiệu đang hoạt động</span>
                    </span>
                </label>

                <label class="flex items-center gap-3 p-4 rounded-xl border border-[#EAEAE7] bg-[#FAFAF8] hover:border-[#D8B09B] cursor-pointer transition">
                    <input type="checkbox" name="is_visible" id="brand-is-visible" value="1" class="w-4 h-4 accent-[#D97745] rounded border-[#D4D4D0] focus:ring-[#D97745]">
                    <span>
                        <span class="block text-sm font-semibold text-[#404040]">Hiển thị trên giao diện</span>
                        <span class="block text-xs text-[#858585] mt-0.5">Cho phép khách hàng nhìn thấy</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-5 border-t border-[#EAEAE7]">
            <a href="{{ route('admin.brand.index') }}" class="inline-flex items-center justify-center px-5 py-3 bg-white hover:bg-[#F4F4F1] text-[#525252] border border-[#EAEAE7] rounded-xl text-sm font-semibold transition-colors">
                Hủy
            </a>
            <button type="submit" id="btn-submit" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#D97745] hover:bg-[#BD6338] disabled:opacity-60 disabled:cursor-not-allowed text-white rounded-xl text-sm font-semibold transition-colors shadow-sm shadow-[#D97745]/15">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span id="btn-text">Cập nhật thương hiệu (API)</span>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const brandId = {{ $brand->id }};
    const API_URL = "{{ url('/api/brands') }}/" + brandId;

    const loadingState = document.getElementById('loading-state');
    const form = document.getElementById('edit-brand-form');
    const nameInput = document.getElementById('brand-name');
    const logoInput = document.getElementById('brand-logo');
    const currentLogoContainer = document.getElementById('current-logo-container');
    const currentLogo = document.getElementById('current-logo');
    const newLogoPreviewContainer = document.getElementById('new-logo-preview-container');
    const newLogoPreview = document.getElementById('new-logo-preview');
    const isActiveInput = document.getElementById('brand-is-active');
    const isVisibleInput = document.getElementById('brand-is-visible');
    const btnSubmit = document.getElementById('btn-submit');
    const btnText = document.getElementById('btn-text');

    // Preview new logo
    if (logoInput) {
        logoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    newLogoPreview.src = e.target.result;
                    newLogoPreviewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                newLogoPreviewContainer.classList.add('hidden');
            }
        });
    }

    // Fetch Brand Detail from API
    async function fetchBrandDetail() {
        try {
            const res = await fetch(API_URL, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();

            if (json.success && json.data) {
                const b = json.data;
                document.getElementById('page-heading').textContent = `Chỉnh sửa thương hiệu: ${b.name}`;
                nameInput.value = b.name;
                isActiveInput.checked = !!b.is_active;
                isVisibleInput.checked = !!b.is_visible;

                if (b.logo_url) {
                    currentLogo.src = b.logo_url;
                    currentLogoContainer.classList.remove('hidden');
                }

                loadingState.classList.add('hidden');
                form.classList.remove('hidden');
                if (window.lucide) lucide.createIcons();
            } else {
                throw new Error(json.message || 'Không tìm thấy thương hiệu');
            }
        } catch (err) {
            loadingState.innerHTML = `<span class="text-rose-500 font-semibold text-sm">${err.message || 'Lỗi khi tải thông tin thương hiệu.'}</span>`;
            console.error(err);
        }
    }

    // Clear Errors
    function clearErrors() {
        ['name', 'logo'].forEach(field => {
            const errDiv = document.getElementById(`error-${field}`);
            if (errDiv) {
                errDiv.classList.add('hidden');
                errDiv.querySelector('span').textContent = '';
            }
        });
        const alertBox = document.getElementById('form-alert');
        alertBox.className = 'hidden p-4 rounded-xl text-xs font-semibold flex items-start gap-2';
        alertBox.innerHTML = '';
    }

    // Form Submit
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        clearErrors();

        const formData = new FormData();
        formData.append('_method', 'PUT');
        formData.append('name', nameInput.value.trim());

        if (logoInput.files[0]) {
            formData.append('logo', logoInput.files[0]);
        }
        formData.append('is_active', isActiveInput.checked ? '1' : '0');
        formData.append('is_visible', isVisibleInput.checked ? '1' : '0');

        btnSubmit.disabled = true;
        btnText.textContent = 'Đang cập nhật...';

        try {
            // Post to update route (supports multipart/form-data with file)
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });

            const json = await res.json();

            if (res.ok && json.success) {
                const alertBox = document.getElementById('form-alert');
                alertBox.className = 'p-4 rounded-xl text-xs font-semibold flex items-start gap-2 bg-emerald-50 border border-emerald-200 text-emerald-800';
                alertBox.innerHTML = `<i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i> <span>${json.message || 'Cập nhật thương hiệu thành công! Đang chuyển hướng...'}</span>`;
                lucide.createIcons();

                setTimeout(() => {
                    window.location.href = "{{ route('admin.brand.index') }}";
                }, 1000);
            } else if (res.status === 422) {
                const alertBox = document.getElementById('form-alert');
                alertBox.className = 'p-4 rounded-xl text-xs font-semibold flex items-start gap-2 bg-rose-50 border border-rose-200 text-rose-800';
                alertBox.innerHTML = `<i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i> <span>${json.message || 'Dữ liệu không hợp lệ, vui lòng kiểm tra lại.'}</span>`;

                if (json.errors) {
                    for (const [key, msgs] of Object.entries(json.errors)) {
                        const errDiv = document.getElementById(`error-${key}`);
                        if (errDiv) {
                            errDiv.classList.remove('hidden');
                            errDiv.querySelector('span').textContent = msgs[0];
                        }
                    }
                }
                lucide.createIcons();
                btnSubmit.disabled = false;
                btnText.textContent = 'Cập nhật thương hiệu (API)';
            } else {
                throw new Error(json.message || 'Lỗi xử lý API.');
            }
        } catch (err) {
            const alertBox = document.getElementById('form-alert');
            alertBox.className = 'p-4 rounded-xl text-xs font-semibold flex items-start gap-2 bg-rose-50 border border-rose-200 text-rose-800';
            alertBox.innerHTML = `<i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i> <span>${err.message || 'Không thể gửi dữ liệu đến API.'}</span>`;
            lucide.createIcons();
            btnSubmit.disabled = false;
            btnText.textContent = 'Cập nhật thương hiệu (API)';
        }
    });

    fetchBrandDetail();
});
</script>
@endsection
