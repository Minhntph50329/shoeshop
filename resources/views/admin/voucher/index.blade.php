@extends('layouts.admin')

@section('title', 'Quản lý Mã giảm giá - Veloce Admin')
@section('page_title', 'Danh sách Mã giảm giá (Voucher / Coupon)')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">
    <!-- Header Actions -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-widest text-[#D97745]">VELOCE / MARKETING</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-[#171717]">Quản lý Mã giảm giá</h2>
            <p class="mt-1 text-xs text-[#737373]">Tạo mã Voucher khuyến mãi, thiết lập thời gian và giới hạn sử dụng trên cửa hàng.</p>
        </div>
        <div class="grid grid-cols-2 gap-2.5 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
            <a href="{{ route('admin.voucher.trash') }}" class="inline-flex min-w-0 items-center justify-center gap-2 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3.5 py-2 text-xs font-medium text-[#171717] transition hover:bg-[#FAFAF8] sm:px-4">
                <i data-lucide="trash-2" class="h-3.5 w-3.5 shrink-0 text-[#737373]"></i>
                <span>Thùng rác</span>
                <span id="trash-badge-count" class="ml-0.5 hidden rounded bg-[#FAFAF8] px-1.5 py-0.5 text-[10px] font-semibold text-[#D97745] border border-[#EAEAE7]">0</span>
            </a>
            <a href="{{ route('admin.voucher.create') }}" class="inline-flex min-w-0 items-center justify-center gap-2 rounded-lg bg-[#D97745] px-4 py-2 text-xs font-medium text-[#FFFFFF] transition hover:bg-[#C66838] sm:px-4">
                <i data-lucide="plus" class="h-3.5 w-3.5 shrink-0"></i>
                <span>Tạo Voucher</span>
            </a>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="pointer-events-none fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#737373]">Tổng Voucher</span>
                <i data-lucide="ticket" class="h-4 w-4 text-[#737373]"></i>
            </div>
            <p id="stat-total" class="mt-2.5 text-2xl font-bold text-[#171717]">--</p>
            <p class="mt-1 text-[11px] text-[#737373]">Tất cả Voucher</p>
        </div>
        <div class="rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#737373]">Đang kích hoạt</span>
                <i data-lucide="check-circle" class="h-4 w-4 text-emerald-600"></i>
            </div>
            <p id="stat-active" class="mt-2.5 text-2xl font-bold text-emerald-600">--</p>
            <p class="mt-1 text-[11px] text-[#737373]">Voucher đang bật</p>
        </div>
        <div class="rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#737373]">Đã hết hạn</span>
                <i data-lucide="clock" class="h-4 w-4 text-[#D97745]"></i>
            </div>
            <p id="stat-expired" class="mt-2.5 text-2xl font-bold text-[#D97745]">--</p>
            <p class="mt-1 text-[11px] text-[#737373]">Voucher quá thời hạn</p>
        </div>
        <div class="rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-[#737373]">Thùng rác</span>
                <i data-lucide="trash-2" class="h-4 w-4 text-[#D97745]"></i>
            </div>
            <p id="stat-trashed" class="mt-2.5 text-2xl font-bold text-[#D97745]">--</p>
            <p class="mt-1 text-[11px] text-[#737373]">Voucher đã xóa mềm</p>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="w-full rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
        <div class="mb-3 flex items-center gap-2 text-xs font-semibold text-[#171717]">
            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5 text-[#737373]"></i>
            <span>Bộ lọc Voucher</span>
        </div>
        <form id="voucher-filter-form" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4" onsubmit="event.preventDefault(); window.submitVoucherFilter();">
            <!-- Search Keyword / Code -->
            <div class="relative min-w-0">
                <i data-lucide="search" class="h-3.5 w-3.5 absolute left-3 top-1/2 -translate-y-1/2 text-[#737373]"></i>
                <input type="text" id="filter-keyword" name="keyword" value="{{ request('keyword') }}"
                       placeholder="Tìm mã Voucher hoặc tiêu đề..."
                       class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] pl-9 pr-3.5 py-2 text-xs text-[#171717] placeholder-[#737373] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
            </div>

            <!-- Discount Type -->
            <div class="min-w-0">
                <select id="filter-discount-type" name="discount_type" class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả loại giảm giá</option>
                    <option value="fixed" {{ request('discount_type') == 'fixed' ? 'selected' : '' }}>Giảm cố định (VNĐ)</option>
                    <option value="percent" {{ request('discount_type') == 'percent' ? 'selected' : '' }}>Giảm theo phần trăm (%)</option>
                </select>
            </div>

            <!-- Status -->
            <div class="min-w-0">
                <select id="filter-status" name="status" class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả trạng thái</option>
                    <option value="valid" {{ request('status') == 'valid' ? 'selected' : '' }}>Đang khả dụng</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Đã kích hoạt</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Tạm khóa</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Đã hết hạn</option>
                    <option value="used_up" {{ request('status') == 'used_up' ? 'selected' : '' }}>Hết lượt sử dụng</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2">
                <button type="submit" id="btn-submit-filter" class="flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#171717] py-2 px-4 text-xs font-medium text-[#FFFFFF] transition hover:bg-[#2A2A2A]">
                    <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                    <span>Lọc dữ liệu</span>
                </button>
                <button type="button" id="btn-reset-filter" class="shrink-0 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs font-medium text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]" title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="flex w-full flex-col items-center justify-center rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] py-14 text-[#737373]">
        <div class="h-6 w-6 animate-spin rounded-full border-2 border-[#D97745] border-t-transparent"></div>
        <span class="mt-3 text-xs font-medium">Đang tải danh sách mã giảm giá từ API...</span>
    </div>

    <!-- DATA CONTAINER (MOBILE CARDS & DESKTOP TABLE) -->
    <div id="voucher-data-container" class="hidden space-y-4">
        <!-- MOBILE CARDS -->
        <div id="mobile-voucher-list" class="space-y-3 md:hidden">
            <!-- Rendered via JS -->
        </div>

        <!-- DESKTOP TABLE + INTEGRATED PAGINATION -->
        <div id="desktop-voucher-table-container" class="hidden overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[850px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[11px] font-semibold uppercase tracking-wider text-[#737373]">
                            <th class="px-5 py-3.5">Mã Voucher</th>
                            <th class="px-5 py-3.5">Tiêu đề / Giảm giá</th>
                            <th class="px-5 py-3.5">Đã dùng / Giới hạn</th>
                            <th class="px-5 py-3.5">Thời hạn áp dụng</th>
                            <th class="px-5 py-3.5">Kích hoạt</th>
                            <th class="px-5 py-3.5">Tình trạng</th>
                            <th class="px-5 py-3.5 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-voucher-tbody" class="divide-y divide-[#EAEAE7] text-xs text-[#171717]">
                        <!-- Rendered via JS -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination Container (Footer inside table card on desktop, clean card on mobile) -->
            <div id="pagination-container" class="hidden flex flex-col items-center justify-between gap-3 border-t border-[#EAEAE7] bg-[#FAFAF8] px-5 py-3 text-xs sm:flex-row">
                <!-- Rendered via JS -->
            </div>
        </div>
    </div>

    <!-- Empty State (Only shows when data is empty) -->
    <div id="empty-state" class="hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-12 text-center">
        <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] text-[#737373]">
            <i data-lucide="ticket" class="h-5 w-5"></i>
        </div>
        <h4 class="text-sm font-semibold text-[#171717]">Chưa có mã giảm giá nào</h4>
        <p class="mt-1 text-xs text-[#737373]">Không tìm thấy mã giảm giá phù hợp với tiêu chí lọc.</p>
    </div>
</div>

<script>
(function() {
    const API_URL = "{{ url('/api/vouchers') }}";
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
        const kw = document.getElementById('filter-keyword');
        const dt = document.getElementById('filter-discount-type');
        const st = document.getElementById('filter-status');

        if (kw && urlParams.has('keyword')) kw.value = urlParams.get('keyword');
        if (dt && urlParams.has('discount_type')) dt.value = urlParams.get('discount_type');
        if (st && urlParams.has('status')) st.value = urlParams.get('status');
        if (urlParams.has('page')) currentPage = parseInt(urlParams.get('page')) || 1;
    }

    // Submit Filter
    window.submitVoucherFilter = function() {
        const keyword = document.getElementById('filter-keyword').value.trim();
        const discountType = document.getElementById('filter-discount-type').value;
        const status = document.getElementById('filter-status').value;

        const params = new URLSearchParams();
        if (keyword) params.append('keyword', keyword);
        if (discountType) params.append('discount_type', discountType);
        if (status) params.append('status', status);

        const queryStr = params.toString();
        const newUrl = queryStr ? `${window.location.pathname}?${queryStr}` : window.location.pathname;
        window.history.pushState({}, '', newUrl);

        currentPage = 1;
        fetchVouchers(1);
    };

    // Load Vouchers from API
    async function fetchVouchers(page = 1) {
        const loadingState = document.getElementById('loading-state');
        const dataContainer = document.getElementById('voucher-data-container');
        const emptyState = document.getElementById('empty-state');
        const paginationContainer = document.getElementById('pagination-container');
        const tbody = document.getElementById('desktop-voucher-tbody');
        const mobileList = document.getElementById('mobile-voucher-list');

        if (loadingState) loadingState.classList.remove('hidden');
        if (dataContainer) dataContainer.classList.add('hidden');
        if (emptyState) emptyState.classList.add('hidden');
        if (paginationContainer) paginationContainer.classList.add('hidden');

        const keyword = document.getElementById('filter-keyword').value.trim();
        const discountType = document.getElementById('filter-discount-type').value;
        const status = document.getElementById('filter-status').value;

        const params = new URLSearchParams({
            page: page,
            per_page: 10
        });
        if (keyword) params.append('keyword', keyword);
        if (discountType) params.append('discount_type', discountType);
        if (status) params.append('status', status);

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
        if (document.getElementById('stat-active')) document.getElementById('stat-active').textContent = stats.active ?? 0;
        if (document.getElementById('stat-expired')) document.getElementById('stat-expired').textContent = stats.expired ?? 0;
        if (document.getElementById('stat-trashed')) document.getElementById('stat-trashed').textContent = stats.trashed ?? 0;
        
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
    function renderDesktopTable(vouchers) {
        const tbody = document.getElementById('desktop-voucher-tbody');
        if (!tbody) return;

        tbody.innerHTML = vouchers.map(v => {
            const editUrl = `{{ url('/admin/voucher') }}/${v.id}/edit`;

            let badgeHtml = '';
            if (v.status_badge === 'success') {
                badgeHtml = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50/80 text-emerald-700 rounded-md text-[11px] font-medium border border-emerald-200/80">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> ${escapeHtml(v.status_label)}
                             </span>`;
            } else if (v.status_badge === 'warning') {
                badgeHtml = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50/80 text-amber-700 rounded-md text-[11px] font-medium border border-amber-200/80">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> ${escapeHtml(v.status_label)}
                             </span>`;
            } else if (v.status_badge === 'info') {
                badgeHtml = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-[#FAFAF8] text-[#171717] rounded-md text-[11px] font-medium border border-[#EAEAE7]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#171717]"></span> ${escapeHtml(v.status_label)}
                             </span>`;
            } else {
                badgeHtml = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-[#FAFAF8] text-[#737373] rounded-md text-[11px] font-medium border border-[#EAEAE7]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#737373]"></span> ${escapeHtml(v.status_label)}
                             </span>`;
            }

            return `
                <tr class="hover:bg-[#FAFAF8] transition">
                    <td class="px-5 py-4 font-mono font-semibold text-[#171717] text-xs">
                        <span class="inline-block px-2.5 py-1 bg-[#FAFAF8] border border-[#EAEAE7] rounded-md uppercase">
                            ${escapeHtml(v.code)}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <h4 class="font-semibold text-[#171717] text-xs">${escapeHtml(v.title || 'Không có tiêu đề')}</h4>
                        <p class="text-[#737373] text-[11px] mt-0.5">
                            Giảm: <span class="font-medium text-[#D97745]">${v.discount_value_fmt}</span> (${escapeHtml(v.discount_type_text)})
                        </p>
                    </td>
                    <td class="px-5 py-4 font-medium text-[#171717]">
                        ${v.usage_count} <span class="text-[#737373] font-normal">/ ${v.usage_limit ? v.usage_limit : '∞'}</span>
                    </td>
                    <td class="px-5 py-4 text-[#737373] text-[11px] leading-relaxed">
                        <div>Từ: <span class="font-medium text-[#171717]">${v.start_date_fmt || 'Ngay lập tức'}</span></div>
                        <div>Đến: <span class="font-medium text-[#171717]">${v.end_date_fmt || 'Vô thời hạn'}</span></div>
                    </td>
                    <td class="px-5 py-4">
                        <button onclick="window.toggleVoucherStatus(${v.id})" 
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium transition border ${
                                    v.is_active 
                                        ? 'bg-emerald-50/80 text-emerald-700 hover:bg-emerald-100/70 border-emerald-200/80' 
                                        : 'bg-[#FAFAF8] text-[#737373] hover:text-[#171717] border-[#EAEAE7]'
                                }"
                                title="Nhấp để đổi trạng thái kích hoạt">
                            <span class="w-1.5 h-1.5 rounded-full ${v.is_active ? 'bg-emerald-500' : 'bg-[#737373]'}"></span>
                            <span>${v.is_active ? 'Hiển thị' : 'Đang ẩn'}</span>
                        </button>
                    </td>
                    <td class="px-5 py-4">
                        ${badgeHtml}
                    </td>
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="${editUrl}" class="p-1.5 text-[#737373] hover:text-[#171717] hover:bg-[#FAFAF8] rounded-md transition" title="Chỉnh sửa">
                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                            </a>
                            <button onclick="window.deleteVoucher(${v.id}, '${escapeHtml(v.code)}')" class="p-1.5 text-[#737373] hover:text-[#D97745] hover:bg-[#FAFAF8] rounded-md transition" title="Xóa mềm">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Render Mobile Cards
    function renderMobileList(vouchers) {
        const container = document.getElementById('mobile-voucher-list');
        if (!container) return;

        container.innerHTML = vouchers.map(v => {
            const editUrl = `{{ url('/admin/voucher') }}/${v.id}/edit`;

            let badgeHtml = '';
            if (v.status_badge === 'success') {
                badgeHtml = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50/80 text-emerald-700 rounded-md text-[11px] font-medium border border-emerald-200/80">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> ${escapeHtml(v.status_label)}
                             </span>`;
            } else if (v.status_badge === 'warning') {
                badgeHtml = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50/80 text-amber-700 rounded-md text-[11px] font-medium border border-amber-200/80">
                                ${escapeHtml(v.status_label)}
                             </span>`;
            } else {
                badgeHtml = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-[#FAFAF8] text-[#737373] rounded-md text-[11px] font-medium border border-[#EAEAE7]">
                                ${escapeHtml(v.status_label)}
                             </span>`;
            }

            return `
                <div class="w-full overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
                    <div class="flex flex-col min-w-0 gap-2">
                        <div class="flex items-center justify-between gap-3">
                            <span class="px-2.5 py-1 bg-[#FAFAF8] border border-[#EAEAE7] rounded-md font-mono font-semibold text-[#171717] text-xs uppercase shrink-0">
                                ${escapeHtml(v.code)}
                            </span>
                            <div>${badgeHtml}</div>
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-semibold text-[#171717] text-sm truncate">${escapeHtml(v.title || 'Không có tiêu đề')}</h4>
                            <p class="text-[#737373] text-xs mt-0.5">
                                Giảm: <span class="font-medium text-[#D97745]">${v.discount_value_fmt}</span> (${escapeHtml(v.discount_type_text)})
                            </p>
                        </div>
                    </div>

                    <div class="mt-3.5 grid grid-cols-2 gap-3 border-t border-[#EAEAE7] pt-3.5">
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium text-[#737373]">Đã dùng / Giới hạn</p>
                            <p class="mt-1 text-xs font-medium text-[#171717]">${v.usage_count} / ${v.usage_limit ? v.usage_limit : '∞'}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium text-[#737373]">Kích hoạt</p>
                            <button onclick="window.toggleVoucherStatus(${v.id})" 
                                    class="mt-1 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium border ${
                                        v.is_active ? 'bg-emerald-50/80 text-emerald-700 border-emerald-200/80' : 'bg-[#FAFAF8] text-[#737373] border-[#EAEAE7]'
                                    }">
                                <span class="w-1.5 h-1.5 rounded-full ${v.is_active ? 'bg-emerald-500' : 'bg-[#737373]'}"></span>
                                <span>${v.is_active ? 'Hiển thị' : 'Đang ẩn'}</span>
                            </button>
                        </div>
                    </div>

                    <div class="mt-3 text-[11px] text-[#737373] border-t border-[#EAEAE7] pt-2.5 space-y-0.5">
                        <div>Từ: <span class="font-medium text-[#171717]">${v.start_date_fmt || 'Ngay lập tức'}</span></div>
                        <div>Đến: <span class="font-medium text-[#171717]">${v.end_date_fmt || 'Vô thời hạn'}</span></div>
                    </div>

                    <div class="mt-3.5 flex items-center justify-end gap-2 border-t border-[#EAEAE7] pt-3">
                        <a href="${editUrl}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]" title="Chỉnh sửa">
                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                        </a>
                        <button onclick="window.deleteVoucher(${v.id}, '${escapeHtml(v.code)}')" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#D97745]" title="Xóa mềm">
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
            <div class="text-[#737373] text-center sm:text-left">
                Hiển thị <span class="font-semibold text-[#171717]">${from}-${to}</span> trong tổng số <span class="font-semibold text-[#171717]">${total}</span> Voucher
            </div>
            <div class="flex items-center gap-1.5">
        `;

        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page - 1})" class="p-1.5 border border-[#EAEAE7] bg-[#FFFFFF] rounded-md hover:bg-[#FAFAF8] transition text-[#171717]">
                    <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
                </button>
            `;
        }

        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page) {
                    paginationHtml += `<span class="px-2.5 py-1 bg-[#171717] text-[#FFFFFF] rounded-md font-medium">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.goToPage(${i})" class="px-2.5 py-1 border border-[#EAEAE7] bg-[#FFFFFF] rounded-md hover:bg-[#FAFAF8] transition font-medium text-[#171717]">${i}</button>`;
                }
            } else if (i === current_page - 2 || i === current_page + 2) {
                paginationHtml += `<span class="px-1.5 py-1 text-[#737373]">...</span>`;
            }
        }

        if (current_page < last_page) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page + 1})" class="p-1.5 border border-[#EAEAE7] bg-[#FFFFFF] rounded-md hover:bg-[#FAFAF8] transition text-[#171717]">
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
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
        fetchVouchers(page);
    };

    // Toggle active status
    window.toggleVoucherStatus = async function(id) {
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
                fetchVouchers(currentPage);
            } else {
                showToast('error', result.message || 'Không thể cập nhật trạng thái.');
            }
        } catch (e) {
            showToast('error', 'Lỗi khi gọi API đổi trạng thái.');
        }
    };

    // Soft delete
    window.deleteVoucher = async function(id, code) {
        if (!confirm(`Bạn có chắc muốn chuyển mã giảm giá "${code}" vào thùng rác?`)) return;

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
                showToast('success', result.message || 'Đã chuyển Voucher vào thùng rác.');
                fetchVouchers(currentPage);
            } else {
                showToast('error', result.message || 'Không thể xóa Voucher.');
            }
        } catch (e) {
            showToast('error', 'Lỗi kết nối khi xóa Voucher.');
        }
    };

    // Reset filter
    const btnReset = document.getElementById('btn-reset-filter');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            document.getElementById('filter-keyword').value = '';
            document.getElementById('filter-discount-type').value = '';
            document.getElementById('filter-status').value = '';

            const newUrl = new URL(window.location.href);
            newUrl.search = '';
            window.history.pushState({}, '', newUrl.pathname);

            currentPage = 1;
            fetchVouchers(1);
        });
    }

    // Back / Forward history
    window.addEventListener('popstate', function() {
        syncInputsFromUrl();
        fetchVouchers(currentPage);
    });

    // Initialize
    syncInputsFromUrl();
    fetchVouchers(currentPage);

    if (typeof window.initAdminSearchSuggest === 'function') {
        window.initAdminSearchSuggest({
            inputId: 'filter-keyword',
            apiUrl: "{{ url('/api/vouchers') }}",
            paramName: 'keyword',
            headerTitle: 'Gợi ý mã giảm giá',
            mapItem: (v) => ({
                title: `${v.code}${v.title ? ' - ' + v.title : ''}`,
                subtitle: `${v.discount_type_text || ''} • Còn: ${v.usage_remaining !== null ? v.usage_remaining : 'Không giới hạn'}`,
                icon: 'ticket',
                rightText: v.discount_value_fmt || '',
                fillValue: v.code
            }),
            onSelect: () => window.submitVoucherFilter()
        });
    }
})();
</script>
@endsection
