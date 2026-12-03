@extends('layouts.app')

@section('title', 'Cửa hàng - Veloce Store')

@section('content')
<div class="space-y-6 sm:space-y-8">

    <!-- Header & Breadcrumb -->
    <div class="border-b border-[#E5E5E0] pb-5">
        <div class="flex items-center gap-2 text-xs text-[#737373]">
            <a href="{{ route('home') }}" class="transition-colors hover:text-[#171717]">Trang chủ</a>
            <span>/</span>
            <span class="font-semibold text-[#171717]">Cửa hàng</span>
        </div>

        <div class="mt-3 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D97745]">Veloce Collection</p>
                <h1 class="mt-1 text-2xl font-black tracking-tight text-[#171717] sm:text-3xl">Tất cả sản phẩm</h1>
            </div>
            <p class="text-xs text-[#737373]">
                Khám phá bộ sưu tập sneaker tuyển chọn dành cho phong cách hàng ngày.
            </p>
        </div>
    </div>

    <!-- Mobile Filter Trigger -->
    <div class="flex items-center justify-between gap-3 lg:hidden">
        <button type="button" onclick="openMobileFilterDrawer()"
            class="flex flex-1 items-center justify-center gap-2 rounded-lg border border-[#E5E5E0] bg-white px-4 py-2.5 text-xs font-bold text-[#171717] transition-colors hover:border-[#171717]">
            <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
            <span>Bộ lọc sản phẩm</span>
        </button>
    </div>

    <!-- Mobile Filter Overlay -->
    <div id="shopFilterOverlay" onclick="closeMobileFilterDrawer()"
        class="fixed inset-0 z-[90] hidden bg-[#171717]/40 backdrop-blur-[2px] lg:hidden"></div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-4 lg:gap-8">

        <!-- SIDEBAR BỘ LỌC (Drawer trên mobile, Sidebar trái trên desktop) -->
        <aside id="shopFilters"
            class="fixed inset-y-0 left-0 z-[95] w-80 max-w-[88vw] -translate-x-full overflow-y-auto bg-[#FAFAF8] p-5 transition-transform duration-300 lg:static lg:z-auto lg:block lg:w-auto lg:max-w-none lg:translate-x-0 lg:overflow-visible lg:bg-transparent lg:p-0 lg:sticky lg:top-24 lg:self-start">

            <!-- Mobile Drawer Header -->
            <div class="mb-4 flex items-center justify-between border-b border-[#E5E5E0] pb-3 lg:hidden">
                <span class="text-sm font-black uppercase tracking-wider text-[#171717]">Bộ lọc</span>
                <button type="button" onclick="closeMobileFilterDrawer()"
                    class="rounded-lg p-1.5 text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="shopFilterForm" onsubmit="event.preventDefault(); applyFilters(1); closeMobileFilterDrawer();"
                class="divide-y divide-[#E5E5E0] rounded-lg border border-[#E5E5E0] bg-white">

                <!-- Tìm kiếm -->
                <div class="p-4 sm:p-5">
                    <h4 class="mb-3 text-[11px] font-bold uppercase tracking-[0.14em] text-[#171717]">Tìm kiếm</h4>
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#737373]"></i>
                        <input type="text" id="filter_q" name="q" value="{{ request('q') }}" placeholder="Nhập tên sản phẩm..."
                            class="w-full rounded-md border border-[#E5E5E0] bg-[#F1F1EF] py-2.5 pl-9 pr-3 text-xs text-[#171717] outline-none transition-colors placeholder:text-[#737373] focus:border-[#171717] focus:bg-white">
                    </div>
                </div>

                <!-- Danh mục -->
                @if(isset($categories) && $categories->count() > 0)
                    <div class="p-4 sm:p-5">
                        <h4 class="mb-3 text-[11px] font-bold uppercase tracking-[0.14em] text-[#171717]">Danh mục</h4>
                        <input type="hidden" id="filter_category" name="category" value="{{ request('category') }}">

                        <ul class="max-h-56 space-y-1 overflow-y-auto pr-1 text-xs" id="category_list_container">
                            <li>
                                <a href="javascript:void(0)" onclick="selectCategory('')"
                                    class="category-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors {{ !request('category') ? 'bg-[#171717] text-[#FAFAF8] font-bold active-category' : 'text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]' }}"
                                    data-category="">
                                    <span>Tất cả danh mục</span>
                                    <i data-lucide="check" class="w-3.5 h-3.5 check-icon {{ !request('category') ? '' : 'hidden' }}"></i>
                                </a>
                            </li>

                            @foreach($categories as $cat)
                                <li>
                                    <a href="javascript:void(0)" onclick="selectCategory('{{ $cat->slug }}')"
                                        class="category-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors {{ request('category') == $cat->slug ? 'bg-[#171717] text-[#FAFAF8] font-bold active-category' : 'text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]' }}"
                                        data-category="{{ $cat->slug }}">
                                        <span class="truncate pr-2">{{ $cat->name }}</span>
                                        <span class="text-[10px] opacity-75">{{ $cat->products_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Thương hiệu -->
                @if(isset($brands) && $brands->count() > 0)
                    <div class="p-4 sm:p-5">
                        <h4 class="mb-3 text-[11px] font-bold uppercase tracking-[0.14em] text-[#171717]">Thương hiệu</h4>
                        <input type="hidden" id="filter_brand" name="brand" value="{{ request('brand') }}">

                        <ul class="max-h-56 space-y-1 overflow-y-auto pr-1 text-xs" id="brand_list_container">
                            <li>
                                <a href="javascript:void(0)" onclick="selectBrand('')"
                                    class="brand-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors {{ !request('brand') ? 'bg-[#171717] text-[#FAFAF8] font-bold active-brand' : 'text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]' }}"
                                    data-brand="">
                                    <span>Tất cả thương hiệu</span>
                                    <i data-lucide="check" class="w-3.5 h-3.5 check-icon {{ !request('brand') ? '' : 'hidden' }}"></i>
                                </a>
                            </li>

                            @foreach($brands as $brand)
                                <li>
                                    <a href="javascript:void(0)" onclick="selectBrand('{{ $brand->slug }}')"
                                        class="brand-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors {{ request('brand') == $brand->slug ? 'bg-[#171717] text-[#FAFAF8] font-bold active-brand' : 'text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]' }}"
                                        data-brand="{{ $brand->slug }}">
                                        <span class="truncate pr-2">{{ $brand->name }}</span>
                                        <span class="text-[10px] opacity-75">{{ $brand->products_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Kích thước (Size) -->
                @if(isset($sizes) && $sizes->count() > 0)
                    <div class="p-4 sm:p-5">
                        <div class="mb-3 flex items-center justify-between">
                            <h4 class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#171717]">Kích thước</h4>
                            @php
                                $selectedSizes = array_filter(array_map('trim', explode(',', request('size', ''))));
                            @endphp
                            <button type="button" onclick="clearSizeFilter()" id="clear_size_btn"
                                class="{{ count($selectedSizes) > 0 ? '' : 'hidden' }} text-[11px] font-bold text-[#D97745] hover:underline">
                                Xóa
                            </button>
                        </div>

                        <input type="hidden" id="filter_size" name="size" value="{{ request('size') }}">

                        <div class="grid grid-cols-4 gap-1.5">
                            @foreach($sizes as $size)
                                @php
                                    $isSizeSelected = in_array((string)$size->value, $selectedSizes) || in_array((string)$size->id, $selectedSizes);
                                @endphp
                                <button type="button"
                                    onclick="toggleSize('{{ $size->value }}')"
                                    data-size="{{ $size->value }}"
                                    class="size-filter-item flex items-center justify-center rounded-md py-2 px-2 text-xs transition-colors {{ $isSizeSelected ? 'font-bold bg-[#171717] text-[#FAFAF8] border border-[#171717] active-size' : 'font-medium bg-[#F1F1EF] text-[#171717] border border-transparent hover:border-[#171717]' }}">
                                    {{ $size->value }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Màu sắc (Color) -->
                @if(isset($colors) && $colors->count() > 0)
                    <div class="p-4 sm:p-5">
                        <div class="mb-3 flex items-center justify-between">
                            <h4 class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#171717]">Màu sắc</h4>
                            @php
                                $selectedColors = array_filter(array_map('trim', explode(',', request('color', ''))));
                            @endphp
                            <button type="button" onclick="clearColorFilter()" id="clear_color_btn"
                                class="{{ count($selectedColors) > 0 ? '' : 'hidden' }} text-[11px] font-bold text-[#D97745] hover:underline">
                                Xóa
                            </button>
                        </div>

                        <input type="hidden" id="filter_color" name="color" value="{{ request('color') }}">

                        <div class="grid grid-cols-2 gap-1.5" id="color_filter_container">
                            @foreach($colors as $color)
                                @php
                                    $isSelected = in_array((string)$color->value, $selectedColors) || in_array((string)$color->id, $selectedColors);
                                @endphp
                                <button type="button"
                                    onclick="toggleColor('{{ $color->value }}')"
                                    data-color="{{ $color->value }}"
                                    class="color-filter-item flex items-center justify-between gap-1.5 rounded-md py-2 px-2.5 text-xs transition-colors {{ $isSelected ? 'font-bold bg-white border border-[#171717] text-[#171717] active-color' : 'font-medium bg-[#F1F1EF] text-[#171717] border border-transparent hover:border-[#171717]' }}">
                                    <span class="flex items-center gap-2 min-w-0">
                                        <span class="w-3 h-3 rounded-full border border-[#E5E5E0] shrink-0" style="background-color: {{ $color->color_code ?: '#94a3b8' }};"></span>
                                        <span class="truncate">{{ $color->value }}</span>
                                    </span>
                                    <i data-lucide="check" class="w-3.5 h-3.5 shrink-0 text-[#D97745] color-check-icon {{ $isSelected ? '' : 'hidden' }}"></i>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Khoảng giá & Actions -->
                <div class="p-4 sm:p-5 space-y-3">
                    <h4 class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#171717]">Khoảng giá</h4>

                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" id="filter_min_price" name="min_price" value="{{ request('min_price') }}" placeholder="Từ (đ)"
                            class="min-w-0 rounded-md border border-[#E5E5E0] bg-[#F1F1EF] px-3 py-2 text-xs text-[#171717] outline-none transition-colors placeholder:text-[#737373] focus:border-[#171717] focus:bg-white">
                        <input type="number" id="filter_max_price" name="max_price" value="{{ request('max_price') }}" placeholder="Đến (đ)"
                            class="min-w-0 rounded-md border border-[#E5E5E0] bg-[#F1F1EF] px-3 py-2 text-xs text-[#171717] outline-none transition-colors placeholder:text-[#737373] focus:border-[#171717] focus:bg-white">
                    </div>

                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-md bg-[#171717] py-2.5 text-xs font-bold uppercase tracking-wider text-[#FAFAF8] transition-colors hover:bg-[#D97745]">
                        Áp dụng bộ lọc
                    </button>

                    <button type="button" onclick="resetAllFilters()" id="reset_filter_btn"
                        class="flex w-full items-center justify-center gap-1.5 py-1 text-xs font-semibold text-[#737373] transition-colors hover:text-[#171717]">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Xóa tất cả bộ lọc</span>
                    </button>
                </div>
            </form>
        </aside>

        <!-- PRODUCT AREA -->
        <div class="space-y-5 lg:col-span-3">

            <!-- Toolbar -->
            <div class="flex flex-col gap-3 border-b border-[#E5E5E0] pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-baseline gap-2">
                    <span id="product_count_toolbar" class="text-base font-black text-[#171717]">{{ $products->total() }}</span>
                    <span class="text-xs font-medium text-[#737373]">sản phẩm đang có</span>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="text-xs font-medium text-[#737373]">Sắp xếp:</span>
                    <div class="relative flex-1 sm:flex-initial">
                        <select id="filter_sort" name="sort" onchange="applyFilters(1)"
                            class="w-full appearance-none rounded-md border border-[#E5E5E0] bg-white py-2 pl-3 pr-9 text-xs font-bold text-[#171717] outline-none transition-colors focus:border-[#171717] sm:w-48">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Lượt xem nhiều nhất</option>
                        </select>
                        <i data-lucide="chevron-down" class="pointer-events-none absolute right-2.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#737373]"></i>
                    </div>
                </div>
            </div>

            <!-- Loading Skeleton -->
            <div id="product_loading_skeleton" class="hidden grid grid-cols-2 gap-3.5 sm:grid-cols-2 xl:grid-cols-3 lg:gap-5">
                @for($i = 0; $i < 6; $i++)
                    <div class="overflow-hidden rounded-lg border border-[#E5E5E0] bg-white p-3.5 animate-pulse space-y-3">
                        <div class="aspect-[4/3] rounded-md bg-[#F1F1EF] w-full"></div>
                        <div class="h-3 bg-[#F1F1EF] rounded w-1/3"></div>
                        <div class="h-4 bg-[#F1F1EF] rounded w-3/4"></div>
                        <div class="h-5 bg-[#F1F1EF] rounded w-1/2"></div>
                    </div>
                @endfor
            </div>

            <!-- Product Grid Container -->
            <div id="product_grid_container" class="grid grid-cols-2 gap-3.5 sm:grid-cols-2 xl:grid-cols-3 lg:gap-5">
                @forelse($products as $prod)
                    <div class="group flex flex-col justify-between overflow-hidden rounded-lg border border-[#E5E5E0] bg-white transition-colors hover:border-[#171717]">
                        {{-- Ảnh sản phẩm --}}
                        <div class="relative aspect-[4/3] overflow-hidden bg-[#F1F1EF]">
                            <a href="{{ route('products.show', $prod->slug) }}" class="block h-full w-full">
                                @if($prod->image)
                                    <img src="{{ asset($prod->image) }}" alt="{{ $prod->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-[#F1F1EF]">
                                        <i data-lucide="image" class="h-9 w-9 text-[#737373]/40"></i>
                                    </div>
                                @endif
                            </a>

                            @if($prod->discount > 0)
                                <span class="absolute left-2.5 top-2.5 rounded bg-[#D97745] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#FAFAF8]">
                                    -{{ $prod->discount > 100 ? format_price($prod->discount) : $prod->discount . '%' }}
                                </span>
                            @endif

                            <button type="button"
                                onclick="toggleWishlistShop(event, {{ $prod->id }})"
                                id="wishlist-btn-{{ $prod->id }}"
                                title="{{ in_array($prod->id, $wishlistIds ?? []) ? 'Xóa khỏi yêu thích' : 'Thêm vào yêu thích' }}"
                                class="absolute right-2.5 top-2.5 flex h-8 w-8 items-center justify-center rounded-md border transition-colors {{ in_array($prod->id, $wishlistIds ?? []) ? 'border-[#D97745] bg-[#D97745] text-[#FAFAF8]' : 'border-[#E5E5E0] bg-[#FAFAF8]/90 text-[#737373] hover:text-[#D97745] hover:bg-white' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                    fill="{{ in_array($prod->id, $wishlistIds ?? []) ? 'currentColor' : 'none' }}"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Thông tin sản phẩm --}}
                        <div class="flex flex-1 flex-col justify-between p-3.5">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    @if($prod->brand)
                                        <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#737373] truncate">{{ $prod->brand->name }}</span>
                                    @else
                                        <span></span>
                                    @endif
                                    <span class="flex shrink-0 items-center gap-1 text-[10px] text-[#737373]">
                                        <i data-lucide="eye" class="h-3 w-3"></i>
                                        {{ $prod->views }}
                                    </span>
                                </div>

                                <h3 class="mt-1.5 line-clamp-2 text-xs sm:text-sm font-bold leading-snug text-[#171717] transition-colors group-hover:text-[#D97745] min-h-[36px]">
                                    <a href="{{ route('products.show', $prod->slug) }}">{{ $prod->name }}</a>
                                </h3>

                                {{-- Rating thực tế --}}
                                @php
                                    $avgRating = $prod->average_rating ?? 0;
                                    $reviewCount = $prod->reviews_count ?? 0;
                                    $fullStars = floor($avgRating);
                                    $halfStar = ($avgRating - $fullStars) >= 0.5;
                                @endphp
                                <div class="mt-1.5 flex items-center gap-1">
                                    @for($r = 1; $r <= 5; $r++)
                                        @if($r <= $fullStars)
                                            <svg class="h-3 w-3 text-[#D97745]" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @elseif($r == $fullStars + 1 && $halfStar)
                                            <svg class="h-3 w-3 text-[#D97745]" viewBox="0 0 20 20">
                                                <defs>
                                                    <linearGradient id="shop-card-half-{{ $prod->id }}-{{ $r }}">
                                                        <stop offset="50%" stop-color="currentColor"/>
                                                        <stop offset="50%" stop-color="#E5E5E0"/>
                                                    </linearGradient>
                                                </defs>
                                                <path fill="url(#shop-card-half-{{ $prod->id }}-{{ $r }})" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @else
                                            <svg class="h-3 w-3 text-[#E5E5E0]" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endif
                                    @endfor
                                    @if($reviewCount > 0)
                                        <span class="text-[10px] text-[#737373]">({{ $reviewCount }})</span>
                                    @else
                                        <span class="text-[10px] text-[#737373]/60">Chưa có đánh giá</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Giá + Nút Chọn mua --}}
                            <div class="mt-3 flex items-center justify-between gap-2 border-t border-[#F1F1EF] pt-3">
                                <div class="min-w-0">
                                    <div class="text-sm font-black text-[#171717] sm:text-base">{{ format_price($prod->final_price) }}</div>
                                    @if($prod->discount > 0)
                                        <div class="text-[10px] text-[#737373] line-through">{{ format_price($prod->price) }}</div>
                                    @endif
                                </div>

                                <a href="{{ route('products.show', $prod->slug) }}"
                                    class="inline-flex shrink-0 items-center gap-1.5 rounded-md bg-[#171717] px-3 py-2 text-[11px] font-bold text-[#FAFAF8] transition-colors hover:bg-[#D97745]">
                                    <i data-lucide="shopping-cart" class="h-3.5 w-3.5"></i>
                                    <span>Chọn mua</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-lg border border-dashed border-[#E5E5E0] bg-white px-5 py-16 text-center">
                        <h3 class="text-base font-black text-[#171717]">Không tìm thấy sản phẩm</h3>
                        <p class="mx-auto mt-2 max-w-md text-xs leading-6 text-[#737373]">
                            Hãy thử thay đổi từ khóa hoặc xóa một vài điều kiện lọc để xem thêm sản phẩm.
                        </p>
                        <button type="button" onclick="resetAllFilters()"
                            class="mt-5 inline-flex items-center gap-2 rounded-md bg-[#171717] px-4 py-2 text-xs font-bold text-[#FAFAF8] transition-colors hover:bg-[#D97745]">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            <span>Xóa bộ lọc tìm kiếm</span>
                        </button>
                    </div>
                @endforelse
            </div>

            <!-- Pagination Container -->
            <div id="pagination_container" class="pt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>

<script>
// State Management
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
const wishlistIds = @json($wishlistIds ?? []);

function openMobileFilterDrawer() {
    const aside = document.getElementById('shopFilters');
    const overlay = document.getElementById('shopFilterOverlay');
    if (aside) aside.classList.remove('-translate-x-full');
    if (overlay) overlay.classList.remove('hidden');
    document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
}

function closeMobileFilterDrawer() {
    const aside = document.getElementById('shopFilters');
    const overlay = document.getElementById('shopFilterOverlay');
    if (aside) aside.classList.add('-translate-x-full');
    if (overlay) overlay.classList.add('hidden');
    document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
}

document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.has('q')) {
        const qEl = document.getElementById('filter_q');
        if (qEl) qEl.value = urlParams.get('q');
    }

    if (urlParams.has('category')) {
        const cat = urlParams.get('category');
        const catEl = document.getElementById('filter_category');
        if (catEl) catEl.value = cat;

        document.querySelectorAll('.category-filter-item').forEach(item => {
            const checkIcon = item.querySelector('.check-icon');
            if (item.getAttribute('data-category') === cat) {
                item.className = 'category-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors bg-[#171717] text-[#FAFAF8] font-bold active-category';
                if (checkIcon) checkIcon.classList.remove('hidden');
            } else {
                item.className = 'category-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]';
                if (checkIcon) checkIcon.classList.add('hidden');
            }
        });
    }

    if (urlParams.has('brand')) {
        const brand = urlParams.get('brand');
        const brandEl = document.getElementById('filter_brand');
        if (brandEl) brandEl.value = brand;

        document.querySelectorAll('.brand-filter-item').forEach(item => {
            const checkIcon = item.querySelector('.check-icon');
            if (item.getAttribute('data-brand') === brand) {
                item.className = 'brand-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors bg-[#171717] text-[#FAFAF8] font-bold active-brand';
                if (checkIcon) checkIcon.classList.remove('hidden');
            } else {
                item.className = 'brand-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]';
                if (checkIcon) checkIcon.classList.add('hidden');
            }
        });
    }

    if (urlParams.has('size')) {
        const sizeVal = urlParams.get('size');
        const sizeEl = document.getElementById('filter_size');
        if (sizeEl) sizeEl.value = sizeVal;
        const selectedSizes = sizeVal.split(',').map(s => s.trim());
        document.querySelectorAll('.size-filter-item').forEach(item => {
            const itemVal = item.getAttribute('data-size');
            if (selectedSizes.includes(itemVal)) {
                item.className = 'size-filter-item flex items-center justify-center rounded-md py-2 px-2 text-xs transition-colors font-bold bg-[#171717] text-[#FAFAF8] border border-[#171717] active-size';
            }
        });
        const clearBtn = document.getElementById('clear_size_btn');
        if (clearBtn && selectedSizes.length > 0) clearBtn.classList.remove('hidden');
    }

    if (urlParams.has('color')) {
        const colorVal = urlParams.get('color');
        const colorEl = document.getElementById('filter_color');
        if (colorEl) colorEl.value = colorVal;
        const selectedColors = colorVal.split(',').map(s => s.trim());
        document.querySelectorAll('.color-filter-item').forEach(item => {
            const itemVal = item.getAttribute('data-color');
            const checkIcon = item.querySelector('.color-check-icon');
            if (selectedColors.includes(itemVal)) {
                item.className = 'color-filter-item flex items-center justify-between gap-1.5 rounded-md py-2 px-2.5 text-xs transition-colors font-bold bg-white border border-[#171717] text-[#171717] active-color';
                if (checkIcon) checkIcon.classList.remove('hidden');
            }
        });
        const clearBtn = document.getElementById('clear_color_btn');
        if (clearBtn && selectedColors.length > 0) clearBtn.classList.remove('hidden');
    }

    if (urlParams.has('min_price')) {
        const minEl = document.getElementById('filter_min_price');
        if (minEl) minEl.value = urlParams.get('min_price');
    }

    if (urlParams.has('max_price')) {
        const maxEl = document.getElementById('filter_max_price');
        if (maxEl) maxEl.value = urlParams.get('max_price');
    }

    if (urlParams.has('sort')) {
        const sortEl = document.getElementById('filter_sort');
        if (sortEl) sortEl.value = urlParams.get('sort');
    }

    const searchInput = document.getElementById('filter_q');
    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                applyFilters(1);
            }, 400);
        });
    }

    const page = urlParams.get('page') ? parseInt(urlParams.get('page')) : 1;
    applyFilters(page);
});

