@extends('layouts.admin')

@section('title', 'Thùng rác Giá trị thuộc tính')
@section('page_title', 'Thùng rác Giá trị thuộc tính')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Thùng rác – Giá trị thuộc tính</h2>
            <p class="text-sm text-slate-500">Các giá trị đã bị xóa mềm qua RESTful API. Bạn có thể khôi phục hoặc xóa vĩnh viễn.</p>
        </div>
        <a href="{{ route('admin.attributes.index') }}" class="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Quay lại
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-slate-400">
        <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải giá trị từ thùng rác API...</span>
    </div>

    <!-- Table Container -->
    <div id="trash-table-container" class="hidden bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold text-slate-600">Giá trị</th>
                    <th class="px-6 py-3 text-left font-semibold text-slate-600">Thuộc về</th>
                    <th class="px-6 py-3 text-left font-semibold text-slate-600">Mã màu</th>
                    <th class="px-6 py-3 text-left font-semibold text-slate-600">Xóa lúc</th>
                    <th class="px-6 py-3 text-right font-semibold text-slate-600">Thao tác</th>
                </tr>
            </thead>
            <tbody id="trash-tbody" class="divide-y divide-slate-50">
                <!-- Rendered via JS -->
            </tbody>
        </table>

        <div id="pagination-container" class="hidden p-4 border-t border-slate-100 flex items-center justify-between text-xs">
            <!-- Rendered via JS -->
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-xl border border-slate-100 bg-white p-12 text-center shadow-sm">
        <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
            <i data-lucide="archive" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-slate-700">Thùng rác trống</h4>
        <p class="text-xs text-slate-400 mt-1">Không có giá trị thuộc tính nào đang nằm trong thùng rác.</p>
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
                        ? `<span class="inline-flex items-center gap-2"><span class="w-5 h-5 rounded-full border border-slate-300 shadow-inner" style="background-color: ${escapeHtml(val.color_code)}"></span><span class="text-xs text-slate-500">${escapeHtml(val.color_code)}</span></span>`
                        : `<span class="text-slate-400 text-xs">—</span>`;

                    const attrName = val.attribute ? escapeHtml(val.attribute.name) : '—';

                    return `
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-bold text-slate-800">${escapeHtml(val.value)}</td>
                            <td class="px-6 py-4 text-slate-500">
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-xs font-semibold">
                                    ${attrName}
                                </span>
                            </td>
                            <td class="px-6 py-4">${colorHtml}</td>
                            <td class="px-6 py-4 text-slate-400 text-xs">${formatDate(val.deleted_at)}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" onclick="window.restoreValue(${val.id})" class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-md text-xs font-semibold transition">
                                        Khôi phục
                                    </button>
                                    <button type="button" onclick="window.forceDeleteValue(${val.id}, '${escapeHtml(val.value)}')" class="px-3 py-1.5 bg-rose-500 hover:bg-rose-600 text-white rounded-md text-xs font-semibold transition">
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
            <div class="text-slate-500 text-center sm:text-left">
                Hiển thị từ <span class="font-bold text-slate-700">${from}</span> đến <span class="font-bold text-slate-700">${to}</span> trong tổng số <span class="font-bold text-slate-700">${total}</span> giá trị đã xóa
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
