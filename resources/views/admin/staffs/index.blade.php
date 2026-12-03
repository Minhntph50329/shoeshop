@extends('layouts.admin')

@section('title', 'Quản lý nhân viên - Veloce Admin')
@section('page_title', 'Danh sách nhân viên & Quản trị')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">

    <!-- Header Actions -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <h2 class="text-xl font-bold text-slate-800">Quản lý nhân sự & Ban quản trị</h2>
            <p class="mt-1 text-sm leading-5 text-slate-500">
                Danh sách tài khoản Super Admin, Admin và Nhân viên. Phân quyền và quản lý tài khoản.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
            @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin']))
                <a href="{{ route('admin.staffs.trash') }}"
                   class="flex min-w-0 items-center justify-center gap-2 rounded-xl bg-slate-100 px-3 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-200 sm:px-4">
                    <i data-lucide="trash-2" class="h-4 w-4 shrink-0 text-slate-500"></i>
                    <span>Thùng rác</span>
                </a>

                <a href="{{ route('admin.staffs.create') }}"
                   class="flex min-w-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-3 py-2.5 text-xs font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700 sm:px-4">
                    <i data-lucide="user-plus" class="h-4 w-4 shrink-0"></i>
                    <span>Thêm nhân viên</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Filter & Search Bar -->
    <div class="w-full rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4">
        <form id="staff-filter-form"
              onsubmit="event.preventDefault(); window.submitStaffFilter();"
              class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

            <div class="relative min-w-0 sm:col-span-2">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </span>

                <input type="text"
                       id="filter-search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Tìm theo tên, email, sđt..."
                       class="w-full min-w-0 rounded-xl border border-slate-200 py-2.5 pl-9 pr-4 text-xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            <div class="min-w-0">
                <select id="filter-role"
                        name="role"
                        class="w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <option value="">-- Tất cả vai trò --</option>
                    <option value="Super Admin" {{ request('role') == 'Super Admin' ? 'selected' : '' }}>
                        Super Admin
                    </option>
                    <option value="Admin" {{ request('role') == 'Admin' ? 'selected' : '' }}>
                        Admin (Quản trị)
                    </option>
                    <option value="Staff" {{ request('role') == 'Staff' ? 'selected' : '' }}>
                        Staff (Nhân viên)
                    </option>
                </select>
            </div>

            <div class="flex min-w-0 gap-2">
                <select id="filter-status"
                        name="status"
                        class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs transition focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                        Hoạt động
                    </option>
                    <option value="locked" {{ request('status') == 'locked' ? 'selected' : '' }}>
                        Đã khóa
                    </option>
                </select>

                <button type="submit"
                        class="shrink-0 rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-slate-800 flex items-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                    <span>Lọc</span>
                </button>
                <button type="button"
                        onclick="window.resetStaffFilter();"
                        class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition shrink-0"
                        title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-slate-400">
        <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải danh sách nhân sự...</span>
    </div>

    <!-- Data Container -->
    <div id="staff-data-container" class="space-y-4 hidden">
        <!-- MOBILE: USER CARDS -->
        <div id="mobile-staff-list" class="space-y-3 md:hidden"></div>

        <!-- DESKTOP/TABLET: DATA TABLE -->
        <div id="desktop-staff-table-container" class="hidden overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/80 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="p-4">Nhân viên</th>
                            <th class="p-4">Số điện thoại</th>
                            <th class="p-4">Vai trò</th>
                            <th class="p-4">Trạng thái</th>
                            <th class="p-4">Ngày tạo</th>
                            <th class="p-4 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-staff-tbody" class="divide-y divide-slate-100 text-xs text-slate-600"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-2xl border border-slate-100 bg-white p-12 text-center shadow-sm">
        <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
            <i data-lucide="users" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-slate-700">Không tìm thấy tài khoản nhân viên nào</h4>
        <p class="text-xs text-slate-400 mt-1">Thử thay đổi điều kiện tìm kiếm hoặc bộ lọc.</p>
    </div>

    <!-- Pagination Container -->
    <div id="pagination-container" class="hidden rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs"></div>

</div>