// Select Category Filter
function selectCategory(slug, skipApply = false) {
    const input = document.getElementById('filter_category');
    if (input) input.value = slug;

    document.querySelectorAll('.category-filter-item').forEach(item => {
        const itemCat = item.getAttribute('data-category');
        const checkIcon = item.querySelector('.check-icon');

        if (itemCat === slug) {
            item.className = 'category-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors bg-[#171717] text-[#FAFAF8] font-bold active-category';
            if (checkIcon) checkIcon.classList.remove('hidden');
        } else {
            item.className = 'category-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]';
            if (checkIcon) checkIcon.classList.add('hidden');
        }
    });

    if (!skipApply) applyFilters(1);
}

// Select Brand Filter
function selectBrand(slug, skipApply = false) {
    const input = document.getElementById('filter_brand');
    if (input) input.value = slug;

    document.querySelectorAll('.brand-filter-item').forEach(item => {
        const itemBrand = item.getAttribute('data-brand');
        const checkIcon = item.querySelector('.check-icon');

        if (itemBrand === slug) {
            item.className = 'brand-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors bg-[#171717] text-[#FAFAF8] font-bold active-brand';
            if (checkIcon) checkIcon.classList.remove('hidden');
        } else {
            item.className = 'brand-filter-item flex items-center justify-between rounded-md px-3 py-2 transition-colors text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]';
            if (checkIcon) checkIcon.classList.add('hidden');
        }
    });

    if (!skipApply) applyFilters(1);
}

