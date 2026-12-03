@extends('layouts.app')

@section('title', 'Đơn hàng #' . $order->code . ' - Veloce Store')

@php
$statusColors = $statusColors ?? \App\Models\Order::statusColors();
$cs = $currentStatus;
$csId = $cs ? $cs->id : null;
$csColors = $csId && isset($statusColors[$csId]) ? $statusColors[$csId] : ['bg'=>'bg-[#F1F1EF]','text'=>'text-[#171717]','border'=>'border-[#E5E5E0]'];

// Status steps for visual timeline
$statusSteps = [
    ['id'=>1, 'name'=>'Chờ xác nhận',   'icon'=>'clock'],
    ['id'=>2, 'name'=>'Chờ lấy hàng',   'icon'=>'box'],
    ['id'=>9, 'name'=>'Gửi hàng',        'icon'=>'send'],
    ['id'=>3, 'name'=>'Đang giao',       'icon'=>'truck'],
    ['id'=>4, 'name'=>'Đã giao',         'icon'=>'package-check'],
    ['id'=>10,'name'=>'Nhận thành công', 'icon'=>'check-circle-2'],
];
$doneIds = $order->statusHistories->pluck('order_status_id')->unique()->toArray();
@endphp

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#737373]">
        <a href="{{ route('home') }}" class="hover:text-[#171717] transition-colors">Trang chủ</a>
        <span class="text-[#D4D4CE]">/</span>
        <a href="{{ route('my-orders') }}" class="hover:text-[#171717] transition-colors">Đơn hàng của tôi</a>
        <span class="text-[#D4D4CE]">/</span>
        <span class="text-[#171717] font-medium font-mono">#{{ $order->code }}</span>
    </nav>

    {{-- Alerts --}}
    <div id="orderDetailApiAlert" class="hidden p-3.5 rounded-md text-xs sm:text-sm flex items-center gap-2.5 transition-all"></div>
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

    {{-- Header --}}
    <div class="bg-white rounded-lg border border-[#E5E5E0] p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-3 mb-1">
                    <h1 class="text-xl sm:text-2xl font-bold text-[#171717] font-mono">#{{ $order->code }}</h1>
                    @if($cs)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-xs font-semibold border {{ $csColors['bg'] }} {{ $csColors['text'] }} {{ $csColors['border'] }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current opacity-75"></span>
                            {{ $cs->name }}
                        </span>
                    @endif
                </div>
                <p class="text-xs text-[#737373]">Đặt lúc {{ $order->created_at->format('H:i, d/m/Y') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if($csId == 1)
                    <button onclick="openCancelModal()"
                        class="flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-[#D97745] border border-[#D97745]/50 rounded-md hover:bg-[#D97745]/10 transition-colors">
                        <i data-lucide="x-circle" class="w-4 h-4"></i> Hủy đơn hàng
                    </button>
                @endif
                @if($csId == 4)
                    <form id="confirmOrderDetailForm" action="{{ route('client.orders.confirm', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-emerald-700 rounded-md hover:bg-emerald-800 transition-colors">
                            <i data-lucide="check-circle" class="w-4 h-4"></i> Đã nhận hàng
                        </button>
                    </form>
                @endif
                @if(in_array($csId, [4, 10]) && !$order->refunds()->whereIn('status', ['pending', 'approved', 'completed'])->exists())
                    <a href="{{ route('client.orders.refund', $order->id) }}"
                       class="flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-[#171717] border border-[#E5E5E0] rounded-md hover:border-[#171717] transition-colors">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i> Trả hàng / Hoàn tiền
                    </a>
                @endif
            </div>
        </div>

        {{-- Status Progress Bar --}}
        @if(!in_array($csId, [5,6,7,8]))
        <div class="mt-6 pt-5 border-t border-[#E5E5E0] overflow-x-auto">
            <div class="flex items-center min-w-max gap-0">
                @foreach($statusSteps as $i => $step)
                @php
                    $isDone    = in_array($step['id'], $doneIds);
                    $isCurrent = $step['id'] === $csId;
                @endphp
                <div class="flex items-center">
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center transition-colors border
                            {{ $isDone || $isCurrent ? 'bg-[#171717] border-[#171717] text-white' : 'bg-[#F1F1EF] border-[#E5E5E0] text-[#737373]' }}">
                            <i data-lucide="{{ $step['icon'] }}" class="w-4 h-4"></i>
                        </div>
                        <span class="text-[11px] font-medium text-center w-20 leading-tight {{ $isDone || $isCurrent ? 'text-[#171717] font-semibold' : 'text-[#737373]' }}">{{ $step['name'] }}</span>
                    </div>
                    @if(!$loop->last)
                    <div class="h-0.5 w-10 sm:w-12 mx-1 mb-5 {{ $isDone ? 'bg-[#171717]' : 'bg-[#E5E5E0]' }}"></div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @elseif($csId == 8)
        <div class="mt-4 flex items-center gap-3 p-3.5 bg-[#D97745]/10 rounded-md border border-[#D97745]/40">
            <i data-lucide="x-circle" class="w-5 h-5 text-[#D97745] flex-shrink-0"></i>
            <div>
                <p class="text-sm font-semibold text-[#171717]">Đơn hàng đã bị hủy</p>
                @if($order->cancel_reason)
                    <p class="text-xs text-[#737373] mt-0.5">Lý do: {{ $order->cancel_reason }}</p>
                @endif
            </div>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Left Sidebar (4 cols) --}}
        <div class="lg:col-span-4 space-y-6">

            {{-- Delivery Info --}}
            <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8] flex items-center justify-between">
                    <h3 class="font-semibold text-sm text-[#171717]">Thông tin giao hàng</h3>
                    @if($csId == 1)
                        <button onclick="openEditAddressModal()" class="text-xs font-semibold text-[#171717] hover:text-[#D97745] transition-colors flex items-center gap-1">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Thay đổi
                        </button>
                    @endif
                </div>
                <div class="p-5 space-y-3 text-xs sm:text-sm">
                    <div class="flex items-start gap-2.5 text-[#171717]">
                        <i data-lucide="user" class="w-4 h-4 text-[#737373] flex-shrink-0 mt-0.5"></i>
                        <span class="font-semibold">{{ $order->fullname }}</span>
                    </div>
                    <div class="flex items-start gap-2.5 text-[#171717]">
                        <i data-lucide="phone" class="w-4 h-4 text-[#737373] flex-shrink-0 mt-0.5"></i>
                        <span>{{ $order->phone_number }}</span>
                    </div>
                    <div class="flex items-start gap-2.5 text-[#171717]">
                        <i data-lucide="mail" class="w-4 h-4 text-[#737373] flex-shrink-0 mt-0.5"></i>
                        <span class="break-all">{{ $order->email }}</span>
                    </div>
                    <div class="flex items-start gap-2.5 text-[#171717]">
                        <i data-lucide="map-pin" class="w-4 h-4 text-[#737373] flex-shrink-0 mt-0.5"></i>
                        <span>{{ $order->address }}</span>
                    </div>
                    @if($order->note)
                    <div class="flex items-start gap-2.5 text-[#737373] pt-2.5 border-t border-[#E5E5E0]">
                        <i data-lucide="message-square" class="w-4 h-4 text-[#737373] flex-shrink-0 mt-0.5"></i>
                        <span>{{ $order->note }}</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Payment Info --}}
            <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8]">
                    <h3 class="font-semibold text-sm text-[#171717]">Thanh toán &amp; Vận chuyển</h3>
                </div>
                <div class="p-5 space-y-2.5 text-xs sm:text-sm">
                    <div class="flex items-center justify-between text-[#171717]">
                        <span class="text-[#737373]">Phương thức</span>
                        <span class="font-semibold">{{ $order->payment->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between text-[#171717]">
                        <span class="text-[#737373]">Tình trạng</span>
                        @if($order->is_paid)
                            <span class="text-emerald-700 font-semibold">✓ Đã thanh toán</span>
                        @else
                            <span class="text-[#D97745] font-semibold">Chưa thanh toán</span>
                        @endif
                    </div>
                    @if(!$order->is_paid && $order->payment && (stripos($order->payment->name, 'vnpay') !== false || stripos($order->payment->name, 'online') !== false))
                        <div class="pt-2">
                            <a href="{{ route('checkout.payment.online', ['order_id' => $order->id]) }}"
                               class="flex items-center justify-center gap-1.5 w-full h-10 bg-[#171717] hover:bg-[#D97745] text-white rounded-md text-xs font-semibold transition-colors">
                                <i data-lucide="credit-card" class="w-3.5 h-3.5"></i> Thanh toán ngay qua VNPAY
                            </a>
                        </div>
                    @endif
                    <div class="flex items-center justify-between text-[#171717]">
                        <span class="text-[#737373]">Vận chuyển</span>
                        <span class="font-semibold">{{ $order->shipping_type == 'express' ? 'Giao hàng nhanh' : 'Giao hàng tiêu chuẩn' }}</span>
                    </div>
                </div>
            </div>

            {{-- Back button --}}
            <a href="{{ route('my-orders') }}"
               class="flex items-center justify-center gap-2 w-full h-10 border border-[#E5E5E0] bg-white text-[#171717] rounded-md text-xs font-semibold hover:border-[#171717] transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại danh sách đơn hàng
            </a>
        </div>
        {{-- Products & Total (8 cols) --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- Refund details --}}
            @if($order->refunds && $order->refunds->count())
                @php
                    $refund = $order->refunds->sortByDesc('created_at')->first();
                    $refColors = \App\Models\Refund::statusColors();
                    $refLabels = \App\Models\Refund::statusLabels();
                    $refColor = $refColors[$refund->status] ?? ['bg'=>'bg-[#F1F1EF]','text'=>'text-[#171717]','border'=>'border-[#E5E5E0]'];
                @endphp
                <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8] flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i data-lucide="refresh-cw" class="w-4 h-4 text-[#171717]"></i>
                            <h3 class="font-semibold text-sm text-[#171717]">Yêu cầu Trả hàng / Hoàn tiền</h3>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[11px] font-semibold border {{ $refColor['bg'] }} {{ $refColor['text'] }} {{ $refColor['border'] }}">
                            {{ $refLabels[$refund->status] ?? $refund->status }}
                        </span>
                    </div>
                    <div class="p-5 sm:p-6 space-y-4 text-xs">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-[#F1F1EF] p-4 rounded-md border border-[#E5E5E0]">
                            <div>
                                <p class="text-[#737373] font-medium">Số tài khoản</p>
                                <p class="font-semibold text-[#171717] mt-0.5">{{ $refund->bank_account }}</p>
                            </div>
                            <div>
                                <p class="text-[#737373] font-medium">Chủ tài khoản</p>
                                <p class="font-semibold text-[#171717] mt-0.5">{{ $refund->user_bank_name }}</p>
                            </div>
                            <div>
                                <p class="text-[#737373] font-medium">Ngân hàng</p>
                                <p class="font-semibold text-[#171717] mt-0.5">{{ $refund->bank_name }}</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-[#737373] font-medium mb-1.5">Sản phẩm trả lại</p>
                            <div class="border border-[#E5E5E0] rounded-md divide-y divide-[#E5E5E0]">
                                @foreach($refund->items as $refItem)
                                    <div class="p-3 flex items-center justify-between">
                                        <div>
                                            <p class="font-semibold text-[#171717]">{{ $refItem->name }}</p>
                                            @if($refItem->name_variant)
                                                <p class="text-[11px] text-[#737373]">{{ $refItem->name_variant }}</p>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold text-[#171717]">x{{ $refItem->quantity }}</p>
                                            <p class="text-[11px] text-[#737373]">{{ format_price($refItem->effective_price) }}/sp</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-[#737373] font-medium">Lý do từ khách hàng</p>
                                <p class="text-[#171717] mt-1 italic">"{{ $refund->reason }}"</p>
                                @if($refund->reason_image)
                                    <div class="mt-3">
                                        <p class="text-[#737373] font-medium mb-1">Hình ảnh minh chứng gửi kèm:</p>
                                        <div class="w-28 h-28 rounded-md overflow-hidden border border-[#E5E5E0] bg-[#F1F1EF]">
                                            <a href="{{ asset('storage/' . $refund->reason_image) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $refund->reason_image) }}" class="w-full h-full object-cover">
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div>
                                @if($refund->aadmin_reason)
                                    <p class="text-[#737373] font-medium">Phản hồi từ Cửa hàng</p>
                                    <p class="mt-1 font-semibold text-[#D97745]">"{{ $refund->aadmin_reason }}"</p>
                                @endif
                                @if($order->img_refunded_money)
                                    <div class="mt-3">
                                        <p class="text-[#737373] font-medium mb-1">Ảnh giao dịch hoàn tiền:</p>
                                        <div class="w-28 h-28 rounded-md overflow-hidden border border-[#E5E5E0] bg-[#F1F1EF]">
                                            <a href="{{ asset('storage/' . $order->img_refunded_money) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $order->img_refunded_money) }}" class="w-full h-full object-cover">
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-3 border-t border-[#E5E5E0] font-bold text-sm">
                            <span class="text-[#737373]">Tổng tiền hoàn:</span>
                            <span class="text-[#171717] text-base">{{ format_price($refund->total_amount) }}</span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Products --}}
            <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8]">
                    <h3 class="font-semibold text-sm text-[#171717]">Sản phẩm đã đặt</h3>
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
                    <div class="flex items-center gap-4 px-5 sm:px-6 py-4">
                        <div class="w-16 h-16 rounded-md overflow-hidden border border-[#E5E5E0] flex-shrink-0 bg-[#F1F1EF]">
                            <img src="{{ $img ?? 'https://placehold.co/64x64/f1f1ef/737373?text=?' }}"
                                 alt="{{ $item->name }}" class="w-full h-full object-contain p-1">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-semibold text-sm text-[#171717] line-clamp-1">{{ $item->name }}</h4>
                            @if($item->name_variant)
                                <p class="text-xs text-[#737373] mt-0.5">{{ $item->name_variant }}: {{ $item->attributes_variant }}</p>
                            @endif
                            <p class="text-xs text-[#737373] mt-0.5">Số lượng: x{{ $item->quantity }}</p>
                            @if($csId == 10 && auth()->user()->role === 'client')
                                <div class="mt-2">
                                    @if($item->review)
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-semibold bg-[#F1F1EF] text-[#171717] border border-[#E5E5E0]">
                                            <span class="flex text-[#D97745]">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-3.5 h-3.5 {{ $i <= $item->review->rating ? 'fill-current text-[#D97745]' : 'text-[#D4D4CE] fill-current' }}" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                                @endfor
                                            </span>
                                            <span class="ml-1">Đã đánh giá</span>
                                        </div>
                                    @else
                                        <button type="button"
                                                onclick="openReviewModal({{ $item->product_id }}, {{ $order->id }}, {{ $item->id }}, '{{ addslashes($item->name) }}', '{{ addslashes($item->name_variant ?? '') }}', '{{ $img ?? 'https://placehold.co/64x64/f1f1ef/737373?text=?' }}')"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#171717] hover:bg-[#D97745] text-white rounded-md text-xs font-semibold transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                            Viết đánh giá
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="text-right flex-shrink-0">
                            @if($item->old_price && $item->old_price > $item->effective_price)
                                <p class="text-[11px] text-[#737373] line-through">{{ format_price($item->old_price) }}</p>
                            @endif
                            <p class="font-bold text-[#171717] text-sm">{{ format_price($item->effective_price) }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                {{-- Totals --}}
                <div class="px-5 sm:px-6 py-4 bg-[#F1F1EF] border-t border-[#E5E5E0] space-y-2.5">
                    <div class="flex justify-between text-xs sm:text-sm text-[#737373]">
                        <span>Tạm tính</span>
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
                        <span class="font-medium text-[#171717]">{{ format_price($order->shipping_fee) }}</span>
                    </div>
                    <div class="flex justify-between items-baseline font-bold text-base text-[#171717] pt-3 border-t border-[#E5E5E0]">
                        <span>Tổng thanh toán</span>
                        <span class="text-lg sm:text-xl text-[#171717]">{{ format_price($order->grand_total) }}</span>
                    </div>
                </div>
            </div>

            {{-- Status History --}}
            @if($order->statusHistories->count())
            <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8]">
                    <h3 class="font-semibold text-sm text-[#171717]">Lịch sử cập nhật</h3>
                </div>
                <div class="px-5 sm:px-6 py-5">
                    <ol class="relative border-l border-[#E5E5E0] ml-3 space-y-5">
                        @foreach($order->statusHistories->sortByDesc('created_at')->values() as $index => $history)
                        @php
                            $hColors = isset($statusColors[$history->order_status_id]) ? $statusColors[$history->order_status_id] : ['bg'=>'bg-[#F1F1EF]','text'=>'text-[#171717]'];
                        @endphp
                        <li class="ml-6 history-item {{ $index >= 5 ? 'hidden' : '' }}">
                            <span class="absolute -left-3 flex items-center justify-center w-6 h-6 rounded-full ring-4 ring-white {{ $history->is_current ? 'bg-[#171717]' : 'bg-[#E5E5E0]' }}">
                                <i data-lucide="{{ $history->is_current ? 'check' : 'dot' }}" class="w-3 h-3 {{ $history->is_current ? 'text-white' : 'text-[#737373]' }}"></i>
                            </span>
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold {{ $hColors['bg'] }} {{ $hColors['text'] }}">
                                        {{ $history->status->name ?? 'N/A' }}
                                    </span>
                                    @if($history->note)
                                        <p class="text-xs text-[#737373] mt-1">{{ $history->note }}</p>
                                    @endif
                                </div>
                                <time class="text-[11px] text-[#737373] whitespace-nowrap">{{ $history->created_at->format('H:i d/m/Y') }}</time>
                            </div>
                        </li>
                        @endforeach
                    </ol>

                    @if($order->statusHistories->count() > 5)
                        <div class="mt-4 text-center">
                            <button id="btnShowMoreHistory" onclick="showAllHistory()" class="text-xs font-semibold text-[#171717] hover:text-[#D97745] transition-colors">
                                Xem thêm ({{ $order->statusHistories->count() - 5 }})
                            </button>
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

    </div>
</div>

{{-- Cancel Modal --}}
<div id="cancelModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-lg border border-[#E5E5E0] max-w-md w-full overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8] flex items-center justify-between">
            <h3 class="font-bold text-sm sm:text-base text-[#171717]">Hủy đơn hàng #{{ $order->code }}</h3>
            <button onclick="closeCancelModal()" class="p-1.5 hover:bg-[#F1F1EF] rounded-md transition-colors">
                <i data-lucide="x" class="w-4 h-4 text-[#737373]"></i>
            </button>
        </div>
        <form id="cancelOrderDetailForm" action="{{ route('client.orders.cancel', $order->id) }}" method="POST" class="p-6 space-y-4">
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
                <textarea name="cancel_note" rows="2" placeholder="Nhập thêm ghi chú..."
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

{{-- Edit Address Modal --}}
<div id="editAddressModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-lg border border-[#E5E5E0] max-w-2xl w-full overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E5E5E0] flex items-center justify-between bg-[#FAFAF8]">
            <div>
                <h3 class="font-bold text-sm sm:text-base text-[#171717]">Cập nhật địa chỉ nhận hàng</h3>
                <p class="text-[11px] text-[#737373] mt-0.5">Vui lòng chọn đầy đủ Tỉnh/Thành, Quận/Huyện, Phường/Xã</p>
            </div>
            <button onclick="closeEditAddressModal()" class="p-1.5 hover:bg-[#F1F1EF] rounded-md transition-colors">
                <i data-lucide="x" class="w-4 h-4 text-[#737373]"></i>
            </button>
        </div>
        <form id="updateAddressForm" action="{{ route('client.orders.updateAddress', $order->id) }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#171717] mb-1.5">Họ và tên <span class="text-[#D97745]">*</span></label>
                    <input type="text" name="fullname" value="{{ old('fullname', $order->fullname) }}" required
                        class="w-full h-10 px-3 border border-[#E5E5E0] rounded-md text-xs text-[#171717] focus:outline-none focus:border-[#171717]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#171717] mb-1.5">Số điện thoại <span class="text-[#D97745]">*</span></label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $order->phone_number) }}" required
                        class="w-full h-10 px-3 border border-[#E5E5E0] rounded-md text-xs text-[#171717] focus:outline-none focus:border-[#171717]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#171717] mb-1.5">Email <span class="text-[#D97745]">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $order->email) }}" required
                        class="w-full h-10 px-3 border border-[#E5E5E0] rounded-md text-xs text-[#171717] focus:outline-none focus:border-[#171717]">
                </div>
            </div>

            {{-- Province / District / Ward autocomplete --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="relative">
                    <label class="block text-xs font-semibold text-[#171717] mb-1.5">Tỉnh / Thành phố <span class="text-[#D97745]">*</span></label>
                    <input type="text" id="modalProvinceInput" name="province" required autocomplete="off"
                        placeholder="Gõ để tìm tỉnh..."
                        class="w-full h-10 px-3 border border-[#E5E5E0] rounded-md text-xs text-[#171717] focus:outline-none focus:border-[#171717]">
                    <div id="modalProvinceList" class="absolute left-0 w-full max-h-52 overflow-y-auto bg-white border border-[#E5E5E0] rounded-md shadow-md z-50 mt-1 hidden divide-y divide-[#E5E5E0]"></div>
                </div>
                <div class="relative">
                    <label class="block text-xs font-semibold text-[#171717] mb-1.5">Quận / Huyện <span class="text-[#D97745]">*</span></label>
                    <input type="text" id="modalDistrictInput" name="district" required disabled autocomplete="off"
                        placeholder="Chọn tỉnh trước..."
                        class="w-full h-10 px-3 border border-[#E5E5E0] rounded-md text-xs text-[#171717] focus:outline-none focus:border-[#171717] disabled:bg-[#F1F1EF] disabled:text-[#737373] disabled:cursor-not-allowed">
                    <div id="modalDistrictList" class="absolute left-0 w-full max-h-52 overflow-y-auto bg-white border border-[#E5E5E0] rounded-md shadow-md z-50 mt-1 hidden divide-y divide-[#E5E5E0]"></div>
                </div>
                <div class="relative">
                    <label class="block text-xs font-semibold text-[#171717] mb-1.5">Phường / Xã <span class="text-[#D97745]">*</span></label>
                    <input type="text" id="modalWardInput" name="ward" required disabled autocomplete="off"
                        placeholder="Chọn huyện trước..."
                        class="w-full h-10 px-3 border border-[#E5E5E0] rounded-md text-xs text-[#171717] focus:outline-none focus:border-[#171717] disabled:bg-[#F1F1EF] disabled:text-[#737373] disabled:cursor-not-allowed">
                    <div id="modalWardList" class="absolute left-0 w-full max-h-52 overflow-y-auto bg-white border border-[#E5E5E0] rounded-md shadow-md z-50 mt-1 hidden divide-y divide-[#E5E5E0]"></div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Số nhà, tên đường <span class="text-[#D97745]">*</span></label>
                <input type="text" id="modalStreetInput" name="street" required disabled
                    placeholder="Nhập số nhà, ngõ ngách, tên đường..."
                    class="w-full h-10 px-3 border border-[#E5E5E0] rounded-md text-xs text-[#171717] focus:outline-none focus:border-[#171717] disabled:bg-[#F1F1EF] disabled:text-[#737373] disabled:cursor-not-allowed">
            </div>

            <input type="hidden" name="address" id="modalCompiledAddressInput" value="{{ old('address', $order->address) }}">

            <div id="shippingFeePreview" class="hidden p-3 bg-[#F1F1EF] border border-[#E5E5E0] rounded-md text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-[#737373] flex items-center gap-1.5">
                        <i data-lucide="truck" class="w-3.5 h-3.5 text-[#171717]"></i>
                        Phí ship mới (tiêu chuẩn):
                    </span>
                    <strong id="modalNewFeeText" class="text-[#171717] text-sm"></strong>
                </div>
                <p class="text-[11px] text-[#737373] mt-1">Phí ship sẽ được cập nhật sau khi bạn lưu địa chỉ mới.</p>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeEditAddressModal()"
                    class="flex-1 h-10 border border-[#E5E5E0] rounded-md text-xs font-semibold text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717] transition-colors">
                    Hủy bỏ
                </button>
                <button type="submit" id="updateAddressBtn"
                    class="flex-1 h-10 bg-[#171717] hover:bg-[#D97745] text-white rounded-md text-xs font-semibold transition-colors flex items-center justify-center gap-1.5 disabled:opacity-60 disabled:cursor-not-allowed">
                    <i data-lucide="save" class="w-3.5 h-3.5"></i> <span class="addr-btn-text">Lưu &amp; Cập nhật phí ship</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Review Modal --}}
