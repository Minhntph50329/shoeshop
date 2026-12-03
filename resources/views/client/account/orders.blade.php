@extends('layouts.app')

@section('title', 'Đơn hàng của tôi - Veloce Store')

@php
$statusColors = $statusColors ?? \App\Models\Order::statusColors();
$tabs = [
    'all' => 'Tất cả',
    1 => 'Chờ xác nhận',
    2 => 'Chờ lấy hàng',
    3 => 'Đang giao',
    4 => 'Giao hàng thành công',
    5 => 'Chờ trả hàng',
    6 => 'Đã trả hàng',
    7 => 'Hoàn tiền',
    8 => 'Đã hủy',
    10 => 'Nhận hàng thành công',
];
$activeTab = request('status') ?: 'all';
@endphp

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    {{-- Breadcrumb & Header --}}
    <div class="space-y-2 border-b border-[#E5E5E0] pb-4">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#737373]">
            <a href="{{ route('home') }}" class="hover:text-[#171717] transition-colors">Trang chủ</a>
            <span class="text-[#D4D4CE]">/</span>
            <a href="{{ route('profile') }}" class="hover:text-[#171717] transition-colors">Hồ sơ cá nhân</a>
            <span class="text-[#D4D4CE]">/</span>
            <span class="text-[#171717] font-medium">Đơn hàng của tôi</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#171717]">Đơn hàng của tôi</h1>
    </div>

    {{-- Alerts --}}
    <div id="ordersApiAlert" class="hidden p-3.5 rounded-md text-xs sm:text-sm flex items-center gap-2.5 transition-all"></div>
    @if(session('success'))
        <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-md text-xs sm:text-sm flex items-center gap-2.5">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs sm:text-sm flex items-center gap-2.5">
            <svg class="w-4 h-4 flex-shrink-0 text-[#D97745]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Main Container --}}
    <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
        {{-- Status Tabs --}}
        <div class="border-b border-[#E5E5E0] relative bg-[#FAFAF8]">
            <div class="overflow-x-auto scrollbar-hide scroll-smooth" id="statusTabsScroll">
                <div class="flex px-3 sm:px-5">
                    @foreach($tabs as $tabKey => $tabLabel)
                    @php
                        $isActive = (string)$activeTab === (string)$tabKey;
                        $count = $tabKey === 'all' ? $counts['all'] : ($counts[$tabKey] ?? 0);
                    @endphp
                    <a href="{{ route('my-orders', array_merge(request()->except(['status','page']), $tabKey !== 'all' ? ['status'=>$tabKey] : [])) }}"
                       class="flex items-center gap-1.5 px-3 py-3.5 text-xs font-semibold border-b-2 transition-colors whitespace-nowrap
                           {{ $isActive ? 'active-order-tab border-[#171717] text-[#171717]' : 'border-transparent text-[#737373] hover:text-[#171717]' }}">
                        <span>{{ $tabLabel }}</span>
                        @if($count > 0)
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold {{ $isActive ? 'bg-[#171717] text-white' : 'bg-[#F1F1EF] text-[#737373]' }}">{{ $count }}</span>
                        @endif
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        <style>
            .scrollbar-hide::-webkit-scrollbar { display: none; }
            .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        </style>

        {{-- Search --}}
        <div class="p-4 sm:px-5 border-b border-[#E5E5E0]">
            <form method="GET" action="{{ route('my-orders') }}" class="flex gap-2.5">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="flex-1 relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#737373]">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Tìm theo mã đơn hàng..."
                        class="w-full h-10 pl-10 pr-4 border border-[#E5E5E0] rounded-md text-xs sm:text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                </div>
                <button type="submit" class="h-10 px-5 bg-[#171717] hover:bg-[#D97745] text-white rounded-md text-xs font-semibold transition-colors">
                    Tìm kiếm
                </button>
            </form>
        </div>

        {{-- Order List --}}
        <div class="p-4 sm:p-5 space-y-4">
            @forelse($orders as $order)
            @php
                $cs = $order->statuses->first();
                $csId = $cs ? $cs->id : null;
                $colors = $csId && isset($statusColors[$csId]) ? $statusColors[$csId] : ['bg'=>'bg-[#F1F1EF]','text'=>'text-[#171717]','border'=>'border-[#E5E5E0]'];
                $firstItem = $order->items->first();
                $moreItems = $order->items->count() - 1;
                $img = null;
                if ($firstItem && $firstItem->productVariant && $firstItem->productVariant->image) {
                    $img = asset($firstItem->productVariant->image);
                } elseif ($firstItem && $firstItem->product && $firstItem->product->image) {
                    $img = asset($firstItem->product->image);
                } elseif ($firstItem && $firstItem->product && $firstItem->product->images->first()) {
                    $img = asset('storage/' . $firstItem->product->images->first()->url);
                }
            @endphp
            <div class="border border-[#E5E5E0] rounded-lg overflow-hidden hover:border-[#171717] transition-colors">
                {{-- Card Header --}}
                <div class="flex flex-wrap items-center justify-between gap-2 px-4 sm:px-5 py-3 bg-[#FAFAF8] border-b border-[#E5E5E0]">
                    <div class="flex items-center gap-3">
                        <span class="font-bold text-sm text-[#171717] font-mono">#{{ $order->code }}</span>
                        <span class="text-xs text-[#737373]">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @if($cs)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-semibold border {{ $colors['bg'] }} {{ $colors['text'] }} {{ $colors['border'] }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current opacity-75"></span>
                            {{ $cs->name }}
                        </span>
                    @endif
                </div>

                {{-- Product Row --}}
                <div class="px-4 sm:px-5 py-4 flex items-center gap-3.5 sm:gap-4">
                    <div class="w-16 h-16 rounded-md overflow-hidden border border-[#E5E5E0] flex-shrink-0 bg-[#F1F1EF]">
                        <img src="{{ $img ?? 'https://placehold.co/64x64/f1f1ef/737373?text=?' }}"
                             alt="{{ $firstItem->name ?? '' }}" class="w-full h-full object-contain p-1">
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-sm text-[#171717] truncate">{{ $firstItem->name ?? 'Sản phẩm' }}</p>
                        @if($firstItem && $firstItem->name_variant)
                            <p class="text-xs text-[#737373] mt-0.5">{{ $firstItem->name_variant }}: {{ $firstItem->attributes_variant }}</p>
                        @endif
                        @if($moreItems > 0)
                            <p class="text-xs text-[#737373] mt-0.5">+ {{ $moreItems }} sản phẩm khác</p>
                        @endif
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="font-bold text-sm sm:text-base text-[#171717]">{{ format_price($order->grand_total) }}</p>
                        <p class="text-[11px] text-[#737373]">{{ $order->items->sum('quantity') }} sản phẩm</p>
                    </div>
                </div>

                {{-- Card Footer --}}
                <div class="flex flex-wrap items-center justify-between gap-3 px-4 sm:px-5 py-3 bg-[#FAFAF8] border-t border-[#E5E5E0]">
                    <p class="text-xs text-[#737373]">{{ $order->payment->name ?? 'N/A' }}</p>
                    <div class="flex items-center gap-2 ml-auto">
                        @if($csId == 1)
                            <button onclick="openCancelModal({{ $order->id }})"
                                class="px-3 py-1.5 text-xs font-semibold text-[#D97745] border border-[#D97745]/50 rounded-md hover:bg-[#D97745]/10 transition-colors">
                                Hủy đơn
                            </button>
                        @endif

                        @if($csId == 4)
                            <form action="{{ route('client.orders.confirm', $order->id) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Xác nhận bạn đã nhận được hàng?')">
                                @csrf
                                <button type="submit"
                                    class="px-3 py-1.5 text-xs font-semibold text-emerald-700 border border-emerald-300 bg-emerald-50 rounded-md hover:bg-emerald-100 transition-colors">
                                    Đã nhận hàng
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('client.orders.show', $order->id) }}"
                           class="px-4 py-1.5 text-xs font-semibold text-white bg-[#171717] hover:bg-[#D97745] rounded-md transition-colors">
                            Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="py-16 flex flex-col items-center gap-3 text-center">
                <div class="w-14 h-14 rounded-full bg-[#F1F1EF] border border-[#E5E5E0] flex items-center justify-center text-[#737373]">
                    <i data-lucide="package" class="w-6 h-6"></i>
                </div>
                <p class="text-sm font-semibold text-[#171717]">Không có đơn hàng nào</p>
                <p class="text-xs text-[#737373]">Bạn chưa có đơn hàng nào ở trạng thái này.</p>
                <a href="{{ route('shop') }}" class="mt-2 px-5 py-2.5 bg-[#171717] hover:bg-[#D97745] text-white text-xs font-semibold rounded-md transition-colors">
                    Mua sắm ngay
                </a>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
        <div class="p-4 border-t border-[#E5E5E0]">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Cancel Modal --}}
