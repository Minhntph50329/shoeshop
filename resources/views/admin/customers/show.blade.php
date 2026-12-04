@extends('layouts.admin')

@section('title', 'Chi tiết người dùng - Veloce Admin')
@section('page_title', 'Chi tiết người dùng')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-[#171717]">Chi tiết tài khoản #{{ $customer->id }}</h2>
            <p class="text-sm text-[#737373]">Xem đầy đủ thông tin cá nhân, danh sách địa chỉ, giỏ hàng và lịch sử đơn hàng</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.customers.edit', $customer->id) }}" class="flex items-center gap-2 px-4 py-2.5 bg-[#D97745] hover:bg-[#BD6339] text-white rounded-xl text-xs font-bold transition shadow-none">
                <i data-lucide="edit-3" class="w-4 h-4"></i> Chỉnh sửa
            </a>
            <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-2 px-4 py-2.5 bg-[#F3F3F0] hover:bg-[#EAEAE7] text-[#404040] rounded-xl text-xs font-bold transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
            </a>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Overview Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="bg-white p-6 rounded-xl border border-[#EAEAE7] shadow-none space-y-4 text-center md:text-left flex flex-col items-center md:items-start">
            @if($customer->avatar)
                <img src="{{ asset($customer->avatar) }}" alt="{{ $customer->fullname }}" class="w-24 h-24 rounded-xl object-cover border-4 border-[#FCEDE5] shadow-sm">
            @else
                <div class="w-24 h-24 rounded-xl bg-[#FCEDE5] text-[#B85F35] font-black flex items-center justify-center text-3xl uppercase border-4 border-[#FCEDE5] shadow-sm">
                    {{ substr($customer->fullname ?? $customer->email, 0, 1) }}
                </div>
            @endif

            <div>
                <h3 class="text-lg font-black text-[#171717]">{{ $customer->fullname ?? 'Chưa cập nhật tên' }}</h3>
                <p class="text-xs text-[#737373]">{{ $customer->email }}</p>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <span class="px-3 py-1 bg-[#F3F3F0] text-[#404040] rounded-full text-xs font-semibold inline-flex items-center gap-1">
                    <i data-lucide="user" class="w-3.5 h-3.5"></i> Khách hàng
                </span>

                <span id="profile-status-badge">
                    @if($customer->status === 'active')
                        <span class="px-3 py-1 bg-[#EFF6F0] text-[#356343] rounded-full text-xs font-bold border border-[#D7E7D8] inline-flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EFF6F0]0"></span> Hoạt động
                        </span>
                    @else
                        <span class="px-3 py-1 bg-[#FBF0EE] text-[#A84F45] rounded-full text-xs font-bold border border-[#F0D5D0] inline-flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#FBF0EE]0"></span> Đã khóa
                        </span>
                    @endif
                </span>
            </div>

            <!-- Quick Toggle Status Button -->
            <div class="w-full pt-1">
                <button type="button" id="btn-toggle-status" onclick="window.toggleCurrentCustomerStatus()"
                    class="w-full py-2 px-3 text-xs font-bold rounded-xl border transition flex items-center justify-center gap-1.5 {{ $customer->status === 'active' ? 'border-[#EBC4BC] bg-[#FBF0EE] hover:bg-[#F7E3DF] text-[#A84F45]' : 'border-[#C6DEC9] bg-[#EFF6F0] hover:bg-[#E2EFE4] text-[#356343]' }}">
                    <i data-lucide="{{ $customer->status === 'active' ? 'lock' : 'unlock' }}" class="w-3.5 h-3.5"></i>
                    <span>{{ $customer->status === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}</span>
                </button>
            </div>

            <div id="lock-reason-box" class="w-full p-3 bg-[#FBF0EE] border border-[#F0D5D0] rounded-xl text-left space-y-1 {{ $customer->status === 'locked' && $customer->reason_lock ? '' : 'hidden' }}">
                <span class="text-[11px] font-bold uppercase text-[#A84F45] block">Lý do khóa:</span>
                <p id="lock-reason-text" class="text-xs text-[#B65F54] font-medium">{{ $customer->reason_lock }}</p>
            </div>
        </div>

        <!-- Details Info -->
        <div class="md:col-span-2 bg-white p-6 rounded-xl border border-[#EAEAE7] shadow-none space-y-4">
            <h3 class="text-sm font-bold text-[#171717] uppercase tracking-wider border-b pb-3 border-[#EAEAE7]">Thông tin chi tiết</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="p-3 bg-[#FAFAF8] rounded-xl space-y-1">
                    <span class="text-[#737373] font-semibold block">Số điện thoại:</span>
                    <span class="font-bold text-[#171717]">{{ $customer->phone_number ?? 'Chưa cập nhật' }}</span>
                </div>

                <div class="p-3 bg-[#FAFAF8] rounded-xl space-y-1">
                    <span class="text-[#737373] font-semibold block">Giới tính:</span>
                    <span class="font-bold text-[#171717]">
                        @if($customer->gender === 'male') Nam
                        @elseif($customer->gender === 'female') Nữ
                        @elseif($customer->gender === 'other') Khác
                        @else Chưa cập nhật @endif
                    </span>
                </div>

                <div class="p-3 bg-[#FAFAF8] rounded-xl space-y-1">
                    <span class="text-[#737373] font-semibold block">Ngày sinh:</span>
                    <span class="font-bold text-[#171717]">{{ $customer->birthday ? $customer->birthday->format('d/m/Y') : 'Chưa cập nhật' }}</span>
                </div>

                <div class="p-3 bg-[#FAFAF8] rounded-xl space-y-1">
                    <span class="text-[#737373] font-semibold block">Ngày tạo tài khoản:</span>
                    <span class="font-bold text-[#171717]">{{ $customer->created_at ? $customer->created_at->format('d/m/Y H:i:s') : 'N/A' }}</span>
                </div>
            </div>

            <!-- Bank Information -->
            <div class="pt-2">
                <h4 class="text-xs font-bold text-[#171717] uppercase tracking-wider mb-3">Tài khoản Ngân hàng</h4>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div class="p-3 border border-[#EAEAE7] rounded-xl">
                        <span class="text-[#737373] block text-[11px]">Ngân hàng:</span>
                        <span class="font-bold text-[#171717]">{{ $customer->bank_name ?? 'N/A' }}</span>
                    </div>
                    <div class="p-3 border border-[#EAEAE7] rounded-xl">
                        <span class="text-[#737373] block text-[11px]">Chủ tài khoản:</span>
                        <span class="font-bold text-[#171717]">{{ $customer->user_bank_name ?? 'N/A' }}</span>
                    </div>
                    <div class="p-3 border border-[#EAEAE7] rounded-xl">
                        <span class="text-[#737373] block text-[11px]">Số tài khoản:</span>
                        <span class="font-bold text-[#B85F35]">{{ $customer->bank_account ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Saved User Addresses (user_addresses) -->
    <div class="bg-white p-6 rounded-xl border border-[#EAEAE7] shadow-none space-y-4">
        <h3 class="text-sm font-bold text-[#171717] uppercase tracking-wider flex items-center justify-between border-b pb-3 border-[#EAEAE7]">
            <span>Danh sách Địa chỉ đã lưu (user_addresses)</span>
            <span class="px-2.5 py-0.5 bg-[#FCEDE5] text-[#B85F35] rounded-full text-xs font-bold">{{ $customer->addresses->count() }} địa chỉ</span>
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($customer->addresses as $addr)
                <div class="p-4 border rounded-xl relative space-y-2 {{ $addr->is_default ? 'border-[#FCEDE5]0 bg-[#FCEDE5]/50' : 'border-[#E2E2DE]' }}">
                    @if($addr->is_default)
                        <span class="absolute top-3 right-3 px-2 py-0.5 bg-[#D97745] text-white rounded text-[10px] font-bold">Mặc định</span>
                    @endif
                    <div class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-[#B85F35]"></i>
                        <span class="font-bold text-xs text-[#171717]">{{ $addr->fullname ?? $customer->fullname }}</span>
                        <span class="text-[#737373] text-xs">({{ $addr->phone_number ?? $customer->phone_number }})</span>
                    </div>
                    <p class="text-xs text-[#525252] leading-relaxed">{{ $addr->address }}</p>
                    <div class="text-[11px] text-[#737373] pt-1 border-t border-[#EAEAE7]">
                        {{ $addr->ward ? $addr->ward . ', ' : '' }}{{ $addr->district ? $addr->district . ', ' : '' }}{{ $addr->province }}
                    </div>
                </div>
            @empty
                <div class="col-span-2 text-center py-6 text-[#737373] text-xs">Người dùng chưa lưu địa chỉ nào.</div>
            @endforelse
        </div>
    </div>

    <!-- Active Cart Preview -->
    <div class="bg-white p-6 rounded-xl border border-[#EAEAE7] shadow-none space-y-4">
        <h3 class="text-sm font-bold text-[#171717] uppercase tracking-wider border-b pb-3 border-[#EAEAE7]">Giỏ hàng hiện tại</h3>
        @php
            $activeCart = $customer->carts->where('status', 'active')->first();
        @endphp
        @if($activeCart && $activeCart->items->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#FAFAF8] text-[#737373] font-bold uppercase border-b border-[#EAEAE7]">
                            <th class="p-3">Sản phẩm</th>
                            <th class="p-3">Biến thể SKU</th>
                            <th class="p-3">Đơn giá</th>
                            <th class="p-3">Số lượng</th>
                            <th class="p-3 text-right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[#404040]">
                        @foreach($activeCart->items as $item)
                            <tr>
                                <td class="p-3 font-semibold text-[#171717]">{{ $item->product->name ?? 'N/A' }}</td>
                                <td class="p-3 font-mono text-[#737373]">{{ $item->variant->sku ?? 'Mặc định' }}</td>
                                <td class="p-3 font-bold text-[#171717]">{{ format_price($item->price_at_time) }}</td>
                                <td class="p-3 font-bold">{{ $item->quantity }}</td>
                                <td class="p-3 text-right font-black text-[#B85F35]">{{ format_price($item->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center py-4 text-xs text-[#737373]">Giỏ hàng trống.</p>
        @endif
    </div>

    <!-- ==============================================
         ORDER HISTORY (LỊCH SỬ MUA HÀNG - API FETCH)
         ============================================== -->
    <div class="bg-white p-6 rounded-xl border border-[#EAEAE7] shadow-none space-y-4" id="order-history-section">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b pb-3 border-[#EAEAE7]">
            <div class="flex items-center gap-2">
                <i data-lucide="shopping-bag" class="w-4 h-4 text-[#B85F35]"></i>
                <h3 class="text-sm font-bold text-[#171717] uppercase tracking-wider">Lịch sử đơn hàng</h3>
                <span id="order-count-badge" class="px-2.5 py-0.5 bg-[#FCEDE5] text-[#B85F35] rounded-full text-xs font-bold">--</span>
            </div>

            <!-- Search by order code -->
            <div class="flex items-center gap-2">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-2.5 text-[#737373]">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </span>
                    <input type="text" id="order-search" placeholder="Mã đơn hàng..."
                        onkeyup="if(event.key==='Enter') window.fetchCustomerOrders(1);"
                        class="pl-8 pr-3 py-1.5 text-xs border border-[#E2E2DE] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D97745]/20 focus:border-[#D97745] transition w-44">
                </div>
                <button type="button" onclick="window.fetchCustomerOrders(1)"
                    class="px-3 py-1.5 bg-slate-900 hover:bg-[#333333] text-white rounded-lg text-xs font-bold transition">
                    Tìm
                </button>
            </div>
        </div>

        <!-- Orders Loading Skeleton -->
        <div id="orders-loading" class="py-8 flex flex-col items-center justify-center text-[#737373]">
            <div class="w-6 h-6 border-2 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
            <span class="mt-2 text-xs font-semibold">Đang tải lịch sử đơn hàng...</span>
        </div>

        <!-- Orders Table Container -->
        <div id="orders-table-container" class="overflow-x-auto hidden">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#FAFAF8] text-[#737373] font-bold uppercase border-b border-[#EAEAE7]">
                        <th class="p-3">Mã đơn</th>
                        <th class="p-3">Ngày đặt</th>
                        <th class="p-3">Tổng tiền</th>
                        <th class="p-3">Thanh toán</th>
                        <th class="p-3">Tình trạng TT</th>
                        <th class="p-3">Trạng thái đơn</th>
                        <th class="p-3 text-right">Chi tiết</th>
                    </tr>
                </thead>
                <tbody id="orders-tbody" class="divide-y divide-slate-100 text-[#404040]">
                    <!-- Rendered via JS -->
                </tbody>
            </table>
        </div>

        <!-- Orders Empty State -->
        <div id="orders-empty" class="py-8 text-center text-xs text-[#737373] hidden">
            <i data-lucide="package-open" class="w-8 h-8 mx-auto text-[#A3A3A3] mb-2"></i>
            <p>Khách hàng chưa có đơn hàng nào.</p>
        </div>

        <!-- Orders Pagination -->
        <div id="orders-pagination" class="pt-3 border-t border-[#EAEAE7] flex items-center justify-between text-xs hidden">
            <!-- Rendered via JS -->
        </div>
    </div>
</div>

<script>
(function() {
    const CUSTOMER_ID = {{ $customer->id }};
    const API_BASE = "{{ url('/api/customers') }}";
    const CSRF_TOKEN = '{{ csrf_token() }}';
    let currentCustomerStatus = '{{ $customer->status }}';

    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-md border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-[#EFF6F0] border-[#C6DEC9] text-[#356343]' : 'bg-[#FBF0EE] border-[#EBC4BC] text-rose-800'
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

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/[&<>"']/g, function(m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
        });
    }

    function formatPrice(amount) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount || 0);
    }

    // ── Toggle Khóa / Mở khóa tài khoản trực tiếp từ trang Show ──
    window.toggleCurrentCustomerStatus = async function() {
        let reason = null;
        if (currentCustomerStatus === 'active') {
            reason = prompt('Nhập lý do khóa tài khoản (tuỳ chọn):', 'Vi phạm quy định của hệ thống.');
            if (reason === null) return;
        } else {
            if (!confirm('Bạn có chắc muốn mở khóa cho tài khoản này?')) return;
        }

        try {
            const res = await fetch(`${API_BASE}/${CUSTOMER_ID}/toggle-status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ reason_lock: reason })
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message);
                currentCustomerStatus = json.data.status;

                // Update UI badge & button
                const statusBadge = document.getElementById('profile-status-badge');
                const btnToggle = document.getElementById('btn-toggle-status');
                const reasonBox = document.getElementById('lock-reason-box');
                const reasonText = document.getElementById('lock-reason-text');

                if (currentCustomerStatus === 'active') {
                    statusBadge.innerHTML = `
                        <span class="px-3 py-1 bg-[#EFF6F0] text-[#356343] rounded-full text-xs font-bold border border-[#D7E7D8] inline-flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EFF6F0]0"></span> Hoạt động
                        </span>
                    `;
                    btnToggle.className = 'w-full py-2 px-3 text-xs font-bold rounded-xl border transition flex items-center justify-center gap-1.5 border-[#EBC4BC] bg-[#FBF0EE] hover:bg-[#F7E3DF] text-[#A84F45]';
                    btnToggle.innerHTML = `<i data-lucide="lock" class="w-3.5 h-3.5"></i><span>Khóa tài khoản</span>`;
                    reasonBox.classList.add('hidden');
                } else {
                    statusBadge.innerHTML = `
                        <span class="px-3 py-1 bg-[#FBF0EE] text-[#A84F45] rounded-full text-xs font-bold border border-[#F0D5D0] inline-flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#FBF0EE]0"></span> Đã khóa
                        </span>
                    `;
                    btnToggle.className = 'w-full py-2 px-3 text-xs font-bold rounded-xl border transition flex items-center justify-center gap-1.5 border-[#C6DEC9] bg-[#EFF6F0] hover:bg-[#E2EFE4] text-[#356343]';
                    btnToggle.innerHTML = `<i data-lucide="unlock" class="w-3.5 h-3.5"></i><span>Mở khóa tài khoản</span>`;
                    reasonText.textContent = json.data.reason_lock || 'Vi phạm quy định của hệ thống.';
                    reasonBox.classList.remove('hidden');
                }
                if (window.lucide) lucide.createIcons();
            } else {
                showToast('error', json.message || 'Không thể đổi trạng thái tài khoản.');
            }
        } catch (err) {
            showToast('error', 'Lỗi kết nối đến máy chủ.');
        }
    };

    // ── Tải lịch sử đơn hàng của khách hàng ──
    window.fetchCustomerOrders = async function(page = 1) {
        const loading = document.getElementById('orders-loading');
        const tableContainer = document.getElementById('orders-table-container');
        const emptyState = document.getElementById('orders-empty');
        const pagination = document.getElementById('orders-pagination');
        const tbody = document.getElementById('orders-tbody');
        const countBadge = document.getElementById('order-count-badge');

        if (loading) loading.classList.remove('hidden');
        if (tableContainer) tableContainer.classList.add('hidden');
        if (emptyState) emptyState.classList.add('hidden');
        if (pagination) pagination.classList.add('hidden');

        const search = document.getElementById('order-search') ? document.getElementById('order-search').value.trim() : '';
        const params = new URLSearchParams({ page: page, per_page: 5 });
        if (search) params.append('search', search);

        try {
            const res = await fetch(`${API_BASE}/${CUSTOMER_ID}/orders?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();

            if (loading) loading.classList.add('hidden');

            if (json.success && json.data && json.data.length > 0) {
                if (countBadge) countBadge.textContent = `${json.meta.total} đơn`;
                renderOrdersTable(json.data);
                renderOrdersPagination(json.meta);
                if (tableContainer) tableContainer.classList.remove('hidden');
                if (pagination) pagination.classList.remove('hidden');
                if (emptyState) emptyState.classList.add('hidden');
            } else {
                if (countBadge) countBadge.textContent = '0 đơn';
                if (tbody) tbody.innerHTML = '';
                if (tableContainer) tableContainer.classList.add('hidden');
                if (pagination) pagination.classList.add('hidden');
                if (emptyState) emptyState.classList.remove('hidden');
            }
            if (window.lucide) lucide.createIcons();
        } catch (err) {
            if (loading) loading.classList.add('hidden');
            if (emptyState) emptyState.classList.remove('hidden');
            console.error(err);
        }
    };

    function renderOrdersTable(orders) {
        const tbody = document.getElementById('orders-tbody');
        if (!tbody) return;

        tbody.innerHTML = orders.map(o => {
            const statusHtml = o.status
                ? `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border ${o.status.colors?.bg || 'bg-[#F3F3F0]'} ${o.status.colors?.text || 'text-[#525252]'} ${o.status.colors?.border || 'border-[#E2E2DE]'}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                    ${escapeHtml(o.status.name)}
                   </span>`
                : '<span class="text-[#737373]">N/A</span>';

            const paymentStatusHtml = o.is_paid
                ? `<span class="inline-flex items-center gap-1 font-bold text-[#477A53]"><i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Đã thanh toán</span>`
                : `<span class="inline-flex items-center gap-1 font-bold text-[#B85F35]"><i data-lucide="clock" class="w-3.5 h-3.5"></i> Chưa thanh toán</span>`;

            return `
                <tr class="hover:bg-[#FAFAF8]/50 transition">
                    <td class="p-3 font-bold font-mono text-[#171717]">#${escapeHtml(o.code)}</td>
                    <td class="p-3 text-[#737373]">${o.created_at_fmt || 'N/A'}</td>
                    <td class="p-3 font-bold text-[#B85F35]">${formatPrice(o.grand_total)}</td>
                    <td class="p-3 font-medium text-[#404040]">${escapeHtml(o.payment_name)}</td>
                    <td class="p-3">${paymentStatusHtml}</td>
                    <td class="p-3">${statusHtml}</td>
                    <td class="p-3 text-right">
                        <a href="/admin/orders/${o.id}" class="inline-flex items-center gap-1 px-2.5 py-1 bg-[#F3F3F0] hover:bg-[#FCEDE5] hover:text-[#B85F35] text-[#525252] rounded-lg text-xs font-semibold transition" title="Xem chi tiết đơn hàng">
                            <i data-lucide="eye" class="w-3.5 h-3.5"></i> Chi tiết
                        </a>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderOrdersPagination(meta) {
        const container = document.getElementById('orders-pagination');
        if (!container || !meta) return;

        if (meta.total <= meta.per_page) {
            container.innerHTML = `<span class="text-[#737373]">Hiển thị ${meta.total} đơn hàng</span><div></div>`;
            return;
        }

        container.innerHTML = `
            <span class="text-[#737373]">Trang <span class="font-bold text-[#171717]">${meta.current_page}</span> / ${meta.last_page} (${meta.total} đơn hàng)</span>
            <div class="flex items-center gap-1">
                <button ${meta.current_page <= 1 ? 'disabled class="px-2.5 py-1 rounded border border-[#EAEAE7] text-[#A3A3A3] text-xs cursor-not-allowed"' : `onclick="window.fetchCustomerOrders(${meta.current_page - 1})" class="px-2.5 py-1 rounded border border-[#E2E2DE] text-[#525252] hover:bg-[#FAFAF8] text-xs transition"`}>
                    Trước
                </button>
                <button ${meta.current_page >= meta.last_page ? 'disabled class="px-2.5 py-1 rounded border border-[#EAEAE7] text-[#A3A3A3] text-xs cursor-not-allowed"' : `onclick="window.fetchCustomerOrders(${meta.current_page + 1})" class="px-2.5 py-1 rounded border border-[#E2E2DE] text-[#525252] hover:bg-[#FAFAF8] text-xs transition"`}>
                    Sau
                </button>
            </div>
        `;
    }

    // Tải lịch sử đơn khi load trang
    window.fetchCustomerOrders(1);
})();
</script>
@endsection
