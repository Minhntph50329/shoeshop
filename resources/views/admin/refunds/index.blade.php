@extends('layouts.admin')

@section('title', 'Quản lý Trả hàng & Hoàn tiền - Veloce Admin')
@section('page_title', 'Yêu cầu Trả hàng / Hoàn tiền')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <div class="bg-indigo-50 p-2.5 rounded-xl shrink-0">
                <i data-lucide="refresh-cw" class="w-5 h-5 text-indigo-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-slate-400 font-medium truncate">Tổng yêu cầu</p>
                <p id="stat-total" class="text-xl font-black text-slate-800">--</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <div class="bg-amber-50 p-2.5 rounded-xl shrink-0">
                <i data-lucide="clock" class="w-5 h-5 text-amber-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-slate-400 font-medium truncate">Chờ xử lý</p>
                <p id="stat-pending" class="text-xl font-black text-slate-800">--</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <div class="bg-blue-50 p-2.5 rounded-xl shrink-0">
                <i data-lucide="check" class="w-5 h-5 text-blue-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-slate-400 font-medium truncate">Đã duyệt</p>
                <p id="stat-approved" class="text-xl font-black text-slate-800">--</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <div class="bg-emerald-50 p-2.5 rounded-xl shrink-0">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-slate-400 font-medium truncate">Đã hoàn tiền</p>
                <p id="stat-completed" class="text-xl font-black text-slate-800">--</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
            <div class="bg-red-50 p-2.5 rounded-xl shrink-0">
                <i data-lucide="x-circle" class="w-5 h-5 text-red-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-slate-400 font-medium truncate">Đã từ chối</p>
                <p id="stat-rejected" class="text-xl font-black text-slate-800">--</p>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    {{-- Filter Bar --}}
    <div class="w-full rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4">
        <form id="refund-filter-form" onsubmit="event.preventDefault(); window.submitRefundFilter();" class="grid grid-cols-1 gap-3 sm:grid-cols-4">
            <div class="relative min-w-0 sm:col-span-2">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" id="filter-search" name="search" value="{{ request('search') }}"
                    placeholder="Tìm theo mã đơn hàng, tên khách hàng, email..."
                    class="w-full min-w-0 pl-9 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
            </div>

            <div class="min-w-0">
                <select id="filter-status" name="status" class="w-full min-w-0 px-3 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition bg-white">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Chờ trả hàng (Đã duyệt)</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Thành công (Đã hoàn tiền)</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Bị từ chối</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-700 transition flex items-center justify-center gap-1.5 shadow-sm">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                    <span>Lọc</span>
                </button>
                <button type="button" onclick="window.resetRefundFilter();" class="px-3 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-medium hover:bg-slate-200 transition shrink-0" title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-slate-400">
        <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải danh sách yêu cầu trả hàng...</span>
    </div>

    <!-- Data Container (Table & Mobile Cards) -->
    <div id="refund-data-container" class="space-y-4 hidden">
        <!-- MOBILE CARDS -->
        <div id="mobile-refund-list" class="space-y-4 md:hidden">
            <!-- Rendered via JS -->
        </div>

        {{-- DESKTOP TABLE --}}
        <div id="desktop-refund-table-container" class="hidden bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[900px] text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <th class="p-4">Mã Đơn hàng</th>
                            <th class="p-4">Khách hàng</th>
                            <th class="p-4">Ngân hàng</th>
                            <th class="p-4">Trạng thái yêu cầu</th>
                            <th class="p-4">Tổng tiền hoàn</th>
                            <th class="p-4 text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-refund-tbody" class="divide-y divide-slate-50 text-xs text-slate-700">
                        <!-- Rendered via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-2xl border border-slate-100 bg-white p-12 text-center shadow-sm">
        <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
            <i data-lucide="package-x" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-slate-700">Không có yêu cầu trả hàng nào</h4>
        <p class="text-xs text-slate-400 mt-1">Không tìm thấy yêu cầu trả hàng phù hợp với bộ lọc hiện tại.</p>
    </div>

    <!-- Pagination Container -->
    <div id="pagination-container" class="hidden rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
        <!-- Rendered via JS -->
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

    function renderDesktopTable(refunds) {
        const tbody = document.getElementById('desktop-refund-tbody');
        if (!tbody) return;

        tbody.innerHTML = refunds.map(r => {
            const colors = r.status_colors || { bg: 'bg-slate-100', text: 'text-slate-600', border: 'border-slate-200' };

            return `
                <tr class="hover:bg-slate-50/40 transition">
                    <td class="p-4 font-bold text-slate-800">
                        #${escapeHtml(r.order_code)}
                    </td>
                    <td class="p-4">
                        <div class="font-semibold text-slate-800">${escapeHtml(r.customer_name)}</div>
                        <div class="text-[10px] text-slate-400">${escapeHtml(r.customer_email)}</div>
                    </td>
                    <td class="p-4">
                        <div class="font-medium text-slate-800">${escapeHtml(r.bank_name)}</div>
                        <div class="text-[10px] text-slate-400">${escapeHtml(r.bank_account)} (${escapeHtml(r.user_bank_name)})</div>
                    </td>
                    <td class="p-4">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold border ${colors.bg} ${colors.text} ${colors.border}">
                            ${escapeHtml(r.status_label)}
                        </span>
                    </td>
                    <td class="p-4 font-black text-indigo-600">
                        ${formatPrice(r.total_amount)}
                    </td>
                    <td class="p-4 text-center">
                        <a href="/admin/refunds/${r.id}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 border border-slate-200 rounded-lg text-[10px] font-bold text-slate-600 hover:bg-slate-50 transition">
                            Chi tiết <i data-lucide="eye" class="w-3.5 h-3.5"></i>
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
            const colors = r.status_colors || { bg: 'bg-slate-100', text: 'text-slate-600', border: 'border-slate-200' };

            return `
                <div class="w-full overflow-hidden rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Mã đơn hàng</p>
                            <p class="font-bold text-slate-800 text-sm mt-0.5">#${escapeHtml(r.order_code)}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold border shrink-0 ${colors.bg} ${colors.text} ${colors.border}">
                            ${escapeHtml(r.status_label)}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 border-t border-slate-100 pt-4">
                        <div class="min-w-0 col-span-2">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Khách hàng</p>
                            <p class="mt-1 font-semibold text-slate-800 truncate">${escapeHtml(r.customer_name)}</p>
                            <p class="text-[11px] text-slate-400 truncate">${escapeHtml(r.customer_email)}</p>
                        </div>

                        <div class="min-w-0 col-span-2">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Ngân hàng hoàn tiền</p>
                            <div class="mt-1 bg-slate-50 p-2 rounded-lg border border-slate-100">
                                <p class="font-medium text-slate-800 text-xs">${escapeHtml(r.bank_name)}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">${escapeHtml(r.bank_account)}</p>
                                <p class="text-[11px] text-slate-500 italic">${escapeHtml(r.user_bank_name)}</p>
                            </div>
                        </div>

                        <div class="min-w-0 col-span-2 flex justify-between items-center bg-indigo-50/50 p-3 rounded-xl border border-indigo-50">
                            <p class="text-[11px] font-bold text-indigo-900">Tổng tiền hoàn</p>
                            <p class="font-black text-indigo-600 text-lg">${formatPrice(r.total_amount)}</p>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-end border-t border-slate-100 pt-3">
                        <a href="/admin/refunds/${r.id}"
                           class="inline-flex items-center gap-2 w-full justify-center py-2.5 bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 rounded-xl text-xs font-bold transition">
                            Xem chi tiết <i data-lucide="arrow-right" class="w-4 h-4"></i>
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
            return;
        }

        const lastPage = last_page || 1;
        const from = meta.from || ((currentPage - 1) * per_page + 1);
        const to = meta.to || Math.min(currentPage * per_page, total);

        let paginationHtml = `
            <div class="text-slate-500 text-center sm:text-left">
                Hiển thị từ <span class="font-bold text-slate-700">${from}</span> đến <span class="font-bold text-slate-700">${to}</span> trong tổng số <span class="font-bold text-slate-700">${total}</span> yêu cầu trả hàng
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
