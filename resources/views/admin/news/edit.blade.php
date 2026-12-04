@extends('layouts.admin')

@section('title', 'Chỉnh sửa bài viết - Veloce Admin')
@section('page_title', 'Chỉnh sửa bài viết Tin tức')

@section('content')
<div class="w-full max-w-full space-y-6">
    <!-- Header Actions -->
    <div class="mx-auto flex max-w-4xl flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-widest text-[#D97745]">VELOCE / CONTENT</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-[#171717]">
                Chỉnh sửa bài viết: <span class="font-mono text-[#D97745]">#{{ $post->id }}</span>
            </h2>
            <p class="mt-1 text-xs text-[#737373]">Cập nhật nội dung bài viết và phân loại tin tức qua RESTful API.</p>
        </div>
        <a href="{{ route('admin.news.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-4 py-2 text-xs font-medium text-[#171717] transition hover:bg-[#FAFAF8] sm:self-auto">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5 text-[#737373]"></i>
            <span>Quay lại</span>
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="pointer-events-none fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    <form id="edit-news-form" class="mx-auto max-w-4xl space-y-6 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-5 sm:p-6" onsubmit="event.preventDefault(); window.submitUpdateNews();">
        @csrf

        <!-- Tiêu đề -->
        <div>
            <label class="mb-1.5 block text-xs font-semibold text-[#171717]">
                Tiêu đề bài viết <span class="text-[#D97745]">*</span>
            </label>
            <input type="text" id="news-title" name="title" value="{{ $post->title }}"
                class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-xs font-semibold text-[#171717] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
            <p id="err-title" class="mt-1 hidden text-xs text-[#D97745]"></p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <!-- Danh mục -->
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">Danh mục tin tức</label>
                <select id="news-category-id" name="category_id"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3.5 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="">-- Chọn danh mục --</option>
                    @if(isset($categories))
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $post->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    @endif
                </select>
                <p id="err-category_id" class="mt-1 hidden text-xs text-[#D97745]"></p>
            </div>

            <!-- Thumbnail -->
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">Ảnh Thumbnail bài viết</label>
                <div class="mb-2.5 flex items-center gap-3">
                    @if($post->thumbnail)
                        <img id="current-thumbnail" src="{{ asset($post->thumbnail) }}" alt="{{ $post->title }}" class="h-12 w-20 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] object-cover">
                    @endif
                    <div id="new-thumbnail-preview" class="hidden">
                        <img id="new-thumbnail-img" src="" alt="New Preview" class="h-12 w-20 rounded-lg border border-[#D97745] bg-[#FAFAF8] object-cover">
                    </div>
                </div>
                <input type="file" id="news-thumbnail" name="thumbnail" accept="image/*" onchange="window.previewThumbnail(this)"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3 py-1.5 text-xs text-[#737373] file:mr-3 file:rounded-md file:border file:border-[#EAEAE7] file:bg-[#FFFFFF] file:px-3 file:py-1 file:text-xs file:font-medium file:text-[#171717] hover:file:bg-[#FAFAF8] focus:border-[#D97745] focus:outline-none">
                <p id="err-thumbnail" class="mt-1 hidden text-xs text-[#D97745]"></p>
            </div>
        </div>

        <!-- Nội dung -->
        <div>
            <label class="mb-1.5 block text-xs font-semibold text-[#171717]">
                Nội dung bài viết <span class="text-[#D97745]">*</span>
            </label>
            <textarea id="news-content" name="content" rows="12"
                class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2.5 text-xs font-normal leading-relaxed text-[#171717] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">{{ $post->content }}</textarea>
            <p id="err-content" class="mt-1 hidden text-xs text-[#D97745]"></p>
        </div>

        <div class="grid grid-cols-1 gap-4 border-t border-[#EAEAE7] pt-4 md:grid-cols-2">
            <!-- Trạng thái -->
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">Trạng thái bài viết</label>
                <select id="news-is-active" name="is_active"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3.5 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="1" {{ $post->is_active ? 'selected' : '' }}>Xuất bản (Active)</option>
                    <option value="0" {{ !$post->is_active ? 'selected' : '' }}>Bản nháp (Draft)</option>
                </select>
                <p id="err-is_active" class="mt-1 hidden text-xs text-[#D97745]"></p>
            </div>

            <!-- Cho phép bình luận -->
            <div class="flex items-center gap-2.5 md:pt-6">
                <input type="checkbox" id="news-alow-comments" name="alow_comments" value="1" {{ $post->alow_comments ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-[#EAEAE7] text-[#D97745] accent-[#D97745] focus:ring-[#D97745]">
                <label for="news-alow-comments" class="cursor-pointer text-xs font-medium text-[#171717]">
                    Cho phép bình luận (allow_comments)
                </label>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2.5 border-t border-[#EAEAE7] pt-4 sm:flex-row sm:items-center sm:justify-end sm:gap-3">
            <a href="{{ route('admin.news.index') }}" class="inline-flex items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-5 py-2 text-xs font-medium text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]">
                Hủy bỏ
            </a>
            <button type="submit" id="btn-submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#D97745] px-5 py-2 text-xs font-medium text-[#FFFFFF] transition hover:bg-[#C66838] disabled:opacity-60">
                <span id="btn-text">Cập nhật bài viết</span>
                <div id="btn-spinner" class="hidden h-3.5 w-3.5 animate-spin rounded-full border-2 border-[#FFFFFF] border-t-transparent"></div>
            </button>
        </div>
    </form>
</div>

<script>
(function() {
    const POST_ID = {{ $post->id }};
    const API_URL = "{{ url('/api/news') }}/" + POST_ID;

    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-lg border text-xs font-medium transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success'
                ? 'bg-[#FFFFFF] border-[#EAEAE7] text-[#171717]'
                : 'bg-[#FFFFFF] border-[#D97745] text-[#D97745]'
        }`;
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        const iconColor = type === 'success' ? 'text-emerald-600' : 'text-[#D97745]';
        toast.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 shrink-0 ${iconColor}"></i><span class="text-[#171717]">${message}</span>`;
        container.appendChild(toast);
        if (window.lucide) lucide.createIcons();

        setTimeout(() => toast.classList.remove('translate-y-2', 'opacity-0'), 10);
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    };

    window.previewThumbnail = function(input) {
        const previewContainer = document.getElementById('new-thumbnail-preview');
        const img = document.getElementById('new-thumbnail-img');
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

    window.submitUpdateNews = async function() {
        clearErrors();
        const btnSubmit = document.getElementById('btn-submit');
        const btnText = document.getElementById('btn-text');
        const btnSpinner = document.getElementById('btn-spinner');

        const formData = new FormData();
        formData.append('_method', 'PUT');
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
            btnText.textContent = 'Cập nhật bài viết';
            btnSpinner.classList.add('hidden');

            if (res.ok || result.success) {
                showToast('success', result.message || 'Cập nhật bài viết thành công!');
                setTimeout(() => {
                    window.location.href = "{{ route('admin.news.index') }}";
                }, 1000);
            } else if (res.status === 422 && result.errors) {
                showErrors(result.errors);
                showToast('error', result.message || 'Vui lòng kiểm tra lại các trường thông tin.');
            } else {
                showToast('error', result.message || 'Không thể cập nhật bài viết.');
            }
        } catch (e) {
            btnSubmit.disabled = false;
            btnText.textContent = 'Cập nhật bài viết';
            btnSpinner.classList.add('hidden');
            showToast('error', 'Lỗi kết nối khi gửi yêu cầu.');
            console.error(e);
        }
    };
})();
</script>
@endsection