// Toggle Size Filter (Multi-select OR logic)
function toggleSize(val) {
    const input = document.getElementById('filter_size');
    if (!input) return;

    let selected = input.value ? input.value.split(',').map(s => s.trim()).filter(Boolean) : [];
    const index = selected.indexOf(val);

    if (index > -1) selected.splice(index, 1);
    else selected.push(val);

    input.value = selected.join(',');

    document.querySelectorAll('.size-filter-item').forEach(item => {
        const itemVal = item.getAttribute('data-size');
        const isChecked = selected.includes(itemVal);

        if (isChecked) {
            item.className = 'size-filter-item flex items-center justify-center rounded-md py-2 px-2 text-xs transition-colors font-bold bg-[#171717] text-[#FAFAF8] border border-[#171717] active-size';
        } else {
            item.className = 'size-filter-item flex items-center justify-center rounded-md py-2 px-2 text-xs transition-colors font-medium bg-[#F1F1EF] text-[#171717] border border-transparent hover:border-[#171717]';
        }
    });

    const clearBtn = document.getElementById('clear_size_btn');
    if (clearBtn) {
        if (selected.length > 0) clearBtn.classList.remove('hidden');
        else clearBtn.classList.add('hidden');
    }

    applyFilters(1);
}

// Clear Size Filter
function clearSizeFilter(skipApply = false) {
    const input = document.getElementById('filter_size');
    if (input) input.value = '';

    document.querySelectorAll('.size-filter-item').forEach(item => {
        item.className = 'size-filter-item flex items-center justify-center rounded-md py-2 px-2 text-xs transition-colors font-medium bg-[#F1F1EF] text-[#171717] border border-transparent hover:border-[#171717]';
    });

    const clearBtn = document.getElementById('clear_size_btn');
    if (clearBtn) clearBtn.classList.add('hidden');

    if (!skipApply) applyFilters(1);
}

