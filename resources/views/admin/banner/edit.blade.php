@extends('layouts.admin')

@section('title', 'Chỉnh sửa Banner - Veloce Admin')
@section('page_title', 'Chỉnh sửa Banner')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Chỉnh sửa Banner: <span class="text-indigo-600 font-mono">#{{ $banner->id }}</span></h2>
            <p class="text-sm text-slate-500">Cập nhật thông tin hình ảnh và cấu hình liên kết qua RESTful API</p>
        </div>
        <a href="{{ route('admin.banner.index') }}" class="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <form id="edit-banner-form" class="space-y-6 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm" onsubmit="event.preventDefault(); window.submitUpdateBanner();">
        @csrf

        <!-- Ảnh Banner -->
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Ảnh Banner hiện tại</label>
            <div class="flex items-center gap-3 mb-3">
                <img id="current-image" src="{{ asset($banner->image) }}" alt="{{ $banner->title }}" class="w-48 h-28 object-cover rounded-xl border border-slate-200 bg-slate-50">
                <div id="new-image-preview" class="hidden">
                    <img id="new-image-img" src="" alt="New Preview" class="w-48 h-28 object-cover rounded-xl border border-indigo-200 bg-indigo-50">
                </div>
            </div>
            <input type="file" id="banner-image" name="image" accept="image/*" onchange="window.previewImage(this)" 
                class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs text-slate-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            <p id="err-image" class="text-xs text-rose-500 mt-1 hidden"></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Tiêu đề -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tiêu đề (Title)</label>
                <input type="text" id="banner-title" name="title" value="{{ $banner->title }}" 
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                <p id="err-title" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Phụ đề -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Phụ đề (Subtitle)</label>
                <input type="text" id="banner-subtitle" name="subtitle" value="{{ $banner->subtitle }}" 
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                <p id="err-subtitle" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Liên kết URL -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Liên kết khi click (Link URL)</label>
                <input type="text" id="banner-link" name="link" value="{{ $banner->link }}" 
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                <p id="err-link" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Vị trí -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Vị trí (Position)</label>
                <select id="banner-position" name="poisition" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <option value="home_hero" {{ $banner->poisition == 'home_hero' ? 'selected' : '' }}>Trang chủ - Hero Slider</option>
                    <option value="home_sidebar" {{ $banner->poisition == 'home_sidebar' ? 'selected' : '' }}>Trang chủ - Sidebar Banner</option>
                    <option value="shop_top" {{ $banner->poisition == 'shop_top' ? 'selected' : '' }}>Trang Cửa hàng - Top Banner</option>
                </select>
                <p id="err-poisition" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Thứ tự sắp xếp -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Thứ tự sắp xếp (Sort Order)</label>
                <input type="number" id="banner-sort-order" name="sort_order" value="{{ $banner->sort_order }}" min="0" 
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                <p id="err-sort_order" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Trạng thái hiển thị -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Trạng thái hiển thị</label>
                <select id="banner-is-active" name="is_active" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <option value="1" {{ $banner->is_active ? 'selected' : '' }}>Hiển thị (Active)</option>
                    <option value="0" {{ !$banner->is_active ? 'selected' : '' }}>Ẩn (Inactive)</option>
                </select>
                <p id="err-is_active" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.banner.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">Hủy bỏ</a>
            <button type="submit" id="btn-submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-200 transition flex items-center gap-2">
                <span id="btn-text">Cập nhật Banner</span>
                <div id="btn-spinner" class="hidden w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
            </button>
        </div>
    </form>
</div>

<script>
(function() {
    const BANNER_ID = {{ $banner->id }};
    const API_URL = "{{ url('/api/banners') }}/" + BANNER_ID;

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

    window.previewImage = function(input) {
        const previewContainer = document.getElementById('new-image-preview');
        const img = document.getElementById('new-image-img');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                previewContainer.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            previewContainer.classList.add('hidden');
        }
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

    window.submitUpdateBanner = async function() {
        clearErrors();
        const btnSubmit = document.getElementById('btn-submit');
        const btnText = document.getElementById('btn-text');
        const btnSpinner = document.getElementById('btn-spinner');

        const formData = new FormData();
        formData.append('_method', 'PUT');
        formData.append('title', document.getElementById('banner-title').value.trim());
        formData.append('subtitle', document.getElementById('banner-subtitle').value.trim());
        formData.append('link', document.getElementById('banner-link').value.trim());
        formData.append('poisition', document.getElementById('banner-position').value);
        formData.append('sort_order', document.getElementById('banner-sort-order').value || 0);
        formData.append('is_active', document.getElementById('banner-is-active').value);

        const imgFile = document.getElementById('banner-image').files[0];
        if (imgFile) {
            formData.append('image', imgFile);
        }

        btnSubmit.disabled = true;
        btnText.textContent = 'Đang cập nhật...';
        btnSpinner.classList.remove('hidden');

        try {
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });

            const result = await res.json();

            btnSubmit.disabled = false;
            btnText.textContent = 'Cập nhật Banner';
            btnSpinner.classList.add('hidden');

            if (res.ok || result.success) {
                showToast('success', result.message || 'Cập nhật Banner thành công!');
                setTimeout(() => {
                    window.location.href = "{{ route('admin.banner.index') }}";
                }, 1000);
            } else if (res.status === 422 && result.errors) {
                showErrors(result.errors);
                showToast('error', result.message || 'Vui lòng kiểm tra lại các trường thông tin.');
            } else {
                showToast('error', result.message || 'Không thể cập nhật Banner.');
            }
        } catch (e) {
            btnSubmit.disabled = false;
            btnText.textContent = 'Cập nhật Banner';
            btnSpinner.classList.add('hidden');
            showToast('error', 'Lỗi kết nối khi gửi yêu cầu.');
            console.error(e);
        }
    };
})();
</script>
@endsection
