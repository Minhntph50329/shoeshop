@extends('layouts.admin')

@section('title', 'Quản lý Mã giảm giá - Veloce Admin')
@section('page_title', 'Danh sách Mã giảm giá (Voucher / Coupon)')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">
    <!-- Header Actions -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <h2 class="text-xl font-bold text-slate-800">Quản lý Mã giảm giá</h2>
            <p class="mt-1 text-sm leading-5 text-slate-500">Tạo mã Voucher khuyến mãi, thiết lập thời gian và giới hạn sử dụng</p>
        </div>
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
            <a href="{{ route('admin.voucher.trash') }}" class="flex min-w-0 items-center justify-center gap-2 rounded-xl bg-slate-100 px-3 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-200 sm:px-4">
                <i data-lucide="trash-2" class="w-4 h-4 text-rose-500 shrink-0"></i> 
                <span>Thùng rác</span>
                <span id="trash-badge-count" class="hidden ml-1 px-1.5 py-0.5 rounded-full text-[10px] bg-rose-100 text-rose-700 font-bold">0</span>
            </a>
            <a href="{{ route('admin.voucher.create') }}" class="flex min-w-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-3 py-2.5 text-xs font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700 sm:px-4">
                <i data-lucide="ticket-percent" class="w-4 h-4 shrink-0"></i> 
                <span>Tạo Voucher</span>
            </a>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-2xl border border-slate-100 bg-white p-3.5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Tổng Voucher</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <i data-lucide="ticket" class="h-4 w-4"></i>
                </div>
            </div>
            <p id="stat-total" class="mt-2 text-xl font-black text-slate-800">--</p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-3.5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Đang kích hoạt</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i data-lucide="check-circle" class="h-4 w-4"></i>
                </div>
            </div>
            <p id="stat-active" class="mt-2 text-xl font-black text-emerald-600">--</p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-3.5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Đã hết hạn</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <i data-lucide="clock" class="h-4 w-4"></i>
                </div>
            </div>
            <p id="stat-expired" class="mt-2 text-xl font-black text-rose-600">--</p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-3.5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Trong thùng rác</span>
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                </div>
            </div>
            <p id="stat-trashed" class="mt-2 text-xl font-black text-amber-600">--</p>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="w-full rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4">
        <form id="voucher-filter-form" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4" onsubmit="event.preventDefault(); window.submitVoucherFilter();">
            <!-- Search Keyword / Code -->
            <div class="relative min-w-0">
                <i data-lucide="search" class="h-4 w-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" id="filter-keyword" name="keyword" value="{{ request('keyword') }}"
                       placeholder="Tìm theo mã Voucher hoặc tiêu đề..."
                       class="w-full min-w-0 pl-9 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
            </div>

            <!-- Discount Type -->
            <div class="min-w-0">
                <select id="filter-discount-type" name="discount_type" class="w-full min-w-0 px-3 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <option value="">-- Tất cả loại giảm giá --</option>
                    <option value="fixed" {{ request('discount_type') == 'fixed' ? 'selected' : '' }}>Giảm cố định (VNĐ)</option>
                    <option value="percent" {{ request('discount_type') == 'percent' ? 'selected' : '' }}>Giảm theo phần trăm (%)</option>
                </select>
            </div>

            <!-- Status -->
            <div class="min-w-0">
                <select id="filter-status" name="status" class="w-full min-w-0 px-3 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="valid" {{ request('status') == 'valid' ? 'selected' : '' }}>Đang khả dụng</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Đã kích hoạt</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Tạm khóa</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Đã hết hạn</option>
                    <option value="used_up" {{ request('status') == 'used_up' ? 'selected' : '' }}>Hết lượt sử dụng</option>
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
        <span class="mt-3 text-xs font-semibold">Đang tải danh sách mã giảm giá từ API...</span>
    </div>

    <!-- DATA CONTAINER (MOBILE CARDS & DESKTOP TABLE) -->
    <div id="voucher-data-container" class="space-y-4 hidden">
        <!-- MOBILE CARDS -->
        <div id="mobile-voucher-list" class="space-y-3 md:hidden">
            <!-- Rendered via JS -->
        </div>

        <!-- DESKTOP TABLE -->
        <div id="desktop-voucher-table-container" class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm hidden md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[850px] text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <th class="p-4">Mã Voucher</th>
                            <th class="p-4">Tiêu đề / Giảm giá</th>
                            <th class="p-4">Đã dùng / Giới hạn</th>
                            <th class="p-4">Thời hạn áp dụng</th>
                            <th class="p-4">Kích hoạt</th>
                            <th class="p-4">Tình trạng</th>
                            <th class="p-4 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-voucher-tbody" class="divide-y divide-slate-100 text-xs text-slate-600">
                        <!-- Rendered via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Empty State (Only shows when data is empty) -->
    <div id="empty-state" class="hidden rounded-2xl border border-slate-100 bg-white p-12 text-center shadow-sm">
        <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
            <i data-lucide="ticket" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-slate-700">Chưa có mã giảm giá nào</h4>
        <p class="text-xs text-slate-400 mt-1">Không tìm thấy mã giảm giá phù hợp với tiêu chí lọc.</p>
    </div>

    <!-- Pagination Container -->
    <div id="pagination-container" class="hidden rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
        <!-- Rendered via JS -->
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
                badgeHtml = `<span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-full text-[11px] font-bold border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> ${escapeHtml(v.status_label)}
                             </span>`;
            } else if (v.status_badge === 'warning') {
                badgeHtml = `<span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 text-amber-700 rounded-full text-[11px] font-bold border border-amber-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> ${escapeHtml(v.status_label)}
                             </span>`;
            } else if (v.status_badge === 'info') {
                badgeHtml = `<span class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 text-blue-700 rounded-full text-[11px] font-bold border border-blue-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> ${escapeHtml(v.status_label)}
                             </span>`;
            } else {
                badgeHtml = `<span class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 text-rose-700 rounded-full text-[11px] font-bold border border-rose-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> ${escapeHtml(v.status_label)}
                             </span>`;
            }

            return `
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="p-4 font-mono font-bold text-indigo-600 text-sm">
                        <span class="px-3 py-1 bg-indigo-50 border border-indigo-100 rounded-xl uppercase">
                            ${escapeHtml(v.code)}
                        </span>
                    </td>
                    <td class="p-4">
                        <h4 class="font-bold text-slate-900 text-sm">${escapeHtml(v.title || 'Không có tiêu đề')}</h4>
                        <p class="text-emerald-600 font-bold text-xs mt-0.5">
                            Giảm: ${v.discount_value_fmt} <span class="text-slate-400 font-normal">(${escapeHtml(v.discount_type_text)})</span>
                        </p>
                    </td>
                    <td class="p-4 font-bold text-slate-800">
                        ${v.usage_count} / ${v.usage_limit ? v.usage_limit : '∞'}
                    </td>
                    <td class="p-4 text-slate-500 text-[11px]">
                        <div>Từ: <strong class="text-slate-700">${v.start_date_fmt || 'Ngay lập tức'}</strong></div>
                        <div>Đến: <strong class="text-slate-700">${v.end_date_fmt || 'Vô thời hạn'}</strong></div>
                    </td>
                    <td class="p-4">
                        <button onclick="window.toggleVoucherStatus(${v.id})" 
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold transition ${
                                    v.is_active 
                                        ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200' 
                                        : 'bg-slate-100 text-slate-600 hover:bg-slate-200 border border-slate-200'
                                }"
                                title="Nhấp để đổi trạng thái kích hoạt">
                            <span class="w-2 h-2 rounded-full ${v.is_active ? 'bg-emerald-500' : 'bg-slate-400'}"></span>
                            <span>${v.is_active ? 'Đang bật' : 'Đang tắt'}</span>
                        </button>
                    </td>
                    <td class="p-4">
                        ${badgeHtml}
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="${editUrl}" class="p-1.5 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Chỉnh sửa">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>
                            <button onclick="window.deleteVoucher(${v.id}, '${escapeHtml(v.code)}')" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Xóa mềm">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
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
                badgeHtml = `<span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-full text-[11px] font-bold border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> ${escapeHtml(v.status_label)}
                             </span>`;
            } else if (v.status_badge === 'warning') {
                badgeHtml = `<span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 text-amber-700 rounded-full text-[11px] font-bold border border-amber-100">
                                ${escapeHtml(v.status_label)}
                             </span>`;
            } else {
                badgeHtml = `<span class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 text-rose-700 rounded-full text-[11px] font-bold border border-rose-100">
                                ${escapeHtml(v.status_label)}
                             </span>`;
            }

            return `
                <div class="w-full overflow-hidden rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <div class="flex flex-col min-w-0 gap-2">
                        <div class="flex items-center justify-between gap-3">
                            <span class="px-3 py-1 bg-indigo-50 border border-indigo-100 rounded-xl font-mono font-bold text-indigo-600 text-sm uppercase shrink-0">
                                ${escapeHtml(v.code)}
                            </span>
                            <div>${badgeHtml}</div>
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-bold text-slate-900 text-sm truncate">${escapeHtml(v.title || 'Không có tiêu đề')}</h4>
                            <p class="text-emerald-600 font-bold text-xs mt-0.5">
                                Giảm: ${v.discount_value_fmt} <span class="text-slate-400 font-normal">(${escapeHtml(v.discount_type_text)})</span>
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Đã dùng / Giới hạn</p>
                            <p class="mt-1 text-xs font-bold text-slate-800">${v.usage_count} / ${v.usage_limit ? v.usage_limit : '∞'}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Kích hoạt</p>
                            <button onclick="window.toggleVoucherStatus(${v.id})" 
                                    class="mt-1 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold ${
                                        v.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'
                                    }">
                                <span class="w-1.5 h-1.5 rounded-full ${v.is_active ? 'bg-emerald-500' : 'bg-slate-400'}"></span>
                                <span>${v.is_active ? 'Đang bật' : 'Đang tắt'}</span>
                            </button>
                        </div>
                    </div>

                    <div class="mt-3 text-[11px] text-slate-500 border-t border-slate-50 pt-2">
                        <div>Từ: <strong class="text-slate-700">${v.start_date_fmt || 'Ngay lập tức'}</strong></div>
                        <div>Đến: <strong class="text-slate-700">${v.end_date_fmt || 'Vô thời hạn'}</strong></div>
                    </div>

                    <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                        <a href="${editUrl}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-amber-50 hover:text-amber-600" title="Chỉnh sửa">
                            <i data-lucide="edit-3" class="h-4 w-4"></i>
                        </a>
                        <button onclick="window.deleteVoucher(${v.id}, '${escapeHtml(v.code)}')" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Xóa mềm">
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
                Hiển thị từ <span class="font-bold text-slate-700">${from}</span> đến <span class="font-bold text-slate-700">${to}</span> trong tổng số <span class="font-bold text-slate-700">${total}</span> voucher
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
