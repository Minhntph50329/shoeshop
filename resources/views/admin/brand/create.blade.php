@extends('layouts.admin')

@section('title', 'Thêm Thương hiệu mới')
@section('page_title', 'Thêm Thương hiệu')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h2 class="text-xl font-bold text-neutral-900">Thêm thương hiệu mới</h2>
            <p class="mt-1 text-sm text-neutral-500">Tạo thương hiệu mới thông qua RESTful API</p>
        </div>
        <a href="{{ route('admin.brand.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-neutral-100 px-4 py-2.5 text-sm font-semibold text-neutral-700 transition hover:bg-neutral-200">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Quay lại
        </a>
    </div>

    <!-- Alert Container -->
    <div id="form-alert" class="hidden items-start gap-2 rounded-xl p-4 text-xs font-semibold"></div>

    <form id="create-brand-form" class="space-y-6 rounded-2xl border border-[#EAEAE7] bg-white p-5 shadow-sm sm:p-6">
        <div>
            <label class="mb-2 block text-sm font-semibold text-neutral-700">Tên thương hiệu <span class="text-rose-500">*</span></label>
            <input type="text" name="name" id="brand-name" class="w-full rounded-xl border border-[#EAEAE7] px-4 py-3 text-sm text-neutral-800 placeholder:text-neutral-400 transition focus:border-[#D97745] focus:outline-none focus:ring-2 focus:ring-[#D97745]/15" placeholder="VD: Nike, Adidas, Puma...">
            <div id="error-name" class="mt-1 hidden items-center gap-1 text-xs text-rose-500">
                <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i> <span></span>
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-neutral-700">Logo thương hiệu</label>
            <input type="file" name="logo" id="brand-logo" accept="image/*" class="w-full text-sm text-neutral-500 file:mr-4 file:rounded-lg file:border-0 file:bg-[#FDF1EB] file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-[#BD6338] hover:file:bg-[#F9E5DA]">
            <div id="logo-preview-container" class="mt-3 hidden">
                <img id="logo-preview" src="#" alt="Preview" class="h-20 w-20 rounded-xl border border-[#EAEAE7] bg-[#F7F7F4] object-contain p-2">
            </div>
            <div id="error-logo" class="mt-1 hidden items-center gap-1 text-xs text-rose-500">
                <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i> <span></span>
            </div>
        </div>

        <div class="flex flex-col gap-4 border-t border-[#EAEAE7] pt-6 sm:flex-row sm:items-center sm:gap-6">
            <label class="flex cursor-pointer items-center gap-3">
                <input type="checkbox" name="is_active" id="brand-is-active" value="1" checked class="h-4 w-4 rounded border-neutral-300 text-[#D97745] focus:ring-[#D97745]">
                <span class="text-sm font-medium text-neutral-700">Kích hoạt (Hoạt động)</span>
            </label>

            <label class="flex cursor-pointer items-center gap-3">
                <input type="checkbox" name="is_visible" id="brand-is-visible" value="1" checked class="h-4 w-4 rounded border-neutral-300 text-[#D97745] focus:ring-[#D97745]">
                <span class="text-sm font-medium text-neutral-700">Hiển thị trên giao diện</span>
            </label>
        </div>

        <div class="flex flex-col-reverse justify-end gap-3 border-t border-[#EAEAE7] pt-5 sm:flex-row">
            <a href="{{ route('admin.brand.index') }}" class="rounded-xl bg-neutral-100 px-5 py-2.5 text-center text-sm font-semibold text-neutral-700 transition hover:bg-neutral-200">
                Hủy
            </a>
            <button type="submit" id="btn-submit" class="flex items-center justify-center gap-2 rounded-xl bg-[#D97745] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#BD6338] disabled:cursor-not-allowed disabled:opacity-60">
                <i data-lucide="save" class="h-4 w-4"></i>
                <span id="btn-text">Lưu thương hiệu (API)</span>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const API_URL = "{{ url('/api/brands') }}";
    const form = document.getElementById('create-brand-form');
    const logoInput = document.getElementById('brand-logo');
    const logoPreviewContainer = document.getElementById('logo-preview-container');
    const logoPreview = document.getElementById('logo-preview');
    const btnSubmit = document.getElementById('btn-submit');
    const btnText = document.getElementById('btn-text');

    // Logo preview
    if (logoInput) {
        logoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    logoPreview.src = e.target.result;
                    logoPreviewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                logoPreviewContainer.classList.add('hidden');
            }
        });
    }

    // Clear errors
    function clearErrors() {
        ['name', 'logo'].forEach(field => {
            const errDiv = document.getElementById(`error-${field}`);
            if (errDiv) {
                errDiv.classList.add('hidden');
                errDiv.querySelector('span').textContent = '';
            }
        });
        const alertBox = document.getElementById('form-alert');
        alertBox.className = 'hidden items-start gap-2 rounded-xl p-4 text-xs font-semibold';
        alertBox.innerHTML = '';
    }

    // Form submit
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        clearErrors();

        const formData = new FormData();
        const nameVal = document.getElementById('brand-name').value.trim();
        formData.append('name', nameVal);

        if (logoInput.files[0]) {
            formData.append('logo', logoInput.files[0]);
        }
        formData.append('is_active', document.getElementById('brand-is-active').checked ? '1' : '0');
        formData.append('is_visible', document.getElementById('brand-is-visible').checked ? '1' : '0');

        btnSubmit.disabled = true;
        btnText.textContent = 'Đang lưu...';

        try {
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });

            const json = await res.json();

            if (res.status === 201 || json.success) {
                const alertBox = document.getElementById('form-alert');
                alertBox.className = 'flex items-start gap-2 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-semibold text-emerald-800';
                alertBox.innerHTML = `<i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i> <span>${json.message || 'Thêm thương hiệu thành công! Đang chuyển hướng...'}</span>`;
                lucide.createIcons();

                setTimeout(() => {
                    window.location.href = "{{ route('admin.brand.index') }}";
                }, 1000);
            } else if (res.status === 422) {
                const alertBox = document.getElementById('form-alert');
                alertBox.className = 'flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs font-semibold text-rose-800';
                alertBox.innerHTML = `<i data-lucide="alert-circle" class="h-4 w-4 shrink-0"></i> <span>${json.message || 'Dữ liệu không hợp lệ, vui lòng kiểm tra lại.'}</span>`;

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
                btnText.textContent = 'Lưu thương hiệu (API)';
            } else {
                throw new Error(json.message || 'Lỗi xử lý API.');
            }
        } catch (err) {
            const alertBox = document.getElementById('form-alert');
            alertBox.className = 'flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs font-semibold text-rose-800';
            alertBox.innerHTML = `<i data-lucide="alert-circle" class="h-4 w-4 shrink-0"></i> <span>${err.message || 'Không thể gửi dữ liệu đến API.'}</span>`;
            lucide.createIcons();
            btnSubmit.disabled = false;
            btnText.textContent = 'Lưu thương hiệu (API)';
        }
    });
});
</script>
@endsection
