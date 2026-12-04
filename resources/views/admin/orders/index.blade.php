@extends('layouts.admin')

@section('title', 'Quản lý Đơn hàng - Veloce Admin')
@section('page_title', 'Quản lý Đơn hàng')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">

    <!-- Header -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">VELOCE / BÁN HÀNG</p>
            <h2 class="mt-0.5 text-xl font-bold text-[#171717]">Quản lý Đơn hàng</h2>
            <p class="mt-1 text-xs text-[#737373]">
                Theo dõi đơn hàng, trạng thái thanh toán, vận chuyển và chi tiết giao dịch của khách hàng.
            </p>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-5">
        <div class="flex items-center gap-3 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="shrink-0 rounded-lg bg-[#FFF7F3] p-2.5 text-[#D97745]">
                <i data-lucide="shopping-bag" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-[#737373]">Tổng đơn</p>
                <p id="stat-total" class="text-xl font-bold text-[#171717]">--</p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="shrink-0 rounded-lg bg-[#FAFAF8] p-2.5 text-[#737373]">
                <i data-lucide="clock" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-[#737373]">Chờ xác nhận</p>
                <p id="stat-pending" class="text-xl font-bold text-[#171717]">--</p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="shrink-0 rounded-lg bg-[#FAFAF8] p-2.5 text-[#737373]">
                <i data-lucide="truck" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-[#737373]">Đang giao</p>
                <p id="stat-shipping" class="text-xl font-bold text-[#171717]">--</p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="shrink-0 rounded-lg bg-[#FAFAF8] p-2.5 text-[#737373]">
                <i data-lucide="check-circle-2" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-[#737373]">Thành công</p>
                <p id="stat-done" class="text-xl font-bold text-[#171717]">--</p>
            </div>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
            <div class="shrink-0 rounded-lg bg-[#FAFAF8] p-2.5 text-[#737373]">
                <i data-lucide="x-circle" class="h-5 w-5"></i>
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-medium text-[#737373]">Đã hủy</p>
                <p id="stat-cancelled" class="text-xl font-bold text-[#171717]">--</p>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="pointer-events-none fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    {{-- Filter Bar --}}
    <div class="w-full rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
        <div class="mb-3 flex items-center gap-2 text-xs font-semibold text-[#171717]">
            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5 text-[#737373]"></i>
            <span>Bộ lọc Đơn hàng</span>
        </div>

        <form id="order-filter-form" onsubmit="event.preventDefault(); window.submitOrderFilter();" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
            <div class="relative min-w-0 sm:col-span-2 lg:col-span-5">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#737373]">
                    <i data-lucide="search" class="h-3.5 w-3.5"></i>
                </span>
                <input type="text" id="filter-search" name="search" value="{{ request('search') }}"
                    placeholder="Tìm mã đơn, tên, email, SĐT..."
                    class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] py-2 pr-3.5 pl-9 text-xs text-[#171717] placeholder:text-[#737373] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
            </div>

            <div class="min-w-0 lg:col-span-3">
                <select id="filter-status" name="status" class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả trạng thái</option>
                    <option value="1">Chờ xác nhận</option>
                    <option value="2">Chờ lấy hàng</option>
                    <option value="9">Gửi hàng</option>
                    <option value="3">Đang giao</option>
                    <option value="4">Giao hàng thành công</option>
                    <option value="10">Nhận hàng thành công</option>
                    <option value="5">Chờ trả hàng</option>
                    <option value="6">Đã trả hàng</option>
                    <option value="7">Hoàn tiền</option>
                    <option value="8">Đã hủy</option>
                </select>
            </div>

            <div class="flex min-w-0 items-center gap-2 lg:col-span-4">
                <input type="date" id="filter-from" name="from" value="{{ request('from') }}" title="Từ ngày"
                    class="min-w-0 flex-1 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                <button type="submit" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-[#171717] px-3.5 py-2 text-xs font-semibold text-[#FFFFFF] transition hover:bg-neutral-800">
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
        <span class="mt-3 text-xs font-medium">Đang tải đơn hàng từ API...</span>
    </div>

    <!-- DATA CONTAINER -->
    <div id="order-data-container" class="hidden space-y-4">
        <!-- MOBILE CARDS -->
        <div id="mobile-order-list" class="space-y-4 md:hidden">
            <!-- Rendered via JS -->
        </div>

        {{-- DESKTOP TABLE + FOOTER PAGINATION --}}
        <div id="desktop-order-table-container" class="hidden overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[11px] font-bold uppercase tracking-wider text-[#737373]">
                            <th class="px-5 py-3.5">Mã đơn hàng</th>
                            <th class="px-5 py-3.5">Khách hàng</th>
                            <th class="px-5 py-3.5">Trạng thái</th>
                            <th class="px-5 py-3.5">Thanh toán</th>
                            <th class="px-5 py-3.5">Tổng tiền</th>
                            <th class="px-5 py-3.5">Ngày đặt</th>
                            <th class="px-5 py-3.5 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-order-tbody" class="divide-y divide-[#EAEAE7] text-xs text-[#171717]">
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
        <h4 class="text-sm font-semibold text-[#171717]">Không có đơn hàng nào</h4>
        <p class="mt-1 text-xs text-[#737373]">Không tìm thấy đơn hàng phù hợp với điều kiện lọc hiện tại.</p>
    </div>
</div>

<script>
(function() {
    const API_URL = "{{ url('/api/orders') }}";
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

    function formatPrice(amount) {
        if (amount == null) return '0 ₫';
        return new Intl.NumberFormat('vi-VN').format(amount) + ' ₫';
    }

    function formatDate(dateStr) {
        if (!dateStr) return { date: '', time: '' };
        const d = new Date(dateStr);
        const day = String(d.getDate()).padStart(2, '0');
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const year = d.getFullYear();
        const hours = String(d.getHours()).padStart(2, '0');
        const minutes = String(d.getMinutes()).padStart(2, '0');
        return {
            date: `${day}/${month}/${year}`,
            time: `${hours}:${minutes}`
        };
    }

    function getOrderStatusBadge(cs) {
        if (!cs) {
            return `<span class="text-[11px] text-[#737373]">Chưa có</span>`;
        }
        const id = Number(cs.id);
        let styleClass = 'border-amber-200 bg-amber-50 text-amber-800';
        let dotClass = 'bg-[#D97745]';

        if (id === 4 || id === 10) {
            styleClass = 'border-emerald-200 bg-emerald-50 text-emerald-700';
            dotClass = 'bg-emerald-500';
        } else if (id === 8 || id === 6) {
            styleClass = 'border-rose-200 bg-rose-50 text-rose-700';
            dotClass = 'bg-rose-500';
        } else if (id === 2 || id === 9 || id === 3) {
            styleClass = 'border-sky-200 bg-sky-50 text-sky-700';
            dotClass = 'bg-sky-500';
        } else if (id === 5 || id === 7) {
            styleClass = 'border-[#EAEAE7] bg-[#F5F5F2] text-[#171717]';
            dotClass = 'bg-[#171717]';
        }

        return `<span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold ${styleClass}">
            <span class="h-1.5 w-1.5 rounded-full ${dotClass}"></span>
            ${escapeHtml(cs.name)}
        </span>`;
    }

    function getPaymentBadge(isPaid) {
        if (isPaid) {
            return `<span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Đã TT
            </span>`;
        }
        return `<span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700">
            <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Chưa TT
        </span>`;
    }

    // Đọc URL parameters
    function syncInputsFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        const searchInput = document.getElementById('filter-search');
        const statusSelect = document.getElementById('filter-status');
        const fromInput = document.getElementById('filter-from');

        if (searchInput && urlParams.has('search')) searchInput.value = urlParams.get('search');
        if (statusSelect && urlParams.has('status')) statusSelect.value = urlParams.get('status');
        if (fromInput && urlParams.has('from')) fromInput.value = urlParams.get('from');
        if (urlParams.has('page')) currentPage = parseInt(urlParams.get('page')) || 1;
    }

    // Submit filter
    window.submitOrderFilter = function() {
        const search = document.getElementById('filter-search').value.trim();
        const status = document.getElementById('filter-status').value;
        const from = document.getElementById('filter-from').value;

        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (status) params.append('status', status);
        if (from) params.append('from', from);

        const queryStr = params.toString();
        const newUrl = queryStr ? `${window.location.pathname}?${queryStr}` : window.location.pathname;
        window.history.pushState({}, '', newUrl);

        currentPage = 1;
        fetchOrders(1);
    };

    // Load orders from API
    async function fetchOrders(page = 1) {
        const loadingState = document.getElementById('loading-state');
        const dataContainer = document.getElementById('order-data-container');
        const emptyState = document.getElementById('empty-state');
        const paginationContainer = document.getElementById('pagination-container');
        const tbody = document.getElementById('desktop-order-tbody');
        const mobileList = document.getElementById('mobile-order-list');

        if (loadingState) loadingState.classList.remove('hidden');
        if (dataContainer) dataContainer.classList.add('hidden');
        if (emptyState) emptyState.classList.add('hidden');
        if (paginationContainer) {
            paginationContainer.classList.add('hidden');
            paginationContainer.classList.remove('flex');
        }

        const search = document.getElementById('filter-search').value.trim();
        const status = document.getElementById('filter-status').value;
        const from = document.getElementById('filter-from').value;

        const params = new URLSearchParams({
            page: page,
            per_page: 10
        });
        if (search) params.append('search', search);
        if (status) params.append('status', status);
        if (from) params.append('from', from);

        try {
            const response = await fetch(`${API_URL}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const result = await response.json();

            if (loadingState) loadingState.classList.add('hidden');

            if (result.success && result.data && result.data.length > 0) {
                renderStats(result.stats);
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
                if (result.stats) renderStats(result.stats);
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
            showToast('error', 'Không thể kết nối đến máy chủ hoặc lỗi tải API đơn hàng.');
            console.error(error);
        }
    }

    // Render Stats
    function renderStats(stats) {
        if (!stats) return;
        if (document.getElementById('stat-total')) document.getElementById('stat-total').textContent = new Intl.NumberFormat().format(stats.total || 0);
        if (document.getElementById('stat-pending')) document.getElementById('stat-pending').textContent = new Intl.NumberFormat().format(stats.pending || 0);
        if (document.getElementById('stat-shipping')) document.getElementById('stat-shipping').textContent = new Intl.NumberFormat().format(stats.shipping || 0);
        if (document.getElementById('stat-done')) document.getElementById('stat-done').textContent = new Intl.NumberFormat().format(stats.done || 0);
        if (document.getElementById('stat-cancelled')) document.getElementById('stat-cancelled').textContent = new Intl.NumberFormat().format(stats.cancelled || 0);
    }

    // Render Desktop Table
    function renderDesktopTable(orders) {
        const tbody = document.getElementById('desktop-order-tbody');
        if (!tbody) return;

        tbody.innerHTML = orders.map(order => {
            const statusBadge = getOrderStatusBadge(order.current_status);
            const paidBadge = getPaymentBadge(order.is_paid);

            const discountHtml = order.discount_amount > 0
                ? `<p class="text-[11px] text-[#737373]">-${formatPrice(order.discount_amount)}</p>`
                : '';

            const dateInfo = formatDate(order.created_at);

            return `
                <tr class="transition hover:bg-[#FAFAF8]">
                    <td class="whitespace-nowrap px-5 py-3.5">
                        <a href="/admin/orders/${order.id}" class="font-bold text-[#D97745] hover:underline">
                            #${escapeHtml(order.code)}
                        </a>
                    </td>
                    <td class="px-5 py-3.5">
                        <div>
                            <p class="font-semibold text-[#171717]">${escapeHtml(order.fullname || 'Khách vãng lai')}</p>
                            <p class="text-[11px] text-[#737373]">${escapeHtml(order.email || '')}</p>
                            <p class="text-[11px] text-[#737373]">${escapeHtml(order.phone_number || '')}</p>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5">${statusBadge}</td>
                    <td class="whitespace-nowrap px-5 py-3.5">
                        <div class="flex items-center gap-1.5">${paidBadge}</div>
                        <p class="mt-1 text-[11px] text-[#737373]">${escapeHtml(order.payment_name || 'N/A')}</p>
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5">
                        <p class="font-bold text-[#171717]">${formatPrice(order.grand_total)}</p>
                        ${discountHtml}
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5 text-[11px] text-[#737373]">
                        ${dateInfo.date}<br>
                        <span>${dateInfo.time}</span>
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5 text-right">
                        <a href="/admin/orders/${order.id}"
                           class="inline-flex items-center gap-1.5 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-1.5 text-[11px] font-semibold text-[#171717] transition hover:bg-[#FAFAF8]">
                            <span>Chi tiết</span>
                            <i data-lucide="eye" class="h-3.5 w-3.5 text-[#737373]"></i>
                        </a>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Render Mobile Cards
    function renderMobileList(orders) {
        const container = document.getElementById('mobile-order-list');
        if (!container) return;

        container.innerHTML = orders.map(order => {
            const statusBadge = getOrderStatusBadge(order.current_status);
            const paidBadge = getPaymentBadge(order.is_paid);

            const discountHtml = order.discount_amount > 0
                ? `<p class="mt-0.5 text-[10px] text-[#737373]">-${formatPrice(order.discount_amount)}</p>`
                : '';

            const dateInfo = formatDate(order.created_at);

            return `
                <div class="w-full overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
                    <!-- Header -->
                    <div class="mb-3.5 flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#737373]">Mã đơn hàng</p>
                            <a href="/admin/orders/${order.id}" class="mt-0.5 inline-block text-sm font-bold text-[#D97745] hover:underline">
                                #${escapeHtml(order.code)}
                            </a>
                            <div class="mt-0.5 text-[10px] text-[#737373]">
                                ${dateInfo.date} <span class="mx-1">•</span> ${dateInfo.time}
                            </div>
                        </div>
                        <div class="shrink-0">
                            ${statusBadge}
                        </div>
                    </div>

                    <!-- Info Grid -->
                    <div class="grid grid-cols-1 gap-3 border-t border-[#EAEAE7] pt-3.5">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#737373]">Khách hàng</p>
                            <p class="mt-1 truncate text-xs font-semibold text-[#171717]">${escapeHtml(order.fullname || 'Khách vãng lai')}</p>
                            <div class="mt-0.5 flex flex-wrap gap-2 text-[11px] text-[#737373]">
                                <span>${escapeHtml(order.phone_number || '')}</span>
                                <span>${escapeHtml(order.email || '')}</span>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] p-2.5">
                            <div class="flex items-center gap-2">
                                ${paidBadge}
                                <span class="text-[11px] text-[#737373]">${escapeHtml(order.payment_name || 'N/A')}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] p-3">
                            <p class="text-xs font-semibold text-[#737373]">Tổng tiền</p>
                            <div class="text-right">
                                <p class="text-base font-bold leading-none text-[#D97745]">${formatPrice(order.grand_total)}</p>
                                ${discountHtml}
                            </div>
                        </div>
                    </div>

                    <!-- Action -->
                    <div class="mt-3.5 border-t border-[#EAEAE7] pt-3">
                        <a href="/admin/orders/${order.id}" 
                           class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] py-2 text-xs font-semibold text-[#171717] transition hover:bg-[#FAFAF8]">
                            <span>Xem chi tiết</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#737373]"></i>
                        </a>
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
            <div class="text-center text-[#737373] sm:text-left">
                Hiển thị <span class="font-semibold text-[#171717]">${from}-${to}</span> trong tổng số <span class="font-semibold text-[#171717]">${total}</span> đơn hàng
            </div>
            <div class="flex items-center gap-1">
        `;

        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page - 1})" class="flex h-7 w-7 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]">
                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                </button>
            `;
        }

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
        fetchOrders(page);
    };

    // Reset filter
    document.getElementById('btn-reset-filter').addEventListener('click', function() {
        document.getElementById('filter-search').value = '';
        document.getElementById('filter-status').value = '';
        document.getElementById('filter-from').value = '';
        window.history.pushState({}, '', window.location.pathname);
        currentPage = 1;
        fetchOrders(1);
    });

    // Handle back/forward
    window.addEventListener('popstate', function() {
        syncInputsFromUrl();
        fetchOrders(currentPage);
    });

    // Init
    syncInputsFromUrl();
    fetchOrders(currentPage);

    if (typeof window.initAdminSearchSuggest === 'function') {
        window.initAdminSearchSuggest({
            inputId: 'filter-search',
            apiUrl: "{{ url('/api/orders') }}",
            paramName: 'search',
            headerTitle: 'Gợi ý đơn hàng',
            mapItem: (o) => ({
                title: `#${o.code} - ${o.fullname || 'Khách lẻ'}`,
                subtitle: `${o.phone_number || ''} ${o.current_status?.name ? '• ' + o.current_status.name : ''}`.trim(),
                icon: 'shopping-bag',
                rightText: new Intl.NumberFormat('vi-VN').format(o.grand_total || o.total_amount || 0) + ' đ',
                fillValue: o.code
            }),
            onSelect: () => window.submitOrderFilter()
        });
    }
})();
</script>
@endsection