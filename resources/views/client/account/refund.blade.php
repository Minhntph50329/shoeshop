@extends('layouts.app')

@section('title', 'Yêu cầu trả hàng - Đơn hàng #' . $order->code . ' | Veloce Store')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:py-8 space-y-6">

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#737373] overflow-x-auto scrollbar-none">
        <a href="{{ route('home') }}" class="shrink-0 hover:text-[#171717] transition-colors">Trang chủ</a>
        <span class="text-[#D4D4CE]">/</span>
        <a href="{{ route('my-orders') }}" class="shrink-0 hover:text-[#171717] transition-colors">Đơn hàng của tôi</a>
        <span class="text-[#D4D4CE]">/</span>
        <a href="{{ route('client.orders.show', $order->id) }}" class="shrink-0 font-mono hover:text-[#171717] transition-colors">#{{ $order->code }}</a>
        <span class="text-[#D4D4CE]">/</span>
        <span class="shrink-0 text-[#171717] font-medium">Yêu cầu trả hàng</span>
    </nav>

    @if(session('error'))
        <div class="p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs sm:text-sm flex items-center gap-2.5">
            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-[#D97745]"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-lg border border-[#E5E5E0] shadow-sm overflow-hidden">
        <div class="px-5 sm:px-6 py-5 bg-[#FAFAF8] border-b border-[#E5E5E0]">
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#D97745]">Hỗ trợ sau bán hàng</p>
            <h1 class="mt-1 text-lg sm:text-xl font-bold text-[#171717]">Yêu cầu trả hàng &amp; Hoàn tiền</h1>
            <p class="text-xs text-[#737373] mt-1">Đơn hàng: <span class="font-mono font-semibold text-[#171717]">#{{ $order->code }}</span> — Vui lòng chọn sản phẩm cần trả và nhập thông tin hoàn tiền.</p>
        </div>

        <form action="{{ route('client.orders.refund.store', $order->id) }}" method="POST" enctype="multipart/form-data" novalidate class="p-5 sm:p-6 space-y-6">
            @csrf

            {{-- 1. Product Selection --}}
            <div class="space-y-4">
                <h3 class="text-sm font-semibold text-[#171717] flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-full bg-[#171717] text-white flex items-center justify-center text-xs font-bold">1</span>
                    <span>Chọn sản phẩm và số lượng muốn trả</span>
                </h3>

                <div class="border border-[#E5E5E0] rounded-lg divide-y divide-[#E5E5E0] overflow-hidden">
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
                            $img = $img ?? 'https://placehold.co/64x64/f1f1ef/737373?text=?';
                        @endphp
                        <div class="flex flex-wrap items-center justify-between gap-4 p-4 hover:bg-[#FAFAF8] transition-colors">
                            <div class="flex items-center gap-3.5 flex-1 min-w-0">
                                <div class="w-14 h-14 rounded-md overflow-hidden border border-[#E5E5E0] flex-shrink-0 bg-[#F1F1EF]">
                                    <img src="{{ $img }}" alt="{{ $item->name }}" class="w-full h-full object-contain p-1">
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-semibold text-xs sm:text-sm text-[#171717] truncate">{{ $item->name }}</h4>
                                    @if($item->name_variant)
                                        <p class="text-[11px] text-[#737373] mt-0.5">{{ $item->name_variant }}: {{ $item->attributes_variant }}</p>
                                    @endif
                                    <p class="text-xs text-[#171717] font-semibold mt-1">
                                        {{ format_price($item->effective_price) }}
                                        <span class="text-[#737373] font-normal">• Đã mua: x{{ $item->quantity }}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="flex items-center border border-[#E5E5E0] rounded-md overflow-hidden bg-white">
                                    <button type="button" onclick="decrementQty({{ $item->id }})" aria-label="Giảm số lượng"
                                        class="w-9 h-9 flex items-center justify-center text-[#171717] hover:bg-[#F1F1EF] font-semibold transition-colors">−</button>
                                    <input type="number"
                                           id="qty-{{ $item->id }}"
                                           name="items[{{ $item->id }}][quantity]"
                                           value="{{ old('items.' . $item->id . '.quantity', 0) }}"
                                           min="0"
                                           max="{{ $item->quantity }}"
                                           class="w-11 h-9 text-center text-xs font-semibold border-x border-[#E5E5E0] focus:outline-none text-[#171717]"
                                           onchange="validateQty(this, {{ $item->quantity }})">
                                    <button type="button" onclick="incrementQty({{ $item->id }}, {{ $item->quantity }})" aria-label="Tăng số lượng"
                                        class="w-9 h-9 flex items-center justify-center text-[#171717] hover:bg-[#F1F1EF] font-semibold transition-colors">+</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('items')
                    <p class="text-xs text-[#D97745] font-medium">{{ $message }}</p>
                @enderror
            </div>

            <hr class="border-[#E5E5E0]">

            {{-- 2. Refund Bank Details --}}
            <div class="space-y-4">
                <h3 class="text-sm font-semibold text-[#171717] flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-full bg-[#171717] text-white flex items-center justify-center text-xs font-bold">2</span>
                    <span>Thông tin tài khoản nhận tiền hoàn</span>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-[#171717]">Ngân hàng <span class="text-[#D97745]">*</span></label>
                        <input type="text" name="bank_name" value="{{ old('bank_name') }}" placeholder="Vietcombank, MB, Techcombank..."
                               class="w-full h-11 text-sm border border-[#E5E5E0] rounded-md px-3.5 text-[#171717] placeholder-[#737373] focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 outline-none transition-colors">
                        @error('bank_name')
                            <p class="text-xs text-[#D97745] font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-[#171717]">Số tài khoản <span class="text-[#D97745]">*</span></label>
                        <input type="text" name="bank_account" value="{{ old('bank_account') }}" placeholder="Nhập số tài khoản"
                               class="w-full h-11 text-sm border border-[#E5E5E0] rounded-md px-3.5 text-[#171717] placeholder-[#737373] focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 outline-none transition-colors">
                        @error('bank_account')
                            <p class="text-xs text-[#D97745] font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-[#171717]">Tên chủ tài khoản <span class="text-[#D97745]">*</span></label>
                        <input type="text" name="user_bank_name" value="{{ old('user_bank_name') }}" placeholder="NGUYEN VAN A"
                               class="w-full h-11 text-sm border border-[#E5E5E0] rounded-md px-3.5 text-[#171717] placeholder-[#737373] focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 outline-none uppercase transition-colors">
                        @error('user_bank_name')
                            <p class="text-xs text-[#D97745] font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <hr class="border-[#E5E5E0]">

            {{-- 3. Return Reason & Proof --}}
            <div class="space-y-4">
                <h3 class="text-sm font-semibold text-[#171717] flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-full bg-[#171717] text-white flex items-center justify-center text-xs font-bold">3</span>
                    <span>Lý do và hình ảnh minh chứng</span>
                </h3>

                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-[#171717]">Lý do trả hàng <span class="text-[#D97745]">*</span></label>
                        <textarea name="reason" rows="4" placeholder="Vui lòng mô tả chi tiết lý do bạn muốn trả sản phẩm này..."
                                  class="w-full text-sm border border-[#E5E5E0] rounded-md px-3.5 py-2.5 text-[#171717] placeholder-[#737373] focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 outline-none resize-none transition-colors">{{ old('reason') }}</textarea>
                        @error('reason')
                            <p class="text-xs text-[#D97745] font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-[#171717]">Hình ảnh minh chứng (nếu có)</label>
                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col items-center justify-center w-full h-32 border border-[#E5E5E0] border-dashed rounded-md bg-[#FAFAF8] cursor-pointer hover:border-[#171717] transition-colors">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                                    <i data-lucide="upload-cloud" class="w-6 h-6 mb-2 text-[#737373]"></i>
                                    <p class="mb-1 text-xs text-[#171717] font-semibold">Nhấn để chọn ảnh minh chứng</p>
                                    <p class="text-[11px] text-[#737373]">PNG, JPG, JPEG (Tối đa 2MB)</p>
                                </div>
                                <input type="file" name="reason_image" accept="image/*" class="hidden" onchange="previewImage(this)">
                            </label>
                        </div>
                        <div id="image-preview-container" class="hidden mt-2 p-2 border border-[#E5E5E0] rounded-md w-32 h-32 relative bg-[#F1F1EF]">
                            <img id="image-preview" src="#" alt="Preview" class="w-full h-full object-cover rounded">
                            <button type="button" onclick="removeImage()" aria-label="Xóa ảnh"
                                class="absolute -top-2 -right-2 bg-[#171717] hover:bg-[#D97745] text-white rounded-full p-1 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        @error('reason_image')
                            <p class="text-xs text-[#D97745] font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Form buttons --}}
            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-4 border-t border-[#E5E5E0]">
                <a href="{{ route('client.orders.show', $order->id) }}"
                   class="h-11 px-5 border border-[#E5E5E0] text-[#737373] hover:border-[#171717] hover:text-[#171717] rounded-md text-xs sm:text-sm font-semibold inline-flex items-center justify-center transition-colors">
                    Hủy bỏ
                </a>
                <button type="submit"
                        class="h-11 px-6 text-xs sm:text-sm font-semibold text-white bg-[#D97745] hover:bg-[#171717] rounded-md transition-colors inline-flex items-center justify-center">
                    Gửi yêu cầu trả hàng
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    function incrementQty(itemId, maxVal) {
        const input = document.getElementById('qty-' + itemId);
        let val = parseInt(input.value) || 0;
        if (val < maxVal) {
            input.value = val + 1;
        }
    }

    function decrementQty(itemId) {
        const input = document.getElementById('qty-' + itemId);
        let val = parseInt(input.value) || 0;
        if (val > 0) {
            input.value = val - 1;
        }
    }

    function validateQty(input, maxVal) {
        let val = parseInt(input.value) || 0;
        if (val < 0) {
            input.value = 0;
        } else if (val > maxVal) {
            input.value = maxVal;
        }
    }

    function previewImage(input) {
        const previewContainer = document.getElementById('image-preview-container');
        const preview = document.getElementById('image-preview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeImage() {
        const fileInput = document.querySelector('input[name="reason_image"]');
        const previewContainer = document.getElementById('image-preview-container');
        const preview = document.getElementById('image-preview');

        fileInput.value = '';
        preview.src = '#';
        previewContainer.classList.add('hidden');
    }
</script>
@endsection