// Toggle Color Filter (Multi-select OR logic)
function toggleColor(val) {
    const input = document.getElementById('filter_color');
    if (!input) return;

    let selected = input.value ? input.value.split(',').map(s => s.trim()).filter(Boolean) : [];
    const index = selected.indexOf(val);

    if (index > -1) selected.splice(index, 1);
    else selected.push(val);

    input.value = selected.join(',');

    document.querySelectorAll('.color-filter-item').forEach(item => {
        const itemVal = item.getAttribute('data-color');
        const checkIcon = item.querySelector('.color-check-icon');
        const isChecked = selected.includes(itemVal);

        if (isChecked) {
            item.className = 'color-filter-item flex items-center justify-between gap-1.5 rounded-md py-2 px-2.5 text-xs transition-colors font-bold bg-white border border-[#171717] text-[#171717] active-color';
            if (checkIcon) checkIcon.classList.remove('hidden');
        } else {
            item.className = 'color-filter-item flex items-center justify-between gap-1.5 rounded-md py-2 px-2.5 text-xs transition-colors font-medium bg-[#F1F1EF] text-[#171717] border border-transparent hover:border-[#171717]';
            if (checkIcon) checkIcon.classList.add('hidden');
        }
    });

    const clearBtn = document.getElementById('clear_color_btn');
    if (clearBtn) {
        if (selected.length > 0) clearBtn.classList.remove('hidden');
        else clearBtn.classList.add('hidden');
    }

    if (window.lucide) window.lucide.createIcons();

    applyFilters(1);
}

