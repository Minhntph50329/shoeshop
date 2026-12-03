@extends('layouts.admin')

@section('title', 'Quản lý Tin tức - Veloce Admin')
@section('page_title', 'Danh sách Bài viết Tin tức')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">
    <!-- Header Actions -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <h2 class="text-xl font-bold text-slate-800">Quản lý Bài viết & Tin tức</h2>
            <p class="mt-1 text-sm leading-5 text-slate-500">Đăng bài viết mới, quản lý bài viết, lượt xem và phân loại tin tức</p>
        </div>
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
            <a href="{{ route('admin.news.trash') }}" class="flex min-w-0 items-center justify-center gap-2 rounded-xl bg-slate-100 px-3 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-200 sm:px-4">
                <i data-lucide="trash-2" class="w-4 h-4 text-rose-500 shrink-0"></i> 
                <span>Thùng rác</span>
                <span id="trash-badge-count" class="hidden ml-1 px-1.5 py-0.5 rounded-full text-[10px] bg-rose-100 text-rose-700 font-bold">0</span>
            </a>
            <a href="{{ route('admin.news.comments') }}" class="flex min-w-0 items-center justify-center gap-2 rounded-xl bg-amber-50 px-3 py-2.5 text-xs font-bold text-amber-700 border border-amber-200 transition hover:bg-amber-100 sm:px-4">
                <i data-lucide="message-circle" class="w-4 h-4 shrink-0"></i> 
                <span>Bình luận</span>
            </a>
            <a href="{{ route('admin.news.create') }}" class="flex min-w-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-3 py-2.5 text-xs font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700 sm:px-4 col-span-2 sm:col-span-1">
                <i data-lucide="file-plus" class="w-4 h-4 shrink-0"></i> 
                <span>Tạo bài viết</span>
            </a>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-2xl border border-slate-100 bg-white p-3.5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Tổng bài viết</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <i data-lucide="newspaper" class="h-4 w-4"></i>
                </div>
            </div>
            <p id="stat-total" class="mt-2 text-xl font-black text-slate-800">--</p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-3.5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Đã xuất bản</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i data-lucide="check-circle" class="h-4 w-4"></i>
                </div>
            </div>
            <p id="stat-published" class="mt-2 text-xl font-black text-emerald-600">--</p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-3.5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Bản nháp / Ẩn</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <i data-lucide="edit-3" class="h-4 w-4"></i>
                </div>
            </div>
            <p id="stat-draft" class="mt-2 text-xl font-black text-amber-600">--</p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-3.5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Tổng lượt xem</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <i data-lucide="eye" class="h-4 w-4"></i>
                </div>
            </div>
            <p id="stat-views" class="mt-2 text-xl font-black text-blue-600">--</p>
        </div>
    </div>

    <!-- Category Quick Add & Filter -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Filter Form -->
        <div class="lg:col-span-2 bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
            <form id="news-filter-form" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5" onsubmit="event.preventDefault(); window.submitNewsFilter();">
                <div class="relative sm:col-span-2 min-w-0">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="text" id="filter-search" name="search" value="{{ request('search') }}" placeholder="Tìm theo tiêu đề bài viết..." 
                        class="w-full pl-9 pr-4 py-2.5 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition min-w-0">
                </div>
                <div class="min-w-0">
                    <select id="filter-category" name="category_id" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition min-w-0">
                        <option value="">-- Tất cả danh mục --</option>
                        @if(isset($categories))
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" id="btn-submit-filter" class="flex-1 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-sm">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                        <span>Lọc</span>
                    </button>
                    <button type="button" id="btn-reset-filter" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition shrink-0" title="Đặt lại bộ lọc">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick Add Category Form -->
        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
            <form id="quick-add-category-form" onsubmit="event.preventDefault(); window.quickAddCategory();" class="flex flex-col sm:flex-row items-start sm:items-center gap-2">
                <div class="w-full relative">
                    <input type="text" id="quick-category-name" placeholder="Tên danh mục tin mới..." 
                        class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition min-w-0">
                </div>
                <button type="submit" id="btn-quick-cat" class="w-full sm:w-auto px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold shrink-0 transition flex items-center justify-center gap-1">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Thêm DM</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-slate-400">
        <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải bài viết tin tức từ API...</span>
    </div>

    <!-- DATA CONTAINER (MOBILE CARDS & DESKTOP TABLE) -->
    <div id="news-data-container" class="space-y-4 hidden">
        <!-- MOBILE CARDS -->
        <div id="mobile-news-list" class="space-y-3 md:hidden">
            <!-- Rendered via JS -->
        </div>

        <!-- DESKTOP TABLE -->
        <div id="desktop-news-table-container" class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm hidden md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[800px] text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <th class="p-4">Ảnh Thumbnail</th>
                            <th class="p-4">Tiêu đề bài viết</th>
                            <th class="p-4">Danh mục</th>
                            <th class="p-4">Lượt xem</th>
                            <th class="p-4">Trạng thái</th>
                            <th class="p-4 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-news-tbody" class="divide-y divide-slate-100 text-xs text-slate-600">
                        <!-- Rendered via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Empty State (Only shows when data is empty) -->
    <div id="empty-state" class="hidden rounded-2xl border border-slate-100 bg-white p-12 text-center shadow-sm">
        <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
            <i data-lucide="newspaper" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-slate-700">Chưa có bài viết tin tức nào</h4>
        <p class="text-xs text-slate-400 mt-1">Không tìm thấy bài viết tin tức phù hợp với tiêu chí lọc.</p>
    </div>

    <!-- Pagination Container -->
    <div id="pagination-container" class="hidden rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
        <!-- Rendered via JS -->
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
                ? `<img src="${p.thumbnail_url}" alt="${escapeHtml(p.title)}" class="w-20 h-12 object-cover rounded-xl border border-slate-200 bg-slate-50">`
                : `<div class="w-20 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-[10px] font-bold">No Image</div>`;

            const statusBtn = p.is_active
                ? `<button onclick="window.toggleNewsStatus(${p.id})" 
                           class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-full text-[11px] font-bold border border-emerald-200 transition"
                           title="Nhấp để chuyển sang Bản nháp/Ẩn">
                       <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                       <span>Hiển thị</span>
                   </button>`
                : `<button onclick="window.toggleNewsStatus(${p.id})" 
                           class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 text-slate-600 hover:bg-slate-200 rounded-full text-[11px] font-semibold border border-slate-200 transition"
                           title="Nhấp để Xuất bản">
                       <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                       <span>Bản nháp / Ẩn</span>
                   </button>`;

            return `
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="p-4">
                        <a href="${editUrl}">${thumbHtml}</a>
                    </td>
                    <td class="p-4">
                        <a href="${editUrl}" class="font-bold text-slate-900 text-sm leading-snug hover:text-indigo-600 transition line-clamp-1 block">
                            ${escapeHtml(p.title)}
                        </a>
                        <p class="text-slate-400 text-[11px] mt-0.5">
                            Đăng bởi: <strong class="text-slate-600 font-semibold">${escapeHtml(p.author_name)}</strong> | ${p.created_at || ''}
                        </p>
                    </td>
                    <td class="p-4 font-bold text-slate-700">
                        <span class="px-2.5 py-1 bg-slate-100 rounded-lg text-slate-700">
                            ${escapeHtml(p.category_name)}
                        </span>
                    </td>
                    <td class="p-4 font-bold text-slate-800">
                        <span class="flex items-center gap-1"><i data-lucide="eye" class="w-3.5 h-3.5 text-slate-400"></i> ${p.views_fmt}</span>
                    </td>
                    <td class="p-4">
                        ${statusBtn}
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="${editUrl}" class="p-1.5 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Chỉnh sửa">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>
                            <button onclick="window.deleteNews(${p.id}, '${escapeHtml(p.title)}')" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Xóa mềm">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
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
                ? `<img src="${p.thumbnail_url}" alt="${escapeHtml(p.title)}" class="h-16 w-24 rounded-xl border border-slate-200 bg-slate-50 object-cover">`
                : `<div class="flex h-16 w-24 items-center justify-center rounded-xl bg-slate-100 text-[10px] font-bold text-slate-400 border border-slate-200">No Img</div>`;

            return `
                <div class="w-full overflow-hidden rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <div class="flex min-w-0 items-start gap-3">
                        <a href="${editUrl}" class="block shrink-0">${thumbHtml}</a>
                        <div class="min-w-0 flex-1">
                            <a href="${editUrl}" class="block text-sm font-bold text-slate-800 hover:text-indigo-600 transition leading-snug line-clamp-2">
                                ${escapeHtml(p.title)}
                            </a>
                            <p class="mt-1 text-[11px] text-slate-400">Đăng bởi: ${escapeHtml(p.author_name)}</p>
                            <p class="text-[11px] text-slate-400">${p.created_at || ''}</p>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Danh mục</p>
                            <p class="mt-1 truncate text-xs font-semibold text-slate-700 bg-slate-50 px-2 py-0.5 rounded inline-block">
                                ${escapeHtml(p.category_name)}
                            </p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Lượt xem</p>
                            <p class="mt-1 text-xs font-bold text-slate-800 flex items-center gap-1">
                                <i data-lucide="eye" class="w-3.5 h-3.5 text-slate-400"></i> ${p.views_fmt}
                            </p>
                        </div>
                        <div class="min-w-0 col-span-2">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Trạng thái</p>
                            <button onclick="window.toggleNewsStatus(${p.id})" 
                                    class="mt-1 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold ${
                                        p.is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200'
                                    }">
                                <span class="w-1.5 h-1.5 rounded-full ${p.is_active ? 'bg-emerald-500' : 'bg-slate-400'}"></span>
                                <span>${p.is_active ? 'Hiển thị' : 'Bản nháp / Ẩn'}</span>
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                        <a href="${editUrl}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-amber-50 hover:text-amber-600" title="Chỉnh sửa">
                            <i data-lucide="edit-3" class="h-4 w-4"></i>
                        </a>
                        <button onclick="window.deleteNews(${p.id}, '${escapeHtml(p.title)}')" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Xóa mềm">
                            <i data-lucide="trash-2" class="h-4 w-4"></i>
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
            <div class="text-slate-500 text-center sm:text-left">
                Hiển thị từ <span class="font-bold text-slate-700">${from}</span> đến <span class="font-bold text-slate-700">${to}</span> trong tổng số <span class="font-bold text-slate-700">${total}</span> bài viết
            </div>
            <div class="flex items-center gap-1">
        `;

        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page - 1})" class="p-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-slate-600">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
            `;
        }

        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page) {
                    paginationHtml += `<span class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg font-bold">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.goToPage(${i})" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50 transition font-medium text-slate-600">${i}</button>`;
                }
            } else if (i === current_page - 2 || i === current_page + 2) {
                paginationHtml += `<span class="px-2 py-1 text-slate-400">...</span>`;
            }
        }

        if (current_page < last_page) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page + 1})" class="p-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-slate-600">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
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
                badgeClass: n.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500',
                fillValue: n.title
            }),
            onSelect: () => window.submitNewsFilter()
        });
    }
})();
</script>
@endsection
