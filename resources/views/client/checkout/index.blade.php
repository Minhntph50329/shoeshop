@extends('layouts.app')

@section('title', 'Thanh toán - Veloce Store')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#737373]">
        <a href="{{ route('home') }}" class="hover:text-[#171717] transition-colors">Trang chủ</a>
        <span class="text-[#D4D4CE]">/</span>
        <a href="{{ route('cart') }}" class="hover:text-[#171717] transition-colors">Giỏ hàng</a>
        <span class="text-[#D4D4CE]">/</span>
        <span class="text-[#171717] font-medium">Thanh toán</span>
    </nav>

    <div class="border-b border-[#E5E5E0] pb-4">
        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#737373]">Veloce Store</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-[#171717]">Thanh toán đơn hàng</h1>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-md text-xs sm:text-sm flex items-center gap-2.5">
            <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0 text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs sm:text-sm flex items-center gap-2.5">
            <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0 text-[#D97745]"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs sm:text-sm space-y-1">
            @foreach($errors->all() as $error)
                <p class="flex items-center gap-1.5"><i data-lucide="x-circle" class="w-4 h-4 text-[#D97745] shrink-0"></i> {{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Dynamic API Alert Container --}}
    <div id="checkoutApiAlert" class="hidden"></div>

    <form action="{{ route('checkout.store', ['items' => request()->query('items')]) }}" method="POST" id="checkoutForm">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

            {{-- LEFT: Form (7 cols) --}}
            <div class="lg:col-span-7 space-y-6">

                {{-- 1. Delivery Info --}}
                <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8] flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-[#171717] text-white text-xs font-bold flex items-center justify-center">1</span>
                            <h3 class="font-semibold text-sm text-[#171717]">Thông tin nhận hàng</h3>
                        </div>
                        <a href="{{ route('checkout.address.create') }}" class="text-xs font-semibold text-[#171717] hover:text-[#D97745] transition-colors flex items-center gap-1">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i> Thêm địa chỉ mới
                        </a>
                    </div>

                    <div class="p-5 sm:p-6 space-y-4">
                        @if(!$allowNationalShipping)
                        <div class="p-3.5 bg-[#F1F1EF] border border-[#E5E5E0] rounded-md text-xs flex items-start gap-2.5">
                            <i data-lucide="info" class="w-4 h-4 text-[#171717] shrink-0 mt-0.5"></i>
                            <div>
                                <p class="font-semibold text-[#171717]">Khu vực phục vụ</p>
                                <p class="text-[#737373] mt-0.5">Cửa hàng hiện hỗ trợ giao hàng trong khu vực <strong class="text-[#171717]">Thành phố Hà Nội</strong>.</p>
                            </div>
                        </div>
                        @endif

                        <div id="shippingNotAllowedAlert" class="hidden p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 rounded-md text-xs flex items-start gap-2.5">
                            <i data-lucide="alert-circle" class="w-4 h-4 text-[#D97745] shrink-0 mt-0.5"></i>
                            <div>
                                <p class="font-semibold text-[#171717]">Địa chỉ ngoài phạm vi giao hàng</p>
                                <p class="text-[#737373] mt-0.5" id="shippingNotAllowedText">Cửa hàng hiện chỉ hỗ trợ giao hàng tại khu vực Hà Nội. Vui lòng chọn địa chỉ nhận hàng tại Hà Nội để tiếp tục đặt hàng.</p>
                            </div>
                        </div>

                        @if($allAddresses->isNotEmpty())
                        <div>
                            <label class="block text-xs font-semibold text-[#171717] mb-1.5">Chọn từ địa chỉ đã lưu</label>
                            <select id="savedAddressSelect" class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] bg-white focus:outline-none focus:border-[#171717] transition-colors">
                                <option value="" data-fullname="{{ $user->fullname }}" data-phone="{{ $user->phone_number }}" data-address="">-- Chọn địa chỉ khác hoặc tự nhập --</option>
                                @foreach($allAddresses as $addr)
                                    <option value="{{ $addr->id }}"
                                        data-fullname="{{ $addr->fullname }}"
                                        data-phone="{{ $addr->phone_number }}"
                                        data-address="{{ $addr->full_address ?? $addr->address }}"
                                        data-province="{{ $addr->province }}"
                                        data-district="{{ $addr->district }}"
                                        data-ward="{{ $addr->ward }}"
                                        data-street="{{ $addr->street }}"
                                        {{ $addresses && $addresses->id == $addr->id ? 'selected' : '' }}>
                                        {{ $addr->fullname }} ({{ $addr->phone_number }}) - {{ $addr->full_address ?? $addr->address }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Họ và tên <span class="text-[#D97745]">*</span></label>
                                <input type="text" name="fullname" value="{{ old('fullname', $user->fullname) }}"
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors"
                                    placeholder="Nguyễn Văn A">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Số điện thoại <span class="text-[#D97745]">*</span></label>
                                <input type="tel" name="phone" value="{{ old('phone', $user->phone_number) }}"
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors"
                                    placeholder="0901 234 567">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#171717] mb-1.5">Email <span class="text-[#D97745]">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors"
                                placeholder="example@email.com">
                        </div>

                        {{-- Province / District / Ward autocomplete --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="relative">
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Tỉnh/Thành phố <span class="text-[#D97745]">*</span></label>
                                <input type="text" id="checkoutProvinceInput" name="province" autocomplete="off"
                                    placeholder="Gõ để tìm tỉnh..."
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                                <div id="checkoutProvinceList" class="absolute left-0 w-full max-h-52 overflow-y-auto bg-white border border-[#E5E5E0] rounded-md shadow-md z-50 mt-1 hidden divide-y divide-[#E5E5E0]"></div>
                            </div>

                            <div class="relative">
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Quận/Huyện <span class="text-[#D97745]">*</span></label>
                                <input type="text" id="checkoutDistrictInput" name="district" disabled autocomplete="off"
                                    placeholder="Chọn tỉnh trước..."
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors disabled:bg-[#F1F1EF] disabled:text-[#737373] disabled:cursor-not-allowed">
                                <div id="checkoutDistrictList" class="absolute left-0 w-full max-h-52 overflow-y-auto bg-white border border-[#E5E5E0] rounded-md shadow-md z-50 mt-1 hidden divide-y divide-[#E5E5E0]"></div>
                            </div>

                            <div class="relative">
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Phường/Xã <span class="text-[#D97745]">*</span></label>
                                <input type="text" id="checkoutWardInput" name="ward" disabled autocomplete="off"
                                    placeholder="Chọn huyện trước..."
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors disabled:bg-[#F1F1EF] disabled:text-[#737373] disabled:cursor-not-allowed">
                                <div id="checkoutWardList" class="absolute left-0 w-full max-h-52 overflow-y-auto bg-white border border-[#E5E5E0] rounded-md shadow-md z-50 mt-1 hidden divide-y divide-[#E5E5E0]"></div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#171717] mb-1.5">Số nhà, tên đường <span class="text-[#D97745]">*</span></label>
                            <input type="text" id="checkoutStreetInput" name="street" disabled
                                placeholder="Nhập số nhà, ngõ, tên đường..."
                                class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors disabled:bg-[#F1F1EF] disabled:text-[#737373] disabled:cursor-not-allowed">
                        </div>

                        <input type="hidden" name="address" id="checkoutAddressCompiled" value="{{ old('address', $addresses?->full_address) }}">

                        <div>
                            <label class="block text-xs font-semibold text-[#171717] mb-1.5">Ghi chú đơn hàng</label>
                            <textarea name="note" rows="2" placeholder="Ghi chú cho người giao hàng (nếu có)..."
                                class="w-full px-3.5 py-2.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors resize-none">{{ old('note') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- 2. Shipping --}}
                <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8] flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-[#171717] text-white text-xs font-bold flex items-center justify-center">2</span>
                        <h3 class="font-semibold text-sm text-[#171717]">Phương thức vận chuyển</h3>
                    </div>
                    <div class="p-5 sm:p-6 space-y-3">
                        @php
                            $subtotal = $cart->items->sum(function($item) {
                                $price = $item->price_at_time ?? ($item->variant ? $item->variant->price : $item->product->price);
                                return $price * $item->quantity;
                            });

                            $baseShippingFee = (int) \App\Models\Setting::get('shipping_fee', 30000);
                            $freeShippingMin = (int) \App\Models\Setting::get('free_shipping_min', 500000);

                            $isFreeShipping = $subtotal >= $freeShippingMin;
                            $standardFee = $isFreeShipping ? 0 : $baseShippingFee;
                            $expressFee = $isFreeShipping ? 20000 : $baseShippingFee + 20000;
                        @endphp
                        <label class="flex items-center gap-4 p-4 border border-[#171717] bg-[#F1F1EF] rounded-md cursor-pointer transition-colors shipping-option" data-fee="{{ $standardFee }}">
                            <input type="radio" name="shipping_type" value="standard" checked class="accent-[#171717]" onchange="updateShipping(this)">
                            <div class="flex-1 flex items-center justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-sm text-[#171717]">Giao hàng tiêu chuẩn</p>
                                    <p class="text-xs text-[#737373]">{{ \App\Models\Setting::get('shipping_time', '3-5 ngày làm việc') }}</p>
                                </div>
                                <span class="font-semibold text-sm text-[#171717]" id="standardFeeEl">{{ $standardFee == 0 ? 'Miễn phí' : format_price($standardFee) }}</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-4 p-4 border border-[#E5E5E0] bg-white rounded-md cursor-pointer transition-colors hover:border-[#171717] shipping-option" data-fee="{{ $expressFee }}">
                            <input type="radio" name="shipping_type" value="express" class="accent-[#171717]" onchange="updateShipping(this)">
                            <div class="flex-1 flex items-center justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-sm text-[#171717]">Giao hàng nhanh</p>
                                    <p class="text-xs text-[#737373]">1-2 ngày làm việc</p>
                                </div>
                                <span class="font-semibold text-sm text-[#171717]" id="expressFeeEl">{{ format_price($expressFee) }}</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- 3. Payment Methods --}}
                <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8] flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-[#171717] text-white text-xs font-bold flex items-center justify-center">3</span>
                        <h3 class="font-semibold text-sm text-[#171717]">Phương thức thanh toán</h3>
                    </div>
                    <div class="p-5 sm:p-6 space-y-3">
                        @foreach($payments as $payment)
                        <label class="flex items-center gap-4 p-4 border {{ $loop->first ? 'border-[#171717] bg-[#F1F1EF]' : 'border-[#E5E5E0] bg-white' }} rounded-md cursor-pointer transition-colors hover:border-[#171717] payment-option">
                            <input type="radio" name="payment_id" value="{{ $payment->id }}" {{ $loop->first ? 'checked' : '' }}
                                class="accent-[#171717]" onchange="selectPayment(this)">
                            <div class="flex items-center gap-3 flex-1">
                                @if($payment->logo && str_contains(strtolower($payment->name), 'vnpay'))
                                    <div class="w-10 h-7 bg-[#171717] rounded flex items-center justify-center shrink-0">
                                        <span class="text-white text-[10px] font-bold tracking-wider">VNPAY</span>
                                    </div>
                                @else
                                    <div class="w-10 h-7 bg-white border border-[#E5E5E0] rounded flex items-center justify-center shrink-0">
                                        <i data-lucide="banknote" class="w-4 h-4 text-[#171717]"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold text-sm text-[#171717]">{{ $payment->name }}</p>
                                    @if(str_contains(strtolower($payment->name), 'vnpay'))
                                        <p class="text-xs text-[#737373]">Thanh toán trực tuyến qua cổng VNPAY</p>
                                    @else
                                        <p class="text-xs text-[#737373]">Thanh toán tiền mặt khi nhận hàng (COD)</p>
                                    @endif
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- RIGHT: Order Summary (5 cols) --}}
            <div class="lg:col-span-5">
                <div class="sticky top-24 space-y-4">

                    <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 border-b border-[#E5E5E0] bg-[#FAFAF8]">
                            <h3 class="font-semibold text-sm text-[#171717]">Tóm tắt đơn hàng ({{ $cart->items->sum('quantity') }} sản phẩm)</h3>
                        </div>

                        {{-- Items --}}
                        <div class="max-h-80 overflow-y-auto divide-y divide-[#E5E5E0]">
                            @foreach($cart->items as $item)
                            @php
                                $img = null;
                                if ($item->variant && $item->variant->image) {
                                    $img = asset($item->variant->image);
                                } elseif ($item->product && $item->product->image) {
                                    $img = asset($item->product->image);
                                } elseif ($item->product && $item->product->images->first()) {
                                    $img = asset('storage/' . $item->product->images->first()->url);
                                }
                                $price = $item->price_at_time ?? ($item->variant ? $item->variant->price : $item->product->price);
                            @endphp
                            <div class="flex items-center gap-3.5 px-5 py-3.5">
                                <div class="relative flex-shrink-0">
                                    <div class="w-14 h-14 rounded-md overflow-hidden border border-[#E5E5E0] bg-[#F1F1EF]">
                                        <img src="{{ $img ?? 'https://placehold.co/56x56/f1f1ef/737373?text=?' }}"
                                             alt="{{ $item->product->name }}" class="w-full h-full object-contain p-1">
                                    </div>
                                    <span class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-[#171717] text-white text-[10px] font-bold rounded-full flex items-center justify-center">{{ $item->quantity }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs sm:text-sm font-semibold text-[#171717] truncate">{{ $item->product->name }}</p>
                                    @if($item->variant)
                                        <div class="flex flex-wrap gap-1 mt-1">
                                            <span class="text-[10px] text-[#737373] font-mono mr-1">SKU: {{ $item->variant->sku }}</span>
                                            @foreach($item->variant->attributeValues as $val)
                                                <span class="text-[10px] text-[#171717] font-medium bg-[#F1F1EF] px-1.5 py-0.5 rounded">{{ $val->attribute->name }}: {{ $val->value }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <p class="text-xs sm:text-sm font-semibold text-[#171717] flex-shrink-0">{{ format_price($price * $item->quantity) }}</p>
                            </div>
                            @endforeach
                        </div>

                        {{-- Coupon --}}
                        <div class="px-5 py-4 border-t border-[#E5E5E0]">
                            <label for="couponInput" class="block text-xs font-semibold text-[#171717] mb-2">Mã giảm giá (Voucher)</label>
                            <div class="flex gap-2">
                                <input type="text" name="coupon_code" id="couponInput" placeholder="Nhập mã giảm giá..."
                                    class="flex-1 h-10 px-3 border border-[#E5E5E0] rounded-md text-xs uppercase font-semibold text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                                <button type="button" onclick="applyCoupon()" id="btnApplyCoupon"
                                    class="h-10 px-4 bg-[#171717] hover:bg-[#D97745] text-white rounded-md text-xs font-semibold transition-colors shrink-0">
                                    Áp dụng
                                </button>
                                <button type="button" onclick="removeVoucher()" id="btnRemoveCoupon"
                                    class="hidden h-10 px-3 bg-[#F1F1EF] hover:bg-[#D97745] hover:text-white text-[#171717] rounded-md text-xs font-semibold transition-colors shrink-0"
                                    title="Hủy mã giảm giá">
                                    ✕
                                </button>
                            </div>
                            <p id="couponMsg" class="text-[11px] mt-1.5 hidden"></p>
                        </div>

                        {{-- Totals --}}
                        <div class="px-5 py-4 bg-[#F1F1EF] border-t border-[#E5E5E0] space-y-2.5">
                            <div class="flex justify-between text-xs sm:text-sm text-[#737373]">
                                <span>Tạm tính (tiền hàng)</span>
                                <span id="subtotalEl" class="font-medium text-[#171717]">{{ format_price($subtotal) }}</span>
                            </div>
                            <div class="flex justify-between text-xs sm:text-sm text-[#D97745] font-medium" id="discountRow" style="display:none!important">
                                <span>Giảm giá voucher</span>
                                <span id="discountEl">-0đ</span>
                            </div>
                            <div class="flex justify-between text-xs sm:text-sm text-[#737373]">
                                <span>Phí vận chuyển</span>
                                <span id="shippingEl" class="font-medium text-[#171717]">{{ $standardFee == 0 ? 'Miễn phí' : format_price($standardFee) }}</span>
                            </div>
                            <div class="flex justify-between items-baseline font-bold text-base text-[#171717] pt-3 border-t border-[#E5E5E0]">
                                <span>Tổng thanh toán</span>
                                <span id="grandTotalEl" class="text-xl text-[#171717]">{{ format_price($subtotal + $standardFee) }}</span>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="p-5 bg-white border-t border-[#E5E5E0]">
                            <button type="submit" id="btnSubmitOrder"
                                class="w-full h-12 bg-[#171717] hover:bg-[#D97745] text-white font-semibold text-sm rounded-md transition-colors flex items-center justify-center gap-2">
                                <i data-lucide="lock" id="submitLockIcon" class="w-4 h-4"></i>
                                <span id="submitBtnText">Xác nhận đặt hàng</span>
                                <svg id="submitSpinner" class="hidden animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                </svg>
                            </button>
                            <p class="text-center text-[11px] text-[#737373] mt-2.5 flex items-center justify-center gap-1">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#171717]"></i>
                                <span>Thông tin thanh toán được mã hóa và bảo mật</span>
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </form>
</div>

<script>
const SUBTOTAL = {{ $subtotal }};
let shippingFee = {{ $standardFee }};
let discountAmt  = 0;

function formatVND(n) {
    return n.toLocaleString('vi-VN') + 'đ';
}

function recalcTotal() {
    const grand = Math.max(0, SUBTOTAL + shippingFee - discountAmt);
    document.getElementById('shippingEl').textContent   = shippingFee === 0 ? 'Miễn phí' : formatVND(shippingFee);
    document.getElementById('grandTotalEl').textContent = formatVND(grand);
}

function updateShipping(radio) {
    shippingFee = parseInt(radio.closest('label').getAttribute('data-fee'));
    document.querySelectorAll('.shipping-option').forEach(el => {
        el.classList.remove('border-[#171717]', 'bg-[#F1F1EF]');
        el.classList.add('border-[#E5E5E0]', 'bg-white');
    });
    radio.closest('label').classList.add('border-[#171717]', 'bg-[#F1F1EF]');
    radio.closest('label').classList.remove('border-[#E5E5E0]', 'bg-white');
    recalcTotal();
}

function selectPayment(radio) {
    document.querySelectorAll('.payment-option').forEach(el => {
        el.classList.remove('border-[#171717]', 'bg-[#F1F1EF]');
        el.classList.add('border-[#E5E5E0]', 'bg-white');
    });
    radio.closest('label').classList.add('border-[#171717]', 'bg-[#F1F1EF]');
    radio.closest('label').classList.remove('border-[#E5E5E0]', 'bg-white');
}

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
    || document.querySelector('input[name="_token"]')?.value
    || '';

function showCheckoutAlert(message, type) {
    const alertBox = document.getElementById('checkoutApiAlert');
    if (!alertBox) return;
    const isSuccess = type === 'success';
    alertBox.className = 'p-3.5 rounded-md text-xs sm:text-sm flex items-center gap-2.5 mb-4 transition-all ' +
        (isSuccess ? 'bg-emerald-50 border border-emerald-200 text-emerald-700' : 'bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717]');
    alertBox.innerHTML = '<i data-lucide="' + (isSuccess ? 'check-circle' : 'alert-circle') + '" class="w-4 h-4 shrink-0 ' +
        (isSuccess ? 'text-emerald-600' : 'text-[#D97745]') + '"></i><div>' + message + '</div>';
    alertBox.classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
    alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

async function applyCoupon() {
    const input = document.getElementById('couponInput');
    const code  = input.value.trim();
    const msg   = document.getElementById('couponMsg');
    const btnRemove = document.getElementById('btnRemoveCoupon');
    const btnApply  = document.getElementById('btnApplyCoupon');
    if (!code) {
        msg.className = 'text-[11px] mt-1.5 text-[#D97745] font-medium';
        msg.textContent = 'Vui lòng nhập mã giảm giá.';
        msg.classList.remove('hidden');
        return;
    }

    msg.className = 'text-[11px] mt-1.5 text-[#737373]';
    msg.textContent = 'Đang kiểm tra mã...';
    msg.classList.remove('hidden');

    try {
        const urlParams = new URLSearchParams(window.location.search);
        const res = await fetch('/api/client/checkout/apply-voucher', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                code: code,
                items: urlParams.get('items') || '',
            }),
        });
        const data = await res.json();
        if (data.success && data.data) {
            discountAmt = data.data.discount;
            msg.className = 'text-[11px] mt-1.5 text-emerald-700 font-semibold';
            msg.textContent = '✓ ' + (data.message || 'Áp dụng mã thành công!');
            document.getElementById('discountEl').textContent = '-' + (data.data.discount_formatted || formatVND(discountAmt));
            document.getElementById('discountRow').style.removeProperty('display');
            if (btnRemove) btnRemove.classList.remove('hidden');
            if (btnApply) btnApply.textContent = 'Đã áp dụng';
            input.readOnly = true;
        } else {
            discountAmt = 0;
            msg.className = 'text-[11px] mt-1.5 text-[#D97745] font-medium';
            msg.textContent = '✗ ' + (data.message || 'Mã giảm giá không hợp lệ.');
            document.getElementById('discountRow').style.setProperty('display', 'none', 'important');
            if (btnRemove) btnRemove.classList.add('hidden');
            if (btnApply) btnApply.textContent = 'Áp dụng';
            input.readOnly = false;
        }
        recalcTotal();
    } catch(e) {
        msg.className = 'text-[11px] mt-1.5 text-[#D97745]';
        msg.textContent = 'Lỗi kết nối kiểm tra mã. Vui lòng thử lại.';
    }
}

function removeVoucher() {
    const input = document.getElementById('couponInput');
    const msg   = document.getElementById('couponMsg');
    const btnRemove = document.getElementById('btnRemoveCoupon');
    const btnApply  = document.getElementById('btnApplyCoupon');

    discountAmt = 0;
    input.value = '';
    input.readOnly = false;
    msg.className = 'text-[11px] mt-1.5 text-[#737373]';
    msg.textContent = 'Đã hủy áp dụng mã giảm giá.';
    document.getElementById('discountRow').style.setProperty('display', 'none', 'important');
    if (btnRemove) btnRemove.classList.add('hidden');
    if (btnApply) btnApply.textContent = 'Áp dụng';
    recalcTotal();
    setTimeout(() => { msg.classList.add('hidden'); }, 3000);
}

document.addEventListener('DOMContentLoaded', function () {
    const provinceInput  = document.getElementById('checkoutProvinceInput');
    const provinceList   = document.getElementById('checkoutProvinceList');
    const districtInput  = document.getElementById('checkoutDistrictInput');
    const districtList   = document.getElementById('checkoutDistrictList');
    const wardInput      = document.getElementById('checkoutWardInput');
    const wardList       = document.getElementById('checkoutWardList');
    const streetInput    = document.getElementById('checkoutStreetInput');
    const compiledInput  = document.getElementById('checkoutAddressCompiled');

    if (!provinceInput) return;

    const ALLOW_NATIONAL_SHIPPING = {{ $allowNationalShipping ? 'true' : 'false' }};

    function isHanoi(name) {
        if (!name) return false;
        const s = name.toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd');
        return s.includes('ha noi');
    }

    function validateShippingArea(prov) {
        const notAllowedAlert = document.getElementById('shippingNotAllowedAlert');
        const submitBtn = document.getElementById('btnSubmitOrder');

        if (!ALLOW_NATIONAL_SHIPPING && prov && !isHanoi(prov)) {
            if (notAllowedAlert) notAllowedAlert.classList.remove('hidden');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
            const standardRadio = document.querySelector('input[name="shipping_type"][value="standard"]');
            const expressRadio  = document.querySelector('input[name="shipping_type"][value="express"]');
            if (standardRadio && expressRadio) {
                standardRadio.closest('label').setAttribute('data-fee', '0');
                expressRadio.closest('label').setAttribute('data-fee', '0');
                document.getElementById('standardFeeEl').textContent = 'Không hỗ trợ';
                document.getElementById('expressFeeEl').textContent  = 'Không hỗ trợ';
                const subtotal = parseInt(document.getElementById('subtotalEl')?.textContent.replace(/[^0-9]/g, '') || '0');
                const discount = parseInt(document.getElementById('discountEl')?.textContent.replace(/[^0-9]/g, '') || '0');
                const grandTotal = Math.max(0, subtotal - discount);
                document.getElementById('grandTotalEl').textContent = formatVND(grandTotal);
            }
            return false;
        } else {
            if (notAllowedAlert) notAllowedAlert.classList.add('hidden');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
            return true;
        }
    }

    let allProvinces = [];
    let districts    = [];
    let wards        = [];

    fetch('https://provinces.open-api.vn/api/?depth=1')
        .then(r => r.json())
        .then(data => {
            if (!ALLOW_NATIONAL_SHIPPING) {
                allProvinces = data.filter(p => isHanoi(p.name));
            } else {
                allProvinces = data;
            }
        })
        .catch(err => console.error('Lỗi tải tỉnh thành:', err));

    function renderSuggestions(inputEl, listEl, getData, onSelect) {
        function filterAndShow() {
            const list   = getData();
            const q      = inputEl.value.trim().toLowerCase();
            const result = list.filter(i => i.name.toLowerCase().includes(q));

            if (result.length > 0) {
                listEl.innerHTML = result.map(i =>
                    `<div class="px-3.5 py-2.5 text-xs text-[#171717] hover:bg-[#F1F1EF] cursor-pointer font-medium transition-colors" data-code="${i.code}">${i.name}</div>`
                ).join('');
                listEl.classList.remove('hidden');
                listEl.querySelectorAll('[data-code]').forEach(el => {
                    el.addEventListener('click', () => {
                        inputEl.value = el.innerText.trim();
                        listEl.classList.add('hidden');
                        onSelect(el.getAttribute('data-code'), el.innerText.trim());
                    });
                });
            } else {
                listEl.innerHTML = `<div class="px-3.5 py-2.5 text-xs text-[#737373]">Không tìm thấy kết quả</div>`;
                listEl.classList.remove('hidden');
            }
        }
        inputEl.addEventListener('focus', filterAndShow);
        inputEl.addEventListener('input', filterAndShow);
        document.addEventListener('click', e => {
            if (!inputEl.contains(e.target) && !listEl.contains(e.target)) listEl.classList.add('hidden');
        });
    }

    function updateCompiledAddress() {
        const parts = [];
        const s = streetInput.value.trim();
        const w = wardInput.value.trim();
        const d = districtInput.value.trim();
        const p = provinceInput.value.trim();
        if (s) parts.push(s);
        if (w) parts.push(w);
        if (d) parts.push(d);
        if (p) parts.push(p);
        compiledInput.value = parts.join(', ');
    }

    function setupWardSuggestions() {
        renderSuggestions(wardInput, wardList, () => wards, (code, name) => {
            streetInput.disabled = false;
            streetInput.placeholder = 'Nhập số nhà, ngõ, tên đường...';
            updateCompiledAddress();
        });
    }

    function setupDistrictSuggestions() {
        renderSuggestions(districtInput, districtList, () => districts, (code, name) => {
            wardInput.value = '';
            wardInput.disabled = true;
            wardInput.placeholder = 'Đang tải phường/xã...';
            wardList.classList.add('hidden');
            streetInput.value = '';
            streetInput.disabled = true;
            updateCompiledAddress();

            fetch(`https://provinces.open-api.vn/api/d/${code}?depth=2`)
                .then(r => r.json())
                .then(data => {
                    wards = data.wards || [];
                    wardInput.disabled = false;
                    wardInput.placeholder = 'Gõ để tìm phường/xã...';
                    setupWardSuggestions();
                })
                .catch(err => {
                    console.error('Lỗi tải phường/xã:', err);
                    wardInput.placeholder = 'Không thể tải';
                });
        });
    }

    renderSuggestions(provinceInput, provinceList, () => allProvinces, async (code, name) => {
        districtInput.value = '';
        districtInput.disabled = true;
        districtInput.placeholder = 'Đang tải quận/huyện...';
        districtList.classList.add('hidden');
        wardInput.value = '';
        wardInput.disabled = true;
        wardInput.placeholder = 'Chọn huyện trước...';
        wardList.classList.add('hidden');
        streetInput.value = '';
        streetInput.disabled = true;
        updateCompiledAddress();

        if (!validateShippingArea(name)) {
            return;
        }

        try {
            const urlParams = new URLSearchParams(window.location.search);
            let feeUrl = '/checkout/shipping-fee?province=' + encodeURIComponent(name);
            if (urlParams.has('items')) {
                feeUrl += '&items=' + urlParams.get('items');
            }
            const res = await fetch(feeUrl);
            const data = await res.json();
            if (data.success) {
                const standardRadio = document.querySelector('input[name="shipping_type"][value="standard"]');
                const expressRadio  = document.querySelector('input[name="shipping_type"][value="express"]');
                if (standardRadio && expressRadio) {
                    standardRadio.closest('label').setAttribute('data-fee', data.fee);
                    expressRadio.closest('label').setAttribute('data-fee', data.express_fee);
                    document.getElementById('standardFeeEl').textContent = data.fee === 0 ? 'Miễn phí' : formatVND(data.fee);
                    document.getElementById('expressFeeEl').textContent  = formatVND(data.express_fee);

                    const selectedRadio = document.querySelector('input[name="shipping_type"]:checked');
                    if (selectedRadio) updateShipping(selectedRadio);
                }
            }
        } catch(e) { console.error('Lỗi lấy phí ship:', e); }

        fetch(`https://provinces.open-api.vn/api/p/${code}?depth=2`)
            .then(r => r.json())
            .then(data => {
                districts = data.districts || [];
                districtInput.disabled = false;
                districtInput.placeholder = 'Gõ để tìm quận/huyện...';
                setupDistrictSuggestions();
            })
            .catch(err => {
                console.error('Lỗi tải quận/huyện:', err);
                districtInput.placeholder = 'Không thể tải';
            });
    });

    streetInput.addEventListener('input', updateCompiledAddress);
    provinceInput.addEventListener('input', function() {
        validateShippingArea(this.value.trim());
    });

    const addressSelect = document.getElementById('savedAddressSelect');
    if (addressSelect) {
        addressSelect.addEventListener('change', function () {
            const option = this.options[this.selectedIndex];
            if (!option.value) return;

            const fullname    = option.getAttribute('data-fullname') || '';
            const phone       = option.getAttribute('data-phone')    || '';
            const addressFull = option.getAttribute('data-address')  || '';
            const prov        = option.getAttribute('data-province') || '';
            const dist        = option.getAttribute('data-district') || '';
            const wrd         = option.getAttribute('data-ward')     || '';
            const strt        = option.getAttribute('data-street')   || '';

            document.querySelector('input[name="fullname"]').value = fullname;
            document.querySelector('input[name="phone"]').value    = phone;
            compiledInput.value = addressFull;

            if (prov) {
                const isAllowed = validateShippingArea(prov);
                provinceInput.value = prov;
                districtInput.value = dist;
                districtInput.disabled = false;
                wardInput.value = wrd;
                wardInput.disabled = false;
                streetInput.value = strt;
                streetInput.disabled = false;

                if (!isAllowed) {
                    return;
                }

                const urlParams = new URLSearchParams(window.location.search);
                let feeUrl = '/checkout/shipping-fee?province=' + encodeURIComponent(prov);
                if (urlParams.has('items')) {
                    feeUrl += '&items=' + urlParams.get('items');
                }
                fetch(feeUrl)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const standardRadio = document.querySelector('input[name="shipping_type"][value="standard"]');
                            const expressRadio  = document.querySelector('input[name="shipping_type"][value="express"]');
                            if (standardRadio && expressRadio) {
                                standardRadio.closest('label').setAttribute('data-fee', data.fee);
                                expressRadio.closest('label').setAttribute('data-fee', data.express_fee);
                                document.getElementById('standardFeeEl').textContent = data.fee === 0 ? 'Miễn phí' : formatVND(data.fee);
                                document.getElementById('expressFeeEl').textContent  = formatVND(data.express_fee);
                                const selectedRadio = document.querySelector('input[name="shipping_type"]:checked');
                                if (selectedRadio) updateShipping(selectedRadio);
                            }
                        }
                    })
                    .catch(e => console.error('Lỗi lấy phí ship từ địa chỉ lưu:', e));
            }
        });

        if (addressSelect.value) {
            addressSelect.dispatchEvent(new Event('change'));
        } else if (provinceInput && provinceInput.value) {
            validateShippingArea(provinceInput.value.trim());
        }
    }

    const form = document.getElementById('checkoutForm');
    const btnSubmit = document.getElementById('btnSubmitOrder');
    const btnText = document.getElementById('submitBtnText');
    const btnSpinner = document.getElementById('submitSpinner');
    const btnLockIcon = document.getElementById('submitLockIcon');

    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const fullname = document.querySelector('input[name="fullname"]')?.value.trim();
            const phone = document.querySelector('input[name="phone"]')?.value.trim();
            const email = document.querySelector('input[name="email"]')?.value.trim();
            const address = document.getElementById('checkoutAddressCompiled')?.value.trim()
                || document.querySelector('input[name="address"]')?.value.trim();
            const province = document.getElementById('checkoutProvinceInput')?.value.trim();
            const paymentId = document.querySelector('input[name="payment_id"]:checked')?.value;
            const shippingType = document.querySelector('input[name="shipping_type"]:checked')?.value || 'standard';
            const note = document.querySelector('textarea[name="note"]')?.value.trim() || '';
            const couponCode = document.getElementById('couponInput')?.value.trim() || '';

            if (!fullname || !phone || !email || !address || !province || !paymentId) {
                showCheckoutAlert('Vui lòng điền đầy đủ họ tên, số điện thoại, địa chỉ nhận hàng và chọn phương thức thanh toán.');
                return;
            }

            if (!ALLOW_NATIONAL_SHIPPING && !isHanoi(province)) {
                showCheckoutAlert('Hiện tại cửa hàng chỉ hỗ trợ giao hàng tại khu vực Hà Nội. Vui lòng chọn địa chỉ nhận hàng tại Hà Nội.', 'error');
                return;
            }

            btnSubmit.disabled = true;
            btnSubmit.classList.add('opacity-75', 'cursor-not-allowed');
            if (btnLockIcon) btnLockIcon.classList.add('hidden');
            if (btnSpinner) btnSpinner.classList.remove('hidden');
            if (btnText) btnText.textContent = 'Đang xử lý đơn hàng...';

            const urlParams = new URLSearchParams(window.location.search);
            const itemsParam = urlParams.get('items') || '';

            const payload = {
                fullname: fullname,
                phone: phone,
                email: email,
                province: province,
                address: address,
                payment_id: paymentId,
                shipping_type: shippingType,
                note: note,
                coupon_code: couponCode,
                items: itemsParam,
            };

            try {
                const response = await fetch('/api/client/checkout/order', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(payload),
                });

                const result = await response.json();

                if (!response.ok) {
                    throw result;
                }

                if (btnText) btnText.textContent = 'Thành công! Đang chuyển hướng...';
                showCheckoutAlert(result.message || 'Đặt hàng thành công!', 'success');

                const redirectUrl = result.data?.redirect_url || '/';
                setTimeout(() => {
                    window.location.href = redirectUrl;
                }, 600);

            } catch (err) {
                btnSubmit.disabled = false;
                btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
                if (btnLockIcon) btnLockIcon.classList.remove('hidden');
                if (btnSpinner) btnSpinner.classList.add('hidden');
                if (btnText) btnText.textContent = 'Xác nhận đặt hàng';

                let errorMsg = err.message || 'Đã xảy ra lỗi khi tạo đơn hàng. Vui lòng thử lại.';
                if (err.errors) {
                    const firstKey = Object.keys(err.errors)[0];
                    if (firstKey && err.errors[firstKey][0]) {
                        errorMsg = err.errors[firstKey][0];
                    }
                }
                showCheckoutAlert(errorMsg, 'error');
            }
        });
    }
});
</script>
@endsection
