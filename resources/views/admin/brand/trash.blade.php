@extends('layouts.admin')

@section('title', 'Thùng rác - Thương hiệu')
@section('page_title', 'Thùng rác - Thương hiệu')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#D97745] mb-2">Quản lý thương hiệu</p>
            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#242424]">Thương hiệu đã xóa</h2>
            <p class="text-sm text-[#737373] mt-1.5">Khôi phục hoặc xóa vĩnh viễn các thương hiệu trong thùng rác qua API</p>
        </div>
        <a href="{{ route('admin.brand.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-[#F4F4F1] text-[#404040] border border-[#EAEAE7] rounded-xl text-sm font-semibold transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Danh sách thương hiệu
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Loading State -->
    <div id="loading-state" class="w-full py-14 flex flex-col items-center justify-center bg-white border border-[#EAEAE7] rounded-2xl">
        <div class="w-8 h-8 border-[3px] border-[#D97745] border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-4 text-xs font-semibold text-[#737373]">Đang tải thương hiệu từ thùng rác API...</span>
    </div>

    <!-- Table Container -->
    <div id="trash-table-container" class="hidden bg-white rounded-2xl border border-[#EAEAE7] shadow-[0_8px_30px_rgba(0,0,0,0.035)] overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#EAEAE7] flex items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-semibold text-[#303030]">Danh sách đã xóa</h3>
                <p class="text-xs text-[#92928C] mt-1">Dữ liệu được tải trực tiếp từ API</p>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#A65B37] bg-[#FDF3ED] px-3 py-1.5 rounded-full">
                <i data-lucide="archive" class="w-3.5 h-3.5"></i> Thùng rác
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[760px]">
                <thead>
                    <tr class="bg-[#FAFAF8] border-b border-[#EAEAE7] text-[11px] font-semibold uppercase text-[#858585] tracking-[0.12em]">
                        <th class="py-3.5 px-6">ID</th>
                        <th class="py-3.5 px-6">Tên thương hiệu</th>
                        <th class="py-3.5 px-6">Số sản phẩm liên kết</th>
                        <th class="py-3.5 px-6">Ngày xóa</th>
                        <th class="py-3.5 px-6 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody id="trash-tbody" class="divide-y divide-[#F0F0ED] text-sm text-[#525252]">
                    <!-- Rendered via JS -->
                </tbody>
            </table>
        </div>

        <div id="pagination-container" class="hidden p-4 sm:px-6 border-t border-[#EAEAE7] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <!-- Rendered via JS -->
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-2xl border border-[#EAEAE7] bg-white p-12 text-center shadow-[0_8px_30px_rgba(0,0,0,0.035)]">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-[#FAFAF8] border border-[#EAEAE7] flex items-center justify-center text-[#A3A39D] mb-4">
            <i data-lucide="trash" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-semibold text-[#404040]">Thùng rác trống</h4>
        <p class="text-xs text-[#92928C] mt-1.5">Không có thương hiệu nào đang nằm trong thùng rác.</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const API_TRASH_URL = "{{ url('/api/brands/trash') }}";
    const API_BASE_URL = "{{ url('/api/brands') }}";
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

    function formatDate(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        return d.toLocaleDateString('vi-VN', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    async function fetchTrash(page = 1) {
        const loading = document.getElementById('loading-state');
        const tableContainer = document.getElementById('trash-table-container');
        const emptyState = document.getElementById('empty-state');
        const tbody = document.getElementById('trash-tbody');

        loading.classList.remove('hidden');
        tableContainer.classList.add('hidden');
        emptyState.classList.add('hidden');

        try {
            const res = await fetch(`${API_TRASH_URL}?page=${page}`, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();

            loading.classList.add('hidden');

            if (json.success && json.data && json.data.length > 0) {
                tbody.innerHTML = json.data.map(b => `
                    <tr class="hover:bg-[#FAFAF8] transition-colors">
                        <td class="py-4 px-6 font-medium text-[#858585]">#${b.id}</td>
                        <td class="py-4 px-6 font-semibold text-[#303030]">${escapeHtml(b.name)}</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#F5F5F2] text-[#62625D] text-xs font-semibold">
                                ${b.products_count ?? 0} sản phẩm
                            </span>
                        </td>
                        <td class="py-4 px-6 text-[#858585] text-xs whitespace-nowrap">${formatDate(b.deleted_at)}</td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center justify-end flex-wrap gap-2">
                                <button type="button" onclick="window.restoreBrand(${b.id})" class="px-3 py-2 bg-[#F0F7F1] hover:bg-[#E2F0E4] text-[#397448] rounded-lg text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Khôi phục
                                </button>
                                <button type="button" onclick="window.forceDeleteBrand(${b.id}, '${escapeHtml(b.name)}')" class="px-3 py-2 bg-[#FFF1EF] hover:bg-[#FCE2DE] text-[#B94B40] rounded-lg text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Xóa vĩnh viễn
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');

                renderPagination(json.meta);
                tableContainer.classList.remove('hidden');
                if (window.lucide) lucide.createIcons();
            } else {
                tbody.innerHTML = '';
                emptyState.classList.remove('hidden');
            }
        } catch (err) {
            loading.classList.add('hidden');
            showToast('error', 'Không thể kết nối đến API thùng rác.');
            console.error(err);
        }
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
            <div class="text-[#858585] text-center sm:text-left">
                Hiển thị từ <span class="font-bold text-[#404040]">${from}</span> đến <span class="font-bold text-[#404040]">${to}</span> trong tổng số <span class="font-bold text-[#404040]">${total}</span> thương hiệu đã xóa
            </div>
            <div class="flex items-center gap-1">
        `;

        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page - 1})" class="p-2 border border-[#EAEAE7] rounded-lg hover:bg-[#FAFAF8] transition-colors text-[#626262]">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
            `;
        }

        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page) {
                    paginationHtml += `<span class="px-3 py-1.5 bg-[#D97745] text-white rounded-lg font-bold">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.goToPage(${i})" class="px-3 py-1.5 border border-[#EAEAE7] rounded-lg hover:bg-[#FAFAF8] transition-colors font-medium text-[#626262]">${i}</button>`;
                }
            } else if (i === current_page - 2 || i === current_page + 2) {
                paginationHtml += `<span class="px-2 py-1 text-[#A3A39D]">...</span>`;
            }
        }

        if (current_page < last_page) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page + 1})" class="p-2 border border-[#EAEAE7] rounded-lg hover:bg-[#FAFAF8] transition-colors text-[#626262]">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </button>
            `;
        }

        paginationHtml += `</div>`;
        container.innerHTML = paginationHtml;
        container.classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    }

    window.goToPage = window.gotoPage = function(p) {
        currentPage = p;
        fetchTrash(p);
    };

    window.restoreBrand = async function(id) {
        try {
            const res = await fetch(`${API_BASE_URL}/${id}/restore`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();

            if (res.ok && json.success) {
                showToast('success', json.message || 'Khôi phục thương hiệu thành công.');
                fetchTrash(currentPage);
            } else {
                showToast('error', json.message || 'Lỗi khi khôi phục thương hiệu.');
            }
        } catch (err) {
            showToast('error', 'Không thể gửi yêu cầu khôi phục.');
            console.error(err);
        }
    };

    window.forceDeleteBrand = async function(id, name) {
        if (!confirm(`Bạn có chắc chắn muốn xóa VĨNH VIỄN thương hiệu "${name}"? Hành động này không thể hoàn tác!`)) {
            return;
        }

        try {
            const res = await fetch(`${API_BASE_URL}/${id}/force`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();

            if (res.ok && json.success) {
                showToast('success', json.message || 'Đã xóa vĩnh viễn thương hiệu.');
                fetchTrash(currentPage);
            } else {
                showToast('error', json.message || 'Lỗi khi xóa vĩnh viễn thương hiệu.');
            }
        } catch (err) {
            showToast('error', 'Không thể gửi yêu cầu xóa vĩnh viễn.');
            console.error(err);
        }
    };

    fetchTrash(currentPage);
});
</script>
@endsection
