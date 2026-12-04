
@extends('layouts.admin')

@section('title', 'Quản lý Banner - Veloce Admin')
@section('page_title', 'Danh sách Banner')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#D97745]">Veloce / Marketing</p>
            <h2 class="mt-1 text-xl font-bold tracking-tight text-[#171717]">Quản lý Banner</h2>
            <p class="mt-1 text-sm text-[#737373]">Quản lý hình ảnh quảng cáo và vị trí hiển thị trên cửa hàng.</p>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:flex">
            <a href="{{ route('admin.banner.trash') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#EAEAE7] bg-white px-4 py-2.5 text-xs font-semibold text-[#525252] transition hover:bg-[#F5F5F3]">
                <i data-lucide="trash-2" class="h-4 w-4 text-[#D97745]"></i>
                Thùng rác
                <span id="trash-badge-count" class="hidden rounded-md bg-[#F5E9E3] px-1.5 py-0.5 text-[10px] font-bold text-[#B85E35]">0</span>
            </a>

            <a href="{{ route('admin.banner.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#D97745] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#BF6337]">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Thêm Banner
            </a>
        </div>
    </div>

    {{-- TOAST --}}
    <div id="toast-container" class="pointer-events-none fixed right-5 top-5 z-50 flex flex-col gap-2"></div>

    {{-- STATISTICS --}}
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-xl border border-[#EAEAE7] bg-white p-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-[#737373]">Tổng Banner</span>
                <i data-lucide="images" class="h-4 w-4 text-[#A3A3A3]"></i>
            </div>
            <p id="stat-total" class="mt-3 text-2xl font-bold tracking-tight text-[#171717]">--</p>
            <p class="mt-1 text-[11px] text-[#A3A3A3]">Tất cả Banner</p>
        </div>

        <div class="rounded-xl border border-[#EAEAE7] bg-white p-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-[#737373]">Đang hiển thị</span>
                <i data-lucide="eye" class="h-4 w-4 text-emerald-600"></i>
            </div>
            <p id="stat-active" class="mt-3 text-2xl font-bold tracking-tight text-emerald-700">--</p>
            <p class="mt-1 text-[11px] text-[#A3A3A3]">Banner hoạt động</p>
        </div>

        <div class="rounded-xl border border-[#EAEAE7] bg-white p-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-[#737373]">Đang ẩn</span>
                <i data-lucide="eye-off" class="h-4 w-4 text-amber-600"></i>
            </div>
            <p id="stat-inactive" class="mt-3 text-2xl font-bold tracking-tight text-amber-700">--</p>
            <p class="mt-1 text-[11px] text-[#A3A3A3]">Banner chưa hiển thị</p>
        </div>

        <div class="rounded-xl border border-[#EAEAE7] bg-white p-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-[#737373]">Thùng rác</span>
                <i data-lucide="trash-2" class="h-4 w-4 text-[#D97745]"></i>
            </div>
            <p id="stat-trashed" class="mt-3 text-2xl font-bold tracking-tight text-[#D97745]">--</p>
            <p class="mt-1 text-[11px] text-[#A3A3A3]">Banner đã xóa mềm</p>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="rounded-xl border border-[#EAEAE7] bg-white p-4">
        <div class="mb-4 flex items-center gap-2">
            <i data-lucide="sliders-horizontal" class="h-4 w-4 text-[#D97745]"></i>
            <h3 class="text-sm font-semibold text-[#171717]">Bộ lọc Banner</h3>
        </div>

        <form id="banner-filter-form"
              class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4"
              onsubmit="event.preventDefault(); window.submitBannerFilter();">

            <div class="relative min-w-0">
                <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A3A3A3]"></i>
                <input type="text"
                       id="filter-keyword"
                       name="keyword"
                       value="{{ request('keyword') }}"
                       placeholder="Tìm tiêu đề hoặc phụ đề..."
                       class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] py-2.5 pl-9 pr-3 text-xs text-[#171717] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#D97745] focus:bg-white focus:ring-2 focus:ring-[#D97745]/10">
            </div>

            <select id="filter-position"
                    name="position"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3 py-2.5 text-xs text-[#525252] outline-none transition focus:border-[#D97745] focus:bg-white">
                <option value="">Tất cả vị trí</option>
                <option value="home_hero" {{ request('position') == 'home_hero' ? 'selected' : '' }}>Trang chủ - Hero Slider</option>
                <option value="home_sidebar" {{ request('position') == 'home_sidebar' ? 'selected' : '' }}>Trang chủ - Sidebar Banner</option>
                <option value="shop_top" {{ request('position') == 'shop_top' ? 'selected' : '' }}>Cửa hàng - Top Banner</option>
            </select>

            <select id="filter-status"
                    name="status"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3 py-2.5 text-xs text-[#525252] outline-none transition focus:border-[#D97745] focus:bg-white">
                <option value="">Tất cả trạng thái</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Hiển thị</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Ẩn</option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        id="btn-submit-filter"
                        class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-[#171717] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#333333]">
                    <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                    Lọc dữ liệu
                </button>

                <button type="button"
                        id="btn-reset-filter"
                        title="Đặt lại bộ lọc"
                        class="inline-flex items-center justify-center rounded-lg border border-[#EAEAE7] bg-white px-3 text-[#737373] transition hover:bg-[#F5F5F3] hover:text-[#171717]">
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                </button>
            </div>
        </form>
    </div>

    {{-- LOADING --}}
    <div id="loading-state" class="flex w-full flex-col items-center justify-center rounded-xl border border-[#EAEAE7] bg-white py-14 text-[#737373]">
        <div class="h-8 w-8 animate-spin rounded-full border-[3px] border-[#EAEAE7] border-t-[#D97745]"></div>
        <span class="mt-3 text-xs font-medium">Đang tải danh sách Banner...</span>
    </div>

    {{-- DATA --}}
    <div id="banner-data-container" class="hidden space-y-4">

        {{-- MOBILE --}}
        <div id="mobile-banner-list" class="space-y-3 md:hidden"></div>

        {{-- DESKTOP --}}
        <div id="desktop-banner-table-container" class="hidden overflow-hidden rounded-xl border border-[#EAEAE7] bg-white md:block">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-bold uppercase tracking-wider text-[#737373]">
                            <th class="p-4">Hình ảnh</th>
                            <th class="p-4">Tiêu đề / Phụ đề</th>
                            <th class="p-4">Vị trí</th>
                            <th class="p-4">Thứ tự</th>
                            <th class="p-4">Trạng thái</th>
                            <th class="p-4 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-banner-tbody" class="divide-y divide-[#F0F0ED] text-xs text-[#525252]"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- EMPTY --}}
    <div id="empty-state" class="hidden rounded-xl border border-[#EAEAE7] bg-white px-5 py-14 text-center">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#F5F5F3] text-[#A3A3A3]">
            <i data-lucide="image" class="h-6 w-6"></i>
        </div>
        <h4 class="mt-4 text-sm font-semibold text-[#171717]">Chưa có Banner nào</h4>
        <p class="mt-1 text-xs text-[#737373]">Không tìm thấy Banner phù hợp với tiêu chí lọc.</p>
    </div>

    {{-- PAGINATION --}}
    <div id="pagination-container"
         class="hidden flex-col items-center justify-between gap-3 rounded-xl border border-[#EAEAE7] bg-white p-4 text-xs sm:flex-row">
    </div>
</div>

<script>
(function() {
    const API_URL = "{{ url('/api/banners') }}";
    let currentPage = 1;

    // TOAST
    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 rounded-lg border bg-white px-4 py-3 text-xs font-semibold shadow-lg transition-all duration-300 ${
            type === 'success'
                ? 'border-emerald-200 text-emerald-700'
                : 'border-rose-200 text-rose-700'
        }`;

        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        const icon = document.createElement('i');
        icon.setAttribute('data-lucide', iconName);
        icon.className = 'h-4 w-4 shrink-0';

        const text = document.createElement('span');
        text.textContent = message;

        toast.appendChild(icon);
        toast.appendChild(text);
        container.appendChild(toast);

        if (window.lucide) lucide.createIcons();

        setTimeout(() => toast.classList.add('opacity-0', 'translate-y-2'), 3200);
        setTimeout(() => toast.remove(), 3550);
    };

    // ESCAPE HTML
    function escapeHtml(text) {
        if (text === null || text === undefined) return '';

        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };

        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    // ESCAPE ATTRIBUTE
    function escapeJsString(text) {
        return String(text ?? '')
            .replace(/\\/g, '\\\\')
            .replace(/'/g, "\\'")
            .replace(/\r/g, '\\r')
            .replace(/\n/g, '\\n');
    }

    // URL PARAMS
    function syncInputsFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);

        const kw = document.getElementById('filter-keyword');
        const pos = document.getElementById('filter-position');
        const st = document.getElementById('filter-status');

        if (kw && urlParams.has('keyword')) kw.value = urlParams.get('keyword');
        if (pos && urlParams.has('position')) pos.value = urlParams.get('position');
        if (st && urlParams.has('status')) st.value = urlParams.get('status');

        currentPage = parseInt(urlParams.get('page')) || 1;
    }

    // SUBMIT FILTER
    window.submitBannerFilter = function() {
        const keyword = document.getElementById('filter-keyword').value.trim();
        const position = document.getElementById('filter-position').value;
        const status = document.getElementById('filter-status').value;

        const params = new URLSearchParams();

        if (keyword) params.append('keyword', keyword);
        if (position) params.append('position', position);
        if (status) params.append('status', status);

        const queryStr = params.toString();
        const newUrl = queryStr
            ? `${window.location.pathname}?${queryStr}`
            : window.location.pathname;

        window.history.pushState({}, '', newUrl);

        currentPage = 1;
        fetchBanners(1);
    };

    // FETCH DATA
    async function fetchBanners(page = 1) {
        const loadingState = document.getElementById('loading-state');
        const dataContainer = document.getElementById('banner-data-container');
        const emptyState = document.getElementById('empty-state');
        const paginationContainer = document.getElementById('pagination-container');

        const tbody = document.getElementById('desktop-banner-tbody');
        const mobileList = document.getElementById('mobile-banner-list');

        loadingState?.classList.remove('hidden');
        dataContainer?.classList.add('hidden');
        emptyState?.classList.add('hidden');
        paginationContainer?.classList.add('hidden');

        const keyword = document.getElementById('filter-keyword').value.trim();
        const position = document.getElementById('filter-position').value;
        const status = document.getElementById('filter-status').value;

        const params = new URLSearchParams({
            page: page,
            per_page: 10
        });

        if (keyword) params.append('keyword', keyword);
        if (position) params.append('position', position);
        if (status) params.append('status', status);

        try {
            const res = await fetch(`${API_URL}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });

            if (!res.ok) throw new Error('API request failed');

            const result = await res.json();

            loadingState?.classList.add('hidden');

            if (result.stats) updateStats(result.stats);

            if (result.success && result.data && result.data.length > 0) {
                renderDesktopTable(result.data);
                renderMobileList(result.data);
                renderPagination(result.meta);

                dataContainer?.classList.remove('hidden');
                paginationContainer?.classList.remove('hidden');
                emptyState?.classList.add('hidden');
            } else {
                if (tbody) tbody.innerHTML = '';
                if (mobileList) mobileList.innerHTML = '';

                dataContainer?.classList.add('hidden');
                paginationContainer?.classList.add('hidden');
                emptyState?.classList.remove('hidden');
            }

            if (window.lucide) lucide.createIcons();

        } catch (error) {
            loadingState?.classList.add('hidden');

            if (tbody) tbody.innerHTML = '';
            if (mobileList) mobileList.innerHTML = '';

            dataContainer?.classList.add('hidden');
            paginationContainer?.classList.add('hidden');
            emptyState?.classList.remove('hidden');

            showToast('error', 'Không thể kết nối đến máy chủ hoặc lỗi tải API.');
            console.error(error);
        }
    }

    // UPDATE STATS
    function updateStats(stats) {
        document.getElementById('stat-total').textContent = stats.total ?? 0;
        document.getElementById('stat-active').textContent = stats.active ?? 0;
        document.getElementById('stat-inactive').textContent = stats.inactive ?? 0;
        document.getElementById('stat-trashed').textContent = stats.trashed ?? 0;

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

    // STATUS BADGE
    function getStatusBadge(isActive) {
        return isActive
            ? `<span class="inline-flex items-center gap-1.5 rounded-md bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Hiển thị
               </span>`
            : `<span class="inline-flex items-center gap-1.5 rounded-md bg-[#F5F5F3] px-2.5 py-1 text-[10px] font-semibold text-[#737373]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#A3A3A3]"></span>Ẩn
               </span>`;
    }

    // DESKTOP TABLE
    function renderDesktopTable(banners) {
        const tbody = document.getElementById('desktop-banner-tbody');
        if (!tbody) return;

        tbody.innerHTML = banners.map(b => {
            const editUrl = `{{ url('/admin/banner') }}/${b.id}/edit`;

            const imgHtml = b.image_url
                ? `<img src="${escapeHtml(b.image_url)}" alt="${escapeHtml(b.title || 'Banner')}" class="h-16 w-28 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] object-cover">`
                : `<div class="flex h-16 w-28 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-medium text-[#A3A3A3]">No Image</div>`;

            const linkHtml = b.link
                ? `<a href="${escapeHtml(b.link)}" target="_blank" rel="noopener noreferrer" class="mt-1 flex max-w-xs items-center gap-1 truncate text-[10px] text-[#D97745] hover:underline">
                        <i data-lucide="external-link" class="h-3 w-3 shrink-0"></i>
                        <span class="truncate">${escapeHtml(b.link)}</span>
                   </a>`
                : '';

            return `
                <tr class="transition hover:bg-[#FAFAF8]">
                    <td class="p-4">
                        <a href="${editUrl}">${imgHtml}</a>
                    </td>

                    <td class="max-w-[280px] p-4">
                        <h4 class="text-sm font-semibold text-[#171717]">${escapeHtml(b.title || 'Không có tiêu đề')}</h4>
                        <p class="mt-1 text-[11px] text-[#737373]">${escapeHtml(b.subtitle || 'N/A')}</p>
                        ${linkHtml}
                    </td>

                    <td class="p-4">
                        <span class="inline-block max-w-[180px] truncate rounded-md bg-[#F5F5F3] px-2.5 py-1 text-[10px] font-medium text-[#525252]" title="${escapeHtml(b.position)}">
                            ${escapeHtml(b.position_text || b.position || 'N/A')}
                        </span>
                    </td>

                    <td class="p-4">
                        <span class="font-mono text-xs font-semibold text-[#171717]">${escapeHtml(b.sort_order ?? 0)}</span>
                    </td>

                    <td class="p-4">
                        <button onclick="window.toggleBannerStatus(${b.id})" title="Nhấn để thay đổi trạng thái">
                            ${getStatusBadge(b.is_active)}
                        </button>
                    </td>

                    <td class="p-4">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="${editUrl}" title="Chỉnh sửa"
                               class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-[#737373] transition hover:bg-[#F5E9E3] hover:text-[#D97745]">
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                            </a>

                            <button onclick="window.deleteBanner(${b.id}, '${escapeJsString(b.title || 'Banner #' + b.id)}')"
                                    title="Xóa Banner"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-[#737373] transition hover:bg-rose-50 hover:text-rose-600">
                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // MOBILE CARDS
    function renderMobileList(banners) {
        const container = document.getElementById('mobile-banner-list');
        if (!container) return;

        container.innerHTML = banners.map(b => {
            const editUrl = `{{ url('/admin/banner') }}/${b.id}/edit`;

            const imgHtml = b.image_url
                ? `<img src="${escapeHtml(b.image_url)}" alt="${escapeHtml(b.title || 'Banner')}" class="h-36 w-full rounded-lg border border-[#EAEAE7] object-cover">`
                : `<div class="flex h-36 w-full items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] text-xs text-[#A3A3A3]">No Image</div>`;

            const linkHtml = b.link
                ? `<a href="${escapeHtml(b.link)}" target="_blank" rel="noopener noreferrer" class="mt-2 flex items-center gap-1 truncate text-[10px] text-[#D97745]">
                        <i data-lucide="external-link" class="h-3 w-3 shrink-0"></i>
                        <span class="truncate">${escapeHtml(b.link)}</span>
                   </a>`
                : '';

            return `
                <div class="overflow-hidden rounded-xl border border-[#EAEAE7] bg-white p-3.5">
                    <a href="${editUrl}" class="block">${imgHtml}</a>

                    <div class="mt-3 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h4 class="break-words text-sm font-semibold text-[#171717]">${escapeHtml(b.title || 'Không có tiêu đề')}</h4>
                                <p class="mt-1 text-xs text-[#737373]">${escapeHtml(b.subtitle || 'N/A')}</p>
                            </div>
                            ${getStatusBadge(b.is_active)}
                        </div>

                        ${linkHtml}
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3 border-t border-[#EAEAE7] pt-3">
                        <div class="min-w-0">
                            <p class="text-[10px] font-medium text-[#A3A3A3]">Vị trí hiển thị</p>
                            <p class="mt-1 truncate text-xs font-semibold text-[#525252]">${escapeHtml(b.position_text || b.position || 'N/A')}</p>
                        </div>

                        <div>
                            <p class="text-[10px] font-medium text-[#A3A3A3]">Thứ tự</p>
                            <p class="mt-1 text-xs font-semibold text-[#171717]">${escapeHtml(b.sort_order ?? 0)}</p>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between border-t border-[#EAEAE7] pt-3">
                        <button onclick="window.toggleBannerStatus(${b.id})"
                                class="text-[11px] font-semibold text-[#737373] transition hover:text-[#D97745]">
                            Thay đổi trạng thái
                        </button>

                        <div class="flex items-center gap-2">
                            <a href="${editUrl}" title="Chỉnh sửa"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#F5F5F3] text-[#525252] transition hover:bg-[#F5E9E3] hover:text-[#D97745]">
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                            </a>

                            <button onclick="window.deleteBanner(${b.id}, '${escapeJsString(b.title || 'Banner #' + b.id)}')"
                                    title="Xóa Banner"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#F5F5F3] text-[#525252] transition hover:bg-rose-50 hover:text-rose-600">
                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    // PAGINATION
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

        let html = `
            <div class="text-center text-[11px] text-[#737373] sm:text-left">
                Hiển thị <strong class="text-[#171717]">${from}–${to}</strong>
                trong tổng số <strong class="text-[#171717]">${total}</strong> Banner
            </div>
            <div class="flex flex-wrap items-center justify-center gap-1">
        `;

        if (currentPage > 1) {
            html += `
                <button type="button" onclick="window.goToPage(${currentPage - 1})"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] text-[#737373] transition hover:bg-[#F5F5F3]">
                    <i data-lucide="chevron-left" class="h-4 w-4"></i>
                </button>
            `;
        }

        for (let i = 1; i <= lastPage; i++) {
            if (i === 1 || i === lastPage || (i >= currentPage - 1 && i <= currentPage + 1)) {
                if (i === currentPage) {
                    html += `<span class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg bg-[#171717] px-2 text-xs font-semibold text-white">${i}</span>`;
                } else {
                    html += `
                        <button type="button" onclick="window.goToPage(${i})"
                                class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg border border-[#EAEAE7] px-2 text-xs text-[#525252] transition hover:bg-[#F5F5F3]">
                            ${i}
                        </button>
                    `;
                }
            } else if (i === currentPage - 2 || i === currentPage + 2) {
                html += `<span class="px-1 text-[#A3A3A3]">...</span>`;
            }
        }

        if (currentPage < lastPage) {
            html += `
                <button type="button" onclick="window.goToPage(${currentPage + 1})"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] text-[#737373] transition hover:bg-[#F5F5F3]">
                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
                </button>
            `;
        }

        html += '</div>';

        container.innerHTML = html;
        container.classList.remove('hidden');

        if (window.lucide) lucide.createIcons();
    }

    // CHANGE PAGE
    window.goToPage = window.gotoPage = function(page) {
        currentPage = page;

        const newUrl = new URL(window.location.href);
        newUrl.searchParams.set('page', page);

        window.history.pushState({}, '', newUrl.toString());
        fetchBanners(page);
    };

    // TOGGLE STATUS
    window.toggleBannerStatus = async function(id) {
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
                fetchBanners(currentPage);
            } else {
                showToast('error', result.message || 'Không thể cập nhật trạng thái.');
            }
        } catch (e) {
            showToast('error', 'Lỗi khi gọi API đổi trạng thái.');
            console.error(e);
        }
    };

    // SOFT DELETE
    window.deleteBanner = async function(id, title) {
        if (!confirm(`Bạn có chắc muốn chuyển Banner "${title}" vào thùng rác?`)) return;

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
                showToast('success', result.message || 'Đã chuyển Banner vào thùng rác.');
                fetchBanners(currentPage);
            } else {
                showToast('error', result.message || 'Không thể xóa Banner.');
            }
        } catch (e) {
            showToast('error', 'Lỗi kết nối khi xóa Banner.');
            console.error(e);
        }
    };

    // RESET FILTER
    const btnReset = document.getElementById('btn-reset-filter');

    if (btnReset) {
        btnReset.addEventListener('click', function() {
            document.getElementById('filter-keyword').value = '';
            document.getElementById('filter-position').value = '';
            document.getElementById('filter-status').value = '';

            const newUrl = new URL(window.location.href);
            newUrl.search = '';

            window.history.pushState({}, '', newUrl.pathname);

            currentPage = 1;
            fetchBanners(1);
        });
    }

    // BROWSER HISTORY
    window.addEventListener('popstate', function() {
        syncInputsFromUrl();
        fetchBanners(currentPage);
    });

    // INITIALIZE
    syncInputsFromUrl();
    fetchBanners(currentPage);

    // SEARCH SUGGEST
    if (typeof window.initAdminSearchSuggest === 'function') {
        window.initAdminSearchSuggest({
            inputId: 'filter-keyword',
            apiUrl: "{{ url('/api/banners') }}",
            paramName: 'keyword',
            headerTitle: 'Gợi ý Banner',

            mapItem: (b) => ({
                title: b.title || '(Không có tiêu đề)',
                subtitle: b.position_text || b.position || '',
                image: b.image_url,
                icon: 'image',
                badge: b.status_label,
                badgeClass: b.is_active
                    ? 'bg-emerald-50 text-emerald-700'
                    : 'bg-[#F5F5F3] text-[#737373]',
                fillValue: b.title || ''
            }),

            onSelect: () => window.submitBannerFilter()
        });
    }
})();
</script>
@endsection
