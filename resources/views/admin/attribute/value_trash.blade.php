@extends('layouts.admin')

@section('title', 'Thùng rác Giá trị thuộc tính')
@section('page_title', 'Thùng rác Giá trị thuộc tính')

@section('content')
<div class="space-y-6 text-[#171717]">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-[#171717]">Thùng rác – Giá trị thuộc tính</h2>
            <p class="mt-1 text-sm leading-6 text-[#737373]">Các giá trị đã bị xóa mềm qua RESTful API. Bạn có thể khôi phục hoặc xóa vĩnh viễn.</p>
        </div>
        <a href="{{ route('admin.attributes.index') }}" class="inline-flex items-center justify-center gap-2 border border-[#EAEAE7] bg-white px-4 py-2.5 text-sm font-medium text-[#404040] transition-colors hover:border-[#D97745] hover:text-[#D97745] focus:outline-none focus:ring-2 focus:ring-[#D97745]/20">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Quay lại
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full border border-[#EAEAE7] bg-white py-14 flex flex-col items-center justify-center text-[#737373]">
        <div class="w-8 h-8 border-2 border-[#EAEAE7] border-t-[#D97745] rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-medium">Đang tải giá trị từ thùng rác API...</span>
    </div>

    <!-- Table Container -->
    <div id="trash-table-container" class="hidden border border-[#EAEAE7] bg-white overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-sm">
                <thead class="bg-[#F5F5F2] border-b border-[#EAEAE7]">
                    <tr>
                        <th class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-[#737373]">Giá trị</th>
                        <th class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-[#737373]">Thuộc về</th>
                        <th class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-[#737373]">Mã màu</th>
                        <th class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-[#737373]">Xóa lúc</th>
                        <th class="px-6 py-4 text-right text-[11px] font-semibold uppercase tracking-[0.08em] text-[#737373]">Thao tác</th>
                    </tr>
                </thead>
                <tbody id="trash-tbody" class="divide-y divide-[#EAEAE7]">
                    <!-- Rendered via JS -->
                </tbody>
            </table>
        </div>

        <div id="pagination-container" class="hidden flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-t border-[#EAEAE7] px-5 py-4 text-xs">
            <!-- Rendered via JS -->
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden border border-[#EAEAE7] bg-white px-6 py-14 text-center">
        <div class="mx-auto mb-4 flex h-11 w-11 items-center justify-center border border-[#EAEAE7] bg-[#F5F5F2] text-[#737373]">
            <i data-lucide="archive" class="w-5 h-5"></i>
        </div>
        <h4 class="text-sm font-semibold text-[#171717]">Thùng rác trống</h4>
        <p class="mt-1 text-xs leading-5 text-[#737373]">Không có giá trị thuộc tính nào đang nằm trong thùng rác.</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const API_VALUE_TRASH_URL = "{{ url('/api/attributes/values/trash') }}";
    const API_VALUES_BASE_URL = "{{ url('/api/attributes/values') }}";
    let currentPage = 1;

    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 border px-4 py-3 text-xs font-medium transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-white border-[#EAEAE7] text-[#365B45]' : 'bg-white border-[#EAEAE7] text-[#A33D32]'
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

    async function fetchValueTrash(page = 1) {
        const loading = document.getElementById('loading-state');
        const tableContainer = document.getElementById('trash-table-container');
        const emptyState = document.getElementById('empty-state');
        const tbody = document.getElementById('trash-tbody');

        loading.classList.remove('hidden');
        tableContainer.classList.add('hidden');
        emptyState.classList.add('hidden');

        try {
            const res = await fetch(`${API_VALUE_TRASH_URL}?page=${page}`, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();

            loading.classList.add('hidden');

            if (json.success && json.data && json.data.length > 0) {
                tbody.innerHTML = json.data.map(val => {
                    const colorHtml = val.color_code
                        ? `<span class="inline-flex items-center gap-2"><span class="h-5 w-5 border border-[#EAEAE7]" style="background-color: ${escapeHtml(val.color_code)}"></span><span class="text-xs tabular-nums text-[#737373]">${escapeHtml(val.color_code)}</span></span>`
                        : `<span class="text-xs text-[#A3A3A3]">—</span>`;

                    const attrName = val.attribute ? escapeHtml(val.attribute.name) : '—';

                    return `
                        <tr class="transition-colors hover:bg-[#FAFAF8]">
                            <td class="px-6 py-4 font-semibold text-[#171717]">${escapeHtml(val.value)}</td>
                            <td class="px-6 py-4 text-[#737373]">
                                <span class="inline-flex border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1 text-xs font-medium text-[#525252]">
                                    ${attrName}
                                </span>
                            </td>
                            <td class="px-6 py-4">${colorHtml}</td>
                            <td class="px-6 py-4 text-xs tabular-nums text-[#737373]">${formatDate(val.deleted_at)}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" onclick="window.restoreValue(${val.id})" class="border border-[#EAEAE7] bg-white px-3 py-2 text-xs font-medium text-[#404040] transition-colors hover:border-[#D97745] hover:text-[#D97745]">
                                        Khôi phục
                                    </button>
                                    <button type="button" onclick="window.forceDeleteValue(${val.id}, '${escapeHtml(val.value)}')" class="border border-[#EAD8D1] bg-white px-3 py-2 text-xs font-medium text-[#A34F32] transition-colors hover:border-[#D97745] hover:bg-[#D97745] hover:text-white">
                                        Xóa vĩnh viễn
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');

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
            <div class="text-center text-[#737373] sm:text-left">
                Hiển thị từ <span class="font-semibold text-[#171717]">${from}</span> đến <span class="font-semibold text-[#171717]">${to}</span> trong tổng số <span class="font-semibold text-[#171717]">${total}</span> giá trị đã xóa
            </div>
            <div class="flex items-center justify-center gap-1">
        `;

        if (current_page > 1) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page - 1})" class="border border-[#EAEAE7] bg-white p-2 text-[#525252] transition-colors hover:border-[#D97745] hover:text-[#D97745]">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
            `;
        }

        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page) {
                    paginationHtml += `<span class="border border-[#D97745] bg-[#D97745] px-3 py-1.5 font-semibold text-white">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.goToPage(${i})" class="border border-[#EAEAE7] bg-white px-3 py-1.5 font-medium text-[#525252] transition-colors hover:border-[#D97745] hover:text-[#D97745]">${i}</button>`;
                }
            } else if (i === current_page - 2 || i === current_page + 2) {
                paginationHtml += `<span class="px-2 py-1 text-[#A3A3A3]">...</span>`;
            }
        }

        if (current_page < last_page) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${current_page + 1})" class="border border-[#EAEAE7] bg-white p-2 text-[#525252] transition-colors hover:border-[#D97745] hover:text-[#D97745]">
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
        fetchValueTrash(p);
    };

    window.restoreValue = async function(id) {
        try {
            const res = await fetch(`${API_VALUES_BASE_URL}/${id}/restore`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();

            if (res.ok && json.success) {
                showToast('success', json.message || 'Khôi phục giá trị thành công.');
                fetchValueTrash(currentPage);
            } else {
                showToast('error', json.message || 'Lỗi khi khôi phục giá trị.');
            }
        } catch (err) {
            showToast('error', 'Không thể gửi yêu cầu khôi phục.');
            console.error(err);
        }
    };

    window.forceDeleteValue = async function(id, name) {
        if (!confirm(`Bạn có chắc chắn muốn xóa VĨNH VIỄN giá trị "${name}"? Hành động này không thể hoàn tác!`)) {
            return;
        }

        try {
            const res = await fetch(`${API_VALUES_BASE_URL}/${id}/force`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();

            if (res.ok && json.success) {
                showToast('success', json.message || 'Đã xóa vĩnh viễn giá trị.');
                fetchValueTrash(currentPage);
            } else {
                showToast('error', json.message || 'Lỗi khi xóa vĩnh viễn giá trị.');
            }
        } catch (err) {
            showToast('error', 'Không thể gửi yêu cầu xóa vĩnh viễn.');
            console.error(err);
        }
    };

    fetchValueTrash(currentPage);
});
</script>
@endsection
