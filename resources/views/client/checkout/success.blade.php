@extends('layouts.app')

@section('title', 'Đặt hàng thành công - Veloce Store')

@section('content')
@if(isset($order) && $order->exists)
@php
    $currentStatus = $order->statuses->first();
    $statusName = $currentStatus ? $currentStatus->name : 'Chờ xác nhận';
@endphp
<div class="max-w-3xl mx-auto space-y-6 sm:space-y-8 py-6 sm:py-8">

    {{-- Success Confirmation --}}
    <div class="bg-white rounded-lg border border-[#E5E5E0] shadow-sm px-6 py-8 sm:px-10 sm:py-10 text-center space-y-4">
        <div class="w-14 h-14 rounded-full bg-[#171717] text-white flex items-center justify-center mx-auto">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        @if(session('success'))
            <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded text-xs font-semibold">
                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="space-y-1.5">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#171717]">Đặt hàng thành công!</h1>
            <p class="text-xs sm:text-sm text-[#737373]">
                Cảm ơn bạn đã tin tưởng mua sắm tại <strong class="text-[#171717]">Veloce Store</strong>.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#F1F1EF] border border-[#E5E5E0] text-xs sm:text-sm">
            <span class="text-[#737373]">Mã đơn hàng:</span>
            <strong class="font-mono font-bold text-[#D97745]">#{{ $order->code }}</strong>
        </div>
    </div>

    {{-- Order & Shipping Info --}}
    <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8]">
            <h2 class="font-semibold text-sm text-[#171717]">Thông tin đơn hàng &amp; Giao nhận</h2>
        </div>
        <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
            <div class="space-y-1">
                <p class="text-xs text-[#737373]">Trạng thái đơn hàng</p>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-[#F1F1EF] border border-[#E5E5E0] text-[#171717] rounded text-xs font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#D97745]"></span>
                    {{ $statusName }}
                </span>
            </div>

            <div class="space-y-1">
                <p class="text-xs text-[#737373]">Ngày đặt hàng</p>
                <p class="font-semibold text-[#171717]">{{ $order->created_at->format('H:i, d/m/Y') }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-xs text-[#737373]">Phương thức thanh toán</p>
                <p class="font-semibold text-[#171717]">{{ $order->payment->name ?? 'N/A' }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-xs text-[#737373]">Trạng thái thanh toán</p>
                @if($order->is_paid)
                    <p class="font-semibold text-emerald-700">Đã thanh toán</p>
                @else
                    <p class="font-semibold text-[#D97745]">Chưa thanh toán</p>
                @endif
            </div>

            <div class="space-y-1">
                <p class="text-xs text-[#737373]">Người nhận</p>
                <p class="font-semibold text-[#171717]">{{ $order->fullname }} · {{ $order->phone_number }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-xs text-[#737373]">Địa chỉ giao hàng</p>
                <p class="font-medium text-[#171717] leading-relaxed">{{ $order->address }}</p>
            </div>
        </div>
    </div>

    {{-- Ordered Products & Totals --}}
    <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8]">
            <h2 class="font-semibold text-sm text-[#171717]">Sản phẩm đã đặt ({{ $order->items->sum('quantity') }} sản phẩm)</h2>
        </div>

        <div class="divide-y divide-[#E5E5E0]">
            @foreach($order->items as $item)
            @php
                $img = null;
                if ($item->productVariant && $item->productVariant->image) {
                    $img = asset($item->productVariant->image);
                } elseif ($item->product && $item->product->image) {
                    $img = asset($item->product->image);
                } elseif ($item->product && $item->product->images->first()) {
                    $img = asset($item->product->images->first()->url);
                }
            @endphp
            <div class="flex items-center gap-3.5 sm:gap-4 px-5 sm:px-6 py-3.5">
                <div class="w-14 h-14 rounded-md overflow-hidden border border-[#E5E5E0] bg-[#F1F1EF] flex-shrink-0">
                    <img src="{{ $img ?? 'https://placehold.co/56x56/f1f1ef/737373?text=?' }}" alt="{{ $item->name }}" class="w-full h-full object-contain p-1">
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs sm:text-sm font-semibold text-[#171717] truncate">{{ $item->name }}</p>
                    @if($item->name_variant)
                        <p class="text-[11px] text-[#737373] mt-0.5">{{ $item->name_variant }}: {{ $item->attributes_variant }}</p>
                    @endif
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-xs text-[#737373]">x{{ $item->quantity }}</p>
                    <p class="text-xs sm:text-sm text-[#171717] font-semibold">{{ format_price($item->effective_price * $item->quantity) }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="px-5 sm:px-6 py-4 bg-[#F1F1EF] border-t border-[#E5E5E0] space-y-2">
            <div class="flex justify-between text-xs sm:text-sm text-[#737373]">
                <span>Tổng tiền hàng</span>
                <span class="font-medium text-[#171717]">{{ format_price($order->total_amount) }}</span>
            </div>
            @if($order->discount_amount > 0)
            <div class="flex justify-between text-xs sm:text-sm text-[#D97745] font-medium">
                <span>Giảm giá {{ $order->coupon ? '(' . $order->coupon->code . ')' : '' }}</span>
                <span>-{{ format_price($order->discount_amount) }}</span>
            </div>
            @endif
            <div class="flex justify-between text-xs sm:text-sm text-[#737373]">
                <span>Phí vận chuyển</span>
                <span class="font-medium text-[#171717]">{{ $order->shipping_fee == 0 ? 'Miễn phí' : format_price($order->shipping_fee) }}</span>
            </div>
            <div class="flex justify-between items-baseline font-bold text-base text-[#171717] pt-2.5 border-t border-[#E5E5E0]">
                <span>Tổng thanh toán</span>
                <span class="text-lg sm:text-xl text-[#171717]">{{ format_price($order->grand_total) }}</span>
            </div>
        </div>
    </div>

    {{-- Next Steps --}}
    <div class="bg-white rounded-lg border border-[#E5E5E0] p-5 sm:p-6 space-y-4">
        <h3 class="text-xs font-semibold uppercase tracking-wider text-[#737373]">Quy trình xử lý tiếp theo</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div class="p-3.5 rounded-md bg-[#FAFAF8] border border-[#E5E5E0] space-y-1">
                <span class="font-bold text-[#D97745]">01 • Xác nhận</span>
                <p class="text-[#737373] leading-relaxed">Đơn hàng đang ở trạng thái <strong class="text-[#171717]">{{ $statusName }}</strong> và sẽ được kiểm tra sớm nhất.</p>
            </div>
            <div class="p-3.5 rounded-md bg-[#FAFAF8] border border-[#E5E5E0] space-y-1">
                <span class="font-bold text-[#D97745]">02 • Đóng gói</span>
                <p class="text-[#737373] leading-relaxed">Sản phẩm được kiểm tra kỹ size, mẫu mã và đóng gói hai lớp bảo vệ hộp giày.</p>
            </div>
            <div class="p-3.5 rounded-md bg-[#FAFAF8] border border-[#E5E5E0] space-y-1">
                <span class="font-bold text-[#D97745]">03 • Giao hàng</span>
                <p class="text-[#737373] leading-relaxed">Bạn có thể theo dõi trạng thái vận chuyển bất cứ lúc nào trong mục Đơn hàng.</p>
            </div>
        </div>
    </div>

    {{-- CTA Buttons --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <a href="{{ route('client.orders.show', $order->id) }}"
           class="flex items-center justify-center gap-2 h-11 border border-[#171717] bg-white text-[#171717] font-semibold text-xs sm:text-sm rounded-md hover:bg-[#F1F1EF] transition-colors">
            <i data-lucide="package" class="w-4 h-4"></i>
            <span>Xem đơn hàng</span>
        </a>
        <a href="{{ route('shop') }}"
           class="flex items-center justify-center gap-2 h-11 bg-[#D97745] hover:bg-[#171717] text-white font-semibold text-xs sm:text-sm rounded-md transition-colors">
            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
            <span>Tiếp tục mua sắm</span>
        </a>
    </div>

</div>
@else
<div class="max-w-lg mx-auto py-16 text-center space-y-4">
    <h1 class="text-xl font-bold text-[#171717]">Không tìm thấy thông tin đơn hàng</h1>
    <p class="text-xs sm:text-sm text-[#737373]">Vui lòng kiểm tra lại trong danh sách đơn hàng của bạn.</p>
    <a href="{{ route('my-orders') }}" class="inline-flex h-11 px-6 items-center justify-center rounded-md bg-[#171717] hover:bg-[#D97745] text-white text-xs sm:text-sm font-semibold transition-colors">
        Xem đơn hàng của tôi
    </a>
</div>
@endif
@endsection
