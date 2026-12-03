@extends('layouts.admin')

@section('title', 'Thùng rác - Quản lý khách hàng')
@section('page_title', 'Thùng rác - Khách hàng đã xóa')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Thùng rác khách hàng</h2>
            <p class="text-sm text-slate-500">Khôi phục lại tài khoản hoặc xóa vĩnh viễn khỏi hệ thống qua RESTful API</p>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Danh sách khách hàng
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Search Bar -->
    <div class="w-full rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4">
        <form id="trash-filter-form" onsubmit="event.preventDefault(); window.submitTrashFilter();" class="flex gap-2">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </span>
                <input type="text" id="trash-search" placeholder="Tìm theo tên, email, số điện thoại..."
                    class="w-full pl-9 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
            </div>
            <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                <i data-lucide="search" class="w-3.5 h-3.5"></i> Tìm
            </button>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-slate-400">
        <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải thùng rác...</span>
    </div>

    <!-- Table Container -->
    <div id="trash-data-container" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="p-4">ID</th>
                        <th class="p-4">Người dùng</th>
                        <th class="p-4">Email / SĐT</th>
                        <th class="p-4">Ngày xóa</th>
                        <th class="p-4 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody id="trash-tbody" class="divide-y divide-slate-100 text-xs text-slate-600">
                    <!-- Rendered via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-2xl border border-slate-100 bg-white p-12 text-center shadow-sm">
        <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
            <i data-lucide="trash-2" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-slate-700">Thùng rác trống</h4>
        <p class="text-xs text-slate-400 mt-1">Không có tài khoản khách hàng nào trong thùng rác.</p>
    </div>

    <!-- Pagination Container -->
    <div id="pagination-container" class="hidden rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
        <!-- Rendered via JS -->
    </div>
</div>

<script>
(function() {
    const API_TRASH_URL = "{{ url('/api/customers/trash') }}";
    const API_BASE_URL  = "{{ url('/api/customers') }}";
    const CSRF_TOKEN    = '{{ csrf_token() }}';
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

    window.submitTrashFilter = function() {
        currentPage = 1;
        fetchTrash(1);
    };

    async function fetchTrash(page = 1) {
        const loadingState = document.getElementById('loading-state');
        const dataContainer = document.getElementById('trash-data-container');
        const emptyState = document.getElementById('empty-state');
        const paginationContainer = document.getElementById('pagination-container');
        const tbody = document.getElementById('trash-tbody');

        if (loadingState) loadingState.classList.remove('hidden');
        if (dataContainer) dataContainer.classList.add('hidden');
        if (emptyState) emptyState.classList.add('hidden');
        if (paginationContainer) paginationContainer.classList.add('hidden');

        const search = document.getElementById('trash-search').value.trim();
        const params = new URLSearchParams({ page: page, per_page: 10 });
        if (search) params.append('search', search);

        try {
            const res = await fetch(`${API_TRASH_URL}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();

            if (loadingState) loadingState.classList.add('hidden');

            if (json.success && json.data && json.data.length > 0) {
                renderTable(json.data);
                renderPagination(json.meta);
                if (dataContainer) dataContainer.classList.remove('hidden');
                if (paginationContainer) paginationContainer.classList.remove('hidden');
                if (emptyState) emptyState.classList.add('hidden');
            } else {
                if (tbody) tbody.innerHTML = '';
                if (dataContainer) dataContainer.classList.add('hidden');
                if (paginationContainer) paginationContainer.classList.add('hidden');
                if (emptyState) emptyState.classList.remove('hidden');
            }
            if (window.lucide) lucide.createIcons();
        } catch (err) {
            if (loadingState) loadingState.classList.add('hidden');
            if (tbody) tbody.innerHTML = '';
            if (dataContainer) dataContainer.classList.add('hidden');
            if (emptyState) emptyState.classList.remove('hidden');
            showToast('error', 'Không thể kết nối đến máy chủ.');
        }
    }

    function renderTable(customers) {
        const tbody = document.getElementById('trash-tbody');
        if (!tbody) return;

        tbody.innerHTML = customers.map(u => {
            const avatarHtml = u.avatar_url
                ? `<img src="${u.avatar_url}" alt="${escapeHtml(u.fullname)}" class="w-9 h-9 rounded-full object-cover border border-slate-200" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="w-9 h-9 rounded-full bg-slate-200 text-slate-600 font-black hidden items-center justify-center text-xs uppercase">${escapeHtml((u.fullname || u.email || 'K').substr(0,1))}</div>`
                : `<div class="w-9 h-9 rounded-full bg-slate-200 text-slate-600 font-black flex items-center justify-center text-xs uppercase">${escapeHtml((u.fullname || u.email || 'K').substr(0,1))}</div>`;

            return `
                <tr class="hover:bg-slate-50/50 transition" id="trash-row-${u.id}">
                    <td class="p-4 font-mono text-slate-400">#${u.id}</td>
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            ${avatarHtml}
                            <span class="font-bold text-slate-900">${escapeHtml(u.fullname || 'Chưa đặt tên')}</span>
                        </div>
                    </td>
                    <td class="p-4">
                        <p class="font-medium text-slate-800">${escapeHtml(u.email)}</p>
                        <p class="text-[11px] text-slate-400">${escapeHtml(u.phone_number || 'N/A')}</p>
                    </td>
                    <td class="p-4 text-slate-400 text-[11px]">${u.deleted_at ? new Date(u.deleted_at).toLocaleString('vi-VN') : 'N/A'}</td>
                    <td class="p-4 text-right space-x-2">
                        <button type="button" onclick="window.restoreCustomer(${u.id})" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg text-xs font-bold transition inline-flex items-center gap-1">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Khôi phục
                        </button>
                        <button type="button" onclick="window.forceDeleteCustomer(${u.id})" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-bold transition inline-flex items-center gap-1">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Xóa vĩnh viễn
                        </button>
                    </td>
                </tr>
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
        const from = meta.from || ((currentPage - 1) * (per_page || 10) + 1);
        const to = meta.to || Math.min(currentPage * (per_page || 10), total);

        let paginationHtml = `
            <div class="text-slate-500 text-center sm:text-left">
                Hiển thị từ <span class="font-bold text-slate-700">${from}</span> đến <span class="font-bold text-slate-700">${to}</span> trong tổng số <span class="font-bold text-slate-700">${total}</span> tài khoản đã xóa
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
        fetchTrash(page);
    };

    window.restoreCustomer = async function(id) {
        try {
            const res = await fetch(`${API_BASE_URL}/${id}/restore`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message);
                fetchTrash(currentPage);
            } else {
                showToast('error', json.message || 'Không thể khôi phục tài khoản.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối khi khôi phục tài khoản.');
        }
    };

    window.forceDeleteCustomer = async function(id) {
        if (!confirm('Bạn có CHẮC CHẮN muốn XÓA VĨNH VIỄN tài khoản này? Hành động này KHÔNG THỂ khôi phục!')) return;

        try {
            const res = await fetch(`${API_BASE_URL}/${id}/force`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message);
                fetchTrash(currentPage);
            } else {
                showToast('error', json.message || 'Không thể xóa vĩnh viễn tài khoản.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối khi xóa vĩnh viễn.');
        }
    };

    fetchTrash(currentPage);
})();
</script>
@endsection
