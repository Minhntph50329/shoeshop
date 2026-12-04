@extends('layouts.admin')

@section('title', 'Quản lý Thương hiệu')
@section('page_title', 'Danh sách Thương hiệu')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">
    <!-- Header Actions -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">VELOCE / DANH MỤC & THƯƠNG HIỆU</p>
            <h2 class="mt-0.5 text-xl font-bold text-[#171717]">Thương hiệu sản phẩm</h2>
            <p class="mt-1 text-xs text-[#737373]">Quản lý các thương hiệu, logo và trạng thái hiển thị nhãn hàng trên hệ thống.</p>
        </div>
        <div class="grid grid-cols-2 gap-2.5 sm:flex sm:flex-wrap sm:items-center">
            <a href="{{ route('admin.brand.trash') }}" class="inline-flex min-w-0 items-center justify-center gap-2 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3.5 py-2 text-xs font-semibold text-[#171717] transition hover:bg-[#FAFAF8]">
                <i data-lucide="trash-2" class="h-3.5 w-3.5 shrink-0 text-rose-600"></i>
                <span>Thùng rác</span>
            </a>
            <a href="{{ route('admin.brand.create') }}" class="inline-flex min-w-0 items-center justify-center gap-2 rounded-lg bg-[#D97745] px-3.5 py-2 text-xs font-semibold text-[#FFFFFF] transition hover:bg-[#C56838]">
                <i data-lucide="plus" class="h-3.5 w-3.5 shrink-0"></i>
                <span>Thêm thương hiệu</span>
            </a>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="pointer-events-none fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    <!-- Filter & Search Toolbar -->
    <div class="w-full rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
        <div class="mb-3 flex items-center gap-2 text-xs font-semibold text-[#171717]">
            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5 text-[#737373]"></i>
            <span>Bộ lọc Thương hiệu</span>
        </div>

        <form id="brand-filter-form" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12" onsubmit="event.preventDefault(); window.submitBrandFilter();">
            <!-- Search -->
            <div class="relative min-w-0 sm:col-span-2 lg:col-span-5">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#737373]">
                    <i data-lucide="search" class="h-3.5 w-3.5"></i>
                </span>
                <input type="text" id="filter-search" name="search" value="{{ request('search') }}"
                       placeholder="Tìm kiếm thương hiệu hoặc slug..."
                       class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] py-2 pr-3.5 pl-9 text-xs text-[#171717] placeholder:text-[#737373] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
            </div>

            <!-- Status -->
            <div class="min-w-0 lg:col-span-2">
                <select id="filter-status" name="is_active" class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả trạng thái</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Đang hoạt động</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Tạm tắt</option>
                </select>
            </div>

            <!-- Visibility -->
            <div class="min-w-0 lg:col-span-2">
                <select id="filter-visibility" name="is_visible" class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả hiển thị</option>
                    <option value="1" {{ request('is_visible') === '1' ? 'selected' : '' }}>Hiển thị trên web</option>
                    <option value="0" {{ request('is_visible') === '0' ? 'selected' : '' }}>Ẩn trên web</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex min-w-0 items-center gap-2 lg:col-span-3">
                <button type="submit" id="btn-submit-filter" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#171717] px-3.5 py-2 text-xs font-semibold text-[#FFFFFF] transition hover:bg-neutral-800">
                    <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                    <span>Lọc dữ liệu</span>
                </button>
                <button type="button" id="btn-reset-filter" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]" title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="flex w-full flex-col items-center justify-center rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] py-12 text-[#737373]">
        <div class="h-7 w-7 animate-spin rounded-full border-2 border-[#D97745] border-t-transparent"></div>
        <span class="mt-3 text-xs font-medium">Đang tải thương hiệu từ API...</span>
    </div>

    <!-- DATA CONTAINER (TABLE & MOBILE CARDS) -->
    <div id="brand-data-container" class="hidden space-y-4">
        <!-- MOBILE CARDS -->
        <div id="mobile-brand-list" class="space-y-4 md:hidden">
            <!-- Rendered via JS -->
        </div>

        <!-- DESKTOP TABLE + FOOTER PAGINATION -->
        <div id="desktop-brand-table-container" class="hidden overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[760px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[11px] font-bold uppercase tracking-wider text-[#737373]">
                            <th class="px-5 py-3.5">ID</th>
                            <th class="px-5 py-3.5">Logo</th>
                            <th class="px-5 py-3.5">Tên thương hiệu</th>
                            <th class="px-5 py-3.5">Số sản phẩm</th>
                            <th class="px-5 py-3.5">Trạng thái</th>
                            <th class="px-5 py-3.5">Hiển thị</th>
                            <th class="px-5 py-3.5 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-brand-tbody" class="divide-y divide-[#EAEAE7] text-xs text-[#171717]">
                        <!-- Rendered via JS -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination Container (Footer inside Table Card) -->
            <div id="pagination-container" class="hidden flex-col items-center justify-between gap-3 border-t border-[#EAEAE7] bg-[#FFFFFF] px-5 py-3.5 text-xs sm:flex-row">
                <!-- Rendered via JS -->
            </div>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-12 text-center">
        <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-[#FAFAF8] text-[#737373]">
            <i data-lucide="award" class="h-5 w-5"></i>
        </div>
        <h4 class="text-sm font-semibold text-[#171717]">Chưa có thương hiệu nào</h4>
        <p class="mt-1 text-xs text-[#737373]">Không tìm thấy thương hiệu phù hợp với tiêu chí lọc.</p>
    </div>
</div>

<script>
(function() {
    const API_URL = "{{ url('/api/brands') }}";
    let currentPage = 1;

    // Toast Notification Helper
    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-lg border text-xs font-medium transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-[#FFFFFF] border-[#EAEAE7] text-[#171717]' : 'bg-[#FFF7F3] border-[#F1D2C3] text-[#A64F2B]'
        }`;

        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        const iconColor = type === 'success' ? 'text-emerald-600' : 'text-[#D97745]';
        toast.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 shrink-0 ${iconColor}"></i><span>${message}</span>`;
        container.appendChild(toast);
        if (window.lucide) lucide.createIcons();

        setTimeout(() => toast.classList.remove('translate-y-2', 'opacity-0'), 10);
        setTimeout(() => {
            toast.classList.add('translate-y-2', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    };

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getLogoUrl(logo) {
        if (!logo) return null;
        if (logo.startsWith('http://') || logo.startsWith('https://')) return logo;
        if (logo.startsWith('/')) return logo;
        return '/' + logo;
    }

    // Đọc query parameters từ URL
    function syncInputsFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        const searchInput = document.getElementById('filter-search');
        const statusSelect = document.getElementById('filter-status');
        const visibilitySelect = document.getElementById('filter-visibility');

        if (searchInput && urlParams.has('search')) searchInput.value = urlParams.get('search');
        if (statusSelect && urlParams.has('is_active')) statusSelect.value = urlParams.get('is_active');
        if (visibilitySelect && urlParams.has('is_visible')) visibilitySelect.value = urlParams.get('is_visible');
        if (urlParams.has('page')) currentPage = parseInt(urlParams.get('page')) || 1;
    }

    // Submit filter
    window.submitBrandFilter = function() {
        const search = document.getElementById('filter-search').value.trim();
        const status = document.getElementById('filter-status').value;
        const visibility = document.getElementById('filter-visibility').value;

        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (status !== '') params.append('is_active', status);
        if (visibility !== '') params.append('is_visible', visibility);

        const queryStr = params.toString();
        const newUrl = queryStr ? `${window.location.pathname}?${queryStr}` : window.location.pathname;
        window.history.pushState({}, '', newUrl);

        currentPage = 1;
        fetchBrands(1);
    };

    // Load brands from API
    async function fetchBrands(page = 1) {
        const loadingState = document.getElementById('loading-state');
        const dataContainer = document.getElementById('brand-data-container');
        const emptyState = document.getElementById('empty-state');
        const paginationContainer = document.getElementById('pagination-container');
        const tbody = document.getElementById('desktop-brand-tbody');
        const mobileList = document.getElementById('mobile-brand-list');

        if (loadingState) loadingState.classList.remove('hidden');
        if (dataContainer) dataContainer.classList.add('hidden');
        if (emptyState) emptyState.classList.add('hidden');
        if (paginationContainer) {
            paginationContainer.classList.add('hidden');
            paginationContainer.classList.remove('flex');
        }

        const search = document.getElementById('filter-search').value.trim();
        const status = document.getElementById('filter-status').value;
        const visibility = document.getElementById('filter-visibility').value;

        const params = new URLSearchParams({
            page: page,
            per_page: 10
        });
        if (search) params.append('search', search);
        if (status !== '') params.append('is_active', status);
        if (visibility !== '') params.append('is_visible', visibility);

        try {
            const response = await fetch(`${API_URL}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const result = await response.json();

            if (loadingState) loadingState.classList.add('hidden');

            if (result.success && result.data && result.data.length > 0) {
                renderDesktopTable(result.data);
                renderMobileList(result.data);
                renderPagination(result.meta);
                if (dataContainer) dataContainer.classList.remove('hidden');
                if (paginationContainer) {
                    paginationContainer.classList.remove('hidden');
                    paginationContainer.classList.add('flex');
                }
                if (emptyState) emptyState.classList.add('hidden');
            } else {
                if (tbody) tbody.innerHTML = '';
                if (mobileList) mobileList.innerHTML = '';
                if (dataContainer) dataContainer.classList.add('hidden');
                if (paginationContainer) {
                    paginationContainer.classList.add('hidden');
                    paginationContainer.classList.remove('flex');
                }
                if (emptyState) emptyState.classList.remove('hidden');
            }
            if (window.lucide) lucide.createIcons();
        } catch (error) {
            if (loadingState) loadingState.classList.add('hidden');
            if (tbody) tbody.innerHTML = '';
            if (mobileList) mobileList.innerHTML = '';
            if (dataContainer) dataContainer.classList.add('hidden');
            if (paginationContainer) {
                paginationContainer.classList.add('hidden');
                paginationContainer.classList.remove('flex');
            }
            if (emptyState) emptyState.classList.remove('hidden');
            showToast('error', 'Không thể kết nối đến máy chủ hoặc lỗi tải API.', 'error');
            console.error(error);
        }
    }

    // Render Desktop Table
    function renderDesktopTable(brands) {
        const tbody = document.getElementById('desktop-brand-tbody');
        if (!tbody) return;

        tbody.innerHTML = brands.map(brand => {
            const logoUrl = getLogoUrl(brand.logo);
            const logoHtml = logoUrl
                ? `<img src="${logoUrl}" alt="${escapeHtml(brand.name)}" class="h-10 w-10 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] object-contain p-1" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="hidden h-10 w-10 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-semibold text-[#737373]">No Logo</div>`
                : `<div class="flex h-10 w-10 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-semibold text-[#737373]">No Logo</div>`;

            const activeBadge = brand.is_active
                ? `<span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Hoạt động</span>`
                : `<span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700"><span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Tắt</span>`;

            const visibleBadge = brand.is_visible
                ? `<span class="inline-flex items-center gap-1.5 rounded-full border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1 text-[11px] font-semibold text-[#171717]"><i data-lucide="eye" class="h-3 w-3 text-[#D97745]"></i> Hiển thị</span>`
                : `<span class="inline-flex items-center gap-1.5 rounded-full border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1 text-[11px] font-semibold text-[#737373]"><i data-lucide="eye-off" class="h-3 w-3 text-[#737373]"></i> Ẩn</span>`;

            return `
                <tr class="transition hover:bg-[#FAFAF8]">
                    <td class="whitespace-nowrap px-5 py-3.5 font-medium text-[#737373]">#${brand.id}</td>
                    <td class="whitespace-nowrap px-5 py-3.5">
                        <a href="/admin/brand/${brand.id}" class="inline-block">
                            ${logoHtml}
                        </a>
                    </td>
                    <td class="px-5 py-3.5">
                        <a href="/admin/brand/${brand.id}" class="block font-semibold text-[#171717] transition hover:text-[#D97745]">
                            ${escapeHtml(brand.name)}
                        </a>
                        <span class="font-mono text-[11px] text-[#737373]">${escapeHtml(brand.slug)}</span>
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-[#171717]">
                        ${brand.products_count ?? 0} sản phẩm
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5">${activeBadge}</td>
                    <td class="whitespace-nowrap px-5 py-3.5">${visibleBadge}</td>
                    <td class="whitespace-nowrap px-5 py-3.5 text-right">
                        <div class="inline-flex items-center justify-end gap-1.5">
                            <a href="/admin/brand/${brand.id}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]" title="Xem chi tiết">
                                <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                            </a>
                            <a href="/admin/brand/${brand.id}/edit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#D97745]" title="Chỉnh sửa">
                                <i data-lucide="edit-3" class="h-3.5 w-3.5"></i>
                            </a>
                            <button type="button" onclick="window.deleteBrand(${brand.id}, '${escapeHtml(brand.name)}')" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600" title="Xóa mềm">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Render Mobile Cards
    function renderMobileList(brands) {
        const container = document.getElementById('mobile-brand-list');
        if (!container) return;

        container.innerHTML = brands.map(brand => {
            const logoUrl = getLogoUrl(brand.logo);
            const logoHtml = logoUrl
                ? `<img src="${logoUrl}" alt="${escapeHtml(brand.name)}" class="h-12 w-12 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] object-contain p-1" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="hidden h-12 w-12 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-semibold text-[#737373]">No Logo</div>`
                : `<div class="flex h-12 w-12 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-semibold text-[#737373]">No Logo</div>`;

            const activeBadge = brand.is_active
                ? `<span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Hoạt động</span>`
                : `<span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700"><span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Tắt</span>`;

            const visibleBadge = brand.is_visible
                ? `<span class="inline-flex items-center gap-1.5 rounded-full border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1 text-[11px] font-semibold text-[#171717]"><i data-lucide="eye" class="h-3 w-3 text-[#D97745]"></i> Hiển thị</span>`
                : `<span class="inline-flex items-center gap-1.5 rounded-full border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1 text-[11px] font-semibold text-[#737373]"><i data-lucide="eye-off" class="h-3 w-3 text-[#737373]"></i> Ẩn</span>`;

            return `
                <div class="w-full overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
                    <div class="flex min-w-0 items-start gap-3">
                        <a href="/admin/brand/${brand.id}" class="block shrink-0">
                            ${logoHtml}
                        </a>
                        <div class="min-w-0 flex-1">
                            <a href="/admin/brand/${brand.id}" class="block truncate text-sm font-bold text-[#171717] transition hover:text-[#D97745]">
                                ${escapeHtml(brand.name)}
                            </a>
                            <p class="mt-0.5 truncate font-mono text-[11px] text-[#737373]">Slug: ${escapeHtml(brand.slug)}</p>
                            <p class="mt-1 text-xs font-semibold text-[#171717]">${brand.products_count ?? 0} sản phẩm</p>
                        </div>
                    </div>

                    <div class="mt-3.5 grid grid-cols-2 gap-3 border-t border-[#EAEAE7] pt-3.5">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#737373]">Trạng thái</p>
                            <div class="mt-1">${activeBadge}</div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#737373]">Hiển thị</p>
                            <div class="mt-1">${visibleBadge}</div>
                        </div>
                    </div>

                    <div class="mt-3.5 flex items-center justify-end gap-2 border-t border-[#EAEAE7] pt-3">
                        <a href="/admin/brand/${brand.id}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]" title="Xem">
                            <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                        </a>
                        <a href="/admin/brand/${brand.id}/edit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#D97745]" title="Sửa">
                            <i data-lucide="edit-3" class="h-3.5 w-3.5"></i>
                        </a>
                        <button type="button" onclick="window.deleteBrand(${brand.id}, '${escapeHtml(brand.name)}')" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600" title="Xóa">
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
        const currentPage = current_page || 1;
        if (!total || total === 0) {
            container.classList.add('hidden');
            container.classList.remove('flex');
            return;
        }

        const lastPage = last_page || 1;
        const from = (currentPage - 1) * per_page + 1;
        const to = Math.min(currentPage * per_page, total);

        let paginationHtml = `
            <div class="text-center text-[#737373] sm:text-left">
                Hiển thị <span class="font-semibold text-[#171717]">${from}-${to}</span> trong tổng số <span class="font-semibold text-[#171717]">${total}</span> thương hiệu
            </div>
            <div class="flex items-center gap-1">
        `;

        // Previous button
        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page - 1})" class="flex h-7 w-7 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]">
                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                </button>
            `;
        }

        // Page numbers
        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page) {
                    paginationHtml += `<span class="flex h-7 w-7 items-center justify-center rounded-md bg-[#171717] font-semibold text-[#FFFFFF]">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.goToPage(${i})" class="flex h-7 w-7 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] font-semibold text-[#171717] transition hover:bg-[#FAFAF8]">${i}</button>`;
                }
            } else if (i === current_page - 2 || i === current_page + 2) {
                paginationHtml += `<span class="px-1.5 text-[#737373]">...</span>`;
            }
        }

        // Next button
        if (current_page < last_page) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page + 1})" class="flex h-7 w-7 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]">
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                </button>
            `;
        }

        paginationHtml += `</div>`;
        container.innerHTML = paginationHtml;
        container.classList.remove('hidden');
        container.classList.add('flex');
        if (window.lucide) lucide.createIcons();
    }

    // Go to page
    window.goToPage = window.gotoPage = function(page) {
        currentPage = page;
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('page', page);
        window.history.pushState({}, '', `${window.location.pathname}?${urlParams.toString()}`);
        fetchBrands(page);
    };

    // Delete Brand via API
    window.deleteBrand = async function(id, name) {
        if (!confirm(`Bạn có chắc chắn muốn chuyển thương hiệu "${name}" vào thùng rác?`)) {
            return;
        }

        try {
            const res = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();

            if (res.ok && json.success) {
                showToast('success', json.message || 'Đã chuyển thương hiệu vào thùng rác.');
                fetchBrands(currentPage);
            } else {
                showToast('error', json.message || 'Không thể xóa thương hiệu.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối khi gửi yêu cầu xóa.');
            console.error(err);
        }
    };

    // Reset filter
    document.getElementById('btn-reset-filter').addEventListener('click', function() {
        document.getElementById('filter-search').value = '';
        document.getElementById('filter-status').value = '';
        document.getElementById('filter-visibility').value = '';
        window.history.pushState({}, '', window.location.pathname);
        currentPage = 1;
        fetchBrands(1);
    });

    // Handle browser back/forward
    window.addEventListener('popstate', function() {
        syncInputsFromUrl();
        fetchBrands(currentPage);
    });

    // Init
    syncInputsFromUrl();
    fetchBrands(currentPage);

    if (typeof window.initAdminSearchSuggest === 'function') {
        window.initAdminSearchSuggest({
            inputId: 'filter-search',
            apiUrl: "{{ url('/api/brands') }}",
            paramName: 'search',
            headerTitle: 'Gợi ý thương hiệu',
            mapItem: (b) => ({
                title: b.name,
                subtitle: `Slug: /${b.slug || ''}`,
                image: b.logo_url,
                icon: 'award',
                badge: b.is_active ? 'Hoạt động' : 'Tạm tắt',
                badgeClass: b.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700',
                fillValue: b.name
            }),
            onSelect: () => window.submitBrandFilter()
        });
    }
})();
</script>
@endsection