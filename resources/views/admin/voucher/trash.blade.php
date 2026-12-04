@extends('layouts.admin')

@section('title', 'Thùng rác - Quản lý Mã giảm giá')
@section('page_title', 'Thùng rác - Mã giảm giá đã xóa')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">
    <!-- Header Actions -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-widest text-[#D97745]">VELOCE / MARKETING</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-[#171717]">Thùng rác Mã giảm giá</h2>
            <p class="mt-1 text-xs text-[#737373]">Khôi phục hoặc xóa vĩnh viễn các Voucher trong thùng rác qua RESTful API.</p>
        </div>
        <a href="{{ route('admin.voucher.index') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-4 py-2 text-xs font-medium text-[#171717] transition hover:bg-[#FAFAF8] self-start sm:self-auto shrink-0">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5 text-[#737373]"></i>
            <span>Danh sách Voucher</span>
        </a>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="pointer-events-none fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="flex w-full flex-col items-center justify-center rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] py-14 text-[#737373]">
        <div class="h-6 w-6 animate-spin rounded-full border-2 border-[#D97745] border-t-transparent"></div>
        <span class="mt-3 text-xs font-medium">Đang tải danh sách thùng rác...</span>
    </div>

    <!-- DATA CONTAINER + INTEGRATED PAGINATION -->
    <div id="trash-data-container" class="hidden overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF]">
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[700px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[11px] font-semibold uppercase tracking-wider text-[#737373]">
                        <th class="px-5 py-3.5">Mã Voucher</th>
                        <th class="px-5 py-3.5">Tiêu đề / Giảm giá</th>
                        <th class="px-5 py-3.5">Ngày xóa</th>
                        <th class="px-5 py-3.5 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody id="trash-tbody" class="divide-y divide-[#EAEAE7] text-xs text-[#171717]">
                    <!-- Rendered via JS -->
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div id="pagination-container" class="hidden flex flex-col items-center justify-between gap-3 border-t border-[#EAEAE7] bg-[#FAFAF8] px-5 py-3 text-xs sm:flex-row">
            <!-- Rendered via JS -->
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-12 text-center">
        <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] text-[#737373]">
            <i data-lucide="trash-2" class="h-5 w-5"></i>
        </div>
        <h4 class="text-sm font-semibold text-[#171717]">Thùng rác trống</h4>
        <p class="mt-1 text-xs text-[#737373]">Không có mã giảm giá nào đang nằm trong thùng rác.</p>
    </div>
</div>

<script>
(function() {
    const API_TRASH_URL = "{{ url('/api/vouchers/trash') }}";
    const API_BASE_URL = "{{ url('/api/vouchers') }}";
    let currentPage = 1;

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

        try {
            const res = await fetch(`${API_TRASH_URL}?page=${page}&per_page=10`, {
                headers: { 'Accept': 'application/json' }
            });
            const result = await res.json();

            if (loadingState) loadingState.classList.add('hidden');

            if (result.success && result.data && result.data.length > 0) {
                renderTable(result.data);
                renderPagination(result.meta);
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
        } catch (error) {
            if (loadingState) loadingState.classList.add('hidden');
            if (tbody) tbody.innerHTML = '';
            if (dataContainer) dataContainer.classList.add('hidden');
            if (paginationContainer) paginationContainer.classList.add('hidden');
            if (emptyState) emptyState.classList.remove('hidden');
            showToast('error', 'Không thể kết nối đến API thùng rác.');
            console.error(error);
        }
    }

    function renderTable(vouchers) {
        const tbody = document.getElementById('trash-tbody');
        if (!tbody) return;

        tbody.innerHTML = vouchers.map(v => {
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
                            Giảm: <span class="font-medium text-[#D97745]">${v.discount_value_fmt}</span>
                        </p>
                    </td>
                    <td class="px-5 py-4 text-[#737373] text-[11px]">
                        ${v.deleted_at || '--'}
                    </td>
                    <td class="px-5 py-4 text-right">
                        <div class="inline-flex items-center justify-end gap-2">
                            <button onclick="window.restoreVoucher(${v.id}, '${escapeHtml(v.code)}')" 
                                    class="inline-flex items-center gap-1 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-1.5 text-xs font-medium text-[#171717] transition hover:bg-[#FAFAF8]">
                                <i data-lucide="rotate-ccw" class="h-3.5 w-3.5 text-emerald-600"></i>
                                <span>Khôi phục</span>
                            </button>
                            <button onclick="window.forceDeleteVoucher(${v.id}, '${escapeHtml(v.code)}')" 
                                    class="inline-flex items-center gap-1 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-1.5 text-xs font-medium text-[#D97745] transition hover:bg-[#FAFAF8]">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5 text-[#D97745]"></i>
                                <span>Xóa vĩnh viễn</span>
                            </button>
                        </div>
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
        const from = (currentPage - 1) * (per_page || 10) + 1;
        const to = Math.min(currentPage * (per_page || 10), total);

        let paginationHtml = `
            <div class="text-[#737373] text-center sm:text-left">
                Hiển thị <span class="font-semibold text-[#171717]">${from}-${to}</span> trong tổng số <span class="font-semibold text-[#171717]">${total}</span> Voucher đã xóa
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
        fetchTrash(page);
    };

    window.restoreVoucher = async function(id, code) {
        try {
            const res = await fetch(`${API_BASE_URL}/${id}/restore`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const result = await res.json();
            if (result.success) {
                showToast('success', result.message || `Đã khôi phục Voucher ${code}.`);
                fetchTrash(currentPage);
            } else {
                showToast('error', result.message || 'Không thể khôi phục Voucher.');
            }
        } catch (e) {
            showToast('error', 'Lỗi khi gọi API khôi phục.');
        }
    };

    window.forceDeleteVoucher = async function(id, code) {
        if (!confirm(`Bạn có CHẮC CHẮN muốn XÓA VĨNH VIỄN mã Voucher "${code}"?\nHành động này không thể hoàn tác!`)) return;

        try {
            const res = await fetch(`${API_BASE_URL}/${id}/force`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const result = await res.json();
            if (result.success) {
                showToast('success', result.message || `Đã xóa vĩnh viễn Voucher ${code}.`);
                fetchTrash(currentPage);
            } else {
                showToast('error', result.message || 'Không thể xóa vĩnh viễn.');
            }
        } catch (e) {
            showToast('error', 'Lỗi kết nối khi xóa vĩnh viễn.');
        }
    };

    fetchTrash(1);
})();
</script>
@endsection