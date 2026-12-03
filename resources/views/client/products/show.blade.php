@extends('layouts.app')

@section('title', $product->name . ' - Veloce Store')

@section('content')
<div class="space-y-8 sm:space-y-12 max-w-full overflow-x-hidden pb-20 lg:pb-8">

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 overflow-x-auto py-1 text-xs text-[#737373] scrollbar-none">
        <a href="{{ route('home') }}" class="shrink-0 transition-colors hover:text-[#171717]">Trang chủ</a>
        <span class="text-[#D4D4CE]">/</span>
        <a href="{{ route('shop') }}" class="shrink-0 transition-colors hover:text-[#171717]">Cửa hàng</a>
        @if($product->brand)
            <span class="text-[#D4D4CE]">/</span>
            <a href="{{ route('shop', ['brand' => $product->brand->slug]) }}" class="shrink-0 transition-colors hover:text-[#171717]">
                {{ $product->brand->name }}
            </a>
        @endif
        <span class="text-[#D4D4CE]">/</span>
        <span class="truncate font-medium text-[#171717] max-w-[200px] sm:max-w-sm">{{ $product->name }}</span>
    </nav>

    {{-- MAIN PRODUCT SECTION --}}
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12 items-start">

        {{-- Left: Product Gallery (7 cols) --}}
        <div class="lg:col-span-7 space-y-3 sm:space-y-4">
            <div class="relative aspect-[4/3] sm:aspect-square lg:aspect-[5/4] w-full overflow-hidden rounded-lg border border-[#E5E5E0] bg-[#F1F1EF] flex items-center justify-center">
                @if($product->image)
                    <img id="main_detail_image"
                        src="{{ asset($product->image) }}"
                        alt="{{ $product->name }}"
                        class="h-full w-full object-contain p-4 sm:p-8 transition-transform duration-300 hover:scale-[1.03]">
                @else
                    <div class="flex h-full w-full items-center justify-center text-xs sm:text-sm font-medium text-[#737373]">
                        Chưa có hình ảnh
                    </div>
                @endif

                @if($product->discount > 0)
                    <span class="absolute left-3 top-3 sm:left-4 sm:top-4 rounded bg-[#D97745] px-2.5 py-1 text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-white">
                        Giảm {{ format_price($product->discount) }}
                    </span>
                @endif
            </div>

            {{-- Thumbnails --}}
            @if(!empty($product->gallery) && is_array($product->gallery))
                <div class="flex gap-2.5 overflow-x-auto pb-1 scrollbar-none" style="-webkit-overflow-scrolling: touch;">
                    @if($product->image)
                        <button type="button"
                            onclick="changeMainImage('{{ asset($product->image) }}', this)"
                            class="thumb-btn h-16 w-16 sm:h-20 sm:w-20 shrink-0 overflow-hidden rounded-md border-2 border-[#171717] bg-[#F1F1EF] p-1 transition-colors">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-contain">
                        </button>
                    @endif

                    @foreach($product->gallery as $gImg)
                        <button type="button"
                            onclick="changeMainImage('{{ asset($gImg) }}', this)"
                            class="thumb-btn h-16 w-16 sm:h-20 sm:w-20 shrink-0 overflow-hidden rounded-md border border-[#E5E5E0] bg-[#F1F1EF] p-1 transition-colors hover:border-[#171717]">
                            <img src="{{ asset($gImg) }}" alt="Gallery" class="h-full w-full object-contain">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Right: Product Info & Purchase Controls (5 cols) --}}
        <div class="lg:col-span-5 space-y-6">
            {{-- Brand & Categories --}}
            <div class="space-y-2.5">
                <div class="flex flex-wrap items-center gap-2">
                    @if($product->brand)
                        <a href="{{ route('shop', ['brand' => $product->brand->slug]) }}"
                            class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#D97745] hover:underline">
                            {{ $product->brand->name }}
                        </a>
                    @endif

                    @if($product->brand && $product->categories->count() > 0)
                        <span class="text-[#D4D4CE]">•</span>
                    @endif

                    @foreach($product->categories as $cat)
                        <a href="{{ route('shop', ['category' => $cat->slug]) }}"
                            class="rounded bg-[#F1F1EF] px-2 py-0.5 text-[11px] font-medium text-[#737373] transition-colors hover:text-[#171717]">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>

                {{-- Title --}}
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#171717] leading-tight">
                    {{ $product->name }}
                </h1>

                {{-- Meta Bar: SKU, Views, Rating, Stock --}}
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 border-y border-[#E5E5E0] py-3 text-xs text-[#737373]">
                    <span>SKU: <strong class="font-mono font-semibold text-[#171717]" id="display_product_sku">{{ $product->sku ?? 'N/A' }}</strong></span>

                    <span class="text-[#D4D4CE]">•</span>

                    <span class="inline-flex items-center gap-1">
                        <i data-lucide="eye" class="h-3.5 w-3.5 text-[#737373]"></i>
                        <span id="display_product_views">{{ number_format($product->views) }}</span> lượt xem
                    </span>

                    <span class="text-[#D4D4CE]">•</span>

                    <a href="#reviewsMainSection" class="inline-flex items-center gap-1 hover:text-[#171717] transition-colors">
                        <span class="flex text-[#D97745]">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="h-3.5 w-3.5 {{ $i <= round($product->average_rating) ? 'fill-current text-[#D97745]' : 'text-[#E5E5E0] fill-current' }}" viewBox="0 0 24 24">
                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                </svg>
                            @endfor
                        </span>
                        <strong class="font-semibold text-[#171717]">{{ $product->average_rating }}</strong>
                        <span>({{ $product->reviews_count }})</span>
                    </a>

                    <span class="text-[#D4D4CE]">•</span>

                    <span id="stock_status_container">
                        @if($product->stock > 0)
                            <strong class="font-semibold text-emerald-700">● Còn hàng (<span id="display_stock_count">{{ $product->stock }}</span>)</strong>
                        @else
                            <strong class="font-semibold text-[#D97745]">● Hết hàng</strong>
                        @endif
                    </span>
                </div>
            </div>

            {{-- Price --}}
            <div class="flex flex-wrap items-baseline gap-3">
                <span id="display_final_price" class="text-2xl sm:text-3xl font-bold tracking-tight text-[#171717]">
                    {{ format_price($product->final_price) }}
                </span>

                @if($product->discount > 0)
                    <span id="display_original_price" class="text-sm sm:text-base font-medium text-[#737373] line-through">
                        {{ format_price($product->price) }}
                    </span>
                @endif
            </div>

            {{-- Short Description --}}
            @if($product->short_description)
                <p class="border-l-2 border-[#171717] pl-3.5 text-xs sm:text-sm leading-relaxed text-[#737373]">
                    {{ $product->short_description }}
                </p>
            @endif

            {{-- Form Add To Cart & Variants --}}
            <form action="{{ route('cart.add') }}" method="POST" id="main_cart_form" class="space-y-5">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                {{-- Variants: Grouped by Attribute --}}
                @if($product->variants && $product->variants->count() > 0)
                    @php
                        $groupedAttrs = [];
                        foreach ($product->variants as $variant) {
                            foreach ($variant->attributeValues as $val) {
                                $attrName = $val->attribute->name ?? 'Thuộc tính';
                                $attrId   = $val->attribute_id;
                                if (!isset($groupedAttrs[$attrId])) {
                                    $groupedAttrs[$attrId] = [
                                        'name'   => $attrName,
                                        'values' => [],
                                    ];
                                }
                                $groupedAttrs[$attrId]['values'][$val->id] = $val;
                            }
                        }

                        $variantData = $product->variants->load('attributeValues')->mapWithKeys(function($v) use ($product) {
                            return [$v->id => [
                                'id'    => $v->id,
                                'sku'   => $v->sku,
                                'price' => (float)($v->price ?? $product->final_price),
                                'stock' => (int)$v->stock,
                                'image' => $v->image ? asset($v->image) : null,
                                'key'   => $v->attributeValues->pluck('id')->sort()->values()->implode('-'),
                            ]];
                        })->toArray();
                    @endphp

                    <div id="variant_selector" class="space-y-4">
                        @foreach($groupedAttrs as $attrId => $group)
                            @php
                                $isColor = in_array(mb_strtolower($group['name'], 'UTF-8'), ['màu sắc', 'mau sac', 'color', 'colour', 'màu']);
                            @endphp

                            <div class="variant-group">
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-[#171717]">{{ $group['name'] }}</span>
                                    <span id="selected_label_{{ $attrId }}" class="text-xs font-semibold text-[#D97745]"></span>
                                </div>

                                <div class="flex flex-wrap items-center gap-2" data-attr-id="{{ $attrId }}">
                                    @foreach($group['values'] as $val)
                                        @if($isColor)
                                            <button type="button"
                                                data-attr-id="{{ $attrId }}"
                                                data-value-id="{{ $val->id }}"
                                                data-label="{{ $val->value }}"
                                                title="{{ $val->value }}"
                                                aria-label="{{ $val->value }}"
                                                class="variant-opt variant-color-opt relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full p-0.5 border border-[#E5E5E0] transition-all duration-150 focus:outline-none">
                                                <span class="w-full h-full rounded-full border border-black/10 flex items-center justify-center"
                                                    @if($val->color_code)
                                                        style="background-color: {{ $val->color_code }}"
                                                    @else
                                                        style="background: linear-gradient(135deg, #e5e5e0 50%, #d4d4ce 50%)"
                                                    @endif>
                                                    @php
                                                        $isLightColor = in_array(strtolower($val->color_code ?? ''), ['#ffffff', '#fff', 'white', '#fafaf8', '#f1f1ef', '#e5e5e0']);
                                                    @endphp
                                                    <svg class="variant-color-check hidden w-3.5 h-3.5 {{ $isLightColor ? 'text-[#171717]' : 'text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="20 6 9 17 4 12"></polyline>
                                                    </svg>
                                                </span>
                                            </button>
                                        @else
                                            <button type="button"
                                                data-attr-id="{{ $attrId }}"
                                                data-value-id="{{ $val->id }}"
                                                data-label="{{ $val->value }}"
                                                class="variant-opt min-w-[48px] h-10 rounded-md border border-[#E5E5E0] bg-white px-3 text-xs font-semibold text-[#171717] transition-colors duration-150 hover:border-[#171717] focus:outline-none">
                                                {{ $val->value }}
                                            </button>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        {{-- Hidden input lưu ID variant được chọn --}}
                        <input type="hidden" name="product_variant_id" id="selected_variant_id" value="">

                        {{-- Thông tin chi tiết của variant đang chọn --}}
                        <div id="variant_info" class="rounded-md border border-[#E5E5E0] bg-[#F1F1EF] px-3.5 py-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-xs text-[#737373]">
                                    <span>SKU: <span id="variant_sku" class="font-mono font-semibold text-[#171717]">--</span></span>
                                    <span class="text-[#D4D4CE]">•</span>
                                    <span>Tồn kho: <span id="variant_stock" class="font-semibold text-[#171717]">--</span></span>
                                </div>
                                <div id="variant_price" class="shrink-0 text-sm font-bold text-[#171717]"></div>
                            </div>
                        </div>

                        {{-- Thông báo khi chưa chọn hoặc hết hàng biến thể --}}
                        <div id="variant_selection_notice" class="hidden rounded-md border border-[#D97745]/40 bg-[#D97745]/10 px-3.5 py-2 text-xs font-medium text-[#171717]"></div>
                    </div>
                @endif

                {{-- Quantity + Add To Cart + Buy Now --}}
                <div class="space-y-3 pt-1" id="purchase_section">
                    <div class="flex flex-col sm:flex-row items-stretch gap-2.5">
                        {{-- Quantity Selector --}}
                        <div class="flex h-11 w-full sm:w-[120px] sm:shrink-0 items-center justify-between overflow-hidden rounded-md border border-[#E5E5E0] bg-white">
                            <button type="button"
                                onclick="decreaseQuantity()"
                                aria-label="Giảm số lượng"
                                class="flex h-full w-10 items-center justify-center text-base font-medium text-[#171717] transition-colors hover:bg-[#F1F1EF]">
                                −
                            </button>

                            <input type="number"
                                id="prod_qty"
                                name="quantity"
                                value="1"
                                min="1"
                                max="{{ $product->stock > 0 ? $product->stock : 1 }}"
                                class="h-full w-10 flex-1 border-x border-[#E5E5E0] bg-white text-center text-sm font-semibold text-[#171717] outline-none">

                            <button type="button"
                                onclick="increaseQuantity()"
                                aria-label="Tăng số lượng"
                                class="flex h-full w-10 items-center justify-center text-base font-medium text-[#171717] transition-colors hover:bg-[#F1F1EF]">
                                +
                            </button>
                        </div>

                        {{-- Add To Cart Button --}}
                        @if($product->stock > 0)
                            <button type="submit"
                                id="add_to_cart_btn"
                                class="flex h-11 w-full flex-1 items-center justify-center gap-2 rounded-md bg-[#171717] px-5 text-xs sm:text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#D97745] disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-[#737373]">
                                <i data-lucide="shopping-bag" class="h-4 w-4"></i>
                                <span>Thêm vào giỏ hàng</span>
                            </button>
                        @else
                            <button type="button"
                                disabled
                                class="flex h-11 w-full flex-1 cursor-not-allowed items-center justify-center gap-2 rounded-md bg-[#F1F1EF] border border-[#E5E5E0] px-5 text-xs sm:text-sm font-semibold text-[#737373]">
                                <i data-lucide="x-circle" class="h-4 w-4"></i>
                                <span>Sản phẩm đã hết hàng</span>
                            </button>
                        @endif
                    </div>

                    @if($product->stock > 0)
                        <button type="button"
                            id="buy_now_btn"
                            onclick="handleBuyNow()"
                            class="flex h-11 w-full items-center justify-center gap-2 rounded-md border border-[#171717] bg-white px-5 text-xs sm:text-sm font-semibold text-[#171717] transition-colors duration-150 hover:bg-[#F1F1EF] disabled:opacity-50 disabled:cursor-not-allowed">
                            <span>Mua ngay</span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </button>
                    @endif
                </div>
            </form>

            {{-- Actions: Wishlist & Compare --}}
            <div class="grid grid-cols-2 gap-2.5">
                <button type="button"
                    id="btn-wishlist-detail"
                    onclick="toggleWishlistDetail({{ $product->id }})"
                    data-wishlisted="{{ $isWishlisted ? 'true' : 'false' }}"
                    class="flex h-10 w-full items-center justify-center gap-2 rounded-md border text-xs font-semibold transition-colors
                    {{ $isWishlisted
                        ? 'border-[#D97745] bg-[#D97745]/10 text-[#D97745]'
                        : 'border-[#E5E5E0] bg-white text-[#737373] hover:border-[#171717] hover:text-[#171717]' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" id="wishlist-detail-icon" class="h-4 w-4" viewBox="0 0 24 24"
                        fill="{{ $isWishlisted ? 'currentColor' : 'none' }}"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                    <span id="wishlist-detail-text">{{ $isWishlisted ? 'Đã yêu thích' : 'Yêu thích' }}</span>
                </button>

                <form action="{{ route('compare.add', $product->id) }}" method="POST" id="compare_form">
                    @csrf
                    <input type="hidden" name="variant_id" id="compare_variant_id" value="">
                    <button type="submit"
                        class="flex h-10 w-full items-center justify-center gap-2 rounded-md border border-[#E5E5E0] bg-white text-xs font-semibold text-[#737373] transition-colors hover:border-[#171717] hover:text-[#171717]">
                        <i data-lucide="bar-chart-2" class="h-4 w-4"></i>
                        <span>So sánh</span>
                    </button>
                </form>
            </div>

            {{-- Compact Store Policies --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 border-t border-[#E5E5E0] pt-5 text-xs text-[#737373]">
                <div class="flex items-center gap-2">
                    <i data-lucide="shield-check" class="h-4 w-4 shrink-0 text-[#171717]"></i>
                    <span>Chính hãng 100%</span>
                </div>
                <div class="flex items-center gap-2">
                    <i data-lucide="refresh-cw" class="h-4 w-4 shrink-0 text-[#171717]"></i>
                    <span>Đổi size trong 7 ngày</span>
                </div>
                <div class="flex items-center gap-2">
                    <i data-lucide="truck" class="h-4 w-4 shrink-0 text-[#171717]"></i>
                    <span>Giao hàng toàn quốc</span>
                </div>
            </div>
        </div>
    </div>

    {{-- PRODUCT DETAILS TABS: DESCRIPTION / SPECS / SIZE GUIDE / POLICY --}}
    <section class="border-t border-[#E5E5E0] pt-8">
        <div class="flex items-center gap-6 overflow-x-auto border-b border-[#E5E5E0] scrollbar-none">
            <button type="button" onclick="switchProductTab('desc', this)"
                class="prod-tab-btn shrink-0 border-b-2 border-[#171717] pb-3 text-xs sm:text-sm font-semibold text-[#171717] transition-colors">
                Mô tả sản phẩm
            </button>
            @if($product->infoAttributeValues && $product->infoAttributeValues->count() > 0)
                <button type="button" onclick="switchProductTab('specs', this)"
                    class="prod-tab-btn shrink-0 border-b-2 border-transparent pb-3 text-xs sm:text-sm font-medium text-[#737373] hover:text-[#171717] transition-colors">
                    Thông số kỹ thuật
                </button>
            @endif
            <button type="button" onclick="switchProductTab('size', this)"
                class="prod-tab-btn shrink-0 border-b-2 border-transparent pb-3 text-xs sm:text-sm font-medium text-[#737373] hover:text-[#171717] transition-colors">
                Hướng dẫn chọn size
            </button>
            <button type="button" onclick="switchProductTab('policy', this)"
                class="prod-tab-btn shrink-0 border-b-2 border-transparent pb-3 text-xs sm:text-sm font-medium text-[#737373] hover:text-[#171717] transition-colors">
                Chính sách bán hàng
            </button>
        </div>

        <div class="pt-6">
            {{-- Tab: Mô tả --}}
            <div id="tab-panel-desc" class="prod-tab-panel">
                @if($product->description)
                    <div class="max-w-4xl whitespace-pre-line text-sm leading-relaxed text-[#171717]">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                @else
                    <p class="text-sm text-[#737373]">Thông tin mô tả chi tiết đang được cập nhật.</p>
                @endif
            </div>

            {{-- Tab: Thông số --}}
            @if($product->infoAttributeValues && $product->infoAttributeValues->count() > 0)
                <div id="tab-panel-specs" class="prod-tab-panel hidden">
                    <div class="max-w-2xl divide-y divide-[#E5E5E0] rounded-lg border border-[#E5E5E0] bg-white">
                        @foreach($product->infoAttributeValues->groupBy('attribute_id') as $attrId => $values)
                            @php $attr = $values->first()->attribute; @endphp
                            @if($attr)
                                <div class="flex items-start justify-between gap-4 px-4 py-3 text-xs sm:text-sm">
                                    <span class="font-medium text-[#737373]">{{ $attr->name }}</span>
                                    <span class="font-semibold text-[#171717] text-right">
                                        {{ $values->pluck('value')->implode(', ') }}
                                    </span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Tab: Hướng dẫn chọn size --}}
            <div id="tab-panel-size" class="prod-tab-panel hidden">
                <div class="max-w-3xl space-y-4">
                    <p class="text-xs sm:text-sm text-[#737373]">
                        Đo chiều dài bàn chân từ gót đến đầu ngón chân dài nhất. Nếu chân bè hoặc mang tất dày, bạn nên chọn tăng 0.5 – 1 size.
                    </p>
                    <div class="overflow-x-auto rounded-lg border border-[#E5E5E0] bg-white">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead class="border-b border-[#E5E5E0] bg-[#F1F1EF] text-[#171717]">
                                <tr>
                                    <th class="px-4 py-2.5 font-semibold">Size EU</th>
                                    <th class="px-4 py-2.5 font-semibold">Size US (Nam)</th>
                                    <th class="px-4 py-2.5 font-semibold">Size UK</th>
                                    <th class="px-4 py-2.5 font-semibold">Chiều dài chân (cm)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E5E5E0] text-[#171717]">
                                <tr><td class="px-4 py-2 font-medium">38</td><td class="px-4 py-2 text-[#737373]">5.5</td><td class="px-4 py-2 text-[#737373]">5</td><td class="px-4 py-2">24.0 cm</td></tr>
                                <tr><td class="px-4 py-2 font-medium">39</td><td class="px-4 py-2 text-[#737373]">6.5</td><td class="px-4 py-2 text-[#737373]">6</td><td class="px-4 py-2">24.5 cm</td></tr>
                                <tr><td class="px-4 py-2 font-medium">40</td><td class="px-4 py-2 text-[#737373]">7.0</td><td class="px-4 py-2 text-[#737373]">6.5</td><td class="px-4 py-2">25.0 cm</td></tr>
                                <tr><td class="px-4 py-2 font-medium">41</td><td class="px-4 py-2 text-[#737373]">8.0</td><td class="px-4 py-2 text-[#737373]">7.5</td><td class="px-4 py-2">26.0 cm</td></tr>
                                <tr><td class="px-4 py-2 font-medium">42</td><td class="px-4 py-2 text-[#737373]">8.5</td><td class="px-4 py-2 text-[#737373]">8</td><td class="px-4 py-2">26.5 cm</td></tr>
                                <tr><td class="px-4 py-2 font-medium">43</td><td class="px-4 py-2 text-[#737373]">9.5</td><td class="px-4 py-2 text-[#737373]">9</td><td class="px-4 py-2">27.5 cm</td></tr>
                                <tr><td class="px-4 py-2 font-medium">44</td><td class="px-4 py-2 text-[#737373]">10.0</td><td class="px-4 py-2 text-[#737373]">9.5</td><td class="px-4 py-2">28.0 cm</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Tab: Chính sách bán hàng --}}
            <div id="tab-panel-policy" class="prod-tab-panel hidden">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="rounded-lg border border-[#E5E5E0] bg-white p-4 space-y-1.5">
                        <h4 class="text-xs sm:text-sm font-semibold text-[#171717]">Cam kết chính hãng</h4>
                        <p class="text-xs leading-relaxed text-[#737373]">Sản phẩm đầy đủ hộp, tem mác và nguồn gốc rõ ràng từ thương hiệu.</p>
                    </div>
                    <div class="rounded-lg border border-[#E5E5E0] bg-white p-4 space-y-1.5">
                        <h4 class="text-xs sm:text-sm font-semibold text-[#171717]">Đổi trả linh hoạt</h4>
                        <p class="text-xs leading-relaxed text-[#737373]">Hỗ trợ đổi size hoặc mẫu trong 7 ngày nếu sản phẩm chưa qua sử dụng và còn nguyên tem.</p>
                    </div>
                    <div class="rounded-lg border border-[#E5E5E0] bg-white p-4 space-y-1.5">
                        <h4 class="text-xs sm:text-sm font-semibold text-[#171717]">Giao hàng & Kiểm tra</h4>
                        <p class="text-xs leading-relaxed text-[#737373]">Giao hàng toàn quốc, đóng gói hai lớp bảo vệ hộp giày nguyên vẹn.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- REVIEWS SECTION --}}
    <section id="reviewsMainSection" class="border-t border-[#E5E5E0] pt-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#737373]">Phản hồi thực tế</p>
                <h2 class="text-lg sm:text-xl font-bold tracking-tight text-[#171717]">Đánh giá từ khách hàng</h2>
            </div>
            <div id="reviewEligibilityContainer" class="flex items-center gap-2"></div>
        </div>

        {{-- Alert Box --}}
        <div id="productReviewAlert" class="hidden p-3.5 rounded-md text-xs flex items-center gap-2 transition-all"></div>

        {{-- Rating Summary --}}
        <div class="grid grid-cols-1 gap-6 rounded-lg border border-[#E5E5E0] bg-[#F1F1EF] p-5 sm:p-6 md:grid-cols-3">
            <div class="space-y-1.5 text-center md:border-r md:border-[#E5E5E0] flex flex-col items-center justify-center">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-[#737373]">Điểm trung bình</p>

                <div class="text-3xl sm:text-4xl font-bold text-[#171717]">
                    {{ $product->average_rating }}<span class="text-base font-medium text-[#737373]">/5</span>
                </div>

                <div class="flex justify-center text-[#D97745]">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="h-4 w-4 {{ $i <= round($product->average_rating) ? 'fill-current text-[#D97745]' : 'text-[#D4D4CE] fill-current' }}" viewBox="0 0 24 24">
                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                        </svg>
                    @endfor
                </div>

                <p class="text-xs text-[#737373]">
                    {{ $product->reviews_count }} lượt đánh giá
                </p>
            </div>

            {{-- Breakdown --}}
            <div class="space-y-2 md:col-span-2 md:px-4 flex flex-col justify-center">
                @php
                    $breakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
                    foreach($product->activeReviews as $rev) {
                        if (isset($breakdown[$rev->rating])) {
                            $breakdown[$rev->rating]++;
                        }
                    }
                    $totalRevs = $product->reviews_count ?: 1;
                @endphp

                @foreach([5,4,3,2,1] as $star)
                    @php
                        $count = $breakdown[$star];
                        $percent = ($count / $totalRevs) * 100;
                    @endphp

                    <div class="flex items-center gap-2.5 text-xs">
                        <span class="flex w-8 items-center justify-end gap-1 font-medium text-[#171717]">
                            {{ $star }}
                            <svg class="h-3 w-3 fill-current text-[#D97745]" viewBox="0 0 24 24">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                        </span>

                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-white border border-[#E5E5E0]">
                            <div class="h-full bg-[#171717]" style="width: {{ $percent }}%"></div>
                        </div>

                        <span class="w-14 text-right text-[#737373] text-[11px]">
                            {{ $count }} ({{ round($percent) }}%)
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Filter & Sort Toolbar --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E5E5E0] pb-4">
            <div class="flex flex-wrap items-center gap-1.5" id="ratingFilterGroup">
                <button type="button" onclick="setReviewFilter('all')" data-rating="all"
                    class="review-filter-btn flex items-center px-3 py-1.5 rounded-md text-xs font-semibold transition-colors border border-[#171717] bg-[#171717] text-white">
                    Tất cả
                </button>
                @foreach([5, 4, 3, 2, 1] as $star)
                    <button type="button" onclick="setReviewFilter({{ $star }})" data-rating="{{ $star }}"
                        class="review-filter-btn flex items-center gap-1 px-2.5 py-1.5 rounded-md text-xs font-medium transition-colors border border-[#E5E5E0] bg-white text-[#737373] hover:border-[#171717] hover:text-[#171717]">
                        <span>{{ $star }}</span>
                        <svg class="h-3 w-3 fill-current text-[#D97745]" viewBox="0 0 24 24">
                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                        </svg>
                    </button>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                <span class="text-xs text-[#737373] hidden sm:inline">Sắp xếp:</span>
                <select id="reviewSortSelect" onchange="setReviewSort(this.value)"
                    class="py-1.5 px-3 rounded-md border border-[#E5E5E0] text-xs font-medium text-[#171717] bg-white focus:outline-none focus:border-[#171717]">
                    <option value="latest">Mới nhất</option>
                    <option value="oldest">Cũ nhất</option>
                    <option value="rating_desc">Sao cao nhất</option>
                    <option value="rating_asc">Sao thấp nhất</option>
                </select>
            </div>
        </div>

        {{-- Reviews List Container --}}
        <div id="reviewsListContainer" class="min-h-[100px] relative">
            <div class="divide-y divide-[#E5E5E0]" id="reviewsListInner">
                @forelse($product->activeReviews->sortByDesc('created_at') as $review)
                    @php
                        $fullname = $review->user->fullname ?? 'Khách hàng';
                        $isMine = auth()->check() && $review->user_id === auth()->id();
                        $maskedName = $isMine ? $fullname . ' (Bạn)' : (
                            mb_strlen($fullname) > 2
                                ? mb_substr($fullname, 0, 1) . str_repeat('*', mb_strlen($fullname) - 2) . mb_substr($fullname, -1)
                                : mb_substr($fullname, 0, 1) . '*'
                        );
                    @endphp

                    <div class="space-y-3 py-5 first:pt-1 review-item-card" data-review-id="{{ $review->id }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#E5E5E0] bg-[#F1F1EF] text-xs font-bold text-[#171717]">
                                    {{ mb_strtoupper(mb_substr($fullname, 0, 1)) }}
                                </div>

                                <div>
                                    <div class="flex items-center gap-2">
                                        <h5 class="text-xs sm:text-sm font-semibold text-[#171717]">{{ $maskedName }}</h5>
                                        @if($isMine)
                                            <span class="px-1.5 py-0.5 rounded bg-[#F1F1EF] text-[10px] font-semibold text-[#171717]">Của bạn</span>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
                                        <div class="flex text-[#D97745]">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="h-3 w-3 {{ $i <= $review->rating ? 'fill-current text-[#D97745]' : 'text-[#E5E5E0] fill-current' }}" viewBox="0 0 24 24">
                                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                                </svg>
                                            @endfor
                                        </div>

                                        <span class="text-[11px] text-[#737373]">
                                            {{ $review->created_at->format('H:i d/m/Y') }}
                                        </span>

                                        @if($review->orderItem && ($review->orderItem->name_variant || $review->orderItem->attributes_variant))
                                            <span class="text-[11px] text-[#737373]">• {{ $review->orderItem->name_variant ?: $review->orderItem->attributes_variant }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($isMine)
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="openEditReviewModal({{ $review->id }})"
                                        class="px-2.5 py-1 text-[11px] font-medium text-[#171717] hover:bg-[#F1F1EF] border border-[#E5E5E0] rounded transition-colors flex items-center gap-1">
                                        <i data-lucide="edit-2" class="w-3 h-3"></i> Sửa
                                    </button>
                                    <button type="button" onclick="deleteProductReview({{ $review->id }})"
                                        class="px-2.5 py-1 text-[11px] font-medium text-[#D97745] hover:bg-[#D97745]/10 border border-[#D97745]/40 rounded transition-colors flex items-center gap-1">
                                        <i data-lucide="trash-2" class="w-3 h-3"></i> Xóa
                                    </button>
                                </div>
                            @endif
                        </div>

                        <p class="text-xs sm:text-sm leading-relaxed text-[#171717]">
                            {{ $review->review_text }}
                        </p>

                        @if($review->images->count() > 0)
                            <div class="flex flex-wrap gap-2 pt-1">
                                @foreach($review->images as $img)
                                    <a href="{{ asset($img->image_path) }}" target="_blank"
                                        class="h-16 w-16 overflow-hidden rounded-md border border-[#E5E5E0] bg-[#F1F1EF] transition-colors hover:border-[#171717]">
                                        <img src="{{ asset($img->image_path) }}" class="h-full w-full object-cover">
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        @if($review->replies->count() > 0)
                            <div class="space-y-2 border-l-2 border-[#171717] pl-3.5 mt-2">
                                @foreach($review->replies as $reply)
                                    <div class="rounded-md border border-[#E5E5E0] bg-[#F1F1EF] p-3">
                                        <div class="mb-1 flex items-center justify-between gap-2">
                                            <span class="text-[11px] font-semibold text-[#171717]">Phản hồi từ Veloce Store</span>
                                            <span class="text-[10px] text-[#737373]">{{ $reply->created_at->format('H:i d/m/Y') }}</span>
                                        </div>

                                        <p class="text-xs leading-relaxed text-[#171717]">
                                            {{ $reply->review_text }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="py-10 text-center text-xs sm:text-sm text-[#737373]" id="reviewsEmptyState">
                        Sản phẩm này chưa có đánh giá nào.
                    </div>
                @endforelse
            </div>

            {{-- Dynamic Pagination --}}
            <div id="reviewsPaginationWrapper" class="mt-4 pt-4 border-t border-[#E5E5E0] flex items-center justify-between hidden">
                <span id="reviewsPageInfo" class="text-xs text-[#737373]"></span>
                <div class="flex items-center gap-1.5">
                    <button type="button" id="prevReviewPageBtn" onclick="changeReviewPage(-1)"
                        class="px-3 py-1.5 rounded-md border border-[#E5E5E0] text-xs font-medium text-[#171717] hover:bg-[#F1F1EF] disabled:opacity-40 disabled:cursor-not-allowed">
                        Trước
                    </button>
                    <button type="button" id="nextReviewPageBtn" onclick="changeReviewPage(1)"
                        class="px-3 py-1.5 rounded-md border border-[#E5E5E0] text-xs font-medium text-[#171717] hover:bg-[#F1F1EF] disabled:opacity-40 disabled:cursor-not-allowed">
                        Sau
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- RELATED PRODUCTS --}}
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <section class="border-t border-[#E5E5E0] pt-8 space-y-5">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#737373]">Gợi ý dành cho bạn</p>
                    <h2 class="text-lg sm:text-xl font-bold tracking-tight text-[#171717]">Sản phẩm liên quan</h2>
                </div>
                <a href="{{ route('shop') }}" class="text-xs font-semibold text-[#171717] hover:text-[#D97745] transition-colors">
                    Xem tất cả →
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">
                @foreach($relatedProducts as $rel)
                    <article class="group flex flex-col overflow-hidden rounded-lg border border-[#E5E5E0] bg-white transition-colors duration-200 hover:border-[#171717]">
                        <a href="{{ route('products.show', $rel->slug) }}" class="relative aspect-[4/3] w-full overflow-hidden bg-[#F1F1EF]">
                            @if($rel->image)
                                <img src="{{ asset($rel->image) }}" alt="{{ $rel->name }}" class="h-full w-full object-contain p-3 transition-transform duration-300 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-xs text-[#737373]">No Image</div>
                            @endif

                            @if($rel->discount > 0)
                                <span class="absolute left-2.5 top-2.5 rounded bg-[#D97745] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-white">
                                    Giảm {{ format_price($rel->discount) }}
                                </span>
                            @endif
                        </a>

                        <div class="flex flex-1 flex-col justify-between p-3.5 sm:p-4 space-y-2">
                            <div>
                                @if($rel->brand)
                                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#737373]">
                                        {{ $rel->brand->name }}
                                    </span>
                                @endif
                                <h3 class="mt-0.5 line-clamp-1 text-xs sm:text-sm font-semibold text-[#171717] transition-colors group-hover:text-[#D97745]">
                                    <a href="{{ route('products.show', $rel->slug) }}">{{ $rel->name }}</a>
                                </h3>
                            </div>

                            <div class="flex items-baseline gap-2 pt-1">
                                <span class="text-sm sm:text-base font-bold text-[#171717]">
                                    {{ format_price($rel->final_price) }}
                                </span>
                                @if($rel->discount > 0)
                                    <span class="text-[11px] text-[#737373] line-through">
                                        {{ format_price($rel->price) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- STICKY MOBILE BOTTOM BAR --}}
    <div id="mobile_sticky_bar" class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-[#FAFAF8]/95 backdrop-blur-sm border-t border-[#E5E5E0] px-4 py-3 transition-transform duration-300 translate-y-full">
        <div class="flex items-center justify-between gap-3 max-w-lg mx-auto">
            <div class="min-w-0">
                <p class="text-[10px] text-[#737373] font-medium uppercase tracking-wider">Giá bán</p>
                <div id="sticky_mobile_price" class="text-base font-bold text-[#171717] truncate">
                    {{ format_price($product->final_price) }}
                </div>
            </div>

            <button type="button" onclick="scrollToPurchase()"
                class="flex-1 h-10 px-4 bg-[#171717] hover:bg-[#D97745] text-white text-xs font-semibold rounded-md flex items-center justify-center gap-1.5 transition-colors">
                <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                <span>Chọn mua ngay</span>
            </button>
        </div>
    </div>

</div>

<script>
const productSlug = @json($product->slug ?? $product->id);
const allVariants = @json($variantData ?? []);
const selected = {};

function formatCurrency(num) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(num);
}

// Đổi tab mô tả / thông số / size / chính sách
function switchProductTab(tabKey, btn) {
    document.querySelectorAll('.prod-tab-panel').forEach(p => p.classList.add('hidden'));
    const target = document.getElementById('tab-panel-' + tabKey);
    if (target) target.classList.remove('hidden');

    document.querySelectorAll('.prod-tab-btn').forEach(b => {
        b.classList.remove('border-[#171717]', 'text-[#171717]', 'font-semibold');
        b.classList.add('border-transparent', 'text-[#737373]', 'font-medium');
    });
    if (btn) {
        btn.classList.remove('border-transparent', 'text-[#737373]', 'font-medium');
        btn.classList.add('border-[#171717]', 'text-[#171717]', 'font-semibold');
    }
}

// Đổi ảnh chính khi bấm thumbnail
function changeMainImage(src, btn) {
    const mainImg = document.getElementById('main_detail_image');
    if (mainImg) mainImg.src = src;

    document.querySelectorAll('.thumb-btn').forEach(b => {
        b.className = 'thumb-btn h-16 w-16 sm:h-20 sm:w-20 shrink-0 overflow-hidden rounded-md border border-[#E5E5E0] bg-[#F1F1EF] p-1 transition-colors hover:border-[#171717]';
    });
    if (btn) {
        btn.className = 'thumb-btn h-16 w-16 sm:h-20 sm:w-20 shrink-0 overflow-hidden rounded-md border-2 border-[#171717] bg-[#F1F1EF] p-1 transition-colors';
    }
}

function decreaseQuantity() {
    const input = document.getElementById('prod_qty');
    if (!input) return;
    input.value = Math.max(1, parseInt(input.value || 1) - 1);
}

function increaseQuantity() {
    const input = document.getElementById('prod_qty');
    if (!input) return;
    const max = parseInt(input.getAttribute('max')) || 999;
    input.value = Math.min(max, parseInt(input.value || 1) + 1);
}

function scrollToPurchase() {
    const purchaseEl = document.getElementById('variant_selector') || document.getElementById('purchase_section') || document.getElementById('main_cart_form');
    if (purchaseEl) {
        window.scrollTo({
            top: purchaseEl.getBoundingClientRect().top + window.scrollY - 100,
            behavior: 'smooth'
        });
    }
}

// Mua ngay: gửi AJAX thêm vào giỏ rồi chuyển sang trang giỏ hàng
async function handleBuyNow() {
    const form = document.getElementById('main_cart_form');
    const buyBtn = document.getElementById('buy_now_btn');
    if (!form) return;

    const varInput = document.getElementById('selected_variant_id');
    if (allVariants && Object.keys(allVariants).length > 0 && (!varInput || !varInput.value)) {
        const notice = document.getElementById('variant_selection_notice');
        if (notice) {
            notice.textContent = 'Vui lòng chọn đầy đủ phân loại (size, màu sắc) trước khi mua hàng.';
            notice.classList.remove('hidden');
        }
        scrollToPurchase();
        return;
    }

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content
        || form.querySelector('input[name="_token"]')?.value || '';

    if (buyBtn) buyBtn.disabled = true;

    try {
        const res = await fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(form)
        });

        if (res.status === 401) {
            window.location.href = '{{ route('login') }}';
            return;
        }

        const data = await res.json();
        if (res.ok && data.status === 'success') {
            window.location.href = '{{ route('cart') }}';
        } else {
            alert(data.message || 'Không thể thêm sản phẩm vào giỏ hàng.');
        }
    } catch (e) {
        form.submit();
    } finally {
        if (buyBtn) buyBtn.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    fetchProductDetailApi(productSlug);
    initVariantSelector();
    initStickyMobileBar();
});

