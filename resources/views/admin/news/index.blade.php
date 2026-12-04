@extends('layouts.admin')

@section('title', 'Quản lý Tin tức - Veloce Admin')
@section('page_title', 'Danh sách Bài viết Tin tức')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">
    <!-- Header Actions -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-widest text-[#D97745]">VELOCE / CONTENT</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-[#171717]">Quản lý Bài viết & Tin tức</h2>
            <p class="mt-1 text-xs text-[#737373]">Đăng bài viết mới, quản lý bài viết, lượt xem và phân loại tin tức trên cửa hàng.</p>
        </div>
        <div class="grid grid-cols-2 gap-2.5 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
            <a href="{{ route('admin.news.trash') }}" class="inline-flex min-w-0 items-center justify-center gap-2 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3.5 py-2 text-xs font-medium text-[#171717] transition hover:bg-[#FAFAF8] sm:px-4">
                <i data-lucide="trash-2" class="h-3.5 w-3.5 shrink-0 text-[#737373]"></i>
                <span>Thùng rác</span>
                <span id="trash-badge-count" class="ml-0.5 hidden rounded bg-[#FAFAF8] px-1.5 py-0.5 text-[10px] font-semibold text-[#D97745] border border-[#EAEAE7]">0</span>
            </a>
            <a href="{{ route('admin.news.comments') }}" class="inline-flex min-w-0 items-center justify-center gap-2 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3.5 py-2 text-xs font-medium text-[#171717] transition hover:bg-[#FAFAF8] sm:px-4">
                <i data-lucide="message-circle" class="h-3.5 w-3.5 shrink-0 text-[#737373]"></i>
                <span>Bình luận</span>
            </a>
            <a href="{{ route('admin.news.create') }}" class="col-span-2 inline-flex min-w-0 items-center justify-center gap-2 rounded-lg bg-[#D97745] px-4 py-2 text-xs font-medium text-[#FFFFFF] transition hover:bg-[#C66838] sm:col-span-1 sm:px-4">
                <i data-lucide="plus" class="h-3.5 w-3.5 shrink-0"></i>
                <span>Tạo bài viết</span>
            </a>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="pointer-events-none fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#737373]">Tổng bài viết</span>
                <i data-lucide="newspaper" class="h-4 w-4 text-[#737373]"></i>
            </div>
            <p id="stat-total" class="mt-2.5 text-2xl font-bold text-[#171717]">--</p>
            <p class="mt-1 text-[11px] text-[#737373]">Tất cả bài viết</p>
        </div>
        <div class="rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#737373]">Đã xuất bản</span>
                <i data-lucide="check-circle" class="h-4 w-4 text-emerald-600"></i>
            </div>
            <p id="stat-published" class="mt-2.5 text-2xl font-bold text-emerald-600">--</p>
            <p class="mt-1 text-[11px] text-[#737373]">Bài viết đang hiển thị</p>
        </div>
        <div class="rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#737373]">Bản nháp / Ẩn</span>
                <i data-lucide="edit-3" class="h-4 w-4 text-[#D97745]"></i>
            </div>
            <p id="stat-draft" class="mt-2.5 text-2xl font-bold text-[#D97745]">--</p>
            <p class="mt-1 text-[11px] text-[#737373]">Chưa xuất bản</p>
        </div>
        <div class="rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#737373]">Tổng lượt xem</span>
                <i data-lucide="eye" class="h-4 w-4 text-[#737373]"></i>
            </div>
            <p id="stat-views" class="mt-2.5 text-2xl font-bold text-[#171717]">--</p>
            <p class="mt-1 text-[11px] text-[#737373]">Lượt đọc tích lũy</p>
        </div>
    </div>

    <!-- Category Quick Add & Filter -->
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <!-- Filter Form -->
        <div class="rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4 lg:col-span-2">
            <div class="mb-3 flex items-center gap-2 text-xs font-semibold text-[#171717]">
                <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5 text-[#737373]"></i>
                <span>Bộ lọc bài viết</span>
            </div>
            <form id="news-filter-form" class="grid grid-cols-1 gap-2.5 sm:grid-cols-4" onsubmit="event.preventDefault(); window.submitNewsFilter();">
                <div class="relative min-w-0 sm:col-span-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#737373]">
                        <i data-lucide="search" class="h-3.5 w-3.5"></i>
                    </span>
                    <input type="text" id="filter-search" name="search" value="{{ request('search') }}" placeholder="Tìm theo tiêu đề bài viết..."
                        class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] py-2 pl-9 pr-3.5 text-xs text-[#171717] placeholder-[#737373] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
                </div>
                <div class="min-w-0">
                    <select id="filter-category" name="category_id" class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                        <option value="">Tất cả danh mục</option>
                        @if(isset($categories))
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" id="btn-submit-filter" class="flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#171717] px-3.5 py-2 text-xs font-medium text-[#FFFFFF] transition hover:bg-[#2A2A2A]">
                        <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                        <span>Lọc dữ liệu</span>
                    </button>
                    <button type="button" id="btn-reset-filter" class="shrink-0 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs font-medium text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]" title="Đặt lại bộ lọc">
                        <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick Add Category Form -->
        <div class="flex flex-col justify-between rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="mb-3 flex items-center gap-2 text-xs font-semibold text-[#171717]">
                <i data-lucide="folder-plus" class="h-3.5 w-3.5 text-[#737373]"></i>
                <span>Thêm nhanh danh mục</span>
            </div>
            <form id="quick-add-category-form" onsubmit="event.preventDefault(); window.quickAddCategory();" class="flex flex-col items-start gap-2 sm:flex-row sm:items-center">
                <div class="relative w-full min-w-0">
                    <input type="text" id="quick-category-name" placeholder="Tên danh mục tin mới..."
                        class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-xs text-[#171717] placeholder-[#737373] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
                </div>
                <button type="submit" id="btn-quick-cat" class="flex w-full shrink-0 items-center justify-center gap-1 rounded-lg bg-[#171717] px-4 py-2 text-xs font-medium text-[#FFFFFF] transition hover:bg-[#2A2A2A] sm:w-auto">
                    <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                    <span>Thêm DM</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="flex w-full flex-col items-center justify-center rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] py-14 text-[#737373]">
        <div class="h-6 w-6 animate-spin rounded-full border-2 border-[#D97745] border-t-transparent"></div>
        <span class="mt-3 text-xs font-medium">Đang tải bài viết tin tức từ API...</span>
    </div>

    <!-- DATA CONTAINER (MOBILE CARDS & DESKTOP TABLE) -->
    <div id="news-data-container" class="hidden space-y-4">
        <!-- MOBILE CARDS -->
        <div id="mobile-news-list" class="space-y-3 md:hidden">
            <!-- Rendered via JS -->
        </div>

        <!-- DESKTOP TABLE + INTEGRATED PAGINATION -->
        <div id="desktop-news-table-container" class="hidden overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[800px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[11px] font-semibold uppercase tracking-wider text-[#737373]">
                            <th class="px-5 py-3.5">Hình ảnh</th>
                            <th class="px-5 py-3.5">Tiêu đề bài viết</th>
                            <th class="px-5 py-3.5">Danh mục</th>
                            <th class="px-5 py-3.5">Lượt xem</th>
                            <th class="px-5 py-3.5">Trạng thái</th>
                            <th class="px-5 py-3.5 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-news-tbody" class="divide-y divide-[#EAEAE7] text-xs text-[#171717]">
                        <!-- Rendered via JS -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination Container -->
            <div id="pagination-container" class="hidden flex flex-col items-center justify-between gap-3 border-t border-[#EAEAE7] bg-[#FAFAF8] px-5 py-3 text-xs sm:flex-row">
                <!-- Rendered via JS -->
            </div>
        </div>
    </div>

    <!-- Empty State (Only shows when data is empty) -->
    <div id="empty-state" class="hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-12 text-center">
        <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] text-[#737373]">
            <i data-lucide="newspaper" class="h-5 w-5"></i>
        </div>
        <h4 class="text-sm font-semibold text-[#171717]">Chưa có bài viết tin tức nào</h4>
        <p class="mt-1 text-xs text-[#737373]">Không tìm thấy bài viết tin tức phù hợp với tiêu chí lọc.</p>
    </div>
</div>

<script>
(function() {
    const API_URL = "{{ url('/api/news') }}";
    const API_CATEGORY_URL = "{{ url('/api/news/categories') }}";
    let currentPage = 1;

    // Toast helper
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

    function escapeHtml(text) {
        if (!text) return '';
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    // Đọc URL params vào Form
    function syncInputsFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        const searchInput = document.getElementById('filter-search');
        const catSelect = document.getElementById('filter-category');

        if (searchInput && urlParams.has('search')) searchInput.value = urlParams.get('search');
        if (catSelect && urlParams.has('category_id')) catSelect.value = urlParams.get('category_id');
        if (urlParams.has('page')) currentPage = parseInt(urlParams.get('page')) || 1;
    }

    // Submit Filter
    window.submitNewsFilter = function() {
        const search = document.getElementById('filter-search').value.trim();
        const categoryId = document.getElementById('filter-category').value;

        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (categoryId) params.append('category_id', categoryId);

        const queryStr = params.toString();
        const newUrl = queryStr ? `${window.location.pathname}?${queryStr}` : window.location.pathname;
        window.history.pushState({}, '', newUrl);

        currentPage = 1;
        fetchNews(1);
    };

    // Load News from API
    async function fetchNews(page = 1) {
        const loadingState = document.getElementById('loading-state');
        const dataContainer = document.getElementById('news-data-container');
        const emptyState = document.getElementById('empty-state');
        const paginationContainer = document.getElementById('pagination-container');
        const tbody = document.getElementById('desktop-news-tbody');
        const mobileList = document.getElementById('mobile-news-list');

        if (loadingState) loadingState.classList.remove('hidden');
        if (dataContainer) dataContainer.classList.add('hidden');
        if (emptyState) emptyState.classList.add('hidden');
        if (paginationContainer) paginationContainer.classList.add('hidden');

        const search = document.getElementById('filter-search').value.trim();
        const categoryId = document.getElementById('filter-category').value;

        const params = new URLSearchParams({
            page: page,
            per_page: 10
        });
        if (search) params.append('search', search);
        if (categoryId) params.append('category_id', categoryId);

        try {
            const res = await fetch(`${API_URL}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const result = await res.json();

            if (loadingState) loadingState.classList.add('hidden');

            if (result.stats) {
                updateStats(result.stats);
            }

            if (result.success && result.data && result.data.length > 0) {
                renderDesktopTable(result.data);
                renderMobileList(result.data);
                renderPagination(result.meta);
                if (dataContainer) dataContainer.classList.remove('hidden');
                if (paginationContainer) paginationContainer.classList.remove('hidden');
                if (emptyState) emptyState.classList.add('hidden');
            } else {
                if (tbody) tbody.innerHTML = '';
                if (mobileList) mobileList.innerHTML = '';
                if (dataContainer) dataContainer.classList.add('hidden');
                if (paginationContainer) paginationContainer.classList.add('hidden');
                if (emptyState) emptyState.classList.remove('hidden');
            }
            if (window.lucide) lucide.createIcons();
        } catch (error) {
            if (loadingState) loadingState.classList.add('hidden');
            if (tbody) tbody.innerHTML = '';
            if (mobileList) mobileList.innerHTML = '';
            if (dataContainer) dataContainer.classList.add('hidden');
            if (paginationContainer) paginationContainer.classList.add('hidden');
            if (emptyState) emptyState.classList.remove('hidden');
            showToast('error', 'Không thể kết nối đến máy chủ hoặc lỗi tải API.');
            console.error(error);
        }
    }

    function updateStats(stats) {
        if (document.getElementById('stat-total')) document.getElementById('stat-total').textContent = stats.total ?? 0;
        if (document.getElementById('stat-published')) document.getElementById('stat-published').textContent = stats.published ?? 0;
        if (document.getElementById('stat-draft')) document.getElementById('stat-draft').textContent = stats.draft ?? 0;
        if (document.getElementById('stat-views')) document.getElementById('stat-views').textContent = (stats.total_views ?? 0).toLocaleString('vi-VN');
        
        const trashBadge = document.getElementById('trash-badge-count');
        if (trashBadge) {
            if (stats.trashed > 0) {
                trashBadge.textContent = stats.trashed;
                trashBadge.classList.remove('hidden');
            } else {
                trashBadge.classList.add('hidden');
            }
        }
    }

    // Render Bảng Desktop
    function renderDesktopTable(posts) {
        const tbody = document.getElementById('desktop-news-tbody');
        if (!tbody) return;

        tbody.innerHTML = posts.map(p => {
            const editUrl = `{{ url('/admin/news') }}/${p.id}/edit`;
            const thumbHtml = p.thumbnail_url 
                ? `<img src="${p.thumbnail_url}" alt="${escapeHtml(p.title)}" class="h-11 w-20 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] object-cover">`
                : `<div class="flex h-11 w-20 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-medium text-[#737373]">No Image</div>`;

            const statusBtn = p.is_active
                ? `<button onclick="window.toggleNewsStatus(${p.id})" 
                           class="inline-flex items-center gap-1.5 rounded-md border border-emerald-200/80 bg-emerald-50/80 px-2.5 py-1 text-[11px] font-medium text-emerald-700 transition hover:bg-emerald-100/70"
                           title="Nhấp để chuyển sang Bản nháp/Ẩn">
                       <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                       <span>Hiển thị</span>
                   </button>`
                : `<button onclick="window.toggleNewsStatus(${p.id})" 
                           class="inline-flex items-center gap-1.5 rounded-md border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1 text-[11px] font-medium text-[#737373] transition hover:text-[#171717]"
                           title="Nhấp để Xuất bản">
                       <span class="h-1.5 w-1.5 rounded-full bg-[#737373]"></span>
                       <span>Bản nháp / Ẩn</span>
                   </button>`;

            return `
                <tr class="transition hover:bg-[#FAFAF8]">
                    <td class="px-5 py-4">
                        <a href="${editUrl}" class="block w-fit">${thumbHtml}</a>
                    </td>
                    <td class="px-5 py-4">
                        <a href="${editUrl}" class="block line-clamp-1 text-xs font-semibold leading-snug text-[#171717] transition hover:text-[#D97745]">
                            ${escapeHtml(p.title)}
                        </a>
                        <p class="mt-0.5 text-[11px] text-[#737373]">
                            Đăng bởi: <span class="font-medium text-[#171717]">${escapeHtml(p.author_name)}</span> • ${p.created_at || ''}
                        </p>
                    </td>
                    <td class="px-5 py-4 text-xs font-medium text-[#171717]">
                        <span class="inline-block rounded-md border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1 text-[11px] font-medium text-[#171717]">
                            ${escapeHtml(p.category_name)}
                        </span>
                    </td>
                    <td class="px-5 py-4 font-medium text-[#171717]">
                        <span class="inline-flex items-center gap-1.5">
                            <i data-lucide="eye" class="h-3.5 w-3.5 text-[#737373]"></i>
                            <span>${p.views_fmt}</span>
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        ${statusBtn}
                    </td>
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="${editUrl}" class="rounded-md p-1.5 text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]" title="Chỉnh sửa">
                                <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                            </a>
                            <button onclick="window.deleteNews(${p.id}, '${escapeHtml(p.title)}')" class="rounded-md p-1.5 text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#D97745]" title="Xóa mềm">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Render Mobile Cards
    function renderMobileList(posts) {
        const container = document.getElementById('mobile-news-list');
        if (!container) return;

        container.innerHTML = posts.map(p => {
            const editUrl = `{{ url('/admin/news') }}/${p.id}/edit`;
            const thumbHtml = p.thumbnail_url 
                ? `<img src="${p.thumbnail_url}" alt="${escapeHtml(p.title)}" class="h-14 w-24 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] object-cover">`
                : `<div class="flex h-14 w-24 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-medium text-[#737373]">No Img</div>`;

            return `
                <div class="w-full overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
                    <div class="flex min-w-0 items-start gap-3">
                        <a href="${editUrl}" class="block shrink-0">${thumbHtml}</a>
                        <div class="min-w-0 flex-1">
                            <a href="${editUrl}" class="block line-clamp-2 text-xs font-semibold leading-snug text-[#171717] transition hover:text-[#D97745]">
                                ${escapeHtml(p.title)}
                            </a>
                            <p class="mt-1 text-[11px] text-[#737373]">Đăng bởi: ${escapeHtml(p.author_name)}</p>
                            <p class="text-[11px] text-[#737373]">${p.created_at || ''}</p>
                        </div>
                    </div>

                    <div class="mt-3.5 grid grid-cols-2 gap-3 border-t border-[#EAEAE7] pt-3.5">
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium text-[#737373]">Danh mục</p>
                            <p class="mt-1 inline-block max-w-full truncate rounded-md border border-[#EAEAE7] bg-[#FAFAF8] px-2 py-0.5 text-[11px] font-medium text-[#171717]">
                                ${escapeHtml(p.category_name)}
                            </p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium text-[#737373]">Lượt xem</p>
                            <p class="mt-1 flex items-center gap-1 text-xs font-medium text-[#171717]">
                                <i data-lucide="eye" class="h-3.5 w-3.5 text-[#737373]"></i> ${p.views_fmt}
                            </p>
                        </div>
                        <div class="col-span-2 min-w-0">
                            <p class="text-[11px] font-medium text-[#737373]">Trạng thái</p>
                            <button onclick="window.toggleNewsStatus(${p.id})" 
                                    class="mt-1 inline-flex items-center gap-1.5 rounded-md border px-2.5 py-1 text-[11px] font-medium ${
                                        p.is_active ? 'border-emerald-200/80 bg-emerald-50/80 text-emerald-700' : 'border-[#EAEAE7] bg-[#FAFAF8] text-[#737373]'
                                    }">
                                <span class="h-1.5 w-1.5 rounded-full ${p.is_active ? 'bg-emerald-500' : 'bg-[#737373]'}"></span>
                                <span>${p.is_active ? 'Hiển thị' : 'Bản nháp / Ẩn'}</span>
                            </button>
                        </div>
                    </div>

                    <div class="mt-3.5 flex items-center justify-end gap-2 border-t border-[#EAEAE7] pt-3">
                        <a href="${editUrl}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]" title="Chỉnh sửa">
                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                        </a>
                        <button onclick="window.deleteNews(${p.id}, '${escapeHtml(p.title)}')" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#D97745]" title="Xóa mềm">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    // Render Pagination
    function renderPagination(meta) {
        const container = document.getElementById('pagination-container');
        if (!container || !meta) return;

        const { current_page, last_page, total, per_page } = meta;
        currentPage = current_page || 1;
        if (!total || total === 0) {
            container.classList.add('hidden');
            return;
        }

        const lastPage = last_page || 1;
        const from = (currentPage - 1) * per_page + 1;
        const to = Math.min(currentPage * per_page, total);

        let paginationHtml = `
            <div class="text-center text-[#737373] sm:text-left">
                Hiển thị <span class="font-semibold text-[#171717]">${from}-${to}</span> trong tổng số <span class="font-semibold text-[#171717]">${total}</span> bài viết
            </div>
            <div class="flex items-center gap-1.5">
        `;

        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page - 1})" class="rounded-md border border-[#EAEAE7] bg-[#FFFFFF] p-1.5 text-[#171717] transition hover:bg-[#FAFAF8]">
                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                </button>
            `;
        }

        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page) {
                    paginationHtml += `<span class="rounded-md bg-[#171717] px-2.5 py-1 font-medium text-[#FFFFFF]">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.goToPage(${i})" class="rounded-md border border-[#EAEAE7] bg-[#FFFFFF] px-2.5 py-1 font-medium text-[#171717] transition hover:bg-[#FAFAF8]">${i}</button>`;
                }
            } else if (i === current_page - 2 || i === current_page + 2) {
                paginationHtml += `<span class="px-1.5 py-1 text-[#737373]">...</span>`;
            }
        }

        if (current_page < last_page) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page + 1})" class="rounded-md border border-[#EAEAE7] bg-[#FFFFFF] p-1.5 text-[#171717] transition hover:bg-[#FAFAF8]">
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                </button>
            `;
        }

        paginationHtml += `</div>`;
        container.innerHTML = paginationHtml;
        container.classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    }

    window.goToPage = window.gotoPage = function(page) {
        currentPage = page;
        const newUrl = new URL(window.location.href);
        newUrl.searchParams.set('page', page);
        window.history.pushState({}, '', newUrl.toString());
        fetchNews(page);
    };

    // Toggle publish status
    window.toggleNewsStatus = async function(id) {
        try {
            const res = await fetch(`${API_URL}/${id}/toggle-status`, {
                method: 'PUT',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const result = await res.json();
            if (result.success) {
                showToast('success', result.message || 'Cập nhật trạng thái thành công.');
                fetchNews(currentPage);
            } else {
                showToast('error', result.message || 'Không thể cập nhật trạng thái.');
            }
        } catch (e) {
            showToast('error', 'Lỗi khi gọi API đổi trạng thái.');
        }
    };

    // Soft delete
    window.deleteNews = async function(id, title) {
        if (!confirm(`Bạn có chắc muốn chuyển bài viết "${title}" vào thùng rác?`)) return;

        try {
            const res = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const result = await res.json();
            if (result.success) {
                showToast('success', result.message || 'Đã chuyển bài viết vào thùng rác.');
                fetchNews(currentPage);
            } else {
                showToast('error', result.message || 'Không thể xóa bài viết.');
            }
        } catch (e) {
            showToast('error', 'Lỗi kết nối khi xóa bài viết.');
        }
    };

    // Quick add Category via API
    window.quickAddCategory = async function() {
        const input = document.getElementById('quick-category-name');
        const name = input.value.trim();
        if (!name) {
            showToast('error', 'Vui lòng nhập tên danh mục.');
            return;
        }

        const btn = document.getElementById('btn-quick-cat');
        btn.disabled = true;

        try {
            const res = await fetch(API_CATEGORY_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ name: name })
            });
            const result = await res.json();
            btn.disabled = false;

            if (res.status === 201 || result.success) {
                showToast('success', result.message || 'Thêm danh mục tin tức thành công!');
                input.value = '';

                // Thêm option mới vào select box lọc
                const catSelect = document.getElementById('filter-category');
                if (catSelect && result.data) {
                    const opt = document.createElement('option');
                    opt.value = result.data.id;
                    opt.textContent = result.data.name;
                    catSelect.appendChild(opt);
                }
            } else {
                showToast('error', result.message || 'Không thể thêm danh mục.');
            }
        } catch (e) {
            btn.disabled = false;
            showToast('error', 'Lỗi kết nối khi thêm danh mục.');
        }
    };

    // Reset filter
    const btnReset = document.getElementById('btn-reset-filter');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            document.getElementById('filter-search').value = '';
            document.getElementById('filter-category').value = '';

            const newUrl = new URL(window.location.href);
            newUrl.search = '';
            window.history.pushState({}, '', newUrl.pathname);

            currentPage = 1;
            fetchNews(1);
        });
    }

    // Back / Forward browser history
    window.addEventListener('popstate', function() {
        syncInputsFromUrl();
        fetchNews(currentPage);
    });

    // Initialize
    syncInputsFromUrl();
    fetchNews(currentPage);

    if (typeof window.initAdminSearchSuggest === 'function') {
        window.initAdminSearchSuggest({
            inputId: 'filter-search',
            apiUrl: "{{ url('/api/news') }}",
            paramName: 'search',
            headerTitle: 'Gợi ý bài viết',
            mapItem: (n) => ({
                title: n.title,
                subtitle: `${n.category_name || 'Chưa phân loại'} • ${n.author_name || 'Admin'}`,
                image: n.thumbnail_url,
                icon: 'newspaper',
                badge: n.status_label,
                badgeClass: n.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-[#FAFAF8] text-[#737373]',
                fillValue: n.title
            }),
            onSelect: () => window.submitNewsFilter()
        });
    }
})();
</script>
@endsection
