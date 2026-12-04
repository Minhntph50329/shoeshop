@extends('layouts.admin')

@section('title', 'Thùng rác - Sản phẩm')
@section('page_title', 'Thùng rác - Sản phẩm')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#171717]">Sản phẩm đã xóa</h2>
            <p class="text-sm text-[#737373] mt-1">Khôi phục hoặc xóa vĩnh viễn các sản phẩm trong thùng rác qua API</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="flex items-center justify-center gap-2 px-4 py-2 bg-[#F3F3F0] hover:bg-[#EAEAE7] text-[#404040] rounded-md text-sm font-semibold transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Danh sách sản phẩm
        </a>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-16 flex flex-col items-center justify-center text-[#737373]">
        <div class="w-8 h-8 border-3 border-[#D97745] border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải sản phẩm từ thùng rác API...</span>
    </div>

    <!-- Table Container -->
    <div id="trash-table-container" class="hidden bg-white rounded-md border border-[#EAEAE7] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#FAFAF8] border-b border-[#EAEAE7] text-xs font-semibold uppercase text-[#737373] tracking-wider">
                        <th class="py-3 px-6">ID</th>
                        <th class="py-3 px-6">Tên sản phẩm</th>
                        <th class="py-3 px-6">Giá</th>
                        <th class="py-3 px-6">Ngày xóa</th>
                        <th class="py-3 px-6 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody id="trash-tbody" class="divide-y divide-[#EAEAE7] text-sm text-[#404040]">
                    <!-- Rendered via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-md border border-[#EAEAE7] bg-white p-12 text-center">
        <div class="w-12 h-12 mx-auto rounded-full bg-[#F3F3F0] flex items-center justify-center text-[#737373] mb-3">
            <i data-lucide="trash" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-[#171717]">Thùng rác trống</h4>
        <p class="text-xs text-[#737373] mt-1">Không có sản phẩm nào trong thùng rác.</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const API_TRASH_URL = '/api/products/trash';

    function formatPrice(amount) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount || 0);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-md shadow-none border border-[#EAEAE7] text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-[#F1F7F1] border-[#D8E8D8] text-[#315C38]' : 'bg-[#FDF1EA] border-[#F2D5C5] text-[#A94F2D]'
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
                tbody.innerHTML = json.data.map(p => {
                    const deletedAt = p.deleted_at ? new Date(p.deleted_at).toLocaleString('vi-VN') : 'N/A';
                    return `
                        <tr class="hover:bg-[#FAFAF8] transition">
                            <td class="py-4 px-6 font-medium text-[#737373]">#${p.id}</td>
                            <td class="py-4 px-6 font-semibold text-[#171717]">${escapeHtml(p.name)}</td>
                            <td class="py-4 px-6 font-bold text-[#404040]">${formatPrice(p.price)}</td>
                            <td class="py-4 px-6 text-[#737373] text-xs">${deletedAt}</td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <button type="button" onclick="restoreProduct(${p.id})" class="px-3 py-1.5 bg-[#F1F7F1] hover:bg-[#E3EFE3] text-[#315C38] rounded-md text-xs font-semibold transition inline-flex items-center gap-1">
                                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Khôi phục
                                </button>
                                <button type="button" onclick="forceDeleteProduct(${p.id})" class="px-3 py-1.5 bg-[#FDF1EA] hover:bg-[#F8E3D7] text-[#A94F2D] rounded-md text-xs font-semibold transition inline-flex items-center gap-1">
                                    <i data-lucide="trash" class="w-3.5 h-3.5"></i> Xóa vĩnh viễn
                                </button>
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
            showToast('error', 'Lỗi khi tải thùng rác sản phẩm từ API.');
        }
    }

    window.restoreProduct = async function(id) {
        try {
            const res = await fetch(`/api/products/${id}/restore`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message || 'Khôi phục sản phẩm thành công.');
                loadTrash();
            } else {
                showToast('error', json.message || 'Khôi phục thất bại.');
            }
        } catch (e) {
            showToast('error', 'Lỗi kết nối khi gọi API khôi phục.');
        }
    };

    window.forceDeleteProduct = async function(id) {
        if (!confirm('Bạn có chắc muốn xóa VĨNH VIỄN sản phẩm này? Tất cả ảnh và biến thể liên quan sẽ bị xóa!')) return;

        try {
            const res = await fetch(`/api/products/${id}/force`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message || 'Đã xóa vĩnh viễn sản phẩm.');
                loadTrash();
            } else {
                showToast('error', json.message || 'Xóa vĩnh viễn thất bại.');
            }
        } catch (e) {
            showToast('error', 'Lỗi kết nối khi gọi API xóa vĩnh viễn.');
        }
    };

    loadTrash();
});
</script>
@endsection
