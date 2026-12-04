@extends('layouts.admin')

@section('title', 'Thùng rác - Danh mục')
@section('page_title', 'Thùng rác - Danh mục')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-neutral-900">Danh mục đã xóa</h2>
            <p class="text-sm text-neutral-500 mt-1">Khôi phục hoặc xóa vĩnh viễn các danh mục trong thùng rác qua API</p>
        </div>
        <a href="{{ route('admin.category.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 rounded-xl text-sm font-semibold transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Danh sách danh mục
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-neutral-400">
        <div class="w-8 h-8 border-3 border-[#D97745] border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải danh mục từ thùng rác API...</span>
    </div>

    <!-- Table Container -->
    <div id="trash-table-container" class="hidden bg-white rounded-2xl shadow-sm border border-[#EAEAE7] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#FAFAF8] border-b border-[#EAEAE7] text-xs font-semibold uppercase text-neutral-500 tracking-wider">
                        <th class="py-3 px-4 sm:px-6">ID</th>
                        <th class="py-3 px-4 sm:px-6">Tên danh mục</th>
                        <th class="py-3 px-4 sm:px-6">Ngày xóa</th>
                        <th class="py-3 px-4 sm:px-6 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody id="trash-tbody" class="divide-y divide-[#EAEAE7] text-sm text-neutral-700">
                    <!-- Rendered via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-2xl border border-[#EAEAE7] bg-white p-10 sm:p-12 text-center shadow-sm">
        <div class="w-12 h-12 mx-auto rounded-full bg-neutral-100 flex items-center justify-center text-neutral-400 mb-3">
            <i data-lucide="trash" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-neutral-800">Thùng rác trống</h4>
        <p class="text-xs text-neutral-500 mt-1">Không có danh mục nào đang nằm trong thùng rác.</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const API_TRASH_URL = '/api/categories/trash';

    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'
        }`;
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        toast.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 shrink-0"></i><span>${message}</span>`;
        container.appendChild(toast);
        lucide.createIcons();

        setTimeout(() => toast.classList.remove('translate-y-2', 'opacity-0'), 10);
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    };

    async function loadTrash() {
        const loadingState = document.getElementById('loading-state');
        const tableContainer = document.getElementById('trash-table-container');
        const emptyState = document.getElementById('empty-state');
        const tbody = document.getElementById('trash-tbody');

        loadingState.classList.remove('hidden');
        tableContainer.classList.add('hidden');
        emptyState.classList.add('hidden');

        try {
            const res = await fetch(API_TRASH_URL, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();

            loadingState.classList.add('hidden');

            if (json.success && json.data && json.data.length > 0) {
                tbody.innerHTML = json.data.map(cat => {
                    const deletedAt = cat.deleted_at ? new Date(cat.deleted_at).toLocaleString('vi-VN') : 'N/A';
                    return `
                        <tr class="hover:bg-[#FAFAF8] transition-colors">
                            <td class="py-4 px-4 sm:px-6 font-medium text-neutral-500">#${cat.id}</td>
                            <td class="py-4 px-4 sm:px-6 font-semibold text-neutral-900">${escapeHtml(cat.name)}</td>
                            <td class="py-4 px-4 sm:px-6 text-neutral-500 text-xs">${deletedAt}</td>
                            <td class="py-4 px-4 sm:px-6 text-right">
                                <div class="inline-flex flex-wrap justify-end gap-2">
                                    <button type="button" onclick="restoreCategory(${cat.id})" class="px-3 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Khôi phục
                                    </button>
                                    <button type="button" onclick="forceDeleteCategory(${cat.id})" class="px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                                        <i data-lucide="trash" class="w-3.5 h-3.5"></i> Xóa vĩnh viễn
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
                tableContainer.classList.remove('hidden');
            } else {
                emptyState.classList.remove('hidden');
            }
            lucide.createIcons();
        } catch (e) {
            loadingState.classList.add('hidden');
            showToast('error', 'Lỗi khi tải danh sách thùng rác từ API.');
        }
    }

    window.restoreCategory = async function(id) {
        try {
            const res = await fetch(`/api/categories/${id}/restore`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message || 'Khôi phục danh mục thành công.');
                loadTrash();
            } else {
                showToast('error', json.message || 'Khôi phục thất bại.');
            }
        } catch (e) {
            showToast('error', 'Lỗi kết nối khi gọi API khôi phục.');
        }
    };

    window.forceDeleteCategory = async function(id) {
        if (!confirm('Bạn có chắc muốn xóa VĨNH VIỄN danh mục này? Không thể khôi phục lại!')) return;

        try {
            const res = await fetch(`/api/categories/${id}/force`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message || 'Đã xóa vĩnh viễn danh mục.');
                loadTrash();
            } else {
                showToast('error', json.message || 'Xóa vĩnh viễn thất bại.');
            }
        } catch (e) {
            showToast('error', 'Lỗi kết nối khi gọi API xóa vĩnh viễn.');
        }
    };

    function escapeHtml(text) {
        if (!text) return '';
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    loadTrash();
});
</script>
@endsection
