@extends('layouts.admin')

@section('title', 'Thùng rác - Quản lý nhân viên')
@section('page_title', 'Thùng rác - Nhân sự đã xóa')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Thùng rác nhân sự & Quản trị</h2>
            <p class="text-sm text-slate-500">Khôi phục lại tài khoản nhân sự hoặc xóa vĩnh viễn khỏi hệ thống</p>
        </div>
        <a href="{{ route('admin.staffs.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition w-fit">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Danh sách nhân viên
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-100 p-3 sm:p-4 shadow-sm">
        <form onsubmit="event.preventDefault(); window.submitTrashSearch();" class="flex gap-2">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </span>
                <input type="text" id="trash-search" placeholder="Tìm nhân sự trong thùng rác theo tên, email, sđt..."
                    class="w-full rounded-xl border border-slate-200 py-2.5 pl-9 pr-4 text-xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-slate-800">Tìm</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div id="loading-state" class="py-12 flex flex-col items-center justify-center text-slate-400">
            <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
            <span class="mt-3 text-xs font-semibold">Đang tải thùng rác...</span>
        </div>

        <div id="trash-table-wrap" class="overflow-x-auto hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="p-4">ID</th>
                        <th class="p-4">Nhân sự</th>
                        <th class="p-4">Vai trò</th>
                        <th class="p-4">Email / SĐT</th>
                        <th class="p-4">Ngày xóa</th>
                        <th class="p-4 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody id="trash-tbody" class="divide-y divide-slate-100 text-xs text-slate-600"></tbody>
            </table>
        </div>

        <div id="empty-state" class="hidden p-10 text-center text-slate-400 text-xs">
            Thùng rác trống. Không có tài khoản nhân sự nào bị xóa.
        </div>

        <div id="pagination-container" class="hidden p-4 border-t border-slate-100 flex items-center justify-between text-xs"></div>
    </div>
</div>