// Clear Color Filter
function clearColorFilter(skipApply = false) {
    const input = document.getElementById('filter_color');
    if (input) input.value = '';

    document.querySelectorAll('.color-filter-item').forEach(item => {
        const checkIcon = item.querySelector('.color-check-icon');
        item.className = 'color-filter-item flex items-center justify-between gap-1.5 rounded-md py-2 px-2.5 text-xs transition-colors font-medium bg-[#F1F1EF] text-[#171717] border border-transparent hover:border-[#171717]';
        if (checkIcon) checkIcon.classList.add('hidden');
    });

    const clearBtn = document.getElementById('clear_color_btn');
    if (clearBtn) clearBtn.classList.add('hidden');

    if (!skipApply) applyFilters(1);
}

// Reset all filters
function resetAllFilters() {
    if (document.getElementById('filter_q')) document.getElementById('filter_q').value = '';
    if (document.getElementById('filter_min_price')) document.getElementById('filter_min_price').value = '';
    if (document.getElementById('filter_max_price')) document.getElementById('filter_max_price').value = '';
    if (document.getElementById('filter_sort')) document.getElementById('filter_sort').value = 'latest';

    selectCategory('', true);
    selectBrand('', true);
    clearSizeFilter(true);
    clearColorFilter(true);

    applyFilters(1);
}

