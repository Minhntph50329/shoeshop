@extends('layouts.admin')

@section('title', 'Thêm Danh mục mới')
@section('page_title', 'Thêm Danh mục')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-neutral-900">Thêm danh mục sản phẩm</h2>
            <p class="text-sm text-neutral-500 mt-1">Tạo danh mục mới thông qua RESTful API</p>
        </div>
        <a href="{{ route('admin.category.index') }}" class="flex items-center gap-2 px-4 py-2 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 rounded-lg text-sm font-semibold transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <!-- Alert / Toast Container -->
    <div id="form-alert" class="hidden p-4 rounded-xl text-xs font-semibold flex items-start gap-2"></div>

    <form id="create-category-form" class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-[#EAEAE7] space-y-6">
        <div>
            <label class="block text-sm font-semibold text-neutral-800 mb-2">Tên danh mục <span class="text-rose-500">*</span></label>
            <input type="text" name="name" id="cat-name" class="w-full px-4 py-3 rounded-xl border border-[#EAEAE7] bg-white text-neutral-900 placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-[#D97745]/25 focus:border-[#D97745] text-sm transition" placeholder="VD: Giày Nam, Giày Thể Thao...">
            <div id="error-name" class="text-rose-600 text-xs mt-1 hidden flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-neutral-800 mb-2">Danh mục cha (nếu có)</label>
            <select name="parent_id" id="cat-parent-id" class="w-full px-4 py-3 rounded-xl border border-[#EAEAE7] bg-white text-neutral-900 focus:outline-none focus:ring-2 focus:ring-[#D97745]/25 focus:border-[#D97745] text-sm transition">
                <option value="">-- Không có (Danh mục gốc) --</option>
            </select>
            <div id="error-parent_id" class="text-rose-600 text-xs mt-1 hidden flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-neutral-800 mb-2">Icon Lucide (Tùy chọn)</label>
            <input type="text" name="icon" id="cat-icon" class="w-full px-4 py-3 rounded-xl border border-[#EAEAE7] bg-white text-neutral-900 placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-[#D97745]/25 focus:border-[#D97745] text-sm transition" placeholder="VD: foot-prints, tag, flame...">
            <p class="text-xs text-neutral-500 mt-2">Tên icon từ thư viện Lucide (ví dụ: <code class="text-neutral-700">footprints</code>, <code class="text-neutral-700">tag</code>, <code class="text-neutral-700">zap</code>, <code class="text-neutral-700">box</code>)</p>
            <div id="error-icon" class="text-rose-600 text-xs mt-1 hidden flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
            </div>
        </div>

        <div class="flex items-center gap-6 border-t border-[#EAEAE7] pt-6">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_active" id="cat-is-active" value="1" checked class="w-4 h-4 accent-[#D97745] rounded border-neutral-300 focus:ring-[#D97745]">
                <span class="text-sm font-medium text-neutral-800">Kích hoạt (Hoạt động)</span>
            </label>
        </div>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-5 border-t border-[#EAEAE7]">
            <a href="{{ route('admin.category.index') }}" class="inline-flex justify-center px-5 py-3 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 rounded-xl text-sm font-semibold transition-colors">
                Hủy
            </a>
            <button type="submit" id="btn-submit" class="inline-flex justify-center items-center gap-2 px-6 py-3 bg-[#D97745] hover:bg-[#BD6338] disabled:opacity-60 disabled:cursor-not-allowed text-white rounded-xl text-sm font-semibold transition-colors shadow-sm">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span id="btn-text">Lưu danh mục (API)</span>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const API_URL = '/api/categories';
    const form = document.getElementById('create-category-form');
    const parentSelect = document.getElementById('cat-parent-id');
    const btnSubmit = document.getElementById('btn-submit');
    const btnText = document.getElementById('btn-text');

    // Load parent categories from API
    async function loadParentCategories() {
        try {
            const res = await fetch(`${API_URL}?all=true`, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();
            if (json.success && Array.isArray(json.data)) {
                // Chỉ lấy các danh mục gốc hoặc danh mục hợp lệ làm cha
                const rootCategories = json.data.filter(c => !c.parent_id);
                rootCategories.forEach(c => {
                    const opt = document.createElement('option');
                    opt.value = c.id;
                    opt.textContent = c.name;
                    parentSelect.appendChild(opt);
                });
            }
        } catch (e) {
            console.error('Không thể tải danh sách danh mục cha từ API', e);
        }
    }

    loadParentCategories();

    // Clear previous error messages
    function clearErrors() {
        ['name', 'parent_id', 'icon'].forEach(field => {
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

    // Submit form via API
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        clearErrors();

        const payload = {
            name: document.getElementById('cat-name').value.trim(),
            parent_id: parentSelect.value || null,
            icon: document.getElementById('cat-icon').value.trim() || null,
            is_active: document.getElementById('cat-is-active').checked
        };

        btnSubmit.disabled = true;
        btnText.textContent = 'Đang lưu...';

        try {
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            });

            const json = await res.json();

            if (res.status === 201 || json.success) {
                const alertBox = document.getElementById('form-alert');
                alertBox.className = 'p-4 rounded-xl text-xs font-semibold flex items-start gap-2 bg-emerald-50 border border-emerald-200 text-emerald-800';
                alertBox.innerHTML = `<i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i> <span>${json.message || 'Thêm danh mục thành công! Đang chuyển hướng...'}</span>`;
                lucide.createIcons();

                setTimeout(() => {
                    window.location.href = "{{ route('admin.category.index') }}";
                }, 1000);
            } else if (res.status === 422) {
                // Validation error from API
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
                btnText.textContent = 'Lưu danh mục (API)';
            } else {
                throw new Error(json.message || 'Lỗi xử lý API.');
            }
        } catch (err) {
            const alertBox = document.getElementById('form-alert');
            alertBox.className = 'p-4 rounded-xl text-xs font-semibold flex items-start gap-2 bg-rose-50 border border-rose-200 text-rose-800';
            alertBox.innerHTML = `<i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i> <span>${err.message || 'Không thể gửi dữ liệu đến API.'}</span>`;
            lucide.createIcons();
            btnSubmit.disabled = false;
            btnText.textContent = 'Lưu danh mục (API)';
        }
    });
});
</script>
@endsection
