@extends('layouts.admin')

@section('title', 'Quản lý Trả hàng & Hoàn tiền - Veloce Admin')
@section('page_title', 'Yêu cầu Trả hàng / Hoàn tiền')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">

    <!-- Header -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">VELOCE / BÁN HÀNG</p>
            <h2 class="mt-0.5 text-xl font-bold text-[#171717]">Quản lý Trả hàng & Hoàn tiền</h2>
            <p class="mt-1 text-xs text-[#737373]">
                Theo dõi, duyệt yêu cầu đổi trả và xác nhận hoàn tiền cho đơn hàng của khách hàng.
            </p>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-5">
        <div class="flex items-center gap-3 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="shrink-0 rounded-lg bg-[#FFF7F3] p-2.5 text-[#D97745]">
                <i data-lucide="refresh-cw" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-[#737373]">Tổng yêu cầu</p>
                <p id="stat-total" class="text-xl font-bold text-[#171717]">--</p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="shrink-0 rounded-lg bg-[#FAFAF8] p-2.5 text-[#737373]">
                <i data-lucide="clock" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-[#737373]">Chờ xử lý</p>
                <p id="stat-pending" class="text-xl font-bold text-[#171717]">--</p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="shrink-0 rounded-lg bg-[#FAFAF8] p-2.5 text-[#737373]">
                <i data-lucide="check" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-[#737373]">Đã duyệt</p>
                <p id="stat-approved" class="text-xl font-bold text-[#171717]">--</p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="shrink-0 rounded-lg bg-[#FAFAF8] p-2.5 text-[#737373]">
                <i data-lucide="check-circle-2" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-[#737373]">Đã hoàn tiền</p>
                <p id="stat-completed" class="text-xl font-bold text-[#171717]">--</p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="shrink-0 rounded-lg bg-[#FAFAF8] p-2.5 text-[#737373]">
                <i data-lucide="x-circle" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-[#737373]">Đã từ chối</p>
                <p id="stat-rejected" class="text-xl font-bold text-[#171717]">--</p>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="pointer-events-none fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    {{-- Filter Bar --}}
    <div class="w-full rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
        <div class="mb-3 flex items-center gap-2 text-xs font-semibold text-[#171717]">
            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5 text-[#737373]"></i>
            <span>Bộ lọc Trả hàng & Hoàn tiền</span>
        </div>

        <form id="refund-filter-form" onsubmit="event.preventDefault(); window.submitRefundFilter();" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
            <div class="relative min-w-0 sm:col-span-2 lg:col-span-6">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#737373]">
                    <i data-lucide="search" class="h-3.5 w-3.5"></i>
                </span>
                <input type="text" id="filter-search" name="search" value="{{ request('search') }}"
                    placeholder="Tìm theo mã đơn hàng, tên khách hàng, email..."
                    class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] py-2 pr-3.5 pl-9 text-xs text-[#171717] placeholder:text-[#737373] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
            </div>

            <div class="min-w-0 lg:col-span-3">
                <select id="filter-status" name="status" class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Chờ trả hàng (Đã duyệt)</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Thành công (Đã hoàn tiền)</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Bị từ chối</option>
                </select>
            </div>

            <div class="flex min-w-0 items-center gap-2 lg:col-span-3">
                <button type="submit" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#171717] px-3.5 py-2 text-xs font-semibold text-[#FFFFFF] transition hover:bg-neutral-800">
                    <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                    <span>Lọc dữ liệu</span>
                </button>
                <button type="button" onclick="window.resetRefundFilter();" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]" title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="flex w-full flex-col items-center justify-center rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] py-12 text-[#737373]">
        <div class="h-7 w-7 animate-spin rounded-full border-2 border-[#D97745] border-t-transparent"></div>
        <span class="mt-3 text-xs font-medium">Đang tải danh sách yêu cầu trả hàng...</span>
    </div>

    <!-- Data Container (Table & Mobile Cards) -->
    <div id="refund-data-container" class="hidden space-y-4">
        <!-- MOBILE CARDS -->
        <div id="mobile-refund-list" class="space-y-4 md:hidden">
            <!-- Rendered via JS -->
        </div>

        {{-- DESKTOP TABLE + FOOTER PAGINATION --}}
        <div id="desktop-refund-table-container" class="hidden overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[11px] font-bold uppercase tracking-wider text-[#737373]">
                            <th class="px-5 py-3.5">Mã Đơn hàng</th>
                            <th class="px-5 py-3.5">Khách hàng</th>
                            <th class="px-5 py-3.5">Ngân hàng</th>
                            <th class="px-5 py-3.5">Trạng thái yêu cầu</th>
                            <th class="px-5 py-3.5">Tổng tiền hoàn</th>
                            <th class="px-5 py-3.5 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-refund-tbody" class="divide-y divide-[#EAEAE7] text-xs text-[#171717]">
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
            <i data-lucide="package-x" class="h-5 w-5"></i>
        </div>
        <h4 class="text-sm font-semibold text-[#171717]">Không có yêu cầu trả hàng nào</h4>
        <p class="mt-1 text-xs text-[#737373]">Không tìm thấy yêu cầu trả hàng phù hợp với bộ lọc hiện tại.</p>
    </div>

</div>

<script>
(function() {
    const API_URL = "{{ url('/api/refunds') }}";
    let currentPage = 1;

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
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    };

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/[&<>"']/g, function(m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
        });
    }

    function formatPrice(amount) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount || 0);
    }

    function getRefundStatusBadge(status, label) {
        switch (status) {
            case 'completed':
                return `<span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    ${escapeHtml(label || 'Đã hoàn tiền')}
                </span>`;
            case 'rejected':
                return `<span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                    ${escapeHtml(label || 'Bị từ chối')}
                </span>`;
            case 'pending':
                return `<span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#D97745]"></span>
                    ${escapeHtml(label || 'Chờ xử lý')}
                </span>`;
            case 'approved':
            default:
                return `<span class="inline-flex items-center gap-1.5 rounded-full border border-[#EAEAE7] bg-[#F5F5F2] px-2.5 py-1 text-[11px] font-semibold text-[#171717]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#171717]"></span>
                    ${escapeHtml(label || 'Chờ trả hàng')}
                </span>`;
        }
    }

    function initFiltersFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        const searchInput = document.getElementById('filter-search');
        const statusSelect = document.getElementById('filter-status');
        if (searchInput && urlParams.has('search')) searchInput.value = urlParams.get('search');
        if (statusSelect && urlParams.has('status')) statusSelect.value = urlParams.get('status');
        if (urlParams.has('page')) currentPage = parseInt(urlParams.get('page')) || 1;
    }

    window.submitRefundFilter = function() {
        const search = document.getElementById('filter-search').value.trim();
        const status = document.getElementById('filter-status').value;

        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (status) params.append('status', status);

        const queryStr = params.toString();
        const newUrl = queryStr ? `${window.location.pathname}?${queryStr}` : window.location.pathname;
        window.history.pushState({}, '', newUrl);

        currentPage = 1;
        fetchRefunds(1);
    };

    window.resetRefundFilter = function() {
        document.getElementById('filter-search').value = '';
        document.getElementById('filter-status').value = '';
        window.history.pushState({}, '', window.location.pathname);
        currentPage = 1;
        fetchRefunds(1);
    };

    async function fetchRefunds(page = 1) {
        const loadingState = document.getElementById('loading-state');
        const dataContainer = document.getElementById('refund-data-container');
        const emptyState = document.getElementById('empty-state');
        const paginationContainer = document.getElementById('pagination-container');
        const tbody = document.getElementById('desktop-refund-tbody');
        const mobileList = document.getElementById('mobile-refund-list');

        if (loadingState) loadingState.classList.remove('hidden');
        if (dataContainer) dataContainer.classList.add('hidden');
        if (emptyState) emptyState.classList.add('hidden');
        if (paginationContainer) {
            paginationContainer.classList.add('hidden');
            paginationContainer.classList.remove('flex');
        }

        const search = document.getElementById('filter-search').value.trim();
        const status = document.getElementById('filter-status').value;

        const params = new URLSearchParams({
            page: page,
            per_page: 10
        });
        if (search) params.append('search', search);
        if (status) params.append('status', status);

        try {
            const res = await fetch(`${API_URL}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();

            if (loadingState) loadingState.classList.add('hidden');

            // Cập nhật stats cards
            if (json.stats) {
                const elTotal = document.getElementById('stat-total');
                const elPending = document.getElementById('stat-pending');
                const elApproved = document.getElementById('stat-approved');
                const elCompleted = document.getElementById('stat-completed');
                const elRejected = document.getElementById('stat-rejected');

                if (elTotal) elTotal.textContent = new Intl.NumberFormat('vi-VN').format(json.stats.total || 0);
                if (elPending) elPending.textContent = new Intl.NumberFormat('vi-VN').format(json.stats.pending || 0);
                if (elApproved) elApproved.textContent = new Intl.NumberFormat('vi-VN').format(json.stats.approved || 0);
                if (elCompleted) elCompleted.textContent = new Intl.NumberFormat('vi-VN').format(json.stats.completed || 0);
                if (elRejected) elRejected.textContent = new Intl.NumberFormat('vi-VN').format(json.stats.rejected || 0);
            }

            if (json.success && json.data && json.data.length > 0) {
                renderDesktopTable(json.data);
                renderMobileList(json.data);
                renderPagination(json.meta);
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
        } catch (err) {
            if (loadingState) loadingState.classList.add('hidden');
            if (tbody) tbody.innerHTML = '';
            if (mobileList) mobileList.innerHTML = '';
            if (dataContainer) dataContainer.classList.add('hidden');
            if (paginationContainer) {
                paginationContainer.classList.add('hidden');
                paginationContainer.classList.remove('flex');
            }
            if (emptyState) emptyState.classList.remove('hidden');
            showToast('error', 'Không thể kết nối đến máy chủ.');
            console.error(err);
        }
    }

    function renderDesktopTable(refunds) {
        const tbody = document.getElementById('desktop-refund-tbody');
        if (!tbody) return;

        tbody.innerHTML = refunds.map(r => {
            return `
                <tr class="transition hover:bg-[#FAFAF8]">
                    <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-[#171717]">
                        #${escapeHtml(r.order_code)}
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-[#171717]">${escapeHtml(r.customer_name)}</div>
                        <div class="text-[11px] text-[#737373]">${escapeHtml(r.customer_email)}</div>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="font-medium text-[#171717]">${escapeHtml(r.bank_name)}</div>
                        <div class="text-[11px] text-[#737373]">${escapeHtml(r.bank_account)} (${escapeHtml(r.user_bank_name)})</div>
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5">
                        ${getRefundStatusBadge(r.status, r.status_label)}
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5 font-bold text-[#D97745]">
                        ${formatPrice(r.total_amount)}
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5 text-right">
                        <a href="/admin/refunds/${r.id}"
                           class="inline-flex items-center gap-1.5 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-1.5 text-[11px] font-semibold text-[#171717] transition hover:bg-[#FAFAF8]">
                            <span>Chi tiết</span>
                            <i data-lucide="eye" class="h-3.5 w-3.5 text-[#737373]"></i>
                        </a>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderMobileList(refunds) {
        const mobileList = document.getElementById('mobile-refund-list');
        if (!mobileList) return;

        mobileList.innerHTML = refunds.map(r => {
            return `
                <div class="w-full overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
                    <div class="mb-3.5 flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#737373]">Mã đơn hàng</p>
                            <p class="mt-0.5 text-sm font-bold text-[#171717]">#${escapeHtml(r.order_code)}</p>
                        </div>
                        <div class="shrink-0">
                            ${getRefundStatusBadge(r.status, r.status_label)}
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 border-t border-[#EAEAE7] pt-3.5">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#737373]">Khách hàng</p>
                            <p class="mt-1 truncate text-xs font-semibold text-[#171717]">${escapeHtml(r.customer_name)}</p>
                            <p class="truncate text-[11px] text-[#737373]">${escapeHtml(r.customer_email)}</p>
                        </div>

                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#737373]">Ngân hàng hoàn tiền</p>
                            <div class="mt-1 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] p-2.5">
                                <p class="text-xs font-medium text-[#171717]">${escapeHtml(r.bank_name)}</p>
                                <p class="mt-0.5 text-[11px] text-[#737373]">${escapeHtml(r.bank_account)}</p>
                                <p class="mt-0.5 text-[11px] italic text-[#737373]">${escapeHtml(r.user_bank_name)}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] p-3">
                            <p class="text-xs font-semibold text-[#737373]">Tổng tiền hoàn</p>
                            <p class="text-base font-bold text-[#D97745]">${formatPrice(r.total_amount)}</p>
                        </div>
                    </div>

                    <div class="mt-3.5 border-t border-[#EAEAE7] pt-3">
                        <a href="/admin/refunds/${r.id}"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] py-2 text-xs font-semibold text-[#171717] transition hover:bg-[#FAFAF8]">
                            <span>Xem chi tiết</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#737373]"></i>
                        </a>
                    </div>
                </div>
            `;
        }).join('');
    }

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
        const from = meta.from || ((currentPage - 1) * per_page + 1);
        const to = meta.to || Math.min(currentPage * per_page, total);

        let paginationHtml = `
            <div class="text-center text-[#737373] sm:text-left">
                Hiển thị <span class="font-semibold text-[#171717]">${from}-${to}</span> trong tổng số <span class="font-semibold text-[#171717]">${total}</span> yêu cầu trả hàng
            </div>
            <div class="flex items-center gap-1">
        `;

        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.gotoPage(${current_page - 1})" class="flex h-7 w-7 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]">
                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                </button>
            `;
        }

        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page) {
                    paginationHtml += `<span class="flex h-7 w-7 items-center justify-center rounded-md bg-[#171717] font-semibold text-[#FFFFFF]">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.gotoPage(${i})" class="flex h-7 w-7 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] font-semibold text-[#171717] transition hover:bg-[#FAFAF8]">${i}</button>`;
                }
            } else if (i === current_page - 2 || i === current_page + 2) {
                paginationHtml += `<span class="px-1.5 text-[#737373]">...</span>`;
            }
        }

        if (current_page < last_page) {
            paginationHtml += `
                <button type="button" onclick="window.gotoPage(${current_page + 1})" class="flex h-7 w-7 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]">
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

    window.gotoPage = window.goToPage = function(page) {
        currentPage = page;
        const url = new URL(window.location);
        url.searchParams.set('page', page);
        window.history.pushState({}, '', url);
        fetchRefunds(page);
    };

    initFiltersFromUrl();
    fetchRefunds(currentPage);

    if (typeof window.initAdminSearchSuggest === 'function') {
        window.initAdminSearchSuggest({
            inputId: 'filter-search',
            apiUrl: "{{ url('/api/refunds') }}",
            paramName: 'search',
            headerTitle: 'Gợi ý yêu cầu hoàn tiền',
            mapItem: (r) => ({
                title: `Đơn #${r.order_code} - ${r.customer_name || 'Khách hàng'}`,
                subtitle: `${r.customer_phone || ''} • ${r.status_label || ''}`.trim(),
                icon: 'rotate-ccw',
                rightText: new Intl.NumberFormat('vi-VN').format(r.total_amount || 0) + ' đ',
                fillValue: r.order_code
            }),
            onSelect: () => window.submitRefundFilter()
        });
    }
})();
</script>
@endsection