// Apply Filters with Fetch API
async function applyFilters(page = 1) {
    const skeleton = document.getElementById('product_loading_skeleton');
    const container = document.getElementById('product_grid_container');

    if (skeleton) skeleton.classList.remove('hidden');
    if (container) container.classList.add('opacity-40');

    const params = new URLSearchParams();
    params.append('page', page);

    const q = document.getElementById('filter_q')?.value.trim();
    if (q) params.append('q', q);

    const category = document.getElementById('filter_category')?.value;
    if (category) params.append('category', category);

    const brand = document.getElementById('filter_brand')?.value;
    if (brand) params.append('brand', brand);

    const size = document.getElementById('filter_size')?.value;
    if (size) params.append('size', size);

    const color = document.getElementById('filter_color')?.value;
    if (color) params.append('color', color);

    const minPrice = document.getElementById('filter_min_price')?.value;
    if (minPrice) params.append('min_price', minPrice);

    const maxPrice = document.getElementById('filter_max_price')?.value;
    if (maxPrice) params.append('max_price', maxPrice);

    const sort = document.getElementById('filter_sort')?.value;
    if (sort) params.append('sort', sort);

    const newUrl = `${window.location.pathname}?${params.toString()}`;
    window.history.pushState({}, '', newUrl);

    try {
        const response = await fetch(`/api/client/products?${params.toString()}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();
        if (skeleton) skeleton.classList.add('hidden');
        if (container) container.classList.remove('opacity-40');

        if (!result.success) {
            console.error('Error fetching products:', result.message);
            return;
        }

        const products = result.data || [];
        const total = result.meta?.total || 0;

        const toolbarCount = document.getElementById('product_count_toolbar');
        if (toolbarCount) toolbarCount.innerText = total;

        renderProducts(products);
        renderPagination(result.meta);

        if (window.lucide) {
            window.lucide.createIcons();
        }
    } catch (error) {
        console.error('Fetch error:', error);
        if (skeleton) skeleton.classList.add('hidden');
        if (container) container.classList.remove('opacity-40');
    }
}

// Render Products Grid
function renderProducts(products) {
    const container = document.getElementById('product_grid_container');
    if (!container) return;

    if (!products || products.length === 0) {
        container.innerHTML = `
            <div class="col-span-full rounded-lg border border-dashed border-[#E5E5E0] bg-white px-5 py-16 text-center">
                <h3 class="text-base font-black text-[#171717]">Không tìm thấy sản phẩm</h3>
                <p class="mx-auto mt-2 max-w-md text-xs leading-6 text-[#737373]">
                    Hãy thử thay đổi từ khóa hoặc xóa một vài điều kiện lọc để xem thêm sản phẩm.
                </p>
                <button type="button" onclick="resetAllFilters()"
                    class="mt-5 inline-flex items-center gap-2 rounded-md bg-[#171717] px-4 py-2 text-xs font-bold text-[#FAFAF8] transition-colors hover:bg-[#D97745]">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span>Xóa bộ lọc tìm kiếm</span>
                </button>
            </div>
        `;
        if (window.lucide) window.lucide.createIcons();
        return;
    }

    container.innerHTML = products.map(prod => {
        const isWish = wishlistIds.includes(prod.id);
        const imgHtml = prod.image_url
            ? `<img src="${prod.image_url}" alt="${escapeHtml(prod.name)}" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">`
            : `<div class="flex h-full w-full items-center justify-center bg-[#F1F1EF]">
                   <i data-lucide="image" class="h-9 w-9 text-[#737373]/40"></i>
               </div>`;

        const discountBadge = prod.has_discount
            ? `<span class="absolute left-2.5 top-2.5 rounded bg-[#D97745] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#FAFAF8]">
                   -${prod.discount > 100 ? prod.formatted_discount : prod.discount + '%'}
               </span>`
            : '';

        const strikethroughPrice = prod.has_discount
            ? `<div class="text-[10px] text-[#737373] line-through">${prod.formatted_price}</div>`
            : '';

        const brandName = prod.brand ? prod.brand.name : '';

        const avgRating = Number(prod.average_rating) || 0;
        const reviewCount = Number(prod.reviews_count) || 0;
        const fullStars = Math.floor(avgRating);
        const hasHalf = (avgRating - fullStars) >= 0.5;
        let starsHtml = '';
        for (let r = 1; r <= 5; r++) {
            if (r <= fullStars) {
                starsHtml += `<svg class="h-3 w-3 text-[#D97745]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
            } else if (r === fullStars + 1 && hasHalf) {
                starsHtml += `<svg class="h-3 w-3 text-[#D97745]" viewBox="0 0 20 20"><defs><linearGradient id="shop-card-half-${prod.id}-${r}"><stop offset="50%" stop-color="currentColor"/><stop offset="50%" stop-color="#E5E5E0"/></linearGradient></defs><path fill="url(#shop-card-half-${prod.id}-${r})" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
            } else {
                starsHtml += `<svg class="h-3 w-3 text-[#E5E5E0]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
            }
        }
        const reviewText = reviewCount > 0
            ? `<span class="text-[10px] text-[#737373]">(${reviewCount})</span>`
            : `<span class="text-[10px] text-[#737373]/60">Chưa có đánh giá</span>`;

        return `
            <div class="group flex flex-col justify-between overflow-hidden rounded-lg border border-[#E5E5E0] bg-white transition-colors hover:border-[#171717]">
                <div class="relative aspect-[4/3] overflow-hidden bg-[#F1F1EF]">
                    <a href="${prod.detail_url}" class="block h-full w-full">
                        ${imgHtml}
                    </a>
                    ${discountBadge}

                    <button type="button"
                        onclick="toggleWishlistShop(event, ${prod.id})"
                        id="wishlist-btn-${prod.id}"
                        title="${isWish ? 'Xóa khỏi yêu thích' : 'Thêm vào yêu thích'}"
                        class="absolute right-2.5 top-2.5 flex h-8 w-8 items-center justify-center rounded-md border transition-colors ${isWish ? 'border-[#D97745] bg-[#D97745] text-[#FAFAF8]' : 'border-[#E5E5E0] bg-[#FAFAF8]/90 text-[#737373] hover:text-[#D97745] hover:bg-white'}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24"
                            fill="${isWish ? 'currentColor' : 'none'}"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                    </button>
                </div>

                <div class="flex flex-1 flex-col justify-between p-3.5">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            ${brandName ? `<span class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#737373] truncate">${escapeHtml(brandName)}</span>` : '<span></span>'}
                            <span class="flex shrink-0 items-center gap-1 text-[10px] text-[#737373]">
                                <i data-lucide="eye" class="h-3 w-3"></i>
                                ${prod.views || 0}
                            </span>
                        </div>

                        <h3 class="mt-1.5 line-clamp-2 text-xs sm:text-sm font-bold leading-snug text-[#171717] transition-colors group-hover:text-[#D97745] min-h-[36px]">
                            <a href="${prod.detail_url}">${escapeHtml(prod.name)}</a>
                        </h3>

                        <div class="mt-1.5 flex items-center gap-1">
                            ${starsHtml}
                            ${reviewText}
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-2 border-t border-[#F1F1EF] pt-3">
                        <div class="min-w-0">
                            <div class="text-sm font-black text-[#171717] sm:text-base">${prod.formatted_final_price}</div>
                            ${strikethroughPrice}
                        </div>

                        <a href="${prod.detail_url}"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-md bg-[#171717] px-3 py-2 text-[11px] font-bold text-[#FAFAF8] transition-colors hover:bg-[#D97745]">
                            <i data-lucide="shopping-cart" class="h-3.5 w-3.5"></i>
                            <span>Chọn mua</span>
                        </a>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Render Pagination
function renderPagination(meta) {
    const container = document.getElementById('pagination_container');
    if (!meta || meta.last_page <= 1) {
        container.innerHTML = '';
        return;
    }

    const { current_page, last_page } = meta;
    let html = '<div class="flex items-center justify-center gap-1.5">';

    if (current_page > 1) {
        html += `
            <button type="button" onclick="applyFilters(${current_page - 1})"
                class="flex h-9 w-9 items-center justify-center rounded-md border border-[#E5E5E0] bg-white text-[#171717] transition-colors hover:border-[#171717]">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
            </button>
        `;
    }

    let startPage = Math.max(1, current_page - 2);
    let endPage = Math.min(last_page, current_page + 2);

    if (startPage > 1) {
        html += `<button type="button" onclick="applyFilters(1)" class="flex h-9 w-9 items-center justify-center rounded-md border border-[#E5E5E0] bg-white text-xs font-bold text-[#171717] transition-colors hover:border-[#171717]">1</button>`;
        if (startPage > 2) html += `<span class="px-1 text-[#737373]">...</span>`;
    }

    for (let p = startPage; p <= endPage; p++) {
        if (p === current_page) {
            html += `<span class="flex h-9 w-9 items-center justify-center rounded-md bg-[#171717] text-xs font-bold text-[#FAFAF8]">${p}</span>`;
        } else {
            html += `<button type="button" onclick="applyFilters(${p})" class="flex h-9 w-9 items-center justify-center rounded-md border border-[#E5E5E0] bg-white text-xs font-bold text-[#171717] transition-colors hover:border-[#171717]">${p}</button>`;
        }
    }

    if (endPage < last_page) {
        if (endPage < last_page - 1) html += `<span class="px-1 text-[#737373]">...</span>`;
        html += `<button type="button" onclick="applyFilters(${last_page})" class="flex h-9 w-9 items-center justify-center rounded-md border border-[#E5E5E0] bg-white text-xs font-bold text-[#171717] transition-colors hover:border-[#171717]">${last_page}</button>`;
    }

    if (current_page < last_page) {
        html += `
            <button type="button" onclick="applyFilters(${current_page + 1})"
                class="flex h-9 w-9 items-center justify-center rounded-md border border-[#E5E5E0] bg-white text-[#171717] transition-colors hover:border-[#171717]">
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>
        `;
    }

    html += '</div>';
    container.innerHTML = html;
}

// HTML Escape helper
function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// Toggle Wishlist bằng Fetch API trên trang Shop
function toggleWishlistShop(event, productId) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    const btn = document.getElementById('wishlist-btn-' + productId) || event?.currentTarget;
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
            if (isWish) {
                btn.className = 'absolute right-2.5 top-2.5 flex h-8 w-8 items-center justify-center rounded-md border transition-colors border-[#D97745] bg-[#D97745] text-[#FAFAF8]';
                btn.title = 'Xóa khỏi yêu thích';
            } else {
                btn.className = 'absolute right-2.5 top-2.5 flex h-8 w-8 items-center justify-center rounded-md border transition-colors border-[#E5E5E0] bg-[#FAFAF8]/90 text-[#737373] hover:text-[#D97745] hover:bg-white';
                btn.title = 'Thêm vào yêu thích';
            }
            const svg = btn.querySelector('svg');
            if (svg) svg.setAttribute('fill', isWish ? 'currentColor' : 'none');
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
@endsection
