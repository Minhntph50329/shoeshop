@extends('layouts.admin')

@section('title', 'Thêm Thương hiệu mới')
@section('page_title', 'Thêm Thương hiệu')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Thêm thương hiệu mới</h2>
            <p class="text-sm text-slate-500">Tạo thương hiệu mới thông qua RESTful API</p>
        </div>
        <a href="{{ route('admin.brand.index') }}" class="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <!-- Alert Container -->
    <div id="form-alert" class="hidden p-4 rounded-xl text-xs font-semibold flex items-start gap-2"></div>

    <form id="create-brand-form" class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 space-y-6">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Tên thương hiệu <span class="text-rose-500">*</span></label>
            <input type="text" name="name" id="brand-name" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm" placeholder="VD: Nike, Adidas, Puma...">
            <div id="error-name" class="text-rose-500 text-xs mt-1 hidden flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Logo thương hiệu</label>
            <input type="file" name="logo" id="brand-logo" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            <div id="logo-preview-container" class="mt-3 hidden">
                <img id="logo-preview" src="#" alt="Preview" class="w-20 h-20 object-contain bg-slate-50 p-2 rounded-lg border border-slate-200">
            </div>
            <div id="error-logo" class="text-rose-500 text-xs mt-1 hidden flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
            </div>
        </div>

        <div class="flex items-center gap-6 border-t border-slate-100 pt-6">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_active" id="brand-is-active" value="1" checked class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                <span class="text-sm font-medium text-slate-700">Kích hoạt (Hoạt động)</span>
            </label>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_visible" id="brand-is-visible" value="1" checked class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                <span class="text-sm font-medium text-slate-700">Hiển thị trên giao diện</span>
            </label>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.brand.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition">
                Hủy
            </a>
            <button type="submit" id="btn-submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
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
        alertBox.className = 'hidden p-4 rounded-xl text-xs font-semibold flex items-start gap-2';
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
                alertBox.className = 'p-4 rounded-xl text-xs font-semibold flex items-start gap-2 bg-emerald-50 border border-emerald-200 text-emerald-800';
                alertBox.innerHTML = `<i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i> <span>${json.message || 'Thêm thương hiệu thành công! Đang chuyển hướng...'}</span>`;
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
                btnText.textContent = 'Lưu thương hiệu (API)';
            } else {
                throw new Error(json.message || 'Lỗi xử lý API.');
            }
        } catch (err) {
            const alertBox = document.getElementById('form-alert');
            alertBox.className = 'p-4 rounded-xl text-xs font-semibold flex items-start gap-2 bg-rose-50 border border-rose-200 text-rose-800';
            alertBox.innerHTML = `<i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i> <span>${err.message || 'Không thể gửi dữ liệu đến API.'}</span>`;
            lucide.createIcons();
            btnSubmit.disabled = false;
            btnText.textContent = 'Lưu thương hiệu (API)';
        }
    });
});
</script>
@endsection
