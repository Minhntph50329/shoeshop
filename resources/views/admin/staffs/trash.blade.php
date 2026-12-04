@extends('layouts.admin')

@section('title', 'Thùng rác - Quản lý nhân viên')
@section('page_title', 'Thùng rác - Nhân sự đã xóa')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#D97745] mb-1">Quản lý nhân sự</p>
            <h2 class="text-xl font-bold text-[#171717]">Thùng rác nhân sự & Quản trị</h2>
            <p class="text-sm text-[#737373] mt-1">Khôi phục tài khoản hoặc xóa vĩnh viễn khỏi hệ thống</p>
        </div>
        <a href="{{ route('admin.staffs.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-[#F5F5F2] text-[#404040] border border-[#EAEAE7] rounded-lg text-xs font-semibold transition w-fit">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Danh sách nhân viên
        </a>
    </div>

    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <div class="bg-white rounded-xl border border-[#EAEAE7] p-3 sm:p-4">
        <form onsubmit="event.preventDefault(); window.submitTrashSearch();" class="flex gap-2">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-[#858585]">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </span>
                <input type="text" id="trash-search" placeholder="Tìm nhân sự trong thùng rác theo tên, email, sđt..."
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] py-2.5 pl-9 pr-4 text-xs text-[#262626] placeholder:text-[#A3A3A3] transition focus:border-[#D97745] focus:outline-none focus:ring-2 focus:ring-[#D97745]/15">
            </div>
            <button type="submit" class="rounded-lg bg-[#171717] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#333333]">Tìm kiếm</button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-[#EAEAE7] overflow-hidden">
        <div id="loading-state" class="py-12 flex flex-col items-center justify-center text-[#858585]">
            <div class="w-8 h-8 border-[3px] border-[#D97745] border-t-transparent rounded-full animate-spin"></div>
            <span class="mt-3 text-xs font-medium">Đang tải thùng rác...</span>
        </div>

        <div id="trash-table-wrap" class="overflow-x-auto hidden">
            <table class="w-full min-w-[760px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#FAFAF8] border-b border-[#EAEAE7] text-[11px] font-bold text-[#737373] uppercase tracking-wider">
                        <th class="p-4">ID</th>
                        <th class="p-4">Nhân sự</th>
                        <th class="p-4">Vai trò</th>
                        <th class="p-4">Email / SĐT</th>
                        <th class="p-4">Ngày xóa</th>
                        <th class="p-4 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody id="trash-tbody" class="divide-y divide-[#F0F0ED] text-xs text-[#525252]"></tbody>
            </table>
        </div>

        <div id="empty-state" class="hidden p-10 text-center text-[#858585] text-xs">
            <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-[#F5F5F2] flex items-center justify-center">
                <i data-lucide="trash-2" class="w-5 h-5 text-[#A3A3A3]"></i>
            </div>
            Thùng rác trống. Không có tài khoản nhân sự nào bị xóa.
        </div>

        <div id="pagination-container" class="hidden p-4 border-t border-[#EAEAE7] flex flex-wrap items-center justify-between gap-3 text-xs"></div>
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
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-lg border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-[#EAF3EC] border-[#D5E6D8] text-[#477451]' : 'bg-[#FDF2F0] border-[#F2D9D4] text-[#A33B32]'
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
                ? `<img src="${u.avatar_url}" alt="${escapeHtml(u.fullname)}" class="w-9 h-9 rounded-full object-cover border border-[#EAEAE7]">`
                : `<div class="w-9 h-9 rounded-full bg-[#F4E8E1] text-[#B9653B] font-bold flex items-center justify-center text-xs uppercase">${initial}</div>`;

            let roleBadge = `<span class="inline-flex items-center gap-1 rounded-full bg-[#EAF2F5] px-2.5 py-1 text-[11px] font-semibold text-[#426B7A]">Nhân viên</span>`;
            if (u.role === 'Super Admin') roleBadge = `<span class="inline-flex items-center gap-1 rounded-full bg-[#FCE8E6] px-2.5 py-1 text-[11px] font-semibold text-[#A33B32]">Super Admin</span>`;
            else if (u.role === 'Admin') roleBadge = `<span class="inline-flex items-center gap-1 rounded-full bg-[#F1EAF7] px-2.5 py-1 text-[11px] font-semibold text-[#704A91]">Admin</span>`;

            const actions = canManage(u.role)
                ? `<button type="button" onclick="window.restoreStaff(${u.id})" class="px-3 py-1.5 bg-[#EAF3EC] hover:bg-[#DDEBDD] text-[#477451] rounded-md text-xs font-semibold transition inline-flex items-center gap-1 mr-1">
                       <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Khôi phục
                   </button>
                   <button type="button" onclick="window.forceDeleteStaff(${u.id})" class="px-3 py-1.5 bg-[#FDF2F0] hover:bg-[#F8E3DF] text-[#A33B32] rounded-md text-xs font-semibold transition inline-flex items-center gap-1">
                       <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Xóa vĩnh viễn
                   </button>`
                : `<span class="text-xs text-[#A3A3A3] italic">Không có quyền</span>`;

            return `
                <tr class="hover:bg-[#FAFAF8] transition">
                    <td class="p-4 font-mono text-[#A3A3A3]">#${u.id}</td>
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            ${avatar}
                            <span class="font-semibold text-[#262626]">${escapeHtml(u.fullname || 'Chưa đặt tên')}</span>
                        </div>
                    </td>
                    <td class="p-4">${roleBadge}</td>
                    <td class="p-4">
                        <p class="font-medium text-[#262626]">${escapeHtml(u.email)}</p>
                        <p class="text-[11px] text-[#858585] mt-1">${escapeHtml(u.phone_number || 'N/A')}</p>
                    </td>
                    <td class="p-4 text-[#858585] text-[11px]">${escapeHtml(u.deleted_at_fmt || '')}</td>
                    <td class="p-4 text-right whitespace-nowrap">${actions}</td>
                </tr>`;
        }).join('');
    }

    function renderPagination(meta) {
        const container = document.getElementById('pagination-container');
        if (!meta || meta.last_page <= 1) {
            container.innerHTML = `<div class="text-[#737373]">Tổng số: <span class="font-semibold text-[#262626]">${meta?.total || 0}</span> tài khoản</div>`;
            return;
        }
        let buttons = '';
        for (let i = 1; i <= meta.last_page; i++) {
            const active = i === meta.current_page ? 'bg-[#171717] text-white' : 'bg-[#F5F5F2] text-[#525252] hover:bg-[#EAEAE7]';
            buttons += `<button type="button" onclick="window.goTrashPage(${i})" class="w-8 h-8 rounded-md font-semibold transition ${active}">${i}</button>`;
        }
        container.innerHTML = `<div class="text-[#737373]">Tổng số: <span class="font-semibold text-[#262626]">${meta.total}</span></div><div class="flex flex-wrap gap-1">${buttons}</div>`;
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