<div id="reviewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-lg border border-[#E5E5E0] max-w-lg w-full overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E5E5E0] flex items-center justify-between bg-[#FAFAF8]">
            <div>
                <h3 class="font-bold text-sm sm:text-base text-[#171717]">Đánh giá sản phẩm</h3>
                <p class="text-[11px] text-[#737373] mt-0.5">Chia sẻ cảm nhận của bạn về sản phẩm</p>
            </div>
            <button onclick="closeReviewModal()" class="p-1.5 hover:bg-[#F1F1EF] rounded-md transition-colors">
                <svg class="w-4 h-4 text-[#737373]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="orderDetailReviewForm" action="{{ route('reviews.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="product_id" id="review_product_id">
            <input type="hidden" name="order_id" id="review_order_id">
            <input type="hidden" name="order_item_id" id="review_order_item_id">
            <input type="hidden" name="rating" id="review_rating_val" value="5">

            <div class="flex items-center gap-3.5 p-3 bg-[#F1F1EF] rounded-md border border-[#E5E5E0]">
                <div class="w-12 h-12 rounded overflow-hidden border border-[#E5E5E0] flex-shrink-0 bg-white">
                    <img id="review_product_img" src="" class="w-full h-full object-contain p-0.5">
                </div>
                <div class="min-w-0">
                    <h4 id="review_product_name" class="font-semibold text-xs sm:text-sm text-[#171717] line-clamp-1"></h4>
                    <p id="review_product_variant" class="text-[11px] text-[#737373] mt-0.5"></p>
                </div>
            </div>

            <div class="text-center space-y-1.5">
                <label class="block text-xs font-semibold text-[#171717] uppercase tracking-wider">Mức độ hài lòng</label>
                <div class="flex justify-center gap-2">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" onclick="setRating({{ $i }})" data-star-idx="{{ $i }}" class="text-[#D97745] hover:scale-110 transition-transform focus:outline-none">
                            <svg class="w-8 h-8 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        </button>
                    @endfor
                </div>
                <span id="rating_label" class="text-xs font-semibold text-[#D97745] block">Cực kỳ hài lòng</span>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Đánh giá chi tiết <span class="text-[#D97745]">*</span></label>
                <textarea name="review_text" rows="4" required minlength="5" placeholder="Sản phẩm dùng tốt không? Kiểu dáng, chất liệu thế nào? Hãy chia sẻ ý kiến của bạn nhé..."
                    class="w-full py-2.5 px-3 border border-[#E5E5E0] rounded-md text-xs text-[#171717] focus:outline-none focus:border-[#171717] resize-none"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Thêm hình ảnh thực tế (Tối đa 5 ảnh)</label>
                <input type="file" name="images[]" multiple accept="image/*" id="review_images_input"
                    class="w-full text-xs text-[#737373] file:mr-4 file:py-2 file:px-4 file:rounded-md file:border file:border-[#E5E5E0] file:text-xs file:font-semibold file:bg-[#F1F1EF] file:text-[#171717] hover:file:bg-[#E5E5E0] cursor-pointer">
                <div id="image_preview_container" class="flex gap-2 overflow-x-auto mt-2 pb-1"></div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeReviewModal()"
                    class="flex-1 h-10 border border-[#E5E5E0] rounded-md text-xs font-semibold text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717] transition-colors">
                    Hủy bỏ
                </button>
                <button type="submit"
                    class="flex-1 h-10 bg-[#171717] hover:bg-[#D97745] text-white rounded-md text-xs font-semibold transition-colors">
                    Gửi đánh giá
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showOrderDetailAlert(message, type = 'success') {
    const alertBox = document.getElementById('orderDetailApiAlert');
    if (!alertBox) return;
    alertBox.className = type === 'success'
        ? 'p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-md text-xs sm:text-sm flex items-center gap-2.5 mb-4 transition-all'
        : 'p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs sm:text-sm flex items-center gap-2.5 mb-4 transition-all';
    alertBox.innerHTML = `
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            ${type === 'success'
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>'
                : '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>'}
        </svg>
        <span>${message}</span>
    `;
    alertBox.classList.remove('hidden');
    alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function openCancelModal() {
    const modal = document.getElementById('cancelModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeCancelModal() {
    const modal = document.getElementById('cancelModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
document.getElementById('cancelModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeCancelModal();
});

// Cancel Order via API Fetch
document.getElementById('cancelOrderDetailForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = `
        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
        </svg> Đang xử lý...
    `;

    const cancelReason = this.querySelector('[name="cancel_reason"]')?.value;
    const cancelNote   = this.querySelector('[name="cancel_note"]')?.value || '';
    const csrfToken    = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                      || document.querySelector('input[name="_token"]')?.value;

    try {
        const response = await fetch(`/api/client/orders/{{ $order->id }}/cancel`, {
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
            showOrderDetailAlert(data.message || 'Đơn hàng đã được hủy thành công.', 'success');
            setTimeout(() => window.location.reload(), 1200);
        } else {
            alert(data.message || 'Không thể hủy đơn hàng.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (err) {
        console.error('Cancel order error:', err);
        this.submit();
    }
});

// Confirm Order via API Fetch
document.getElementById('confirmOrderDetailForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    if (!confirm('Xác nhận bạn đã nhận được hàng?')) return;

    const btn = this.querySelector('button[type="submit"]');
    const origText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = 'Đang xử lý...';

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                   || document.querySelector('input[name="_token"]')?.value;

    try {
        const response = await fetch(`/api/client/orders/{{ $order->id }}/confirm`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
            }
        });
        const data = await response.json();
        if (response.ok && data.success) {
            showOrderDetailAlert(data.message || 'Cảm ơn bạn đã xác nhận nhận hàng!', 'success');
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

// DevTools API Trace on page load
document.addEventListener('DOMContentLoaded', function() {
    fetch(`/api/client/orders/{{ $order->id }}`, {
        headers: { 'Accept': 'application/json' }
    }).then(res => res.json()).then(data => {
        console.log('[API Client Order Detail]', data);
    }).catch(e => console.warn('Order detail API sync:', e));
});

function openEditAddressModal() {
    const modal = document.getElementById('editAddressModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeEditAddressModal() {
    const modal = document.getElementById('editAddressModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    // Reset fee preview
    document.getElementById('shippingFeePreview').classList.add('hidden');
    if (document.getElementById('modalProvinceSelect')) {
        document.getElementById('modalProvinceSelect').value = '';
    }
}
document.getElementById('editAddressModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditAddressModal();
});

// Nâng cấp form cập nhật địa chỉ: submit qua fetch API thay vì reload trang
(function() {
    const updateForm = document.getElementById('updateAddressForm');
    if (!updateForm) return;

    updateForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const btn = document.getElementById('updateAddressBtn');
        const btnText = btn ? btn.querySelector('.addr-btn-text') : null;
        if (btn) { btn.disabled = true; if (btnText) btnText.textContent = 'Đang cập nhật...'; }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content
            || document.querySelector('input[name="_token"]')?.value || '';

        const formData = new FormData(updateForm);
        const body = {};
        formData.forEach((v, k) => { body[k] = v; });

        try {
            const res = await fetch('/api/client/orders/{{ $order->id }}/update-address', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify(body),
            });
            const data = await res.json();

            if (res.ok && data.success) {
                closeEditAddressModal();
                const alertEl = document.getElementById('orderDetailApiAlert');
                if (alertEl) {
                    alertEl.className = 'p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm flex items-center gap-2';
                    alertEl.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>' + (data.message || 'Cập nhật địa chỉ thành công!');
                    setTimeout(() => alertEl.className = 'hidden', 4000);
                }
                setTimeout(() => window.location.reload(), 1500);
            } else {
                alert(data.message || 'Cập nhật địa chỉ thất bại.');
                if (btn) { btn.disabled = false; if (btnText) btnText.textContent = 'Lưu & Cập nhật phí ship'; }
            }
        } catch(err) {
            console.error('Lỗi cập nhật địa chỉ:', err);
            updateForm.submit(); // fallback
        }
    });
})();

// Fetch shipping fee preview when province selected in modal
// (Handled by DOMContentLoaded autocomplete below)

function showAllHistory() {
    document.querySelectorAll('.history-item').forEach(item => item.classList.remove('hidden'));
    document.getElementById('btnShowMoreHistory').style.display = 'none';
}

const starLabels = {
    1: 'Rất không hài lòng',
    2: 'Không hài lòng',
    3: 'Bình thường',
    4: 'Hài lòng',
    5: 'Cực kỳ hài lòng'
};

function openReviewModal(productId, orderId, orderItemId, productName, productVariantName, productImg) {
    if (document.getElementById('review_product_id')) {
        document.getElementById('review_product_id').value = productId;
    }
    document.getElementById('review_order_id').value = orderId;
    document.getElementById('review_order_item_id').value = orderItemId;
    document.getElementById('review_product_name').innerText = productName;
    document.getElementById('review_product_variant').innerText = productVariantName ? 'Biến thể: ' + productVariantName : '';
    document.getElementById('review_product_img').src = productImg;
    
    // reset values
    setRating(5);
    document.getElementById('review_images_input').value = '';
    document.getElementById('image_preview_container').innerHTML = '';
    document.querySelector('#reviewModal textarea').value = '';
    
    const modal = document.getElementById('reviewModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

// Submit review via Client API fetch
document.getElementById('orderDetailReviewForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const submitBtn = this.querySelector('button[type="submit"]');
    const origText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Đang gửi...';

    const formData = new FormData(this);
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content 
        || document.querySelector('input[name="_token"]')?.value || '';

    try {
        const res = await fetch('/api/client/reviews', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: formData,
        });
        const json = await res.json();
        if (res.ok && json.success) {
            closeReviewModal();
            showOrderDetailAlert(json.message || 'Cảm ơn bạn đã gửi đánh giá sản phẩm!', 'success');
            setTimeout(() => window.location.reload(), 1200);
        } else {
            alert(json.message || 'Gửi đánh giá thất bại.');
        }
    } catch (err) {
        console.error('Lỗi khi gửi đánh giá:', err);
        this.submit();
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = origText;
    }
});

function closeReviewModal() {
    const modal = document.getElementById('reviewModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('reviewModal').addEventListener('click', function(e) {
    if (e.target === this) closeReviewModal();
});

function setRating(rating) {
    document.getElementById('review_rating_val').value = rating;
    document.getElementById('rating_label').innerText = starLabels[rating];
    
    for (let i = 1; i <= 5; i++) {
        const starBtn = document.querySelector(`[data-star-idx="${i}"]`);
        if (starBtn) {
            const svg = starBtn.querySelector('svg');
            if (i <= rating) {
                svg.classList.remove('text-[#E5E5E0]');
                svg.classList.add('text-[#D97745]', 'fill-current');
            } else {
                svg.classList.add('text-[#E5E5E0]');
                svg.classList.remove('text-[#D97745]', 'fill-current');
            }
        }
    }
}

// Preview uploaded images
document.getElementById('review_images_input').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('image_preview_container');
    previewContainer.innerHTML = '';
    
    const files = e.target.files;
    if (files.length > 5) {
        alert('Bạn chỉ có thể chọn tối đa 5 hình ảnh.');
        this.value = '';
        return;
    }
    
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const reader = new FileReader();
        reader.onload = function(evt) {
            const div = document.createElement('div');
            div.className = 'w-12 h-12 rounded-md overflow-hidden border border-[#E5E5E0] flex-shrink-0 bg-[#F1F1EF] relative';
            div.innerHTML = `<img src="${evt.target.result}" class="w-full h-full object-cover">`;
            previewContainer.appendChild(div);
        }
        reader.readAsDataURL(file);
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const provinceInput = document.getElementById('modalProvinceInput');
    const provinceList  = document.getElementById('modalProvinceList');
    const districtInput = document.getElementById('modalDistrictInput');
    const districtList  = document.getElementById('modalDistrictList');
    const wardInput     = document.getElementById('modalWardInput');
    const wardList      = document.getElementById('modalWardList');
    const streetInput   = document.getElementById('modalStreetInput');
    const compiledInput = document.getElementById('modalCompiledAddressInput');

    if (!provinceInput) return;

    let allProvinces = [];
    let districts    = [];
    let wards        = [];

    let selectedProvinceCode = null;
    let selectedDistrictCode = null;

    // Tải danh sách tỉnh thành
    fetch('https://provinces.open-api.vn/api/?depth=1')
        .then(res => res.json())
        .then(data => {
            allProvinces = data;
        })
        .catch(err => {
            console.error('Không thể tải dữ liệu Tỉnh/Thành phố:', err);
        });

    function renderSuggestions(inputElement, listElement, getDataList, onSelect) {
        inputElement.addEventListener('focus', () => {
            filterAndShow();
        });

        document.addEventListener('click', (e) => {
            if (!inputElement.contains(e.target) && !listElement.contains(e.target)) {
                listElement.classList.add('hidden');
            }
        });

        inputElement.addEventListener('input', () => {
            filterAndShow();
        });

        function filterAndShow() {
            const dataList = getDataList();
            const query = inputElement.value.trim().toLowerCase();
            const filtered = dataList.filter(item => item.name.toLowerCase().includes(query));

            if (filtered.length > 0) {
                listElement.innerHTML = filtered.map(item => `
                    <div class="px-3.5 py-2 text-xs text-[#171717] hover:bg-[#F1F1EF] cursor-pointer font-medium transition-colors" data-code="${item.code}">
                        ${item.name}
                    </div>
                `).join('');
                listElement.classList.remove('hidden');

                listElement.querySelectorAll('[data-code]').forEach(el => {
                    el.addEventListener('click', () => {
                        const code = el.getAttribute('data-code');
                        const name = el.innerText.trim();
                        inputElement.value = name;
                        listElement.classList.add('hidden');
                        onSelect(code, name);
                    });
                });
            } else {
                listElement.innerHTML = `<div class="px-3.5 py-2 text-xs text-[#737373]">Không tìm thấy kết quả</div>`;
                listElement.classList.remove('hidden');
            }
        }
    }

    renderSuggestions(provinceInput, provinceList, () => allProvinces, async (code, name) => {
        selectedProvinceCode = code;

        districtInput.value = '';
        districtInput.disabled = true;
        districtInput.placeholder = 'Đang tải danh sách...';
        districtList.classList.add('hidden');

        wardInput.value = '';
        wardInput.disabled = true;
        wardInput.placeholder = 'Chọn huyện trước...';
        wardList.classList.add('hidden');

        streetInput.value = '';
        streetInput.disabled = true;

        updateCompiledAddress();

        // Fetch shipping fee preview
        try {
            const res = await fetch('/checkout/shipping-fee?province=' + encodeURIComponent(name));
            const data = await res.json();
            if (data.success) {
                const feeText    = document.getElementById('modalNewFeeText');
                const previewBox = document.getElementById('shippingFeePreview');
                feeText.textContent = data.fee === 0 ? 'Miễn phí' : data.fee.toLocaleString('vi-VN') + 'đ';
                previewBox.classList.remove('hidden');
            }
        } catch(e) { console.error('Lỗi lấy phí ship:', e); }

        fetch(`https://provinces.open-api.vn/api/p/${code}?depth=2`)
            .then(res => res.json())
            .then(data => {
                districts = data.districts || [];
                districtInput.disabled = false;
                districtInput.placeholder = 'Gõ để tìm quận/huyện...';

                setupDistrictSuggestions();
            })
            .catch(err => {
                console.error('Lỗi tải danh sách Quận/Huyện:', err);
                districtInput.placeholder = 'Không thể tải';
            });
    });

    function setupDistrictSuggestions() {
        renderSuggestions(districtInput, districtList, () => districts, (code, name) => {
            selectedDistrictCode = code;

            wardInput.value = '';
            wardInput.disabled = true;
            wardInput.placeholder = 'Đang tải danh sách...';
            wardList.classList.add('hidden');

            streetInput.value = '';
            streetInput.disabled = true;

            updateCompiledAddress();

            fetch(`https://provinces.open-api.vn/api/d/${code}?depth=2`)
                .then(res => res.json())
                .then(data => {
                    wards = data.wards || [];
                    wardInput.disabled = false;
                    wardInput.placeholder = 'Gõ để tìm phường/xã...';

                    setupWardSuggestions();
                })
                .catch(err => {
                    console.error('Lỗi tải danh sách Phường/Xã:', err);
                    wardInput.placeholder = 'Không thể tải';
                });
        });
    }

    function setupWardSuggestions() {
        renderSuggestions(wardInput, wardList, () => wards, (code, name) => {
            streetInput.disabled = false;
            streetInput.placeholder = 'Nhập số nhà, ngõ ngách, tên đường...';

            updateCompiledAddress();
        });
    }

    streetInput.addEventListener('input', updateCompiledAddress);

    function updateCompiledAddress() {
        const p = provinceInput.value.trim();
        const d = districtInput.value.trim();
        const w = wardInput.value.trim();
        const s = streetInput.value.trim();

        const parts = [];
        if (s) parts.push(s);
        if (w) parts.push(w);
        if (d) parts.push(d);
        if (p) parts.push(p);

        compiledInput.value = parts.join(', ');
    }
});
</script>
@endsection
