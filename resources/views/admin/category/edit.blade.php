@extends('layouts.admin')

@section('title', 'Chỉnh sửa Danh mục')
@section('page_title', 'Chỉnh sửa Danh mục')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-neutral-900" id="page-heading">Chỉnh sửa danh mục</h2>
            <p class="text-sm text-neutral-500 mt-1">Cập nhật thông tin danh mục qua RESTful API</p>
        </div>
        <a href="{{ route('admin.category.index') }}" class="flex items-center gap-2 px-4 py-2 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 rounded-lg text-sm font-semibold transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-neutral-400">
        <div class="w-8 h-8 border-3 border-[#D97745] border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải dữ liệu danh mục từ API...</span>
    </div>

    <!-- Alert Container -->
    <div id="form-alert" class="hidden p-4 rounded-xl text-xs font-semibold flex items-start gap-2"></div>

    <form id="edit-category-form" class="hidden bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-[#EAEAE7] space-y-6">
        <div>
            <label class="block text-sm font-semibold text-neutral-800 mb-2">Tên danh mục <span class="text-rose-500">*</span></label>
            <input type="text" name="name" id="cat-name" class="w-full px-4 py-3 rounded-xl border border-[#EAEAE7] bg-white text-neutral-900 placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-[#D97745]/25 focus:border-[#D97745] text-sm transition">
            <div id="error-name" class="text-rose-600 text-xs mt-1 hidden flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-neutral-800 mb-2">Danh mục cha</label>
            <select name="parent_id" id="cat-parent-id" class="w-full px-4 py-3 rounded-xl border border-[#EAEAE7] bg-white text-neutral-900 focus:outline-none focus:ring-2 focus:ring-[#D97745]/25 focus:border-[#D97745] text-sm transition">
                <option value="">-- Không có (Danh mục gốc) --</option>
            </select>
            <div id="error-parent_id" class="text-rose-600 text-xs mt-1 hidden flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-neutral-800 mb-2">Icon Lucide</label>
            <input type="text" name="icon" id="cat-icon" class="w-full px-4 py-3 rounded-xl border border-[#EAEAE7] bg-white text-neutral-900 placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-[#D97745]/25 focus:border-[#D97745] text-sm transition">
            <p class="text-xs text-neutral-500 mt-2">Tên icon từ thư viện Lucide (ví dụ: <code class="text-neutral-700">footprints</code>, <code class="text-neutral-700">tag</code>, <code class="text-neutral-700">zap</code>)</p>
            <div id="error-icon" class="text-rose-600 text-xs mt-1 hidden flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> <span></span>
            </div>
        </div>

        <div class="flex items-center gap-6 border-t border-[#EAEAE7] pt-6">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_active" id="cat-is-active" value="1" class="w-4 h-4 accent-[#D97745] rounded border-neutral-300 focus:ring-[#D97745]">
                <span class="text-sm font-medium text-neutral-800">Kích hoạt (Hoạt động)</span>
            </label>
        </div>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-5 border-t border-[#EAEAE7]">
            <a href="{{ route('admin.category.index') }}" class="inline-flex justify-center px-5 py-3 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 rounded-xl text-sm font-semibold transition-colors">
                Hủy
            </a>
            <button type="submit" id="btn-submit" class="inline-flex justify-center items-center gap-2 px-6 py-3 bg-[#D97745] hover:bg-[#BD6338] disabled:opacity-60 disabled:cursor-not-allowed text-white rounded-xl text-sm font-semibold transition-colors shadow-sm">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span id="btn-text">Cập nhật danh mục (API)</span>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryId = {{ $category->id }};
    const API_URL = `/api/categories/${categoryId}`;
    const form = document.getElementById('edit-category-form');
    const loadingState = document.getElementById('loading-state');
    const parentSelect = document.getElementById('cat-parent-id');
    const btnSubmit = document.getElementById('btn-submit');
    const btnText = document.getElementById('btn-text');

    let currentParentId = null;

    // Load category and parent categories via API
    async function initData() {
        try {
            // 1. Load parents
            const parentsRes = await fetch('/api/categories?all=true', {
                headers: { 'Accept': 'application/json' }
            });
            const parentsJson = await parentsRes.json();

            // 2. Load category detail
            const catRes = await fetch(API_URL, {
                headers: { 'Accept': 'application/json' }
            });
            const catJson = await catRes.json();

            if (!catJson.success || !catJson.data) {
                throw new Error(catJson.message || 'Không tìm thấy danh mục');
            }

            const cat = catJson.data;
            document.getElementById('page-heading').textContent = `Chỉnh sửa: ${cat.name}`;
            document.getElementById('cat-name').value = cat.name || '';
            document.getElementById('cat-icon').value = cat.icon || '';
            document.getElementById('cat-is-active').checked = !!cat.is_active;
            currentParentId = cat.parent ? cat.parent.id : (cat.parent_id || null);

            // Populate parent select
            if (parentsJson.success && Array.isArray(parentsJson.data)) {
                const availableParents = parentsJson.data.filter(c => c.id !== categoryId && !c.parent_id);
                availableParents.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id;
                    opt.textContent = p.name;
                    if (currentParentId && Number(currentParentId) === Number(p.id)) {
                        opt.selected = true;
                    }
                    parentSelect.appendChild(opt);
                });
            }

            loadingState.classList.add('hidden');
            form.classList.remove('hidden');
            lucide.createIcons();
        } catch (err) {
            loadingState.classList.add('hidden');
            const alertBox = document.getElementById('form-alert');
            alertBox.className = 'p-4 rounded-xl text-xs font-semibold flex items-start gap-2 bg-rose-50 border border-rose-200 text-rose-800';
            alertBox.innerHTML = `<i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i> <span>${err.message || 'Lỗi khi tải dữ liệu từ API.'}</span>`;
            alertBox.classList.remove('hidden');
            lucide.createIcons();
        }
    }

    initData();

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
        btnText.textContent = 'Đang cập nhật...';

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

            const json = await res.json();

            if (res.ok && json.success) {
                const alertBox = document.getElementById('form-alert');
                alertBox.className = 'p-4 rounded-xl text-xs font-semibold flex items-start gap-2 bg-emerald-50 border border-emerald-200 text-emerald-800';
                alertBox.innerHTML = `<i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i> <span>${json.message || 'Cập nhật danh mục thành công! Đang chuyển hướng...'}</span>`;
                alertBox.classList.remove('hidden');
                lucide.createIcons();

                setTimeout(() => {
                    window.location.href = "{{ route('admin.category.index') }}";
                }, 1000);
            } else if (res.status === 422) {
                const alertBox = document.getElementById('form-alert');
                alertBox.className = 'p-4 rounded-xl text-xs font-semibold flex items-start gap-2 bg-rose-50 border border-rose-200 text-rose-800';
                alertBox.innerHTML = `<i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i> <span>${json.message || 'Dữ liệu không hợp lệ.'}</span>`;
                alertBox.classList.remove('hidden');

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
                btnText.textContent = 'Cập nhật danh mục (API)';
            } else {
                throw new Error(json.message || 'Lỗi cập nhật API.');
            }
        } catch (err) {
            const alertBox = document.getElementById('form-alert');
            alertBox.className = 'p-4 rounded-xl text-xs font-semibold flex items-start gap-2 bg-rose-50 border border-rose-200 text-rose-800';
            alertBox.classList.remove('hidden');
            alertBox.innerHTML = `<i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i> <span>${err.message || 'Không thể gửi dữ liệu đến API.'}</span>`;
            lucide.createIcons();
            btnSubmit.disabled = false;
            btnText.textContent = 'Cập nhật danh mục (API)';
        }
    });
});
</script>
@endsection
