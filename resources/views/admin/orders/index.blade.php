@extends('layouts.admin')

@section('title', 'Quản lý Đơn hàng - Veloce Admin')
@section('page_title', 'Quản lý Đơn hàng')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <div class="bg-indigo-50 p-2.5 rounded-xl shrink-0">
                <i data-lucide="shopping-bag" class="w-5 h-5 text-indigo-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-slate-400 font-medium truncate">Tổng đơn</p>
                <p id="stat-total" class="text-xl font-black text-slate-800">--</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <div class="bg-amber-50 p-2.5 rounded-xl shrink-0">
                <i data-lucide="clock" class="w-5 h-5 text-amber-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-slate-400 font-medium truncate">Chờ xác nhận</p>
                <p id="stat-pending" class="text-xl font-black text-slate-800">--</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <div class="bg-blue-50 p-2.5 rounded-xl shrink-0">
                <i data-lucide="truck" class="w-5 h-5 text-blue-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-slate-400 font-medium truncate">Đang giao</p>
                <p id="stat-shipping" class="text-xl font-black text-slate-800">--</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <div class="bg-emerald-50 p-2.5 rounded-xl shrink-0">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-slate-400 font-medium truncate">Thành công</p>
                <p id="stat-done" class="text-xl font-black text-slate-800">--</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <div class="bg-red-50 p-2.5 rounded-xl shrink-0">
                <i data-lucide="x-circle" class="w-5 h-5 text-red-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-slate-400 font-medium truncate">Đã hủy</p>
                <p id="stat-cancelled" class="text-xl font-black text-slate-800">--</p>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    {{-- Filter Bar --}}
    <div class="w-full rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4">
        <form id="order-filter-form" onsubmit="event.preventDefault(); window.submitOrderFilter();" class="grid grid-cols-1 gap-3 sm:grid-cols-4">
            <div class="relative min-w-0 sm:col-span-2">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" id="filter-search" name="search" value="{{ request('search') }}"
                    placeholder="Tìm mã đơn, tên, email, SĐT..."
                    class="w-full min-w-0 pl-9 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
            </div>

            <div class="min-w-0">
                <select id="filter-status" name="status" class="w-full min-w-0 px-3 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition bg-white">
                    <option value="">-- Tất cả trạng thái --</option>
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

            <div class="flex items-center gap-2">
                <input type="date" id="filter-from" name="from" value="{{ request('from') }}" title="Từ ngày"
                    class="flex-1 py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                <button type="submit" class="px-4 py-2.5 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-700 transition whitespace-nowrap shrink-0 flex items-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                    <span>Lọc</span>
                </button>
                <button type="button" id="btn-reset-filter" class="px-3 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-medium hover:bg-slate-200 transition shrink-0" title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-16 flex flex-col items-center justify-center text-slate-400">
        <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải đơn hàng từ API...</span>
    </div>

    <!-- DATA CONTAINER -->
    <div id="order-data-container" class="space-y-4 hidden">
        <!-- MOBILE CARDS -->
        <div id="mobile-order-list" class="space-y-4 md:hidden">
            <!-- Rendered via JS -->
        </div>

        {{-- DESKTOP TABLE --}}
        <div id="desktop-order-table-container" class="hidden bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[900px] text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <th class="p-4">Mã đơn hàng</th>
                            <th class="p-4">Khách hàng</th>
                            <th class="p-4">Trạng thái</th>
                            <th class="p-4">Thanh toán</th>
                            <th class="p-4">Tổng tiền</th>
                            <th class="p-4">Ngày đặt</th>
                            <th class="p-4 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-order-tbody" class="divide-y divide-slate-50 text-xs text-slate-600">
                        <!-- Rendered via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-2xl border border-slate-100 bg-white p-12 text-center shadow-sm">
        <div class="flex flex-col items-center gap-3 text-slate-400">
            <i data-lucide="package-x" class="w-12 h-12 opacity-30"></i>
            <h4 class="text-sm font-bold text-slate-700">Không có đơn hàng nào</h4>
            <p class="text-xs text-slate-400">Không tìm thấy đơn hàng phù hợp với điều kiện lọc hiện tại.</p>
        </div>
    </div>
    
    <!-- Pagination Container -->
    <div id="pagination-container" class="hidden rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs mt-4">
        <!-- Rendered via JS -->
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
        if (paginationContainer) paginationContainer.classList.add('hidden');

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
                if (paginationContainer) paginationContainer.classList.remove('hidden');
                if (emptyState) emptyState.classList.add('hidden');
            } else {
                if (result.stats) renderStats(result.stats);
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
            const cs = order.current_status;
            const csColor = cs && cs.color ? cs.color : { bg: 'bg-slate-100', text: 'text-slate-600', border: 'border-slate-200' };
            const statusBadge = cs
                ? `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border ${csColor.bg} ${csColor.text} ${csColor.border}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                    ${escapeHtml(cs.name)}
                   </span>`
                : `<span class="text-slate-300 text-[11px]">Chưa có</span>`;

            const paidBadge = order.is_paid
                ? `<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-50 text-emerald-700 rounded-full text-[11px] font-semibold">
                    <i data-lucide="check-circle" class="w-3 h-3"></i> Đã TT
                   </span>`
                : `<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-50 text-amber-700 rounded-full text-[11px] font-semibold">
                    <i data-lucide="clock" class="w-3 h-3"></i> Chưa TT
                   </span>`;

            const discountHtml = order.discount_amount > 0
                ? `<p class="text-emerald-600 text-[11px]">-${formatPrice(order.discount_amount)}</p>`
                : '';

            const dateInfo = formatDate(order.created_at);

            return `
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="p-4">
                        <a href="/admin/orders/${order.id}" class="font-black text-indigo-600 hover:text-indigo-800 transition">
                            #${escapeHtml(order.code)}
                        </a>
                    </td>
                    <td class="p-4">
                        <div>
                            <p class="font-semibold text-slate-800">${escapeHtml(order.fullname || 'Khách vãng lai')}</p>
                            <p class="text-slate-400 text-[11px]">${escapeHtml(order.email || '')}</p>
                            <p class="text-slate-400 text-[11px]">${escapeHtml(order.phone_number || '')}</p>
                        </div>
                    </td>
                    <td class="p-4">${statusBadge}</td>
                    <td class="p-4">
                        <div class="flex items-center gap-1.5">${paidBadge}</div>
                        <p class="text-slate-400 text-[11px] mt-0.5">${escapeHtml(order.payment_name || 'N/A')}</p>
                    </td>
                    <td class="p-4">
                        <p class="font-black text-slate-800">${formatPrice(order.grand_total)}</p>
                        ${discountHtml}
                    </td>
                    <td class="p-4 text-slate-400 text-[11px]">
                        ${dateInfo.date}<br>
                        <span class="text-slate-300">${dateInfo.time}</span>
                    </td>
                    <td class="p-4 text-right">
                        <a href="/admin/orders/${order.id}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-lg text-[11px] font-bold hover:bg-indigo-100 transition">
                            <i data-lucide="eye" class="w-3.5 h-3.5"></i> Chi tiết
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
            const cs = order.current_status;
            const csColor = cs && cs.color ? cs.color : { bg: 'bg-slate-100', text: 'text-slate-600', border: 'border-slate-200' };
            const statusBadge = cs
                ? `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold border ${csColor.bg} ${csColor.text} ${csColor.border}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                    ${escapeHtml(cs.name)}
                   </span>`
                : `<span class="text-slate-300 text-[10px] border border-slate-200 px-2 py-0.5 rounded-full">Chưa có</span>`;

            const paidBadge = order.is_paid
                ? `<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-50 text-emerald-700 rounded-full text-[10px] font-semibold">
                    <i data-lucide="check-circle" class="w-3 h-3"></i> Đã TT
                   </span>`
                : `<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-50 text-amber-700 rounded-full text-[10px] font-semibold">
                    <i data-lucide="clock" class="w-3 h-3"></i> Chưa TT
                   </span>`;

            const discountHtml = order.discount_amount > 0
                ? `<p class="text-emerald-600 text-[10px] mt-0.5">-${formatPrice(order.discount_amount)}</p>`
                : '';

            const dateInfo = formatDate(order.created_at);

            return `
                <div class="w-full overflow-hidden rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <!-- Header -->
                    <div class="flex justify-between items-start mb-4">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Mã đơn hàng</p>
                            <a href="/admin/orders/${order.id}" class="font-black text-indigo-600 hover:text-indigo-800 transition text-sm mt-0.5 inline-block">
                                #${escapeHtml(order.code)}
                            </a>
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                ${dateInfo.date} <span class="mx-1">•</span> ${dateInfo.time}
                            </div>
                        </div>
                        <div class="shrink-0 ml-2">
                            ${statusBadge}
                        </div>
                    </div>

                    <!-- Info Grid -->
                    <div class="grid grid-cols-2 gap-3 border-t border-slate-100 pt-4">
                        <div class="min-w-0 col-span-2">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Khách hàng</p>
                            <p class="mt-1 font-semibold text-slate-800 truncate">${escapeHtml(order.fullname || 'Khách vãng lai')}</p>
                            <div class="flex gap-2 text-[11px] text-slate-500 truncate mt-0.5">
                                <span class="truncate">${escapeHtml(order.phone_number || '')}</span>
                                <span class="truncate">${escapeHtml(order.email || '')}</span>
                            </div>
                        </div>
                        
                        <div class="min-w-0 col-span-2 flex items-center justify-between bg-slate-50 p-2 rounded-lg border border-slate-100">
                            <div class="flex items-center gap-1.5">
                                ${paidBadge}
                                <span class="text-slate-500 text-[11px]">${escapeHtml(order.payment_name || 'N/A')}</span>
                            </div>
                        </div>

                        <div class="min-w-0 col-span-2 flex justify-between items-center bg-indigo-50/50 p-3 rounded-xl border border-indigo-50">
                            <p class="text-[11px] font-bold text-indigo-900">Tổng tiền</p>
                            <div class="text-right">
                                <p class="font-black text-indigo-600 text-lg leading-none">${formatPrice(order.grand_total)}</p>
                                ${discountHtml}
                            </div>
                        </div>
                    </div>

                    <!-- Action -->
                    <div class="mt-4 flex items-center justify-end border-t border-slate-100 pt-3">
                        <a href="/admin/orders/${order.id}" 
                           class="inline-flex items-center gap-2 w-full justify-center py-2.5 bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 rounded-xl text-xs font-bold transition">
                            Xem chi tiết <i data-lucide="arrow-right" class="w-4 h-4"></i>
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
            return;
        }

        const lastPage = last_page || 1;
        const from = (currentPage - 1) * per_page + 1;
        const to = Math.min(currentPage * per_page, total);

        let paginationHtml = `
            <div class="text-slate-500 text-center sm:text-left">
                Hiển thị từ <span class="font-bold text-slate-700">${from}</span> đến <span class="font-bold text-slate-700">${to}</span> trong tổng số <span class="font-bold text-slate-700">${total}</span> đơn hàng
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
