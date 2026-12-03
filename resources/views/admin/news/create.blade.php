@extends('layouts.admin')

@section('title', 'Tạo bài viết mới - Veloce Admin')
@section('page_title', 'Tạo bài viết Tin tức mới')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Tạo bài viết Tin tức mới</h2>
            <p class="text-sm text-slate-500">Soạn thảo bài viết, tải ảnh đại diện và phân loại tin tức qua RESTful API</p>
        </div>
        <a href="{{ route('admin.news.index') }}" class="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <form id="create-news-form" class="space-y-6 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm" onsubmit="event.preventDefault(); window.submitCreateNews();">
        @csrf

        <!-- Tiêu đề -->
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tiêu đề bài viết <span class="text-rose-500">*</span></label>
            <input type="text" id="news-title" name="title" placeholder="VD: Mẫu giày Sneaker hot nhất mùa thu năm nay" 
                class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs font-bold focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
            <p id="err-title" class="text-xs text-rose-500 mt-1 hidden"></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Danh mục -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Danh mục tin tức</label>
                <select id="news-category-id" name="category_id" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <option value="">-- Chọn danh mục --</option>
                    @if(isset($categories))
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    @endif
                </select>
                <p id="err-category_id" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Ảnh Thumbnail -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Ảnh Thumbnail bài viết</label>
                <input type="file" id="news-thumbnail" name="thumbnail" accept="image/*" onchange="window.previewThumbnail(this)" 
                    class="w-full py-2 px-3 border border-slate-200 rounded-xl text-xs text-slate-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <p id="err-thumbnail" class="text-xs text-rose-500 mt-1 hidden"></p>
                <div id="thumbnail-preview-container" class="mt-2 hidden">
                    <img id="thumbnail-preview-img" src="" alt="Preview" class="w-32 h-20 object-cover rounded-xl border border-slate-200 bg-slate-50">
                </div>
            </div>
        </div>

        <!-- Nội dung -->
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nội dung bài viết <span class="text-rose-500">*</span></label>
            <textarea id="news-content" name="content" rows="12" placeholder="Nhập nội dung bài viết tin tức tại đây..." 
                class="w-full py-3 px-4 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition"></textarea>
            <p id="err-content" class="text-xs text-rose-500 mt-1 hidden"></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t border-slate-100 pt-4">
            <!-- Trạng thái -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Trạng thái bài viết</label>
                <select id="news-is-active" name="is_active" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <option value="1">Xuất bản (Active)</option>
                    <option value="0">Bản nháp (Draft)</option>
                </select>
                <p id="err-is_active" class="text-xs text-rose-500 mt-1 hidden"></p>
            </div>

            <!-- Cho phép bình luận -->
            <div class="flex items-center gap-2 pt-6">
                <input type="checkbox" id="news-alow-comments" name="alow_comments" value="1" checked class="w-4 h-4 text-indigo-600 rounded">
                <label for="news-alow-comments" class="text-xs font-bold text-slate-700 cursor-pointer">Cho phép bình luận (allow_comments)</label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.news.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">Hủy bỏ</a>
            <button type="submit" id="btn-submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-200 transition flex items-center gap-2">
                <span id="btn-text">Đăng bài viết</span>
                <div id="btn-spinner" class="hidden w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
            </button>
        </div>
    </form>
</div>

<script>
(function() {
    const API_URL = "{{ url('/api/news') }}";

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

    window.previewThumbnail = function(input) {
        const container = document.getElementById('thumbnail-preview-container');
        const img = document.getElementById('thumbnail-preview-img');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                container.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            container.classList.add('hidden');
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

    window.submitCreateNews = async function() {
        clearErrors();
        const btnSubmit = document.getElementById('btn-submit');
        const btnText = document.getElementById('btn-text');
        const btnSpinner = document.getElementById('btn-spinner');

        const formData = new FormData();
        formData.append('title', document.getElementById('news-title').value.trim());
        formData.append('content', document.getElementById('news-content').value.trim());
        
        const catId = document.getElementById('news-category-id').value;
        if (catId) formData.append('category_id', catId);

        formData.append('is_active', document.getElementById('news-is-active').value);
        formData.append('alow_comments', document.getElementById('news-alow-comments').checked ? 1 : 0);

        const thumbFile = document.getElementById('news-thumbnail').files[0];
        if (thumbFile) {
            formData.append('thumbnail', thumbFile);
        }

        btnSubmit.disabled = true;
        btnText.textContent = 'Đang đăng...';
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
            btnText.textContent = 'Đang bài viết';
            btnSpinner.classList.add('hidden');

            if (res.status === 201 || result.success) {
                showToast('success', result.message || 'Tạo bài viết mới thành công!');
                setTimeout(() => {
                    window.location.href = "{{ route('admin.news.index') }}";
                }, 1000);
            } else if (res.status === 422 && result.errors) {
                showErrors(result.errors);
                showToast('error', result.message || 'Vui lòng kiểm tra lại các trường thông tin.');
            } else {
                showToast('error', result.message || 'Không thể tạo bài viết.');
            }
        } catch (e) {
            btnSubmit.disabled = false;
            btnText.textContent = 'Đang bài viết';
            btnSpinner.classList.add('hidden');
            showToast('error', 'Lỗi kết nối khi gửi yêu cầu.');
            console.error(e);
        }
    };
})();
</script>
@endsection
