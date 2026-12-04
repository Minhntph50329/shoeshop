@extends('layouts.admin')

@section('title', 'Quản lý nhân viên - Veloce Admin')
@section('page_title', 'Danh sách nhân viên & Quản trị')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">

    <!-- Header Actions -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#D97745]">VELOCE / NHÂN SỰ</p>
            <h2 class="mt-0.5 text-xl font-bold text-[#171717]">Quản lý Nhân viên</h2>
            <p class="mt-1 text-xs text-[#737373]">
                Danh sách tài khoản Super Admin, Admin và Nhân viên. Phân quyền và quản lý tài khoản.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-2.5 sm:flex sm:flex-wrap sm:items-center">
            @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin']))
                <a href="{{ route('admin.staffs.trash') }}"
                   class="inline-flex min-w-0 items-center justify-center gap-2 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3.5 py-2 text-xs font-semibold text-[#171717] transition hover:bg-[#FAFAF8]">
                    <i data-lucide="trash-2" class="h-3.5 w-3.5 shrink-0 text-[#737373]"></i>
                    <span>Thùng rác</span>
                </a>

                <a href="{{ route('admin.staffs.create') }}"
                   class="inline-flex min-w-0 items-center justify-center gap-2 rounded-lg bg-[#D97745] px-4 py-2 text-xs font-semibold text-[#FFFFFF] transition hover:bg-[#C56838]">
                    <i data-lucide="plus" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Thêm Nhân viên</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="pointer-events-none fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    <!-- Filter & Search Bar -->
    <div class="w-full rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
        <div class="mb-3 flex items-center gap-2 text-xs font-semibold text-[#171717]">
            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5 text-[#737373]"></i>
            <span>Bộ lọc Nhân viên</span>
        </div>

        <form id="staff-filter-form"
              onsubmit="event.preventDefault(); window.submitStaffFilter();"
              class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">

            <div class="relative min-w-0 sm:col-span-2 lg:col-span-4">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#737373]">
                    <i data-lucide="search" class="h-3.5 w-3.5"></i>
                </span>

                <input type="text"
                       id="filter-search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Tìm theo tên, email, sđt..."
                       class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] py-2 pr-3.5 pl-9 text-xs text-[#171717] placeholder:text-[#737373] transition focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
            </div>

            <div class="min-w-0 lg:col-span-3">
                <select id="filter-role"
                        name="role"
                        class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả vai trò</option>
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

            <div class="min-w-0 lg:col-span-3">
                <select id="filter-status"
                        name="status"
                        class="w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-2 text-xs text-[#171717] transition focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                        Hoạt động
                    </option>
                    <option value="locked" {{ request('status') == 'locked' ? 'selected' : '' }}>
                        Đã khóa
                    </option>
                </select>
            </div>

            <div class="flex min-w-0 items-center gap-2 lg:col-span-2">
                <button type="submit"
                        class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#171717] px-3.5 py-2 text-xs font-semibold text-[#FFFFFF] transition hover:bg-neutral-800">
                    <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                    <span>Lọc dữ liệu</span>
                </button>
                <button type="button"
                        onclick="window.resetStaffFilter();"
                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]"
                        title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loading-state" class="flex w-full flex-col items-center justify-center rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] py-12 text-[#737373]">
        <div class="h-7 w-7 animate-spin rounded-full border-2 border-[#D97745] border-t-transparent"></div>
        <span class="mt-3 text-xs font-medium">Đang tải danh sách nhân sự...</span>
    </div>

    <!-- Data Container -->
    <div id="staff-data-container" class="hidden space-y-4">
        <!-- MOBILE: USER CARDS -->
        <div id="mobile-staff-list" class="space-y-3 md:hidden"></div>

        <!-- DESKTOP/TABLET: DATA TABLE + FOOTER PAGINATION -->
        <div id="desktop-staff-table-container" class="hidden overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] md:block">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[11px] font-bold uppercase tracking-wider text-[#737373]">
                            <th class="px-5 py-3.5">Nhân viên</th>
                            <th class="px-5 py-3.5">Số điện thoại</th>
                            <th class="px-5 py-3.5">Vai trò</th>
                            <th class="px-5 py-3.5">Trạng thái</th>
                            <th class="px-5 py-3.5">Ngày tạo</th>
                            <th class="px-5 py-3.5 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="desktop-staff-tbody" class="divide-y divide-[#EAEAE7] text-xs text-[#171717]"></tbody>
                </table>
            </div>

            <!-- Pagination Container (Footer inside Table Card) -->
            <div id="pagination-container" class="hidden flex-col items-center justify-between gap-3 border-t border-[#EAEAE7] bg-[#FFFFFF] px-5 py-3.5 text-xs sm:flex-row"></div>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-12 text-center">
        <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-[#FAFAF8] text-[#737373]">
            <i data-lucide="users" class="h-5 w-5"></i>
        </div>
        <h4 class="text-sm font-semibold text-[#171717]">Không tìm thấy tài khoản nhân viên nào</h4>
        <p class="mt-1 text-xs text-[#737373]">Thử thay đổi điều kiện tìm kiếm hoặc bộ lọc.</p>
    </div>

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
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-lg border text-xs font-medium transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-[#FFFFFF] border-[#EAEAE7] text-[#171717]' : 'bg-[#FFF7F3] border-[#F1D2C3] text-[#A64F2B]'
        }`;
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        const iconColor = type === 'success' ? 'text-emerald-600' : 'text-[#D97745]';
        toast.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 shrink-0 ${iconColor}"></i><span>${escapeHtml(message)}</span>`;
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
            return `<span class="inline-flex items-center gap-1 rounded-md border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1 text-[11px] font-semibold text-[#D97745]">
                Super Admin
            </span>`;
        }
        if (role === 'Admin') {
            return `<span class="inline-flex items-center gap-1 rounded-md border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1 text-[11px] font-semibold text-[#171717]">
                Admin
            </span>`;
        }
        return `<span class="inline-flex items-center gap-1 rounded-md border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1 text-[11px] font-semibold text-[#737373]">
            Nhân viên
        </span>`;
    }

    function renderRoleControl(user, perms, isMobile = false) {
        if (perms.canEditRole && ASSIGNABLE_ROLES.length > 0) {
            const options = ASSIGNABLE_ROLES.map(r =>
                `<option value="${escapeHtml(r)}" ${user.role === r ? 'selected' : ''}>${escapeHtml(r)}</option>`
            ).join('');
            const cls = isMobile
                ? 'w-full min-w-0 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1.5 text-[11px] font-semibold text-[#171717] focus:border-[#D97745] focus:outline-none'
                : 'rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-1.5 text-[11px] font-semibold text-[#171717] focus:border-[#D97745] focus:outline-none';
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
        if (paginationContainer) {
            paginationContainer.classList.add('hidden');
            paginationContainer.classList.remove('flex');
        }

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
                if (paginationContainer) {
                    paginationContainer.classList.remove('hidden');
                    paginationContainer.classList.add('flex');
                }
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
                ? `<img src="${u.avatar_url}" alt="${escapeHtml(u.fullname)}" class="h-9 w-9 shrink-0 rounded-full border border-[#EAEAE7] object-cover">`
                : `<div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#EAEAE7] bg-[#FAFAF8] text-xs font-bold uppercase text-[#171717]">${initial}</div>`;

            const statusBadge = u.status === 'active'
                ? `<span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Hoạt động</span>`
                : `<span class="inline-flex items-center gap-1.5 rounded-full bg-[#FAFAF8] border border-[#EAEAE7] px-2.5 py-1 text-[11px] font-semibold text-[#737373]" title="${escapeHtml(u.reason_lock || '')}"><span class="h-1.5 w-1.5 rounded-full bg-[#737373]"></span>Đã khóa</span>`;

            const toggleBtn = perms.canToggleUser ? `
                <button type="button" onclick="window.toggleStaffStatus(${u.id}, '${u.status}')"
                    class="rounded-md p-1.5 text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]"
                    title="${u.status === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản'}">
                    <i data-lucide="${u.status === 'active' ? 'lock' : 'unlock'}" class="h-4 w-4"></i>
                </button>` : '';

            const editBtn = perms.canEditUser ? `
                <a href="{{ url('admin/staffs') }}/${u.id}/edit" class="rounded-md p-1.5 text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]" title="Chỉnh sửa">
                    <i data-lucide="pencil" class="h-4 w-4"></i>
                </a>` : '';

            const deleteBtn = perms.canDeleteUser ? `
                <button type="button" onclick="window.deleteStaff(${u.id})" class="rounded-md p-1.5 text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#D97745]" title="Xóa mềm (vào thùng rác)">
                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                </button>` : '';

            return `
                <tr class="transition hover:bg-[#FAFAF8]">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            ${avatarHtml}
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="truncate font-semibold text-[#171717]">${escapeHtml(u.fullname || 'Chưa cập nhật')}</span>
                                    ${perms.isCurrentUser ? '<span class="rounded bg-[#FFF7F3] px-1.5 py-0.5 text-[10px] font-semibold text-[#D97745]">Bạn</span>' : ''}
                                </div>
                                <p class="truncate text-[11px] text-[#737373]">${escapeHtml(u.email)}</p>
                            </div>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5 font-medium text-[#171717]">${escapeHtml(u.phone_number || 'N/A')}</td>
                    <td class="whitespace-nowrap px-5 py-3.5">${renderRoleControl(u, perms, false)}</td>
                    <td class="whitespace-nowrap px-5 py-3.5">${statusBadge}</td>
                    <td class="whitespace-nowrap px-5 py-3.5 text-[11px] text-[#737373]">${escapeHtml(u.created_at_fmt || 'N/A')}</td>
                    <td class="px-5 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ url('admin/staffs') }}/${u.id}" class="rounded-md p-1.5 text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]" title="Xem chi tiết">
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
                ? `<img src="${u.avatar_url}" alt="${escapeHtml(u.fullname)}" class="h-10 w-10 shrink-0 rounded-full border border-[#EAEAE7] object-cover">`
                : `<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-[#EAEAE7] bg-[#FAFAF8] text-xs font-bold uppercase text-[#171717]">${initial}</div>`;

            const statusBadge = u.status === 'active'
                ? `<span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700"><span class="h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-500"></span>Hoạt động</span>`
                : `<span class="inline-flex max-w-full items-center gap-1.5 rounded-full border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-0.5 text-[11px] font-semibold text-[#737373]" title="${escapeHtml(u.reason_lock || '')}"><span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#737373]"></span>Đã khóa</span>`;

            return `
                <div class="w-full overflow-hidden rounded-xl border border-[#EAEAE7] bg-[#FFFFFF] p-4">
                    <div class="flex min-w-0 items-start gap-3">
                        ${avatarHtml}
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5">
                                <h4 class="truncate text-sm font-semibold text-[#171717]">${escapeHtml(u.fullname || 'Chưa cập nhật')}</h4>
                                ${perms.isCurrentUser ? '<span class="rounded bg-[#FFF7F3] px-1.5 py-0.5 text-[10px] font-semibold text-[#D97745]">Bạn</span>' : ''}
                            </div>
                            <p class="mt-0.5 break-all text-[11px] leading-4 text-[#737373]">${escapeHtml(u.email)}</p>
                        </div>
                    </div>

                    <div class="mt-3.5 grid grid-cols-2 gap-3 border-t border-[#EAEAE7] pt-3.5">
                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-[#737373]">Số điện thoại</p>
                            <p class="mt-1 truncate text-xs font-medium text-[#171717]">${escapeHtml(u.phone_number || 'N/A')}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-[#737373]">Ngày tạo</p>
                            <p class="mt-1 truncate text-xs font-medium text-[#171717]">${escapeHtml(u.created_at_fmt || 'N/A')}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-[#737373]">Vai trò</p>
                            <div class="mt-1">${renderRoleControl(u, perms, true)}</div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-[#737373]">Trạng thái</p>
                            <div class="mt-1">${statusBadge}</div>
                        </div>
                    </div>

                    <div class="mt-3.5 flex items-center justify-end gap-1.5 border-t border-[#EAEAE7] pt-3">
                        <a href="{{ url('admin/staffs') }}/${u.id}" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:text-[#171717]" title="Xem chi tiết">
                            <i data-lucide="eye" class="h-4 w-4"></i>
                        </a>
                        ${perms.canEditUser ? `<a href="{{ url('admin/staffs') }}/${u.id}/edit" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:text-[#171717]" title="Chỉnh sửa"><i data-lucide="pencil" class="h-4 w-4"></i></a>` : ''}
                        ${perms.canToggleUser ? `<button type="button" onclick="window.toggleStaffStatus(${u.id}, '${u.status}')" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:text-[#171717]" title="${u.status === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản'}"><i data-lucide="${u.status === 'active' ? 'lock' : 'unlock'}" class="h-4 w-4"></i></button>` : ''}
                        ${perms.canDeleteUser ? `<button type="button" onclick="window.deleteStaff(${u.id})" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FFFFFF] text-[#737373] transition hover:text-[#D97745]" title="Xóa mềm (vào thùng rác)"><i data-lucide="trash-2" class="h-4 w-4"></i></button>` : ''}
                    </div>
                </div>`;
        }).join('');
    }

    function renderPagination(meta) {
        const container = document.getElementById('pagination-container');
        if (!container || !meta) return;
        if (meta.last_page <= 1) {
            container.innerHTML = `<div class="text-[#737373]">Hiển thị <span class="font-semibold text-[#171717]">${meta.from || 0}-${meta.to || 0}</span> trong tổng số <span class="font-semibold text-[#171717]">${meta.total || 0}</span> nhân sự</div>`;
            return;
        }

        let buttons = '';
        for (let i = 1; i <= meta.last_page; i++) {
            const active = i === meta.current_page
                ? 'bg-[#171717] text-[#FFFFFF]'
                : 'border border-[#EAEAE7] bg-[#FFFFFF] text-[#171717] hover:bg-[#FAFAF8]';
            buttons += `<button type="button" onclick="window.goToStaffPage(${i})" class="h-7 w-7 rounded-md text-xs font-semibold transition ${active}">${i}</button>`;
        }

        container.innerHTML = `
            <div class="text-[#737373]">Hiển thị <span class="font-semibold text-[#171717]">${meta.from || 0}-${meta.to || 0}</span> trong tổng số <span class="font-semibold text-[#171717]">${meta.total || 0}</span> nhân sự</div>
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
                    badgeClass: u.role === 'Super Admin' ? 'bg-[#FFF7F3] text-[#D97745]' : 'bg-[#FAFAF8] text-[#171717]',
                    fillValue: u.fullname || u.email
                }),
                onSelect: () => window.submitStaffFilter()
            });
        }
    });
})();
</script>
@endsection