<div id="cancelModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-lg border border-[#E5E5E0] max-w-md w-full overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8] flex items-center justify-between">
            <h3 class="font-bold text-sm sm:text-base text-[#171717]">Hủy đơn hàng</h3>
            <button onclick="closeCancelModal()" class="p-1.5 hover:bg-[#F1F1EF] rounded-md transition-colors">
                <i data-lucide="x" class="w-4 h-4 text-[#737373]"></i>
            </button>
        </div>
        <form id="cancelForm" method="POST" class="p-6 space-y-4">
            @csrf
            <div class="flex items-start gap-2.5 p-3 bg-[#D97745]/10 rounded-md border border-[#D97745]/40">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-[#D97745] flex-shrink-0 mt-0.5"></i>
                <p class="text-xs text-[#171717]">Sau khi hủy, đơn hàng không thể khôi phục. Bạn có chắc chắn muốn hủy?</p>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Lý do hủy <span class="text-[#D97745]">*</span></label>
                <select name="cancel_reason" required
                    class="w-full h-10 px-3 border border-[#E5E5E0] rounded-md text-xs text-[#171717] focus:outline-none focus:border-[#171717] bg-white">
                    <option value="">-- Chọn lý do --</option>
                    <option>Tôi muốn thay đổi địa chỉ giao hàng</option>
                    <option>Tôi muốn thay đổi sản phẩm</option>
                    <option>Tôi tìm được nơi mua rẻ hơn</option>
                    <option>Không còn nhu cầu mua</option>
                    <option>Đặt nhầm sản phẩm</option>
                    <option>Lý do khác</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Ghi chú thêm</label>
                <textarea name="cancel_note" rows="2" placeholder="Nhập thêm ghi chú (nếu có)..."
                    class="w-full py-2.5 px-3 border border-[#E5E5E0] rounded-md text-xs text-[#171717] focus:outline-none focus:border-[#171717] resize-none"></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeCancelModal()"
                    class="flex-1 h-10 border border-[#E5E5E0] rounded-md text-xs font-semibold text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717] transition-colors">
                    Không hủy
                </button>
                <button type="submit"
                    class="flex-1 h-10 bg-[#D97745] hover:bg-[#171717] text-white rounded-md text-xs font-semibold transition-colors">
                    Xác nhận hủy
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let currentCancelOrderId = null;

function showOrderAlert(message, type = 'success') {
    const alertBox = document.getElementById('ordersApiAlert');
    if (!alertBox) return;
    alertBox.className = type === 'success'
        ? 'p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-md text-xs sm:text-sm flex items-center gap-2.5 mb-4 transition-all'
        : 'p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs sm:text-sm flex items-center gap-2.5 mb-4 transition-all';
    alertBox.innerHTML = `
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            ${type === 'success'
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>'
                : '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>'}
        </svg>
        <span>${message}</span>
    `;
    alertBox.classList.remove('hidden');
    alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function openCancelModal(orderId) {
    currentCancelOrderId = orderId;
    document.getElementById('cancelForm').action = '/my-orders/' + orderId + '/cancel';
    const modal = document.getElementById('cancelModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeCancelModal() {
    const modal = document.getElementById('cancelModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    currentCancelOrderId = null;
}
document.getElementById('cancelModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeCancelModal();
});

document.getElementById('cancelForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    if (!currentCancelOrderId) return;

    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Đang xử lý...';

    const cancelReason = this.querySelector('[name="cancel_reason"]')?.value;
    const cancelNote   = this.querySelector('[name="cancel_note"]')?.value || '';
    const csrfToken    = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                      || document.querySelector('input[name="_token"]')?.value;

    try {
        const response = await fetch(`/api/client/orders/${currentCancelOrderId}/cancel`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
            },
            body: JSON.stringify({
                cancel_reason: cancelReason,
                cancel_note: cancelNote,
            })
        });

        const data = await response.json();

        if (response.ok && data.success) {
            closeCancelModal();
            showOrderAlert(data.message || 'Hủy đơn hàng thành công.', 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1200);
        } else {
            alert(data.message || 'Không thể hủy đơn hàng. Vui lòng kiểm tra lại.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (err) {
        console.error('Lỗi khi hủy đơn hàng:', err);
        this.submit();
    }
});

document.querySelectorAll('form[action*="/confirm"]')?.forEach(form => {
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        if (!confirm('Xác nhận bạn đã nhận được hàng?')) return;

        const btn = this.querySelector('button[type="submit"]');
        const origText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = 'Đang xử lý...';

        const actionUrl = this.getAttribute('action');
        const match = actionUrl.match(/\/my-orders\/(\d+)\/confirm/);
        const orderId = match ? match[1] : null;

        if (!orderId) {
            this.submit();
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                       || document.querySelector('input[name="_token"]')?.value;

        try {
            const response = await fetch(`/api/client/orders/${orderId}/confirm`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || '',
                }
            });
            const data = await response.json();
            if (response.ok && data.success) {
                showOrderAlert(data.message || 'Đã xác nhận nhận hàng!', 'success');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                alert(data.message || 'Xác nhận thất bại.');
                btn.disabled = false;
                btn.innerHTML = origText;
            }
        } catch (err) {
            this.submit();
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const scrollContainer = document.getElementById('statusTabsScroll');
    const activeTab = scrollContainer?.querySelector('.active-order-tab');
    if (activeTab && scrollContainer) {
        const scrollLeft = activeTab.offsetLeft - scrollContainer.offsetWidth / 2 + activeTab.offsetWidth / 2;
        scrollContainer.scrollLeft = Math.max(0, scrollLeft);
    }

    const queryParams = new URLSearchParams(window.location.search);
    const apiParams = new URLSearchParams();
    if (queryParams.get('status') && queryParams.get('status') !== 'all') {
        apiParams.set('status_id', queryParams.get('status'));
    }
    if (queryParams.get('search')) {
        apiParams.set('search', queryParams.get('search'));
    }
    if (queryParams.get('page')) {
        apiParams.set('page', queryParams.get('page'));
    }
    const apiUrl = '/api/client/orders' + (apiParams.toString() ? '?' + apiParams.toString() : '');
    fetch(apiUrl, {
        headers: { 'Accept': 'application/json' }
    }).then(res => res.json()).then(result => {
        console.log('[API Client Orders]', result);
    }).catch(e => console.warn('Orders API initial sync:', e));
});
</script>
@endsection
