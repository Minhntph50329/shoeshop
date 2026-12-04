@extends('layouts.admin')

@section('title', 'Quản lý Danh mục')
@section('page_title', 'Danh sách Danh mục')

@section('content')
<div class="w-full max-w-full space-y-3.5 overflow-x-hidden">
    <!-- Toast Notification Container -->
    <div id="toast-container" class="pointer-events-none fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    <!-- Top Section: Breadcrumb, Title & Action Buttons -->
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
       <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">VELOCE / DANH MỤC & THƯƠNG HIỆU</p>
            <h2 class="mt-0.5 text-xl font-bold text-[#171717]">Danh mục sản phẩm</h2>
            <p class="mt-1 text-xs text-[#737373]">Quản lý các danh mục sản phẩm và cấu trúc phân cấp trên hệ thống.</p>
        </div>
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
            <a href="{{ route('admin.category.trash') }}" class="flex min-w-0 items-center justify-center gap-1.5 rounded-md border border-[#EAEAE7] bg-white px-3.5 py-2 text-xs font-medium text-[#404040] transition-colors hover:bg-[#FAFAF8]">
                <i data-lucide="trash-2" class="h-3.5 w-3.5 shrink-0 text-[#737373]"></i>
                <span>Thùng rác</span>
            </a>
            <a href="{{ route('admin.category.create') }}" class="flex min-w-0 items-center justify-center gap-1.5 rounded-md bg-[#D97745] px-3.5 py-2 text-xs font-medium text-white transition-colors hover:bg-[#C26536]">
                <i data-lucide="plus" class="h-3.5 w-3.5 shrink-0"></i>
                <span>Thêm danh mục</span>
            </a>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="w-full rounded-lg border border-[#EAEAE7] bg-white p-4">
        <div class="mb-2.5 flex items-center gap-1.5 text-xs font-semibold text-[#171717]">
            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5 text-[#737373]"></i>
            <span>Bộ lọc Danh mục</span>
        </div>
        <form id="category-filter-form" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12" onsubmit="event.preventDefault(); window.submitCategoryFilter();">
            <!-- Search -->
            <div class="relative min-w-0 lg:col-span-5">
                <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-[#737373]"></i>
                <input type="text" id="filter-search" name="search" value="{{ request('search') }}"
                       placeholder="Tìm kiếm danh mục hoặc slug..."
                       class="w-full min-w-0 rounded-md border border-[#EAEAE7] bg-white py-2 pr-3 pl-8 text-xs text-[#171717] placeholder-[#737373] transition-colors focus:border-[#D97745] focus:outline-none">
            </div>

            <!-- Parent Category -->
            <div class="min-w-0 lg:col-span-3">
                <select id="filter-parent" name="parent_id" class="w-full min-w-0 rounded-md border border-[#EAEAE7] bg-white px-3 py-2 text-xs text-[#171717] transition-colors focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả phân cấp</option>
                    <option value="root" {{ request('parent_id') === 'root' ? 'selected' : '' }}>Chỉ danh mục gốc</option>
                    @if(isset($parentCategories))
                        @foreach($parentCategories as $pCat)
                            <option value="{{ $pCat->id }}" {{ request('parent_id') == $pCat->id ? 'selected' : '' }}>Con của: {{ $pCat->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>

            <!-- Status -->
            <div class="min-w-0 lg:col-span-2">
                <select id="filter-status" name="is_active" class="w-full min-w-0 rounded-md border border-[#EAEAE7] bg-white px-3 py-2 text-xs text-[#171717] transition-colors focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả trạng thái</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Đang hoạt động</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Tạm tắt</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2 lg:col-span-2">
                <button type="submit" id="btn-submit-filter" class="flex flex-1 items-center justify-center gap-1.5 rounded-md bg-[#171717] px-3 py-2 text-xs font-medium text-white transition-colors hover:bg-[#2A2A2A]">
                    <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                    <span>Lọc dữ liệu</span>
                </button>
                <button type="button" id="btn-reset-filter" class="inline-flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-md border border-[#EAEAE7] bg-white text-[#737373] transition-colors hover:bg-[#FAFAF8] hover:text-[#171717]" title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="rounded-lg border border-[#EAEAE7] bg-white">
        <!-- Loading Skeleton -->
        <div id="loading-state" class="flex w-full flex-col items-center justify-center py-12 text-[#737373]">
            <div class="h-6 w-6 animate-spin rounded-full border-2 border-[#D97745] border-t-transparent"></div>
            <span class="mt-2.5 text-xs font-medium">Đang tải danh mục từ API...</span>
        </div>

        <!-- DATA CONTAINER (TABLE & MOBILE CARDS) -->
        <div id="category-data-container" class="hidden">
            <!-- MOBILE CARDS -->
            <div id="mobile-category-list" class="divide-y divide-[#EAEAE7] md:hidden">
                <!-- Rendered via JS -->
            </div>

            <!-- DESKTOP TABLE -->
            <div id="desktop-category-table-container" class="hidden md:block">
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[720px] border-collapse text-left">
                        <thead>
                            <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[11px] font-semibold tracking-wider text-[#737373] uppercase">
                                <th class="px-5 py-3">ID</th>
                                <th class="px-5 py-3">Danh mục</th>
                                <th class="px-5 py-3">Tên danh mục</th>
                                <th class="px-5 py-3">Số sản phẩm</th>
                                <th class="px-5 py-3">Trạng thái</th>
                                <th class="px-5 py-3">Phân cấp</th>
                                <th class="px-5 py-3 text-right">Hành động</th>
                            </tr>
                        </thead>
                        <tbody id="desktop-category-tbody" class="divide-y divide-[#EAEAE7] text-xs text-[#171717]">
                            <!-- Rendered via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="hidden px-6 py-12 text-center">
            <div class="mx-auto mb-2.5 flex h-10 w-10 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[#737373]">
                <i data-lucide="folder-x" class="h-5 w-5"></i>
            </div>
            <h4 class="text-sm font-medium text-[#171717]">Chưa có danh mục nào</h4>
            <p class="mt-1 text-xs text-[#737373]">Không tìm thấy danh mục phù hợp với tiêu chí lọc.</p>
        </div>

        <!-- Pagination Container -->
        <div id="pagination-container" class="hidden w-full flex-col items-center justify-between gap-3 bg-white px-5 py-3.5 text-xs sm:flex-row">
            <!-- Rendered via JS -->
        </div>
    </div>
</div>

<script>
(function() {
    const API_URL = "{{ url('/api/categories') }}";
    let currentPage = 1;

    // Toast helper
    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2 rounded-md border bg-white px-3.5 py-2.5 text-xs font-medium transition-all duration-200 ${
            type === 'success' ? 'border-[#EAEAE7] text-[#171717]' : 'border-[#D97745]/50 text-[#D97745]'
        }`;

        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        toast.innerHTML = `<i data-lucide="${iconName}" class="h-4 w-4 shrink-0 text-[#D97745]"></i><span>${message}</span>`;
        container.appendChild(toast);
        if (window.lucide) lucide.createIcons();

        setTimeout(() => toast.classList.remove('translate-y-2', 'opacity-0'), 10);
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 250);
        }, 3500);
    };

    function escapeHtml(text) {
        if (!text) return '';
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    // Đọc URL query parameters ban đầu nếu có
    function syncInputsFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        const searchInput = document.getElementById('filter-search');
        const statusSelect = document.getElementById('filter-status');
        const parentSelect = document.getElementById('filter-parent');

        if (searchInput && urlParams.has('search')) searchInput.value = urlParams.get('search');
        if (statusSelect && urlParams.has('is_active')) statusSelect.value = urlParams.get('is_active');
        if (parentSelect && urlParams.has('parent_id')) parentSelect.value = urlParams.get('parent_id');
        if (urlParams.has('page')) currentPage = parseInt(urlParams.get('page')) || 1;
    }

    // Hàm gọi khi nhấn nút Lọc hoặc submit
    window.submitCategoryFilter = function() {
        const search = document.getElementById('filter-search').value.trim();
        const status = document.getElementById('filter-status').value;
        const parentId = document.getElementById('filter-parent').value;

        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (status !== '') params.append('is_active', status);
        if (parentId !== '') params.append('parent_id', parentId);

        // Cập nhật thanh địa chỉ URL của trình duyệt
        const queryStr = params.toString();
        const newUrl = queryStr ? `${window.location.pathname}?${queryStr}` : window.location.pathname;
        window.history.pushState({}, '', newUrl);

        currentPage = 1;
        fetchCategories(1);
    };

    // Load categories from API
    async function fetchCategories(page = 1) {
        const loadingState = document.getElementById('loading-state');
        const dataContainer = document.getElementById('category-data-container');
        const emptyState = document.getElementById('empty-state');
        const paginationContainer = document.getElementById('pagination-container');
        const tbody = document.getElementById('desktop-category-tbody');
        const mobileList = document.getElementById('mobile-category-list');

        if (loadingState) loadingState.classList.remove('hidden');
        if (dataContainer) dataContainer.classList.add('hidden');
        if (emptyState) emptyState.classList.add('hidden');
        if (paginationContainer) {
            paginationContainer.classList.add('hidden');
            paginationContainer.classList.remove('flex');
        }

        const search = document.getElementById('filter-search').value.trim();
        const status = document.getElementById('filter-status').value;
        const parentId = document.getElementById('filter-parent').value;

        const params = new URLSearchParams({
            page: page,
            per_page: 10
        });
        if (search) params.append('search', search);
        if (status !== '') params.append('is_active', status);
        if (parentId !== '') params.append('parent_id', parentId);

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
            showToast('error', 'Không thể kết nối đến máy chủ hoặc lỗi tải API.');
            console.error(error);
        }
    }

    // Render Desktop Table
    function renderDesktopTable(categories) {
        const tbody = document.getElementById('desktop-category-tbody');
        if (!tbody) return;

        tbody.innerHTML = categories.map(cat => {
            const iconHtml = cat.icon
                ? `<i data-lucide="${cat.icon}" class="h-3.5 w-3.5 text-[#D97745]"></i>`
                : `<i data-lucide="folder" class="h-3.5 w-3.5 text-[#737373]"></i>`;

            const parentHtml = cat.parent
                ? `<a href="/admin/category/${cat.parent.id}" class="inline-flex items-center gap-1 rounded-full border border-[#D97745]/30 bg-[#FDF6F2] px-2.5 py-0.5 text-[11px] font-medium text-[#D97745] transition-colors hover:bg-[#D97745] hover:text-white">${escapeHtml(cat.parent.name)}</a>`
                : `<span class="inline-flex items-center rounded-full border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-0.5 text-[11px] font-medium text-[#737373]">Danh mục gốc</span>`;

            const statusBadge = cat.is_active
                ? `<button type="button" onclick="window.toggleCategoryStatus(${cat.id}, false)" class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50/70 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 transition-colors hover:bg-emerald-100/80" title="Nhấn để tắt">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    <span>Hoạt động</span>
                   </button>`
                : `<button type="button" onclick="window.toggleCategoryStatus(${cat.id}, true)" class="inline-flex items-center gap-1.5 rounded-full border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-0.5 text-[11px] font-medium text-[#737373] transition-colors hover:text-[#171717]" title="Nhấn để bật">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#A3A3A3]"></span>
                    <span>Tạm tắt</span>
                   </button>`;

            return `
                <tr class="transition-colors hover:bg-[#FAFAF8]">
                    <td class="px-5 py-3.5 font-mono text-xs text-[#737373]">#${cat.id}</td>
                    <td class="px-5 py-3.5">
                        <div class="flex h-9 w-9 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8]">
                            ${iconHtml}
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        <a href="/admin/category/${cat.id}" class="block font-medium text-[#171717] transition-colors hover:text-[#D97745]">
                            ${escapeHtml(cat.name)}
                        </a>
                        <span class="mt-0.5 block font-mono text-[11px] text-[#737373]">${escapeHtml(cat.slug)}</span>
                    </td>
                    <td class="px-5 py-3.5 font-medium text-[#171717] tabular-nums">
                        ${cat.products_count ?? 0} sản phẩm
                    </td>
                    <td class="px-5 py-3.5">${statusBadge}</td>
                    <td class="px-5 py-3.5">${parentHtml}</td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-1">
                            <a href="/admin/category/${cat.id}" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#171717]" title="Xem chi tiết">
                                <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                            </a>
                            <a href="/admin/category/${cat.id}/edit" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#D97745]" title="Chỉnh sửa">
                                <i data-lucide="edit-3" class="h-3.5 w-3.5"></i>
                            </a>
                            <button type="button" onclick="window.deleteCategory(${cat.id}, '${escapeHtml(cat.name)}')" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#171717]" title="Chuyển vào thùng rác">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Render Mobile Cards
    function renderMobileList(categories) {
        const container = document.getElementById('mobile-category-list');
        if (!container) return;

        container.innerHTML = categories.map(cat => {
            const iconHtml = cat.icon
                ? `<i data-lucide="${cat.icon}" class="h-4 w-4 text-[#D97745]"></i>`
                : `<i data-lucide="folder" class="h-4 w-4 text-[#737373]"></i>`;

            const parentText = cat.parent ? escapeHtml(cat.parent.name) : 'Danh mục gốc';

            const statusBadge = cat.is_active
                ? `<button type="button" onclick="window.toggleCategoryStatus(${cat.id}, false)" class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50/70 px-2 py-0.5 text-[11px] font-medium text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Hoạt động</button>`
                : `<button type="button" onclick="window.toggleCategoryStatus(${cat.id}, true)" class="inline-flex items-center gap-1.5 rounded-full border border-[#EAEAE7] bg-[#FAFAF8] px-2 py-0.5 text-[11px] font-medium text-[#737373]"><span class="h-1.5 w-1.5 rounded-full bg-[#A3A3A3]"></span>Tạm tắt</button>`;

            return `
                <div class="w-full overflow-hidden bg-white p-4">
                    <div class="flex min-w-0 items-start justify-between gap-2.5">
                        <div class="flex min-w-0 items-start gap-2.5">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8]">
                                ${iconHtml}
                            </div>
                            <div class="min-w-0 flex-1">
                                <a href="/admin/category/${cat.id}" class="block truncate text-xs font-semibold text-[#171717] transition-colors hover:text-[#D97745]">
                                    ${escapeHtml(cat.name)}
                                </a>
                                <p class="mt-0.5 truncate font-mono text-[11px] text-[#737373]">#${cat.id} · ${escapeHtml(cat.slug)}</p>
                            </div>
                        </div>
                        <div class="shrink-0">${statusBadge}</div>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2 border-t border-[#EAEAE7] pt-3 text-xs">
                        <div class="min-w-0">
                            <p class="text-[11px] text-[#737373]">Phân cấp</p>
                            <p class="mt-0.5 truncate font-medium text-[#171717]">${parentText}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] text-[#737373]">Sản phẩm</p>
                            <p class="mt-0.5 font-medium text-[#171717] tabular-nums">${cat.products_count ?? 0} sản phẩm</p>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-end gap-1 border-t border-[#EAEAE7] pt-2.5">
                        <a href="/admin/category/${cat.id}" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#171717]" title="Xem chi tiết">
                            <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                        </a>
                        <a href="/admin/category/${cat.id}/edit" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#D97745]" title="Chỉnh sửa">
                            <i data-lucide="edit-3" class="h-3.5 w-3.5"></i>
                        </a>
                        <button type="button" onclick="window.deleteCategory(${cat.id}, '${escapeHtml(cat.name)}')" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#171717]" title="Chuyển vào thùng rác">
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
            container.classList.remove('flex');
            return;
        }

        const lastPage = last_page || 1;
        const from = (currentPage - 1) * per_page + 1;
        const to = Math.min(currentPage * per_page, total);

        let paginationHtml = `
            <div class="text-center text-[11px] text-[#737373] sm:text-left tabular-nums">
                Hiển thị <span class="font-medium text-[#171717]">${from}–${to}</span> trong tổng số <span class="font-medium text-[#171717]">${total}</span> danh mục
            </div>
            <div class="flex items-center gap-1">
        `;

        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page - 1})" class="inline-flex h-7 w-7 items-center justify-center rounded bg-white text-[#404040] transition-colors hover:bg-[#FAFAF8]">
                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                </button>
            `;
        }

        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page) {
                    paginationHtml += `<span class="inline-flex h-7 min-w-[1.75rem] items-center justify-center rounded bg-[#171717] px-2 text-[11px] font-medium text-white tabular-nums">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.goToPage(${i})" class="inline-flex h-7 min-w-[1.75rem] items-center justify-center rounded bg-white px-2 text-[11px] font-medium text-[#404040] transition-colors hover:bg-[#FAFAF8] tabular-nums">${i}</button>`;
                }
            } else if (i === current_page - 2 || i === current_page + 2) {
                paginationHtml += `<span class="px-1 text-[#737373]">...</span>`;
            }
        }

        if (current_page < last_page) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page + 1})" class="inline-flex h-7 w-7 items-center justify-center rounded bg-white text-[#404040] transition-colors hover:bg-[#FAFAF8]">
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

    window.goToPage = window.gotoPage = function(page) {
        currentPage = page;
        const newUrl = new URL(window.location.href);
        newUrl.searchParams.set('page', page);
        window.history.pushState({}, '', newUrl.toString());
        fetchCategories(page);
    };

    // Soft Delete via API
    window.deleteCategory = async function(id, name) {
        if (!confirm(`Bạn có chắc muốn chuyển danh mục "${name}" vào thùng rác?`)) return;

        try {
            const res = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message || 'Đã chuyển danh mục vào thùng rác.');
                fetchCategories(currentPage);
            } else {
                showToast('error', json.message || 'Không thể xóa danh mục.');
            }
        } catch (e) {
            showToast('error', 'Lỗi khi gọi API xóa danh mục.');
        }
    };

    // Toggle Active Status via API
    window.toggleCategoryStatus = async function(id, newStatus) {
        try {
            const res = await fetch(`${API_URL}/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ is_active: newStatus })
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', 'Cập nhật trạng thái thành công.');
                fetchCategories(currentPage);
            } else {
                showToast('error', json.message || 'Cập nhật thất bại.');
            }
        } catch (e) {
            showToast('error', 'Lỗi kết nối khi cập nhật trạng thái.');
        }
    };

    // Nút Reset bộ lọc
    const btnReset = document.getElementById('btn-reset-filter');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            document.getElementById('filter-search').value = '';
            document.getElementById('filter-status').value = '';
            document.getElementById('filter-parent').value = '';

            const newUrl = new URL(window.location.href);
            newUrl.search = '';
            window.history.pushState({}, '', newUrl.pathname);

            currentPage = 1;
            fetchCategories(1);
        });
    }

    // Lắng nghe nút Back / Forward trên trình duyệt
    window.addEventListener('popstate', function() {
        syncInputsFromUrl();
        fetchCategories(currentPage);
    });

    // Khởi tạo ban đầu
    syncInputsFromUrl();
    fetchCategories(currentPage);

    if (typeof window.initAdminSearchSuggest === 'function') {
        window.initAdminSearchSuggest({
            inputId: 'filter-search',
            apiUrl: "{{ url('/api/categories') }}",
            paramName: 'search',
            headerTitle: 'Gợi ý danh mục',
            mapItem: (c) => ({
                title: c.name,
                subtitle: `Slug: /${c.slug || ''}${c.parent ? ' • Thuộc: ' + c.parent.name : ''}`,
                icon: 'folder-tree',
                badge: c.is_active ? 'Hoạt động' : 'Tạm tắt',
                badgeClass: c.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-[#F3F3F0] text-[#737373]',
                fillValue: c.name
            }),
            onSelect: () => window.submitCategoryFilter()
        });
    }
})();
</script>
@endsection