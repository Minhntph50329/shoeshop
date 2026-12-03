@extends('layouts.admin')

@section('title', 'Quản lý Thương hiệu')
@section('page_title', 'Danh sách Thương hiệu')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">
    <!-- Header Actions -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <h2 class="text-xl font-bold text-slate-800">Thương hiệu sản phẩm</h2>
            <p class="mt-1 text-sm leading-5 text-slate-500">Quản lý các thương hiệu và nhãn hàng sản phẩm</p>
        </div>
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
            <a href="{{ route('admin.brand.trash') }}" class="flex min-w-0 items-center justify-center gap-2 rounded-xl bg-slate-100 px-3 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-200 sm:px-4">
                <i data-lucide="trash-2" class="w-4 h-4 text-red-500 shrink-0"></i>
                <span>Thùng rác</span>
            </a>
            <a href="{{ route('admin.brand.create') }}" class="flex min-w-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-3 py-2.5 text-xs font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700 sm:px-4">
                <i data-lucide="plus" class="w-4 h-4 shrink-0"></i>
                <span>Thêm thương hiệu</span>
            </a>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Filter & Search Toolbar -->
    <div class="w-full rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4">
        <form id="brand-filter-form" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4" onsubmit="event.preventDefault(); window.submitBrandFilter();">
            <!-- Search -->
            <div class="relative min-w-0">
                <i data-lucide="search" class="h-4 w-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" id="filter-search" name="search" value="{{ request('search') }}"
                       placeholder="Tìm kiếm thương hiệu hoặc slug..."
                       class="w-full min-w-0 pl-9 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
            </div>

            <!-- Status -->
            <div class="min-w-0">
                <select id="filter-status" name="is_active" class="w-full min-w-0 px-3 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Đang hoạt động</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Tạm tắt</option>
                </select>
            </div>

            <!-- Visibility -->
            <div class="min-w-0">
                <select id="filter-visibility" name="is_visible" class="w-full min-w-0 px-3 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <option value="">-- Tất cả hiển thị --</option>
                    <option value="1" {{ request('is_visible') === '1' ? 'selected' : '' }}>Hiển thị trên web</option>
                    <option value="0" {{ request('is_visible') === '0' ? 'selected' : '' }}>Ẩn trên web</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2">
                <button type="submit" id="btn-submit-filter" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-sm">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                    <span>Lọc</span>
                </button>
                <button type="button" id="btn-reset-filter" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition shrink-0" title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-slate-400">
        <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải thương hiệu từ API...</span>
    </div>

    <!-- DATA CONTAINER (TABLE & MOBILE CARDS) -->
    <div id="brand-data-container" class="space-y-4 hidden">
        <!-- MOBILE CARDS -->
        <div id="mobile-brand-list" class="space-y-3 md:hidden">
            <!-- Rendered via JS -->
        </div>

        <!-- DESKTOP TABLE -->
        <div id="desktop-brand-table-container" class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm hidden md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[700px] text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-xs font-semibold uppercase text-slate-500 tracking-wider">
                            <th class="py-3 px-6">ID</th>
                            <th class="py-3 px-6">Logo</th>
                            <th class="py-3 px-6">Tên thương hiệu</th>
                            <th class="py-3 px-6">Số sản phẩm</th>
                            <th class="py-3 px-6">Trạng thái</th>
                            <th class="py-3 px-6">Hiển thị</th>
                            <th class="py-3 px-6 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-brand-tbody" class="divide-y divide-slate-100 text-sm text-slate-700">
                        <!-- Rendered via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-2xl border border-slate-100 bg-white p-12 text-center shadow-sm">
        <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
            <i data-lucide="award" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-slate-700">Chưa có thương hiệu nào</h4>
        <p class="text-xs text-slate-400 mt-1">Không tìm thấy thương hiệu phù hợp với tiêu chí lọc.</p>
    </div>

    <!-- Pagination Container -->
    <div id="pagination-container" class="hidden rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
        <!-- Rendered via JS -->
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
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'
        }`;
        
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        toast.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 shrink-0"></i><span>${message}</span>`;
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
        if (paginationContainer) paginationContainer.classList.add('hidden');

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

    // Render Desktop Table
    function renderDesktopTable(brands) {
        const tbody = document.getElementById('desktop-brand-tbody');
        if (!tbody) return;

        tbody.innerHTML = brands.map(brand => {
            const logoUrl = getLogoUrl(brand.logo);
            const logoHtml = logoUrl
                ? `<img src="${logoUrl}" alt="${escapeHtml(brand.name)}" class="w-12 h-12 object-contain bg-slate-50 p-1 rounded-lg border border-slate-200" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="w-12 h-12 rounded-lg bg-slate-100 items-center justify-center text-slate-400 font-semibold text-xs border border-slate-200 hidden">No Logo</div>`
                : `<div class="w-12 h-12 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 font-semibold text-xs border border-slate-200">No Logo</div>`;

            const activeBadge = brand.is_active
                ? `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hoạt động</span>`
                : `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200"><span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Tắt</span>`;

            const visibleBadge = brand.is_visible
                ? `<span class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-md"><i data-lucide="eye" class="w-3.5 h-3.5"></i> Hiển thị</span>`
                : `<span class="inline-flex items-center gap-1 text-xs font-semibold text-slate-400 bg-slate-50 px-2.5 py-1 rounded-md"><i data-lucide="eye-off" class="w-3.5 h-3.5"></i> Ẩn</span>`;

            return `
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="py-4 px-6 font-medium text-slate-500">#${brand.id}</td>
                    <td class="py-4 px-6">
                        <a href="/admin/brand/${brand.id}">
                            ${logoHtml}
                        </a>
                    </td>
                    <td class="py-4 px-6">
                        <a href="/admin/brand/${brand.id}" class="font-bold text-slate-800 hover:text-indigo-600 transition block">
                            ${escapeHtml(brand.name)}
                        </a>
                        <span class="text-xs text-slate-400 font-mono">${escapeHtml(brand.slug)}</span>
                    </td>
                    <td class="py-4 px-6 font-semibold text-slate-700">
                        ${brand.products_count ?? 0} sản phẩm
                    </td>
                    <td class="py-4 px-6">${activeBadge}</td>
                    <td class="py-4 px-6">${visibleBadge}</td>
                    <td class="py-4 px-6 text-right space-x-1">
                        <a href="/admin/brand/${brand.id}" class="inline-flex items-center p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 rounded-lg transition" title="Xem chi tiết">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </a>
                        <a href="/admin/brand/${brand.id}/edit" class="inline-flex items-center p-2 bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 rounded-lg transition" title="Chỉnh sửa">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </a>
                        <button type="button" onclick="window.deleteBrand(${brand.id}, '${escapeHtml(brand.name)}')" class="p-2 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 rounded-lg transition" title="Xóa mềm">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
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
                ? `<img src="${logoUrl}" alt="${escapeHtml(brand.name)}" class="h-14 w-14 rounded-xl border border-slate-200 bg-slate-50 object-contain p-1" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="hidden h-14 w-14 items-center justify-center rounded-xl bg-slate-100 text-[10px] font-bold text-slate-400 border border-slate-200">No Logo</div>`
                : `<div class="flex h-14 w-14 items-center justify-center rounded-xl bg-slate-100 text-[10px] font-bold text-slate-400 border border-slate-200">No Logo</div>`;

            const activeBadge = brand.is_active
                ? `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hoạt động</span>`
                : `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200"><span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Tắt</span>`;

            const visibleBadge = brand.is_visible
                ? `<span class="inline-flex items-center gap-1 text-[11px] font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-md"><i data-lucide="eye" class="w-3.5 h-3.5"></i> Hiển thị</span>`
                : `<span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-400 bg-slate-50 px-2.5 py-1 rounded-md"><i data-lucide="eye-off" class="w-3.5 h-3.5"></i> Ẩn</span>`;

            return `
                <div class="w-full overflow-hidden rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <div class="flex min-w-0 items-start gap-3">
                        <a href="/admin/brand/${brand.id}" class="block shrink-0">
                            ${logoHtml}
                        </a>
                        <div class="min-w-0 flex-1">
                            <a href="/admin/brand/${brand.id}" class="block truncate text-sm font-bold text-slate-800 hover:text-indigo-600 transition">
                                ${escapeHtml(brand.name)}
                            </a>
                            <p class="mt-0.5 text-[11px] text-slate-400 font-mono">Slug: ${escapeHtml(brand.slug)}</p>
                            <p class="mt-1 text-xs font-semibold text-slate-700">${brand.products_count ?? 0} sản phẩm</p>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Trạng thái</p>
                            <div class="mt-1">${activeBadge}</div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Hiển thị</p>
                            <div class="mt-1">${visibleBadge}</div>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                        <a href="/admin/brand/${brand.id}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-indigo-50 hover:text-indigo-600" title="Xem">
                            <i data-lucide="eye" class="h-4 w-4"></i>
                        </a>
                        <a href="/admin/brand/${brand.id}/edit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-amber-50 hover:text-amber-600" title="Sửa">
                            <i data-lucide="edit-3" class="h-4 w-4"></i>
                        </a>
                        <button type="button" onclick="window.deleteBrand(${brand.id}, '${escapeHtml(brand.name)}')" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Xóa">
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
        const currentPage = current_page || 1;
        if (!total || total === 0) {
            container.classList.add('hidden');
            return;
        }

        const lastPage = last_page || 1;
        const from = (currentPage - 1) * per_page + 1;
        const to = Math.min(currentPage * per_page, total);

        let paginationHtml = `
            <div class="text-slate-500 text-center sm:text-left">
                Hiển thị từ <span class="font-bold text-slate-700">${from}</span> đến <span class="font-bold text-slate-700">${to}</span> trong tổng số <span class="font-bold text-slate-700">${total}</span> thương hiệu
            </div>
            <div class="flex items-center gap-1">
        `;

        // Previous button
        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page - 1})" class="p-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-slate-600">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
            `;
        }

        // Page numbers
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

        // Next button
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
                badgeClass: b.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500',
                fillValue: b.name
            }),
            onSelect: () => window.submitBrandFilter()
        });
    }
})();
</script>
@endsection