<script>
(function() {
    const API_URL = "{{ url('/api/staffs') }}";
    const CSRF_TOKEN = '{{ csrf_token() }}';
    const CURRENT_USER_ID = {{ auth()->id() }};
    const IS_SUPER_ADMIN = {{ auth()->user()->hasRole('Super Admin') ? 'true' : 'false' }};
    const IS_ADMIN = {{ auth()->user()->hasRole('Admin') ? 'true' : 'false' }};
    const ASSIGNABLE_ROLES = @json($roles->pluck('name')->values());
    let currentPage = 1;

    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'
        }`;
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        toast.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 shrink-0"></i><span>${escapeHtml(message)}</span>`;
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
        return String(str).replace(/[&<>"']/g, m => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[m]);
    }

    function getPermissions(user) {
        const isCurrentUser = (CURRENT_USER_ID === user.id);
        const targetRole = user.role || 'Staff';

        let canEditRole = false;
        if (!isCurrentUser && (IS_SUPER_ADMIN || IS_ADMIN)) {
            if (IS_SUPER_ADMIN) canEditRole = true;
            else if (IS_ADMIN && !['Super Admin', 'Admin'].includes(targetRole)) canEditRole = true;
        }

        let canEditUser = false;
        if (IS_SUPER_ADMIN) {
            canEditUser = true;
        } else if (IS_ADMIN) {
            if (isCurrentUser || !['Super Admin', 'Admin'].includes(targetRole)) canEditUser = true;
        }

        let canToggleUser = false;
        let canDeleteUser = false;
        if (!isCurrentUser && (IS_SUPER_ADMIN || IS_ADMIN)) {
            if (IS_SUPER_ADMIN) {
                canToggleUser = true;
                canDeleteUser = true;
            } else if (IS_ADMIN && !['Super Admin', 'Admin'].includes(targetRole)) {
                canToggleUser = true;
                canDeleteUser = true;
            }
        }

        return { isCurrentUser, canEditRole, canEditUser, canToggleUser, canDeleteUser };
    }

    function renderRoleBadge(role) {
        if (role === 'Super Admin') {
            return `<span class="inline-flex items-center gap-1 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700">
                <i data-lucide="shield-alert" class="h-3 w-3 shrink-0"></i>
                <span class="truncate">Super Admin</span>
            </span>`;
        }
        if (role === 'Admin') {
            return `<span class="inline-flex items-center gap-1 rounded-full border border-purple-200 bg-purple-50 px-2.5 py-1 text-[11px] font-bold text-purple-700">
                <i data-lucide="shield-check" class="h-3 w-3 shrink-0"></i>
                <span class="truncate">Admin</span>
            </span>`;
        }
        return `<span class="inline-flex items-center gap-1 rounded-full border border-sky-200 bg-sky-50 px-2.5 py-1 text-[11px] font-bold text-sky-700">
            <i data-lucide="user-check" class="h-3 w-3 shrink-0"></i>
            <span class="truncate">Nhân viên</span>
        </span>`;
    }

    function renderRoleControl(user, perms, isMobile = false) {
        if (perms.canEditRole && ASSIGNABLE_ROLES.length > 0) {
            const options = ASSIGNABLE_ROLES.map(r =>
                `<option value="${escapeHtml(r)}" ${user.role === r ? 'selected' : ''}>${escapeHtml(r)}</option>`
            ).join('');
            const cls = isMobile
                ? 'w-full min-w-0 rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-[11px] font-semibold focus:outline-none focus:ring-1 focus:ring-indigo-500'
                : 'rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-[11px] font-semibold focus:outline-none focus:ring-1 focus:ring-indigo-500';
            return `<select onchange="window.updateStaffRole(${user.id}, this.value, this)" data-prev="${escapeHtml(user.role)}" class="${cls}">${options}</select>`;
        }
        return renderRoleBadge(user.role);
    }

    function initFiltersFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('search')) document.getElementById('filter-search').value = urlParams.get('search');
        if (urlParams.has('role')) document.getElementById('filter-role').value = urlParams.get('role');
        if (urlParams.has('status')) document.getElementById('filter-status').value = urlParams.get('status');
        if (urlParams.has('page')) currentPage = parseInt(urlParams.get('page')) || 1;
    }

    window.submitStaffFilter = function() {
        const search = document.getElementById('filter-search').value.trim();
        const role = document.getElementById('filter-role').value;
        const status = document.getElementById('filter-status').value;

        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (role) params.append('role', role);
        if (status) params.append('status', status);

        const queryStr = params.toString();
        window.history.pushState({}, '', queryStr ? `${window.location.pathname}?${queryStr}` : window.location.pathname);

        currentPage = 1;
        fetchStaffs(1);
    };

    window.resetStaffFilter = function() {
        document.getElementById('filter-search').value = '';
        document.getElementById('filter-role').value = '';
        document.getElementById('filter-status').value = '';
        window.history.pushState({}, '', window.location.pathname);
        currentPage = 1;
        fetchStaffs(1);
    };

    async function fetchStaffs(page = 1) {
        const loadingState = document.getElementById('loading-state');
        const dataContainer = document.getElementById('staff-data-container');
        const emptyState = document.getElementById('empty-state');
        const paginationContainer = document.getElementById('pagination-container');

        if (loadingState) loadingState.classList.remove('hidden');
        if (dataContainer) dataContainer.classList.add('hidden');
        if (emptyState) emptyState.classList.add('hidden');
        if (paginationContainer) paginationContainer.classList.add('hidden');

        const params = new URLSearchParams({ page, per_page: 10 });
        const search = document.getElementById('filter-search').value.trim();
        const role = document.getElementById('filter-role').value;
        const status = document.getElementById('filter-status').value;
        if (search) params.append('search', search);
        if (role) params.append('role', role);
        if (status) params.append('status', status);

        try {
            const res = await fetch(`${API_URL}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();
            if (loadingState) loadingState.classList.add('hidden');

            if (json.success && json.data && json.data.length > 0) {
                renderDesktopTable(json.data);
                renderMobileList(json.data);
                renderPagination(json.meta);
                if (dataContainer) dataContainer.classList.remove('hidden');
                if (paginationContainer) paginationContainer.classList.remove('hidden');
            } else {
                if (emptyState) emptyState.classList.remove('hidden');
            }
            if (window.lucide) lucide.createIcons();
        } catch (err) {
            if (loadingState) loadingState.classList.add('hidden');
            if (emptyState) emptyState.classList.remove('hidden');
            showToast('error', 'Không thể tải danh sách nhân sự.');
            console.error(err);
        }
    }

    function renderDesktopTable(staffs) {
        const tbody = document.getElementById('desktop-staff-tbody');
        if (!tbody) return;

        tbody.innerHTML = staffs.map(u => {
            const perms = getPermissions(u);
            const initial = escapeHtml((u.fullname || u.email || 'S').substr(0, 1));
            const avatarHtml = u.avatar_url
                ? `<img src="${u.avatar_url}" alt="${escapeHtml(u.fullname)}" class="h-10 w-10 shrink-0 rounded-full border border-slate-200 object-cover">`
                : `<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-black uppercase text-indigo-600">${initial}</div>`;

            const statusBadge = u.status === 'active'
                ? `<span class="inline-flex items-center gap-1 rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Hoạt động</span>`
                : `<span class="inline-flex items-center gap-1 rounded-full border border-rose-100 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700" title="${escapeHtml(u.reason_lock || '')}"><span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>Đã khóa</span>`;

            const toggleBtn = perms.canToggleUser ? `
                <button type="button" onclick="window.toggleStaffStatus(${u.id}, '${u.status}')"
                    class="rounded-lg p-1.5 text-slate-500 transition ${u.status === 'active' ? 'hover:bg-rose-50 hover:text-rose-600' : 'hover:bg-emerald-50 hover:text-emerald-600'}"
                    title="${u.status === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản'}">
                    <i data-lucide="${u.status === 'active' ? 'lock' : 'unlock'}" class="h-4 w-4"></i>
                </button>` : '';

            const editBtn = perms.canEditUser ? `
                <a href="{{ url('admin/staffs') }}/${u.id}/edit" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-amber-50 hover:text-amber-600" title="Chỉnh sửa">
                    <i data-lucide="edit-3" class="h-4 w-4"></i>
                </a>` : '';

            const deleteBtn = perms.canDeleteUser ? `
                <button type="button" onclick="window.deleteStaff(${u.id})" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Xóa mềm (vào thùng rác)">
                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                </button>` : '';

            return `
                <tr class="transition hover:bg-slate-50/50">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            ${avatarHtml}
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="truncate font-bold text-slate-900">${escapeHtml(u.fullname || 'Chưa cập nhật')}</span>
                                    ${perms.isCurrentUser ? '<span class="rounded bg-indigo-50 px-1.5 py-0.5 text-[10px] font-bold text-indigo-600">Bạn</span>' : ''}
                                </div>
                                <p class="truncate text-[11px] text-slate-400">${escapeHtml(u.email)}</p>
                            </div>
                        </div>
                    </td>
                    <td class="whitespace-nowrap p-4 font-medium text-slate-700">${escapeHtml(u.phone_number || 'N/A')}</td>
                    <td class="whitespace-nowrap p-4">${renderRoleControl(u, perms, false)}</td>
                    <td class="whitespace-nowrap p-4">${statusBadge}</td>
                    <td class="whitespace-nowrap p-4 text-[11px] text-slate-400">${escapeHtml(u.created_at_fmt || 'N/A')}</td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="{{ url('admin/staffs') }}/${u.id}" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-indigo-50 hover:text-indigo-600" title="Xem chi tiết">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </a>
                            ${editBtn}
                            ${toggleBtn}
                            ${deleteBtn}
                        </div>
                    </td>
                </tr>`;
        }).join('');
    }

    function renderMobileList(staffs) {
        const container = document.getElementById('mobile-staff-list');
        if (!container) return;

        container.innerHTML = staffs.map(u => {
            const perms = getPermissions(u);
            const initial = escapeHtml((u.fullname || u.email || 'S').substr(0, 1));
            const avatarHtml = u.avatar_url
                ? `<img src="${u.avatar_url}" alt="${escapeHtml(u.fullname)}" class="h-11 w-11 shrink-0 rounded-full border border-slate-200 object-cover">`
                : `<div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-black uppercase text-indigo-600">${initial}</div>`;

            const statusBadge = u.status === 'active'
                ? `<span class="inline-flex items-center gap-1 rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700"><span class="h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-500"></span>Hoạt động</span>`
                : `<span class="inline-flex max-w-full items-center gap-1 rounded-full border border-rose-100 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700" title="${escapeHtml(u.reason_lock || '')}"><span class="h-1.5 w-1.5 shrink-0 rounded-full bg-rose-500"></span>Đã khóa</span>`;

            return `
                <div class="w-full overflow-hidden rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <div class="flex min-w-0 items-start gap-3">
                        ${avatarHtml}
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5">
                                <h4 class="truncate text-sm font-bold text-slate-900">${escapeHtml(u.fullname || 'Chưa cập nhật')}</h4>
                                ${perms.isCurrentUser ? '<span class="rounded bg-indigo-50 px-1.5 py-0.5 text-[10px] font-bold text-indigo-600">Bạn</span>' : ''}
                            </div>
                            <p class="mt-0.5 break-all text-[11px] leading-4 text-slate-400">${escapeHtml(u.email)}</p>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Số điện thoại</p>
                            <p class="mt-1 truncate text-xs font-semibold text-slate-700">${escapeHtml(u.phone_number || 'N/A')}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Ngày tạo</p>
                            <p class="mt-1 truncate text-xs font-semibold text-slate-700">${escapeHtml(u.created_at_fmt || 'N/A')}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Vai trò</p>
                            <div class="mt-1">${renderRoleControl(u, perms, true)}</div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Trạng thái</p>
                            <div class="mt-1">${statusBadge}</div>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                        <a href="{{ url('admin/staffs') }}/${u.id}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-indigo-50 hover:text-indigo-600" title="Xem chi tiết">
                            <i data-lucide="eye" class="h-4 w-4"></i>
                        </a>
                        ${perms.canEditUser ? `<a href="{{ url('admin/staffs') }}/${u.id}/edit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-amber-50 hover:text-amber-600" title="Chỉnh sửa"><i data-lucide="edit-3" class="h-4 w-4"></i></a>` : ''}
                        ${perms.canToggleUser ? `<button type="button" onclick="window.toggleStaffStatus(${u.id}, '${u.status}')" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition ${u.status === 'active' ? 'hover:bg-rose-50 hover:text-rose-600' : 'hover:bg-emerald-50 hover:text-emerald-600'}" title="${u.status === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản'}"><i data-lucide="${u.status === 'active' ? 'lock' : 'unlock'}" class="h-4 w-4"></i></button>` : ''}
                        ${perms.canDeleteUser ? `<button type="button" onclick="window.deleteStaff(${u.id})" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Xóa mềm (vào thùng rác)"><i data-lucide="trash-2" class="h-4 w-4"></i></button>` : ''}
                    </div>
                </div>`;
        }).join('');
    }

    function renderPagination(meta) {
        const container = document.getElementById('pagination-container');
        if (!container || !meta) return;
        if (meta.last_page <= 1) {
            container.innerHTML = `<div class="text-slate-500">Hiển thị <span class="font-bold text-slate-800">${meta.from || 0}-${meta.to || 0}</span> trên tổng số <span class="font-bold text-slate-800">${meta.total || 0}</span> nhân sự</div>`;
            return;
        }

        let buttons = '';
        for (let i = 1; i <= meta.last_page; i++) {
            const active = i === meta.current_page
                ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200'
                : 'bg-slate-50 text-slate-600 hover:bg-slate-100';
            buttons += `<button type="button" onclick="window.goToStaffPage(${i})" class="w-8 h-8 rounded-lg font-bold transition ${active}">${i}</button>`;
        }

        container.innerHTML = `
            <div class="text-slate-500">Hiển thị <span class="font-bold text-slate-800">${meta.from || 0}-${meta.to || 0}</span> trên tổng số <span class="font-bold text-slate-800">${meta.total || 0}</span> nhân sự</div>
            <div class="flex items-center gap-1">${buttons}</div>
        `;
    }

    window.goToStaffPage = function(page) {
        currentPage = page;
        const params = new URLSearchParams(window.location.search);
        params.set('page', page);
        window.history.pushState({}, '', `${window.location.pathname}?${params.toString()}`);
        fetchStaffs(page);
    };

    window.updateStaffRole = async function(id, newRole, selectEl) {
        const prevRole = selectEl.getAttribute('data-prev');
        try {
            const res = await fetch(`${API_URL}/${id}/role`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ role: newRole })
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message);
                fetchStaffs(currentPage);
            } else {
                selectEl.value = prevRole;
                showToast('error', json.message || 'Không thể cập nhật vai trò.');
            }
        } catch (err) {
            selectEl.value = prevRole;
            showToast('error', 'Lỗi kết nối khi cập nhật vai trò.');
        }
    };

    window.toggleStaffStatus = async function(id, currentStatus) {
        if (currentStatus === 'active' && !confirm('Bạn có muốn khóa tài khoản này?')) return;
        try {
            const res = await fetch(`${API_URL}/${id}/toggle-status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message);
                fetchStaffs(currentPage);
            } else {
                showToast('error', json.message || 'Không thể đổi trạng thái.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối khi đổi trạng thái.');
        }
    };

    window.deleteStaff = async function(id) {
        if (!confirm('Bạn có chắc muốn chuyển tài khoản này vào thùng rác?')) return;
        try {
            const res = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message);
                fetchStaffs(currentPage);
            } else {
                showToast('error', json.message || 'Không thể xóa tài khoản.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối khi xóa tài khoản.');
        }
    };

    document.addEventListener('DOMContentLoaded', function() {
        initFiltersFromUrl();
        fetchStaffs(currentPage);

        if (typeof window.initAdminSearchSuggest === 'function') {
            window.initAdminSearchSuggest({
                inputId: 'filter-search',
                apiUrl: "{{ url('/api/staffs') }}",
                paramName: 'search',
                headerTitle: 'Gợi ý nhân sự',
                mapItem: (u) => ({
                    title: u.fullname || u.email,
                    subtitle: `${u.email || ''} ${u.phone_number ? '• ' + u.phone_number : ''}`.trim(),
                    image: u.avatar_url,
                    icon: 'shield-check',
                    badge: u.role_label || u.role,
                    badgeClass: u.role === 'Super Admin' ? 'bg-rose-50 text-rose-700' : (u.role === 'Admin' ? 'bg-purple-50 text-purple-700' : 'bg-sky-50 text-sky-700'),
                    fillValue: u.fullname || u.email
                }),
                onSelect: () => window.submitStaffFilter()
            });
        }
    });
})();
</script>
@endsection
