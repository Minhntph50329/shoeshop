@extends('layouts.admin')

@section('title', 'Quản lý khách hàng - Veloce Admin')
@section('page_title', 'Danh sách khách hàng')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">

    <!-- Header Actions -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <h2 class="text-xl font-bold text-slate-800">Quản lý khách hàng</h2>
            <p class="mt-1 text-sm leading-5 text-slate-500">
                Danh sách tài khoản khách hàng, trạng thái hoạt động và lịch sử giao dịch
            </p>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
            <a href="{{ route('admin.customers.trash') }}"
               class="flex min-w-0 items-center justify-center gap-2 rounded-xl bg-slate-100 px-3 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-200 sm:px-4">
                <i data-lucide="trash-2" class="h-4 w-4 shrink-0 text-slate-500"></i>
                <span>Thùng rác</span>
            </a>

            <a href="{{ route('admin.customers.create') }}"
               class="flex min-w-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-3 py-2.5 text-xs font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700 sm:px-4">
                <i data-lucide="user-plus" class="h-4 w-4 shrink-0"></i>
                <span>Thêm khách hàng</span>
            </a>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Filter & Search Bar -->
    <div class="w-full rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4">
        <form id="customer-filter-form"
              onsubmit="event.preventDefault(); window.submitCustomerFilter();"
              class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:grid-cols-4">

            <div class="relative min-w-0 sm:col-span-2 lg:col-span-2">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </span>
                <input type="text"
                       id="filter-search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Tìm khách hàng theo tên, email, số điện thoại..."
                       class="w-full min-w-0 rounded-xl border border-slate-200 py-2.5 pl-9 pr-4 text-xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            <div class="min-w-0">
                <select id="filter-status"
                        name="status"
                        class="w-full min-w-0 rounded-xl border border-slate-200 px-3 py-2.5 text-xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 bg-white">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                        Hoạt động
                    </option>
                    <option value="locked" {{ request('status') == 'locked' ? 'selected' : '' }}>
                        Đã khóa
                    </option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="flex-1 rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-slate-800 flex items-center justify-center gap-1.5 shadow-sm">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                    <span>Lọc</span>
                </button>
                <button type="button"
                        id="btn-reset-filter"
                        onclick="window.resetCustomerFilter();"
                        class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition shrink-0"
                        title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-slate-400">
        <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải danh sách khách hàng...</span>
    </div>

    <!-- Data Container (Table & Mobile Cards) -->
    <div id="customer-data-container" class="space-y-4 hidden">
        <!-- =========================
             MOBILE: CUSTOMER CARDS
             ========================= -->
        <div id="mobile-customer-list" class="space-y-3 md:hidden">
            <!-- Rendered via JS -->
        </div>

        <!-- =========================
             DESKTOP/TABLET: DATA TABLE
             ========================= -->
        <div id="desktop-customer-table-container" class="hidden overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/80 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="p-4">Khách hàng</th>
                            <th class="p-4">Số điện thoại</th>
                            <th class="p-4">Đơn hàng</th>
                            <th class="p-4">Trạng thái</th>
                            <th class="p-4">Ngày tham gia</th>
                            <th class="p-4 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-customer-tbody" class="divide-y divide-slate-100 text-xs text-slate-600">
                        <!-- Rendered via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-2xl border border-slate-100 bg-white p-12 text-center shadow-sm">
        <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
            <i data-lucide="users" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-slate-700">Chưa có khách hàng nào</h4>
        <p class="text-xs text-slate-400 mt-1">Không tìm thấy khách hàng phù hợp với tiêu chí lọc.</p>
    </div>

    <!-- Pagination Container -->
    <div id="pagination-container" class="hidden rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
        <!-- Rendered via JS -->
    </div>

</div>