<script>
(function() {
    const API_TRASH_URL = "{{ url('/api/staffs/trash') }}";
    const API_BASE_URL = "{{ url('/api/staffs') }}";
    const CSRF_TOKEN = '{{ csrf_token() }}';
    const IS_SUPER_ADMIN = {{ auth()->user()->hasRole('Super Admin') ? 'true' : 'false' }};
    const IS_ADMIN = {{ auth()->user()->hasRole('Admin') ? 'true' : 'false' }};
    let currentPage = 1;

    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'
        }`;
        toast.innerHTML = `<i data-lucide="${type === 'success' ? 'check-circle' : 'alert-circle'}" class="w-4 h-4 shrink-0"></i><span>${escapeHtml(message)}</span>`;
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
        return String(str).replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[m]);
    }

    function canManage(targetRole) {
        if (IS_SUPER_ADMIN) return true;
        if (IS_ADMIN && !['Super Admin', 'Admin'].includes(targetRole)) return true;
        return false;
    }

    window.submitTrashSearch = function() {
        currentPage = 1;
        fetchTrash(1);
    };

    async function fetchTrash(page = 1) {
        const loading = document.getElementById('loading-state');
        const tableWrap = document.getElementById('trash-table-wrap');
        const empty = document.getElementById('empty-state');
        const pagination = document.getElementById('pagination-container');

        loading.classList.remove('hidden');
        tableWrap.classList.add('hidden');
        empty.classList.add('hidden');
        pagination.classList.add('hidden');

        const params = new URLSearchParams({ page, per_page: 10 });
        const search = document.getElementById('trash-search').value.trim();
        if (search) params.append('search', search);

        try {
            const res = await fetch(`${API_TRASH_URL}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();
            loading.classList.add('hidden');

            if (json.success && json.data && json.data.length > 0) {
                renderTable(json.data);
                renderPagination(json.meta);
                tableWrap.classList.remove('hidden');
                pagination.classList.remove('hidden');
            } else {
                empty.classList.remove('hidden');
            }
            if (window.lucide) lucide.createIcons();
        } catch (err) {
            loading.classList.add('hidden');
            empty.classList.remove('hidden');
            showToast('error', 'Không thể tải danh sách thùng rác.');
        }
    }

    function renderTable(users) {
        const tbody = document.getElementById('trash-tbody');
        tbody.innerHTML = users.map(u => {
            const initial = escapeHtml((u.fullname || u.email || 'S').substr(0, 1));
            const avatar = u.avatar_url
                ? `<img src="${u.avatar_url}" alt="${escapeHtml(u.fullname)}" class="w-9 h-9 rounded-full object-cover border border-slate-200">`
                : `<div class="w-9 h-9 rounded-full bg-slate-200 text-slate-600 font-black flex items-center justify-center text-xs uppercase">${initial}</div>`;

            let roleBadge = `<span class="inline-flex items-center gap-1 rounded-full border border-sky-200 bg-sky-50 px-2.5 py-1 text-[11px] font-bold text-sky-700">Nhân viên</span>`;
            if (u.role === 'Super Admin') roleBadge = `<span class="inline-flex items-center gap-1 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700">Super Admin</span>`;
            else if (u.role === 'Admin') roleBadge = `<span class="inline-flex items-center gap-1 rounded-full border border-purple-200 bg-purple-50 px-2.5 py-1 text-[11px] font-bold text-purple-700">Admin</span>`;

            const actions = canManage(u.role)
                ? `<button type="button" onclick="window.restoreStaff(${u.id})" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg text-xs font-bold transition inline-flex items-center gap-1 mr-1">
                       <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Khôi phục
                   </button>
                   <button type="button" onclick="window.forceDeleteStaff(${u.id})" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-bold transition inline-flex items-center gap-1">
                       <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Xóa vĩnh viễn
                   </button>`
                : `<span class="text-xs text-slate-400 italic">Không có quyền</span>`;

            return `
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="p-4 font-mono text-slate-400">#${u.id}</td>
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            ${avatar}
                            <span class="font-bold text-slate-900">${escapeHtml(u.fullname || 'Chưa đặt tên')}</span>
                        </div>
                    </td>
                    <td class="p-4">${roleBadge}</td>
                    <td class="p-4">
                        <p class="font-medium text-slate-800">${escapeHtml(u.email)}</p>
                        <p class="text-[11px] text-slate-400">${escapeHtml(u.phone_number || 'N/A')}</p>
                    </td>
                    <td class="p-4 text-slate-400 text-[11px]">${escapeHtml(u.deleted_at_fmt || '')}</td>
                    <td class="p-4 text-right">${actions}</td>
                </tr>`;
        }).join('');
    }

    function renderPagination(meta) {
        const container = document.getElementById('pagination-container');
        if (!meta || meta.last_page <= 1) {
            container.innerHTML = `<div class="text-slate-500">Tổng số: <span class="font-bold text-slate-800">${meta?.total || 0}</span> tài khoản</div>`;
            return;
        }
        let buttons = '';
        for (let i = 1; i <= meta.last_page; i++) {
            const active = i === meta.current_page ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-600 hover:bg-slate-100';
            buttons += `<button type="button" onclick="window.goTrashPage(${i})" class="w-8 h-8 rounded-lg font-bold transition ${active}">${i}</button>`;
        }
        container.innerHTML = `<div class="text-slate-500">Tổng số: <span class="font-bold text-slate-800">${meta.total}</span></div><div class="flex gap-1">${buttons}</div>`;
    }

    window.goTrashPage = function(p) {
        currentPage = p;
        fetchTrash(p);
    };

    window.restoreStaff = async function(id) {
        try {
            const res = await fetch(`${API_BASE_URL}/${id}/restore`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message);
                fetchTrash(currentPage);
            } else {
                showToast('error', json.message || 'Không thể khôi phục.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối.');
        }
    };

    window.forceDeleteStaff = async function(id) {
        if (!confirm('Bạn có CHẮC CHẮN muốn XÓA VĨNH VIỄN tài khoản này? Hành động này KHÔNG THỂ khôi phục!')) return;
        try {
            const res = await fetch(`${API_BASE_URL}/${id}/force`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message);
                fetchTrash(currentPage);
            } else {
                showToast('error', json.message || 'Không thể xóa vĩnh viễn.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối.');
        }
    };

    document.addEventListener('DOMContentLoaded', () => fetchTrash(1));
})();
</script>
@endsection
