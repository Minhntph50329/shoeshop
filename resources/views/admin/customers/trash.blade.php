@extends('layouts.admin')

@section('title', 'Thùng rác - Quản lý khách hàng')
@section('page_title', 'Thùng rác - Khách hàng đã xóa')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-neutral-900">Thùng rác khách hàng</h2>
            <p class="mt-1 text-sm text-neutral-500">Khôi phục lại tài khoản hoặc xóa vĩnh viễn khỏi hệ thống qua RESTful API</p>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-neutral-200 bg-white px-4 py-2.5 text-xs font-bold text-neutral-700 transition hover:bg-neutral-50">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Danh sách khách hàng
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="pointer-events-none fixed right-5 top-5 z-50 flex flex-col gap-2"></div>

    <!-- Search Bar -->
    <div class="w-full rounded-2xl border border-[#EAEAE7] bg-white p-3 shadow-sm sm:p-4">
        <form id="trash-filter-form" onsubmit="event.preventDefault(); window.submitTrashFilter();" class="flex gap-2">
            <div class="relative min-w-0 flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-neutral-400">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </span>
                <input type="text" id="trash-search" placeholder="Tìm theo tên, email, số điện thoại..."
                    class="w-full rounded-xl border border-neutral-200 bg-white py-2.5 pl-9 pr-4 text-xs text-neutral-800 transition placeholder:text-neutral-400 focus:border-[#D97745] focus:outline-none focus:ring-2 focus:ring-[#D97745]/15">
            </div>
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-[#171717] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-neutral-700">
                <i data-lucide="search" class="h-3.5 w-3.5"></i> Tìm
            </button>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="flex w-full flex-col items-center justify-center py-12 text-neutral-400">
        <div class="h-8 w-8 animate-spin rounded-full border-[3px] border-[#D97745] border-t-transparent"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải thùng rác...</span>
    </div>

    <!-- Table Container -->
    <div id="trash-data-container" class="hidden overflow-hidden rounded-2xl border border-[#EAEAE7] bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-xs font-bold uppercase tracking-wider text-neutral-500">
                        <th class="p-4">ID</th>
                        <th class="p-4">Người dùng</th>
                        <th class="p-4">Email / SĐT</th>
                        <th class="p-4">Ngày xóa</th>
                        <th class="p-4 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody id="trash-tbody" class="divide-y divide-[#EAEAE7] text-xs text-neutral-600">
                    <!-- Rendered via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-2xl border border-[#EAEAE7] bg-white p-12 text-center shadow-sm">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-neutral-100 text-neutral-400">
            <i data-lucide="trash-2" class="h-6 w-6"></i>
        </div>
        <h4 class="text-sm font-bold text-neutral-800">Thùng rác trống</h4>
        <p class="mt-1 text-xs text-neutral-400">Không có tài khoản khách hàng nào trong thùng rác.</p>
    </div>

    <!-- Pagination Container -->
    <div id="pagination-container" class="hidden flex flex-col items-center justify-between gap-3 rounded-2xl border border-[#EAEAE7] bg-white p-3 text-xs shadow-sm sm:flex-row sm:p-4">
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
        toast.className = `pointer-events-auto flex items-center gap-2.5 rounded-xl border px-4 py-3 text-xs font-semibold shadow-lg transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-neutral-50 border-neutral-200 text-neutral-800' : 'bg-[#FFF7F3] border-[#F1D2C3] text-[#A64F2B]'
        }`;
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        toast.innerHTML = `<i data-lucide="${iconName}" class="h-4 w-4 shrink-0"></i><span>${message}</span>`;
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
                ? `<img src="${u.avatar_url}" alt="${escapeHtml(u.fullname)}" class="h-9 w-9 rounded-full border border-neutral-200 object-cover" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="hidden h-9 w-9 items-center justify-center rounded-full bg-neutral-100 text-xs font-black uppercase text-neutral-600">${escapeHtml((u.fullname || u.email || 'K').substr(0,1))}</div>`
                : `<div class="flex h-9 w-9 items-center justify-center rounded-full bg-neutral-100 text-xs font-black uppercase text-neutral-600">${escapeHtml((u.fullname || u.email || 'K').substr(0,1))}</div>`;

            return `
                <tr class="transition hover:bg-[#FAFAF8]" id="trash-row-${u.id}">
                    <td class="p-4 font-mono text-neutral-400">#${u.id}</td>
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            ${avatarHtml}
                            <span class="font-bold text-neutral-900">${escapeHtml(u.fullname || 'Chưa đặt tên')}</span>
                        </div>
                    </td>
                    <td class="p-4">
                        <p class="font-medium text-neutral-800">${escapeHtml(u.email)}</p>
                        <p class="text-[11px] text-neutral-400">${escapeHtml(u.phone_number || 'N/A')}</p>
                    </td>
                    <td class="p-4 text-[11px] text-neutral-400">${u.deleted_at ? new Date(u.deleted_at).toLocaleString('vi-VN') : 'N/A'}</td>
                    <td class="space-x-2 p-4 text-right">
                        <button type="button" onclick="window.restoreCustomer(${u.id})" class="inline-flex items-center gap-1 rounded-lg border border-neutral-200 bg-white px-3 py-1.5 text-xs font-bold text-neutral-700 transition hover:border-[#D97745] hover:bg-[#FFF7F3] hover:text-[#B85D36]">
                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i> Khôi phục
                        </button>
                        <button type="button" onclick="window.forceDeleteCustomer(${u.id})" class="inline-flex items-center gap-1 rounded-lg bg-[#171717] px-3 py-1.5 text-xs font-bold text-white transition hover:bg-neutral-700">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i> Xóa vĩnh viễn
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
            <div class="text-center text-neutral-500 sm:text-left">
                Hiển thị từ <span class="font-bold text-neutral-800">${from}</span> đến <span class="font-bold text-neutral-800">${to}</span> trong tổng số <span class="font-bold text-neutral-800">${total}</span> tài khoản đã xóa
            </div>
            <div class="flex items-center gap-1">
        `;

        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.gotoPage(${current_page - 1})" class="rounded-lg border border-neutral-200 p-2 text-neutral-600 transition hover:bg-neutral-50">
                    <i data-lucide="chevron-left" class="h-4 w-4"></i>
                </button>
            `;
        }

        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page) {
                    paginationHtml += `<span class="rounded-lg bg-[#171717] px-3 py-1.5 font-bold text-white">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.gotoPage(${i})" class="rounded-lg border border-neutral-200 px-3 py-1.5 font-medium text-neutral-600 transition hover:bg-neutral-50">${i}</button>`;
                }
            } else if (i === current_page - 2 || i === current_page + 2) {
                paginationHtml += `<span class="px-2 py-1 text-neutral-400">...</span>`;
            }
        }

        if (current_page < last_page) {
            paginationHtml += `
                <button type="button" onclick="window.gotoPage(${current_page + 1})" class="rounded-lg border border-neutral-200 p-2 text-neutral-600 transition hover:bg-neutral-50">
                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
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