<script>
(function() {
    const API_URL = "{{ url('/api/customers') }}";
    const CSRF_TOKEN = '{{ csrf_token() }}';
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

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/[&<>"']/g, function(m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
        });
    }

    function formatPrice(amount) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount || 0);
    }

    // Lấy params ban đầu từ URL
    function initFiltersFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        const searchInput = document.getElementById('filter-search');
        const statusSelect = document.getElementById('filter-status');
        if (searchInput && urlParams.has('search')) searchInput.value = urlParams.get('search');
        if (statusSelect && urlParams.has('status')) statusSelect.value = urlParams.get('status');
        if (urlParams.has('page')) currentPage = parseInt(urlParams.get('page')) || 1;
    }

    window.submitCustomerFilter = function() {
        const search = document.getElementById('filter-search').value.trim();
        const status = document.getElementById('filter-status').value;

        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (status) params.append('status', status);

        const queryStr = params.toString();
        const newUrl = queryStr ? `${window.location.pathname}?${queryStr}` : window.location.pathname;
        window.history.pushState({}, '', newUrl);

        currentPage = 1;
        fetchCustomers(1);
    };

    window.resetCustomerFilter = function() {
        document.getElementById('filter-search').value = '';
        document.getElementById('filter-status').value = '';
        window.history.pushState({}, '', window.location.pathname);
        currentPage = 1;
        fetchCustomers(1);
    };

    // Tải danh sách khách hàng từ API
    async function fetchCustomers(page = 1) {
        const loadingState = document.getElementById('loading-state');
        const dataContainer = document.getElementById('customer-data-container');
        const emptyState = document.getElementById('empty-state');
        const paginationContainer = document.getElementById('pagination-container');
        const tbody = document.getElementById('desktop-customer-tbody');
        const mobileList = document.getElementById('mobile-customer-list');

        if (loadingState) loadingState.classList.remove('hidden');
        if (dataContainer) dataContainer.classList.add('hidden');
        if (emptyState) emptyState.classList.add('hidden');
        if (paginationContainer) paginationContainer.classList.add('hidden');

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

            if (json.success && json.data && json.data.length > 0) {
                renderDesktopTable(json.data);
                renderMobileList(json.data);
                renderPagination(json.meta);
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
        } catch (err) {
            if (loadingState) loadingState.classList.add('hidden');
            if (tbody) tbody.innerHTML = '';
            if (mobileList) mobileList.innerHTML = '';
            if (dataContainer) dataContainer.classList.add('hidden');
            if (paginationContainer) paginationContainer.classList.add('hidden');
            if (emptyState) emptyState.classList.remove('hidden');
            showToast('error', 'Không thể kết nối đến máy chủ.');
            console.error(err);
        }
    }

    // Render bảng Desktop
    function renderDesktopTable(customers) {
        const tbody = document.getElementById('desktop-customer-tbody');
        if (!tbody) return;

        tbody.innerHTML = customers.map(u => {
            const avatarHtml = u.avatar_url
                ? `<img src="${u.avatar_url}" alt="${escapeHtml(u.fullname)}" class="h-10 w-10 shrink-0 rounded-full border border-slate-200 object-cover" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="h-10 w-10 shrink-0 rounded-full bg-indigo-100 text-sm font-black uppercase text-indigo-600 hidden items-center justify-center">${escapeHtml((u.fullname || u.email || 'K').substr(0,1))}</div>`
                : `<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-black uppercase text-indigo-600">${escapeHtml((u.fullname || u.email || 'K').substr(0,1))}</div>`;

            const statusBadge = u.status === 'active'
                ? `<span class="inline-flex items-center gap-1 rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-500"></span> Hoạt động
                   </span>`
                : `<span class="inline-flex items-center gap-1 rounded-full border border-rose-100 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700" title="${escapeHtml(u.reason_lock || 'Đã khóa')}">
                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-rose-500"></span> Đã khóa
                   </span>`;

            const lockBtnIcon = u.status === 'active' ? 'lock' : 'unlock';
            const lockBtnTitle = u.status === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản';
            const lockBtnHover = u.status === 'active' ? 'hover:bg-rose-50 hover:text-rose-600' : 'hover:bg-emerald-50 hover:text-emerald-600';

            const ordersInfo = u.orders_count > 0
                ? `<span class="font-bold text-indigo-600">${u.orders_count} đơn</span> <span class="text-slate-400">(${formatPrice(u.total_spent)})</span>`
                : `<span class="text-slate-400">0 đơn</span>`;

            return `
                <tr class="transition hover:bg-slate-50/50" id="customer-row-${u.id}">
                    <td class="p-4">
                        <div class="flex min-w-[230px] items-center gap-3">
                            ${avatarHtml}
                            <div class="min-w-0">
                                <h4 class="max-w-[240px] truncate font-bold text-slate-900">${escapeHtml(u.fullname || 'Chưa cập nhật')}</h4>
                                <p class="max-w-[240px] break-all text-[11px] text-slate-400">${escapeHtml(u.email)}</p>
                            </div>
                        </div>
                    </td>
                    <td class="whitespace-nowrap p-4 font-medium text-slate-700">${escapeHtml(u.phone_number || 'N/A')}</td>
                    <td class="whitespace-nowrap p-4 text-[11px]">${ordersInfo}</td>
                    <td class="whitespace-nowrap p-4" id="status-cell-${u.id}">${statusBadge}</td>
                    <td class="whitespace-nowrap p-4 text-[11px] text-slate-400">${u.created_at_fmt || 'N/A'}</td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="/admin/customers/${u.id}" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-indigo-50 hover:text-indigo-600" title="Xem chi tiết">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </a>
                            <a href="/admin/customers/${u.id}/edit" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-amber-50 hover:text-amber-600" title="Chỉnh sửa">
                                <i data-lucide="edit-3" class="h-4 w-4"></i>
                            </a>
                            <button type="button" onclick="window.toggleCustomerStatus(${u.id}, '${u.status}')" class="rounded-lg p-1.5 text-slate-500 transition ${lockBtnHover}" title="${lockBtnTitle}" id="toggle-btn-${u.id}">
                                <i data-lucide="${lockBtnIcon}" class="h-4 w-4"></i>
                            </button>
                            <button type="button" onclick="window.deleteCustomer(${u.id})" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Xóa mềm (vào thùng rác)">
                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Render danh sách Mobile
    function renderMobileList(customers) {
        const mobileList = document.getElementById('mobile-customer-list');
        if (!mobileList) return;

        mobileList.innerHTML = customers.map(u => {
            const avatarHtml = u.avatar_url
                ? `<img src="${u.avatar_url}" alt="${escapeHtml(u.fullname)}" class="h-11 w-11 shrink-0 rounded-full border border-slate-200 object-cover" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="h-11 w-11 shrink-0 rounded-full bg-indigo-100 text-sm font-black uppercase text-indigo-600 hidden items-center justify-center">${escapeHtml((u.fullname || u.email || 'K').substr(0,1))}</div>`
                : `<div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-black uppercase text-indigo-600">${escapeHtml((u.fullname || u.email || 'K').substr(0,1))}</div>`;

            const statusBadge = u.status === 'active'
                ? `<span class="inline-flex items-center gap-1 rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-500"></span> Hoạt động
                   </span>`
                : `<span class="inline-flex max-w-full items-center gap-1 rounded-full border border-rose-100 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700" title="${escapeHtml(u.reason_lock || 'Đã khóa')}">
                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-rose-500"></span> Đã khóa
                   </span>`;

            const lockBtnIcon = u.status === 'active' ? 'lock' : 'unlock';
            const lockBtnTitle = u.status === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản';
            const lockBtnHover = u.status === 'active' ? 'hover:bg-rose-50 hover:text-rose-600' : 'hover:bg-emerald-50 hover:text-emerald-600';

            return `
                <div class="w-full overflow-hidden rounded-2xl border border-slate-100 bg-white p-4 shadow-sm" id="customer-card-${u.id}">
                    <div class="flex min-w-0 items-start gap-3">
                        ${avatarHtml}
                        <div class="min-w-0 flex-1">
                            <h4 class="truncate text-sm font-bold text-slate-900">${escapeHtml(u.fullname || 'Chưa cập nhật')}</h4>
                            <p class="mt-0.5 break-all text-[11px] leading-4 text-slate-400">${escapeHtml(u.email)}</p>
                        </div>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Số điện thoại</p>
                            <p class="mt-1 truncate text-xs font-semibold text-slate-700">${escapeHtml(u.phone_number || 'N/A')}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Đơn hàng</p>
                            <p class="mt-1 truncate text-xs font-semibold text-slate-700">${u.orders_count || 0} đơn</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Ngày tham gia</p>
                            <p class="mt-1 truncate text-xs font-semibold text-slate-700">${u.created_at_fmt || 'N/A'}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Trạng thái</p>
                            <div class="mt-1" id="mobile-status-${u.id}">${statusBadge}</div>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                        <a href="/admin/customers/${u.id}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-indigo-50 hover:text-indigo-600" title="Xem chi tiết">
                            <i data-lucide="eye" class="h-4 w-4"></i>
                        </a>
                        <a href="/admin/customers/${u.id}/edit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-amber-50 hover:text-amber-600" title="Chỉnh sửa">
                            <i data-lucide="edit-3" class="h-4 w-4"></i>
                        </a>
                        <button type="button" onclick="window.toggleCustomerStatus(${u.id}, '${u.status}')" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition ${lockBtnHover}" title="${lockBtnTitle}">
                            <i data-lucide="${lockBtnIcon}" class="h-4 w-4"></i>
                        </button>
                        <button type="button" onclick="window.deleteCustomer(${u.id})" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Xóa mềm">
                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    // Render Phân trang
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
        const from = meta.from || ((currentPage - 1) * per_page + 1);
        const to = meta.to || Math.min(currentPage * per_page, total);

        let paginationHtml = `
            <div class="text-slate-500 text-center sm:text-left">
                Hiển thị từ <span class="font-bold text-slate-700">${from}</span> đến <span class="font-bold text-slate-700">${to}</span> trong tổng số <span class="font-bold text-slate-700">${total}</span> khách hàng
            </div>
            <div class="flex items-center gap-1">
        `;

        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.gotoPage(${current_page - 1})" class="p-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-slate-600">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
            `;
        }

        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page) {
                    paginationHtml += `<span class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg font-bold">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.gotoPage(${i})" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50 transition font-medium text-slate-600">${i}</button>`;
                }
            } else if (i === current_page - 2 || i === current_page + 2) {
                paginationHtml += `<span class="px-2 py-1 text-slate-400">...</span>`;
            }
        }

        if (current_page < last_page) {
            paginationHtml += `
                <button type="button" onclick="window.gotoPage(${current_page + 1})" class="p-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-slate-600">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </button>
            `;
        }

        paginationHtml += `</div>`;
        container.innerHTML = paginationHtml;
        container.classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    }

    window.gotoPage = window.goToPage = function(page) {
        currentPage = page;
        const url = new URL(window.location);
        url.searchParams.set('page', page);
        window.history.pushState({}, '', url);
        fetchCustomers(page);
    };

    // Khóa / Mở khóa tài khoản qua API
    window.toggleCustomerStatus = async function(id, currentStatus) {
        let reason = null;
        if (currentStatus === 'active') {
            reason = prompt('Nhập lý do khóa tài khoản (tuỳ chọn):', 'Vi phạm quy định của hệ thống.');
            if (reason === null) return; // Nhấn Hủy prompt
        } else {
            if (!confirm('Bạn có chắc muốn mở khóa cho tài khoản này?')) return;
        }

        try {
            const res = await fetch(`${API_URL}/${id}/toggle-status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({
                    reason_lock: reason
                })
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message);
                fetchCustomers(currentPage);
            } else {
                showToast('error', json.message || 'Không thể đổi trạng thái tài khoản.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối đến máy chủ.');
        }
    };

    // Xóa mềm tài khoản vào thùng rác qua API
    window.deleteCustomer = async function(id) {
        if (!confirm('Bạn có chắc chắn muốn chuyển tài khoản này vào thùng rác?')) return;

        try {
            const res = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message);
                fetchCustomers(currentPage);
            } else {
                showToast('error', json.message || 'Không thể xóa tài khoản.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối khi xóa tài khoản.');
        }
    };

    // Khởi chạy
    initFiltersFromUrl();
    fetchCustomers(currentPage);

    if (typeof window.initAdminSearchSuggest === 'function') {
        window.initAdminSearchSuggest({
            inputId: 'filter-search',
            apiUrl: "{{ url('/api/customers') }}",
            paramName: 'search',
            headerTitle: 'Gợi ý khách hàng',
            mapItem: (u) => ({
                title: u.fullname || u.email,
                subtitle: `${u.email || ''} ${u.phone_number ? '• ' + u.phone_number : ''}`.trim(),
                image: u.avatar_url,
                icon: 'user',
                badge: u.status_label,
                badgeClass: u.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700',
                fillValue: u.fullname || u.email
            }),
            onSelect: () => window.submitCustomerFilter()
        });
    }
})();
</script>
@endsection
