@extends('layouts.admin')

@section('title', 'Thùng rác - Quản lý Banner')
@section('page_title', 'Thùng rác - Banner đã xóa')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-neutral-900">Thùng rác Banner</h2>
            <p class="text-sm text-neutral-500 mt-1">Khôi phục hoặc xóa vĩnh viễn các Banner trong thùng rác qua RESTful API</p>
        </div>
        <a href="{{ route('admin.banner.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-neutral-100 border border-[#EAEAE7] text-neutral-700 rounded-xl text-xs font-bold transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Danh sách Banner
        </a>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-neutral-400">
        <div class="w-8 h-8 border-[3px] border-[#D97745] border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải danh sách Banner trong thùng rác...</span>
    </div>

    <!-- DATA CONTAINER -->
    <div id="trash-data-container" class="hidden bg-white rounded-2xl border border-[#EAEAE7] shadow-sm overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[700px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#FAFAF8] border-b border-[#EAEAE7] text-xs font-bold text-neutral-500 uppercase tracking-wider">
                        <th class="p-4">ID</th>
                        <th class="p-4">Hình ảnh</th>
                        <th class="p-4">Tiêu đề / Vị trí</th>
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
        <div class="w-12 h-12 mx-auto rounded-full bg-[#F5F5F2] flex items-center justify-center text-neutral-400 mb-3">
            <i data-lucide="trash-2" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-neutral-800">Thùng rác trống</h4>
        <p class="text-xs text-neutral-400 mt-1">Không có Banner nào đang nằm trong thùng rác.</p>
    </div>

    <!-- Pagination -->
    <div id="pagination-container" class="hidden rounded-2xl border border-[#EAEAE7] bg-white p-3 shadow-sm sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
        <!-- Rendered via JS -->
    </div>
</div>

<script>
(function() {
    const API_TRASH_URL = "{{ url('/api/banners/trash') }}";
    const API_BASE_URL = "{{ url('/api/banners') }}";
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

    function renderTable(banners) {
        const tbody = document.getElementById('trash-tbody');
        if (!tbody) return;

        tbody.innerHTML = banners.map(b => {
            const imgHtml = b.image_url
                ? `<img src="${b.image_url}" alt="${escapeHtml(b.title || 'Banner')}" class="w-20 h-12 object-cover rounded-lg border border-[#EAEAE7] bg-[#FAFAF8]">`
                : `<div class="w-20 h-12 rounded-lg bg-[#F5F5F2] text-neutral-400 flex items-center justify-center text-[9px] font-bold">No Img</div>`;

            return `
                <tr class="hover:bg-[#FAFAF8] transition">
                    <td class="p-4 font-mono text-neutral-400">#${b.id}</td>
                    <td class="p-4">${imgHtml}</td>
                    <td class="p-4">
                        <h4 class="font-bold text-neutral-900">${escapeHtml(b.title || 'Không có tiêu đề')}</h4>
                        <p class="text-neutral-400 text-[11px] mt-0.5">${escapeHtml(b.position_text || b.poisition)}</p>
                    </td>
                    <td class="p-4 text-neutral-400 text-[11px]">
                        ${b.deleted_at || '--'}
                    </td>
                    <td class="p-4 text-right space-x-2">
                        <button onclick="window.restoreBanner(${b.id}, '${escapeHtml(b.title || 'Banner #' + b.id)}')"
                                class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg text-xs font-bold transition inline-flex items-center gap-1">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Khôi phục
                        </button>
                        <button onclick="window.forceDeleteBanner(${b.id}, '${escapeHtml(b.title || 'Banner #' + b.id)}')"
                                class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-bold transition inline-flex items-center gap-1">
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
        const from = (currentPage - 1) * (per_page || 10) + 1;
        const to = Math.min(currentPage * (per_page || 10), total);

        let paginationHtml = `
            <div class="text-neutral-500 text-center sm:text-left">
                Hiển thị từ <span class="font-bold text-neutral-800">${from}</span> đến <span class="font-bold text-neutral-800">${to}</span> trong tổng số <span class="font-bold text-neutral-800">${total}</span> banner đã xóa
            </div>
            <div class="flex items-center gap-1">
        `;

        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page - 1})" class="p-2 border border-[#EAEAE7] rounded-lg hover:bg-[#FAFAF8] transition text-neutral-600">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
            `;
        }

        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page) {
                    paginationHtml += `<span class="px-3 py-1.5 bg-[#D97745] text-white rounded-lg font-bold">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.goToPage(${i})" class="px-3 py-1.5 border border-[#EAEAE7] rounded-lg hover:bg-[#FAFAF8] transition font-medium text-neutral-600">${i}</button>`;
                }
            } else if (i === current_page - 2 || i === current_page + 2) {
                paginationHtml += `<span class="px-2 py-1 text-neutral-400">...</span>`;
            }
        }

        if (current_page < last_page) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page + 1})" class="p-2 border border-[#EAEAE7] rounded-lg hover:bg-[#FAFAF8] transition text-neutral-600">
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
        fetchTrash(page);
    };

    window.restoreBanner = async function(id, title) {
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
                showToast('success', result.message || `Đã khôi phục Banner "${title}".`);
                fetchTrash(currentPage);
            } else {
                showToast('error', result.message || 'Không thể khôi phục Banner.');
            }
        } catch (e) {
            showToast('error', 'Lỗi khi gọi API khôi phục.');
        }
    };

    window.forceDeleteBanner = async function(id, title) {
        if (!confirm(`Bạn có CHẮC CHẮN muốn XÓA VĨNH VIỄN Banner "${title}"?\nHành động này không thể hoàn tác!`)) return;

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
                showToast('success', result.message || `Đã xóa vĩnh viễn Banner "${title}".`);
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