async function fetchProductDetailApi(slug) {
    try {
        const response = await fetch(`/api/client/products/${slug}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();
        if (result.success && result.data) {
            const viewsEl = document.getElementById('display_product_views');
            if (viewsEl && result.data.views) {
                viewsEl.innerText = Number(result.data.views).toLocaleString('vi-VN');
            }
        }
    } catch (err) {
        console.error('Error fetching product detail API:', err);
    }
}

function initVariantSelector() {
    if (!allVariants || Object.keys(allVariants).length === 0) return;

    function resolveVariant() {
        const sortedIds = Object.values(selected).map(Number).sort((a,b) => a-b).join('-');
        let found = null;
        for (const v of Object.values(allVariants)) {
            if (v.key === sortedIds) { found = v; break; }
        }

        const infoBox         = document.getElementById('variant_info');
        const noticeBox       = document.getElementById('variant_selection_notice');
        const varInput        = document.getElementById('selected_variant_id');
        const compareVarInput = document.getElementById('compare_variant_id');
        const mainImg         = document.getElementById('main_detail_image');
        const addToCartBtn    = document.getElementById('add_to_cart_btn');
        const buyNowBtn       = document.getElementById('buy_now_btn');
        const displayPrice    = document.getElementById('display_final_price');
        const stickyPrice     = document.getElementById('sticky_mobile_price');
        const qtyInput        = document.getElementById('prod_qty');

        if (found) {
            varInput.value = found.id;
            if (compareVarInput) compareVarInput.value = found.id;

            const formattedPrice = formatCurrency(found.price);
            document.getElementById('variant_sku').textContent   = found.sku || '—';
            document.getElementById('variant_stock').textContent = found.stock > 0 ? (found.stock + ' sản phẩm') : 'Hết hàng';
            document.getElementById('variant_price').textContent = formattedPrice;
            if (displayPrice) displayPrice.textContent = formattedPrice;
            if (stickyPrice) stickyPrice.textContent = formattedPrice;

            if (qtyInput) {
                qtyInput.setAttribute('max', Math.max(1, found.stock));
                if (parseInt(qtyInput.value) > found.stock) {
                    qtyInput.value = Math.max(1, found.stock);
                }
            }

            if (infoBox) infoBox.classList.remove('hidden');
            if (found.image && mainImg) mainImg.src = found.image;

            if (found.stock > 0) {
                if (noticeBox) noticeBox.classList.add('hidden');
                if (addToCartBtn) {
                    addToCartBtn.disabled = false;
                    addToCartBtn.querySelector('span').textContent = 'Thêm vào giỏ hàng';
                }
                if (buyNowBtn) buyNowBtn.disabled = false;
            } else {
                if (noticeBox) {
                    noticeBox.textContent = 'Phân loại này hiện đã hết hàng. Vui lòng chọn size hoặc màu sắc khác.';
                    noticeBox.classList.remove('hidden');
                }
                if (addToCartBtn) {
                    addToCartBtn.disabled = true;
                    addToCartBtn.querySelector('span').textContent = 'Phân loại này đã hết hàng';
                }
                if (buyNowBtn) buyNowBtn.disabled = true;
            }
        } else {
            varInput.value = '';
            if (compareVarInput) compareVarInput.value = '';
            if (infoBox) infoBox.classList.add('hidden');
            if (noticeBox) {
                noticeBox.textContent = 'Vui lòng chọn đầy đủ size và màu sắc phù hợp.';
                noticeBox.classList.remove('hidden');
            }
            if (addToCartBtn) {
                addToCartBtn.disabled = true;
                addToCartBtn.querySelector('span').textContent = 'Vui lòng chọn phân loại';
            }
            if (buyNowBtn) buyNowBtn.disabled = true;
        }
    }

    document.querySelectorAll('.variant-opt').forEach(btn => {
        btn.addEventListener('click', function() {
            const attrId  = this.dataset.attrId;
            const valueId = this.dataset.valueId;
            const label   = this.dataset.label;
            const isColor = this.classList.contains('variant-color-opt');

            document.querySelectorAll(`.variant-opt[data-attr-id="${attrId}"]`).forEach(b => {
                if (b.classList.contains('variant-color-opt')) {
                    b.classList.remove('border-[#171717]', 'ring-2', 'ring-[#171717]', 'ring-offset-2');
                    b.classList.add('border-[#E5E5E0]');
                    const check = b.querySelector('.variant-color-check');
                    if (check) check.classList.add('hidden');
                } else {
                    b.classList.remove('border-[#171717]', 'bg-[#171717]', 'text-white');
                    b.classList.add('border-[#E5E5E0]', 'bg-white', 'text-[#171717]');
                }
            });

            if (isColor) {
                this.classList.remove('border-[#E5E5E0]');
                this.classList.add('border-[#171717]', 'ring-2', 'ring-[#171717]', 'ring-offset-2');
                const check = this.querySelector('.variant-color-check');
                if (check) check.classList.remove('hidden');
            } else {
                this.classList.remove('border-[#E5E5E0]', 'bg-white', 'text-[#171717]');
                this.classList.add('border-[#171717]', 'bg-[#171717]', 'text-white');
            }

            const labelEl = document.getElementById('selected_label_' + attrId);
            if (labelEl) labelEl.textContent = label;

            selected[attrId] = parseInt(valueId);
            resolveVariant();
        });
    });

    const attrGroups = {};
    document.querySelectorAll('.variant-opt').forEach(btn => {
        const aid = btn.dataset.attrId;
        if (!attrGroups[aid]) {
            attrGroups[aid] = btn;
        }
    });
    Object.values(attrGroups).forEach(btn => btn.click());
}

function initStickyMobileBar() {
    const stickyBar = document.getElementById('mobile_sticky_bar');
    const purchaseSection = document.getElementById('purchase_section');
    if (!stickyBar || !purchaseSection) return;

    window.addEventListener('scroll', function () {
        if (window.innerWidth >= 1024) {
            stickyBar.classList.add('translate-y-full');
            return;
        }

        const rect = purchaseSection.getBoundingClientRect();
        if (rect.bottom < 0) {
            stickyBar.classList.remove('translate-y-full');
        } else {
            stickyBar.classList.add('translate-y-full');
        }
    }, { passive: true });
}

function toggleWishlistDetail(productId) {
    const btn = document.getElementById('btn-wishlist-detail');
    const icon = document.getElementById('wishlist-detail-icon');
    const text = document.getElementById('wishlist-detail-text');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content
        || document.querySelector('input[name="_token"]')?.value
        || '';

    if (btn) btn.disabled = true;

    fetch('/api/client/wishlist/toggle/' + productId, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf,
        },
    })
    .then(async (res) => {
        const data = await res.json();
        if (!res.ok) throw data;
        return data;
    })
    .then((result) => {
        if (btn) btn.disabled = false;
        const isWish = result.is_wishlisted;
        if (btn) {
            btn.dataset.wishlisted = isWish ? 'true' : 'false';
            if (isWish) {
                btn.className = 'flex h-10 w-full items-center justify-center gap-2 rounded-md border text-xs font-semibold transition-colors border-[#D97745] bg-[#D97745]/10 text-[#D97745]';
            } else {
                btn.className = 'flex h-10 w-full items-center justify-center gap-2 rounded-md border text-xs font-semibold transition-colors border-[#E5E5E0] bg-white text-[#737373] hover:border-[#171717] hover:text-[#171717]';
            }
        }
        if (icon) {
            icon.setAttribute('fill', isWish ? 'currentColor' : 'none');
        }
        if (text) {
            text.textContent = isWish ? 'Đã yêu thích' : 'Yêu thích';
        }
    })
    .catch((err) => {
        if (btn) btn.disabled = false;
        if (err.status === 401 || err.message?.includes('đăng nhập')) {
            window.location.href = '/login';
        } else {
            alert(err.message || 'Không thể cập nhật yêu thích.');
        }
    });
}
</script>

{{-- Modal Đánh giá sản phẩm (Thêm mới & Chỉnh sửa) --}}
<div id="clientProductReviewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-lg border border-[#E5E5E0] max-w-lg w-full overflow-hidden flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b border-[#E5E5E0] flex items-center justify-between bg-[#FAFAF8]">
            <div>
                <h3 id="clientReviewModalTitle" class="font-bold text-[#171717] text-sm sm:text-base">Đánh giá sản phẩm</h3>
                <p class="text-xs text-[#737373] mt-0.5" id="clientReviewModalSubtitle">{{ $product->name }}</p>
            </div>
            <button type="button" onclick="closeClientReviewModal()" class="p-1.5 hover:bg-[#F1F1EF] rounded-md transition-colors text-[#737373] hover:text-[#171717]">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="clientProductReviewForm" class="p-6 space-y-4 overflow-y-auto flex-1">
            <input type="hidden" id="modalReviewId" value="">
            <input type="hidden" id="modalRatingVal" value="5">

            {{-- Đơn hàng đủ điều kiện --}}
            <div id="modalOrderItemSelectGroup" class="hidden">
                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Lựa chọn lần mua hàng <span class="text-[#D97745]">*</span></label>
                <select id="modalOrderItemSelect"
                    class="w-full py-2.5 px-3 border border-[#E5E5E0] rounded-md text-xs focus:outline-none focus:border-[#171717] bg-white">
                </select>
            </div>

            {{-- Star Rating --}}
            <div class="text-center space-y-1.5 py-2">
                <label class="block text-xs font-semibold text-[#171717] uppercase tracking-wider">Mức độ hài lòng của bạn</label>
                <div class="flex justify-center gap-2" id="modalStarButtons">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" onclick="setModalStarRating({{ $i }})" data-star-num="{{ $i }}"
                            class="text-[#D97745] hover:scale-110 transition-transform focus:outline-none p-1">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8 fill-current" viewBox="0 0 24 24">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                        </button>
                    @endfor
                </div>
                <span id="modalRatingText" class="text-xs font-semibold text-[#D97745] block">5 sao - Cực kỳ hài lòng</span>
            </div>

            {{-- Review Content --}}
            <div>
                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Nội dung đánh giá <span class="text-[#D97745]">*</span></label>
                <textarea id="modalReviewText" rows="3" required minlength="5" maxlength="1000"
                    placeholder="Chất lượng sản phẩm, form giày, độ êm chân... Hãy chia sẻ cảm nhận thực tế của bạn nhé..."
                    class="w-full py-2.5 px-3 border border-[#E5E5E0] rounded-md text-xs focus:outline-none focus:border-[#171717] resize-none"></textarea>
                <div class="flex justify-end mt-1">
                    <span id="modalCharCounter" class="text-[11px] text-[#737373]">0/1000 ký tự</span>
                </div>
            </div>

            {{-- Existing Images (Khi Sửa) --}}
            <div id="modalExistingImagesGroup" class="hidden">
                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Hình ảnh hiện tại (Bấm để xóa ảnh)</label>
                <div id="modalExistingImagesList" class="flex flex-wrap gap-2"></div>
            </div>

            {{-- New Images Upload --}}
            <div>
                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Thêm hình ảnh thực tế (Tối đa 5 ảnh)</label>
                <input type="file" id="modalReviewImagesInput" multiple accept="image/*"
                    class="w-full text-xs text-[#737373] file:mr-4 file:py-2 file:px-4 file:rounded-md file:border file:border-[#E5E5E0] file:text-xs file:font-semibold file:bg-[#F1F1EF] file:text-[#171717] hover:file:bg-[#E5E5E0] cursor-pointer">
                <div id="modalNewImagesPreview" class="flex gap-2 overflow-x-auto mt-2 pb-1"></div>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3 pt-3 border-t border-[#E5E5E0]">
                <button type="button" onclick="closeClientReviewModal()"
                    class="flex-1 h-10 border border-[#E5E5E0] rounded-md text-xs font-semibold text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717] transition-colors">
                    Đóng
                </button>
                <button type="submit" id="modalSubmitBtn"
                    class="flex-1 h-10 bg-[#171717] hover:bg-[#D97745] text-white rounded-md text-xs font-semibold transition-colors flex items-center justify-center gap-1.5">
                    <span>Gửi đánh giá</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const currentProductId = {{ $product->id }};
let reviewFilterRating = 'all';
let reviewSort = 'latest';
let reviewCurrentPage = 1;
let currentEligibilityData = null;
let deleteImageIds = [];

const reviewStarLabels = {
    1: '1 sao - Rất không hài lòng',
    2: '2 sao - Không hài lòng',
    3: '3 sao - Bình thường',
    4: '4 sao - Hài lòng',
    5: '5 sao - Cực kỳ hài lòng'
};

function showProductReviewAlert(message, type = 'success') {
    const alertBox = document.getElementById('productReviewAlert');
    if (!alertBox) return;
    alertBox.className = type === 'success'
        ? 'mb-4 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-md text-xs flex items-center gap-2 transition-all'
        : 'mb-4 p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs flex items-center gap-2 transition-all';
    alertBox.innerHTML = `
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            ${type === 'success'
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>'
                : '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>'}
        </svg>
        <span>${message}</span>
    `;
    alertBox.classList.remove('hidden');
    setTimeout(() => alertBox.classList.add('hidden'), 5000);
}

async function checkReviewEligibility() {
    const container = document.getElementById('reviewEligibilityContainer');
    if (!container) return;

    try {
        const res = await fetch(`/api/client/reviews/check-eligibility/${currentProductId}`, {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();
        currentEligibilityData = data;

        if (!data.is_logged_in) {
            container.innerHTML = `
                <a href="/login" class="px-3.5 py-2 rounded-md border border-[#E5E5E0] bg-white text-xs font-semibold text-[#171717] hover:border-[#171717] transition-colors flex items-center gap-1.5">
                    <i data-lucide="log-in" class="w-3.5 h-3.5"></i> Đăng nhập để đánh giá
                </a>
            `;
        } else if (data.can_review) {
            container.innerHTML = `
                <button type="button" onclick="openCreateReviewModal()"
                    class="px-4 py-2 rounded-md bg-[#171717] hover:bg-[#D97745] text-white text-xs font-semibold transition-colors flex items-center gap-1.5">
                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Viết đánh giá
                </button>
            `;
        } else if (data.my_reviews && data.my_reviews.length > 0) {
            container.innerHTML = `
                <div class="flex items-center gap-2">
                    <span class="text-xs text-emerald-700 font-medium flex items-center gap-1">
                        <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Đã đánh giá
                    </span>
                    <button type="button" onclick="openEditReviewModal(${data.my_reviews[0].id})"
                        class="px-3 py-1.5 rounded-md border border-[#E5E5E0] bg-white text-xs font-semibold text-[#171717] hover:bg-[#F1F1EF] transition-colors">
                        Sửa đánh giá
                    </button>
                </div>
            `;
        } else {
            container.innerHTML = `
                <span class="text-xs text-[#737373]">
                    (Mua & nhận hàng thành công để đánh giá)
                </span>
            `;
        }
        if (window.lucide) window.lucide.createIcons();
    } catch (e) {
        console.warn('Lỗi kiểm tra quyền đánh giá:', e);
    }
}

async function loadReviews(page = 1) {
    reviewCurrentPage = page;
    const inner = document.getElementById('reviewsListInner');
    if (!inner) return;

    let url = `/api/client/reviews/product/${currentProductId}?page=${page}&sort=${reviewSort}&per_page=5`;
    if (reviewFilterRating !== 'all') {
        url += `&rating=${reviewFilterRating}`;
    }

    try {
        const res = await fetch(url, {
            headers: { 'Accept': 'application/json' }
        });
        const json = await res.json();

        if (json.success) {
            renderReviewsList(json.data);
            renderPagination(json.meta);
        }
    } catch (e) {
        console.error('Lỗi tải đánh giá:', e);
    }
}

function renderReviewsList(reviews) {
    const inner = document.getElementById('reviewsListInner');
    if (!inner) return;

    if (!reviews || reviews.length === 0) {
        inner.innerHTML = `
            <div class="py-10 text-center text-xs sm:text-sm text-[#737373]" id="reviewsEmptyState">
                Không tìm thấy đánh giá nào phù hợp với bộ lọc.
            </div>
        `;
        return;
    }

    inner.innerHTML = reviews.map(rev => {
        const starSvgs = Array.from({ length: 5 }, (_, i) => {
            const fill = (i + 1) <= rev.rating ? 'fill-current text-[#D97745]' : 'text-[#E5E5E0] fill-current';
            return `<svg class="h-3 w-3 ${fill}" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>`;
        }).join('');

        const imagesHtml = rev.images && rev.images.length > 0 ? `
            <div class="flex flex-wrap gap-2 pt-1">
                ${rev.images.map(img => `
                    <a href="${img.image_url}" target="_blank" class="h-16 w-16 overflow-hidden rounded-md border border-[#E5E5E0] bg-[#F1F1EF] transition-colors hover:border-[#171717]">
                        <img src="${img.image_url}" class="h-full w-full object-cover">
                    </a>
                `).join('')}
            </div>
        ` : '';

        const repliesHtml = rev.replies && rev.replies.length > 0 ? `
            <div class="space-y-2 border-l-2 border-[#171717] pl-3.5 mt-2">
                ${rev.replies.map(rep => `
                    <div class="rounded-md border border-[#E5E5E0] bg-[#F1F1EF] p-3">
                        <div class="mb-1 flex items-center justify-between gap-2">
                            <span class="text-[11px] font-semibold text-[#171717]">${rep.user_name}</span>
                            <span class="text-[10px] text-[#737373]">${rep.created_at || ''}</span>
                        </div>
                        <p class="text-xs leading-relaxed text-[#171717]">${rep.reply_text}</p>
                    </div>
                `).join('')}
            </div>
        ` : '';

        const actionButtons = rev.is_mine ? `
            <div class="flex items-center gap-1.5">
                <button type="button" onclick="openEditReviewModal(${rev.id})"
                    class="px-2.5 py-1 text-[11px] font-medium text-[#171717] hover:bg-[#F1F1EF] border border-[#E5E5E0] rounded transition-colors">
                    Sửa
                </button>
                <button type="button" onclick="deleteProductReview(${rev.id})"
                    class="px-2.5 py-1 text-[11px] font-medium text-[#D97745] hover:bg-[#D97745]/10 border border-[#D97745]/40 rounded transition-colors">
                    Xóa
                </button>
            </div>
        ` : '';

        return `
            <div class="space-y-3 py-5 first:pt-1 review-item-card" data-review-id="${rev.id}">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#E5E5E0] bg-[#F1F1EF] text-xs font-bold text-[#171717]">
                            ${rev.user?.initial || 'K'}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h5 class="text-xs sm:text-sm font-semibold text-[#171717]">${rev.user?.display_name || 'Khách hàng'}</h5>
                                ${rev.is_mine ? '<span class="px-1.5 py-0.5 rounded bg-[#F1F1EF] text-[10px] font-semibold text-[#171717]">Của bạn</span>' : ''}
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
                                <div class="flex text-[#D97745]">${starSvgs}</div>
                                <span class="text-[11px] text-[#737373]">${rev.created_at || ''}</span>
                                ${rev.variant ? `<span class="text-[11px] text-[#737373]">• ${rev.variant}</span>` : ''}
                            </div>
                        </div>
                    </div>
                    ${actionButtons}
                </div>
                <p class="text-xs sm:text-sm leading-relaxed text-[#171717]">${rev.review_text}</p>
                ${imagesHtml}
                ${repliesHtml}
            </div>
        `;
    }).join('');
}

function renderPagination(meta) {
    const wrapper = document.getElementById('reviewsPaginationWrapper');
    if (!wrapper || !meta) return;

    if (meta.last_page <= 1) {
        wrapper.classList.add('hidden');
        return;
    }

    wrapper.classList.remove('hidden');
    document.getElementById('reviewsPageInfo').textContent = `Trang ${meta.current_page} / ${meta.last_page} (${meta.total} đánh giá)`;
    document.getElementById('prevReviewPageBtn').disabled = meta.current_page <= 1;
    document.getElementById('nextReviewPageBtn').disabled = meta.current_page >= meta.last_page;
}

function changeReviewPage(delta) {
    loadReviews(reviewCurrentPage + delta);
}

function setReviewFilter(rating) {
    reviewFilterRating = rating;

    document.querySelectorAll('.review-filter-btn').forEach(btn => {
        const isActive = btn.dataset.rating == rating;

        btn.classList.toggle('border-[#171717]', isActive);
        btn.classList.toggle('bg-[#171717]', isActive);
        btn.classList.toggle('text-white', isActive);
        btn.classList.toggle('font-semibold', isActive);

        btn.classList.toggle('border-[#E5E5E0]', !isActive);
        btn.classList.toggle('bg-white', !isActive);
        btn.classList.toggle('text-[#737373]', !isActive);
        btn.classList.toggle('font-medium', !isActive);
    });

    loadReviews(1);
}

function setReviewSort(sortVal) {
    reviewSort = sortVal;
    loadReviews(1);
}

function setModalStarRating(val) {
    document.getElementById('modalRatingVal').value = val;
    document.getElementById('modalRatingText').textContent = reviewStarLabels[val] || (val + ' sao');

    for (let i = 1; i <= 5; i++) {
        const btn = document.querySelector(`[data-star-num="${i}"]`);
        if (btn) {
            const svg = btn.querySelector('svg');
            if (i <= val) {
                svg.classList.remove('text-[#E5E5E0]');
                svg.classList.add('text-[#D97745]', 'fill-current');
            } else {
                svg.classList.add('text-[#E5E5E0]');
                svg.classList.remove('text-[#D97745]', 'fill-current');
            }
        }
    }
}

function openCreateReviewModal() {
    document.getElementById('modalReviewId').value = '';
    document.getElementById('clientReviewModalTitle').textContent = 'Đánh giá sản phẩm';
    document.getElementById('modalReviewText').value = '';
    document.getElementById('modalReviewImagesInput').value = '';
    document.getElementById('modalNewImagesPreview').innerHTML = '';
    document.getElementById('modalExistingImagesGroup').classList.add('hidden');
    deleteImageIds = [];
    setModalStarRating(5);

    const itemSelectGroup = document.getElementById('modalOrderItemSelectGroup');
    const itemSelect = document.getElementById('modalOrderItemSelect');
    if (currentEligibilityData && currentEligibilityData.eligible_items && currentEligibilityData.eligible_items.length > 1) {
        itemSelect.innerHTML = currentEligibilityData.eligible_items.map(item => `
            <option value="${item.order_item_id}">Đơn #${item.order_code} (${item.variant_name})</option>
        `).join('');
        itemSelectGroup.classList.remove('hidden');
    } else if (currentEligibilityData && currentEligibilityData.eligible_items && currentEligibilityData.eligible_items.length === 1) {
        itemSelect.innerHTML = `<option value="${currentEligibilityData.eligible_items[0].order_item_id}">Mặc định</option>`;
        itemSelectGroup.classList.add('hidden');
    } else {
        itemSelectGroup.classList.add('hidden');
    }

    const modal = document.getElementById('clientProductReviewModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

async function openEditReviewModal(reviewId) {
    try {
        const res = await fetch(`/api/client/reviews/${reviewId}`, {
            headers: { 'Accept': 'application/json' }
        });
        const json = await res.json();
        if (!json.success || !json.data) return;

        const rev = json.data;
        document.getElementById('modalReviewId').value = rev.id;
        document.getElementById('clientReviewModalTitle').textContent = 'Chỉnh sửa đánh giá';
        document.getElementById('modalReviewText').value = rev.review_text;
        document.getElementById('modalOrderItemSelectGroup').classList.add('hidden');
        document.getElementById('modalReviewImagesInput').value = '';
        document.getElementById('modalNewImagesPreview').innerHTML = '';
        deleteImageIds = [];
        setModalStarRating(rev.rating);

        const existGroup = document.getElementById('modalExistingImagesGroup');
        const existList = document.getElementById('modalExistingImagesList');
        if (rev.images && rev.images.length > 0) {
            existGroup.classList.remove('hidden');
            existList.innerHTML = rev.images.map(img => `
                <div class="relative w-14 h-14 rounded-md overflow-hidden border border-[#E5E5E0] group/img" id="exist_img_${img.id}">
                    <img src="${img.image_url}" class="w-full h-full object-cover">
                    <button type="button" onclick="markDeleteImage(${img.id})"
                        class="absolute inset-0 bg-[#171717]/75 text-white flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition text-[10px] font-semibold">
                        Xóa
                    </button>
                </div>
            `).join('');
        } else {
            existGroup.classList.add('hidden');
        }

        const modal = document.getElementById('clientProductReviewModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    } catch (e) {
        console.error('Lỗi mở modal sửa:', e);
    }
}

function markDeleteImage(imgId) {
    if (!deleteImageIds.includes(imgId)) {
        deleteImageIds.push(imgId);
    }
    const el = document.getElementById(`exist_img_${imgId}`);
    if (el) {
        el.style.opacity = '0.3';
        el.style.filter = 'grayscale(100%)';
    }
}

function closeClientReviewModal() {
    const modal = document.getElementById('clientProductReviewModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('modalReviewImagesInput')?.addEventListener('change', function(e) {
    const preview = document.getElementById('modalNewImagesPreview');
    preview.innerHTML = '';
    const files = Array.from(e.target.files).slice(0, 5);
    files.forEach(file => {
        const reader = new FileReader();
        reader.onload = function(evt) {
            const div = document.createElement('div');
            div.className = 'w-12 h-12 rounded-md overflow-hidden border border-[#E5E5E0] flex-shrink-0 bg-[#F1F1EF]';
            div.innerHTML = `<img src="${evt.target.result}" class="w-full h-full object-cover">`;
            preview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
});

document.getElementById('modalReviewText')?.addEventListener('input', function() {
    document.getElementById('modalCharCounter').textContent = `${this.value.length}/1000 ký tự`;
});

document.getElementById('clientProductReviewForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const submitBtn = document.getElementById('modalSubmitBtn');
    const origText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Đang gửi...';

    const reviewId = document.getElementById('modalReviewId').value;
    const rating = document.getElementById('modalRatingVal').value;
    const reviewText = document.getElementById('modalReviewText').value;
    const orderItemId = document.getElementById('modalOrderItemSelect')?.value || '';
    const fileInput = document.getElementById('modalReviewImagesInput');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content
        || document.querySelector('input[name="_token"]')?.value || '';

    const formData = new FormData();
    formData.append('product_id', currentProductId);
    formData.append('rating', rating);
    formData.append('review_text', reviewText);
    if (orderItemId) formData.append('order_item_id', orderItemId);

    if (fileInput && fileInput.files.length > 0) {
        Array.from(fileInput.files).slice(0, 5).forEach(f => {
            formData.append('images[]', f);
        });
    }

    if (deleteImageIds.length > 0) {
        deleteImageIds.forEach(id => {
            formData.append('delete_image_ids[]', id);
        });
    }

    const isEdit = !!reviewId;
    const url = isEdit ? `/api/client/reviews/${reviewId}` : '/api/client/reviews';

    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: formData,
        });

        const json = await res.json();
        if (res.ok && json.success) {
            closeClientReviewModal();
            showProductReviewAlert(json.message || 'Thao tác thành công!', 'success');
            await checkReviewEligibility();
            await loadReviews(1);
        } else {
            alert(json.message || 'Gửi đánh giá thất bại.');
        }
    } catch (err) {
        console.error('Lỗi khi gửi đánh giá:', err);
        alert('Có lỗi xảy ra, vui lòng thử lại.');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = origText;
    }
});

async function deleteProductReview(reviewId) {
    if (!confirm('Bạn có chắc chắn muốn xóa đánh giá của mình?')) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content
        || document.querySelector('input[name="_token"]')?.value || '';

    try {
        const res = await fetch(`/api/client/reviews/${reviewId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            }
        });
        const json = await res.json();
        if (res.ok && json.success) {
            showProductReviewAlert(json.message || 'Đã xóa đánh giá thành công.', 'success');
            await checkReviewEligibility();
            await loadReviews(1);
        } else {
            alert(json.message || 'Xóa đánh giá thất bại.');
        }
    } catch (e) {
        console.error('Lỗi xóa đánh giá:', e);
        alert('Có lỗi xảy ra khi xóa đánh giá.');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    checkReviewEligibility();
    loadReviews(1);
});
</script>
@endsection
