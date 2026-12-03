@extends('layouts.app')

@section('title', 'Trang chủ - Veloce Store')

@section('content')
<div class="space-y-12 sm:space-y-16">

    {{-- ===== HERO BANNER ===== --}}
    @if(isset($banners) && $banners->count() > 0)
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

        <div class="swiper bannerSwiper overflow-hidden rounded-xl border border-[#E5E5E0] bg-[#171717]">
            <div class="swiper-wrapper">
                @foreach($banners as $banner)
                    <div class="swiper-slide">
                        <div class="relative flex min-h-[320px] items-center overflow-hidden px-6 py-10 sm:min-h-[440px] sm:px-12 md:min-h-[520px] md:px-16 lg:px-20">
                            <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}" class="absolute inset-0 h-full w-full object-cover object-center">
                            <div class="absolute inset-0 bg-gradient-to-r from-[#171717]/85 via-[#171717]/45 to-transparent"></div>

                            <div class="relative z-10 max-w-xl text-[#FAFAF8]">
                                @if($banner->poisition)
                                    <div class="inline-flex items-center gap-2.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#FAFAF8]/80">
                                        <span class="h-px w-6 bg-[#D97745]"></span>
                                        <span>{{ strtoupper($banner->poisition) }}</span>
                                    </div>
                                @endif

                                @if($banner->title)
                                    <h1 class="mt-3 text-2xl font-black leading-[1.15] tracking-tight sm:mt-4 sm:text-4xl md:text-5xl">
                                        {{ $banner->title }}
                                    </h1>
                                @endif

                                @if($banner->subtitle)
                                    <p class="mt-3 max-w-md text-xs leading-relaxed text-[#FAFAF8]/80 sm:mt-4 sm:text-sm">
                                        {{ $banner->subtitle }}
                                    </p>
                                @endif

                                <div class="mt-6 flex flex-wrap gap-3">
                                    <a href="{{ $banner->link ?? route('shop') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#FAFAF8] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#171717] transition-colors hover:bg-[#D97745] hover:text-[#FAFAF8] sm:px-6 sm:py-3">
                                        <span>Mua ngay</span>
                                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                    </a>
                                    <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/30 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#FAFAF8] transition-colors hover:bg-white/10 sm:px-6 sm:py-3">
                                        Khám phá
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="swiper-pagination"></div>
            <div class="swiper-button-next !hidden !h-10 !w-10 !rounded-lg !bg-[#171717]/60 !text-[#FAFAF8] transition-colors hover:!bg-[#D97745] md:!flex after:!text-xs"></div>
            <div class="swiper-button-prev !hidden !h-10 !w-10 !rounded-lg !bg-[#171717]/60 !text-[#FAFAF8] transition-colors hover:!bg-[#D97745] md:!flex after:!text-xs"></div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                new Swiper(".bannerSwiper", {
                    loop: true,
                    autoplay: { delay: 4500, disableOnInteraction: false },
                    pagination: { el: ".swiper-pagination", clickable: true },
                    navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" }
                });
            });
        </script>

    @else
        {{-- FALLBACK HERO --}}
        <div class="relative flex min-h-[320px] items-center overflow-hidden rounded-xl border border-[#E5E5E0] bg-[#171717] px-6 py-10 sm:min-h-[440px] sm:px-12 md:px-16">
            <div class="relative z-10 max-w-xl text-[#FAFAF8]">
                <div class="inline-flex items-center gap-2.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#FAFAF8]/80">
                    <span class="h-px w-6 bg-[#D97745]"></span>
                    <span>Bộ sưu tập 2026</span>
                </div>

                <h1 class="mt-4 text-3xl font-black leading-[1.15] tracking-tight sm:text-4xl md:text-5xl">
                    Định hình bước đi<br>tối giản & chuẩn mực
                </h1>

                <p class="mt-4 max-w-md text-xs leading-relaxed text-[#A3A3A3] sm:text-sm">
                    Tuyển chọn những mẫu sneaker chính hãng với thiết kế tinh tế và độ hoàn thiện cao cho mọi phong cách hàng ngày.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#FAFAF8] px-6 py-3 text-xs font-bold uppercase tracking-wider text-[#171717] transition-colors hover:bg-[#D97745] hover:text-[#FAFAF8]">
                        <span>Mua ngay</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/25 px-6 py-3 text-xs font-bold uppercase tracking-wider text-[#FAFAF8] transition-colors hover:bg-white/10">
                        Khám phá
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- ===== DANH MỤC SẢN PHẨM ===== --}}
    @if(isset($categories) && $categories->count() > 0)
        <section>
            <div class="mb-6 flex items-end justify-between border-b border-[#E5E5E0] pb-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D97745]">Danh mục</p>
                    <h2 class="mt-1 text-xl font-black tracking-tight text-[#171717] sm:text-2xl">Mua theo phong cách</h2>
                </div>
                <a href="{{ route('shop') }}" class="hidden items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#171717] transition-colors hover:text-[#D97745] sm:inline-flex">
                    <span>Tất cả</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>

            @php
                $catList = $categories->take(8);
            @endphp

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6 sm:gap-4">
                @foreach($catList as $cat)
                    <a href="{{ route('shop', ['category' => $cat->slug]) }}"
                        class="group flex items-center gap-3 rounded-lg border border-[#E5E5E0] bg-[#F1F1EF] px-4 py-3.5 transition-colors hover:border-[#171717] hover:bg-white">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-white text-[#171717] border border-[#E5E5E0] transition-colors group-hover:bg-[#171717] group-hover:text-[#FAFAF8] group-hover:border-[#171717]">
                            <i data-lucide="{{ $cat->icon ?? 'folder' }}" class="h-4 w-4 stroke-[1.75]"></i>
                        </div>
                        <span class="text-xs font-bold text-[#171717] transition-colors group-hover:text-[#D97745] line-clamp-2 leading-snug">
                            {{ $cat->name }}
                        </span>
                    </a>
                @endforeach
            </div>

            <a href="{{ route('shop') }}" class="mt-4 flex items-center justify-center gap-2 rounded-lg border border-[#E5E5E0] bg-white py-2.5 text-xs font-bold text-[#171717] sm:hidden">
                Xem tất cả danh mục <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>
        </section>
    @endif

    {{-- ===== SẢN PHẨM MỚI & TAB BÁN CHẠY / GIẢM GIÁ ===== --}}
    <section>
        <div class="mb-6 flex flex-col gap-4 border-b border-[#E5E5E0] pb-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D97745]">Bộ sưu tập</p>
                <h2 id="homeSectionTitle" class="mt-1 text-xl font-black tracking-tight text-[#171717] sm:text-2xl">Sản phẩm mới về</h2>
            </div>

            <div class="flex items-center justify-between gap-4 sm:justify-end">
                {{-- Tab switcher tối giản --}}
                <div class="flex items-center gap-1 rounded-lg bg-[#F1F1EF] p-1">
                    <button type="button" onclick="switchHomeTab('latest')" id="tabLatestBtn"
                        class="px-3 py-1.5 rounded-md text-xs font-bold transition-colors bg-[#171717] text-[#FAFAF8]">
                        Mới nhất
                    </button>
                    <button type="button" onclick="switchHomeTab('best_sellers')" id="tabBestSellersBtn"
                        class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors text-[#737373] hover:text-[#171717]">
                        Bán chạy
                    </button>
                    <button type="button" onclick="switchHomeTab('discount')" id="tabDiscountBtn"
                        class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors text-[#737373] hover:text-[#171717]">
                        Giảm giá
                    </button>
                </div>

                <a href="{{ route('shop') }}" class="hidden items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#171717] transition-colors hover:text-[#D97745] sm:inline-flex">
                    <span>Xem tất cả</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>

        {{-- Product Grid --}}
        <div id="homeProductsGrid" class="grid grid-cols-2 gap-3.5 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 lg:gap-5 relative min-h-[280px]">
            @forelse($latestProducts as $prod)
                <div class="group flex flex-col justify-between overflow-hidden rounded-lg border border-[#E5E5E0] bg-white transition-colors hover:border-[#171717]">

                    {{-- Ảnh sản phẩm --}}
                    <div class="relative aspect-[4/3] overflow-hidden bg-[#F1F1EF]">
                        <a href="{{ route('products.show', $prod->slug) }}" class="block h-full w-full">
                            @if($prod->image)
                                <img src="{{ asset($prod->image) }}" alt="{{ $prod->name }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-[#F1F1EF]">
                                    <i data-lucide="image" class="h-9 w-9 text-[#737373]/40"></i>
                                </div>
                            @endif
                        </a>

                        {{-- Badge giảm giá --}}
                        @if($prod->discount > 0)
                            <span class="absolute left-2.5 top-2.5 rounded bg-[#D97745] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#FAFAF8]">
                                -{{ $prod->discount > 100 ? format_price($prod->discount) : $prod->discount . '%' }}
                            </span>
                        @endif

                        {{-- Wishlist button --}}
                        <form action="{{ route('wishlist.toggle', $prod->id) }}" method="POST" class="absolute right-2.5 top-2.5">
                            @csrf
                            <button type="submit" title="{{ in_array($prod->id, $wishlistIds ?? []) ? 'Xóa khỏi yêu thích' : 'Thêm vào yêu thích' }}"
                                class="flex h-8 w-8 items-center justify-center rounded-md border transition-colors {{ in_array($prod->id, $wishlistIds ?? []) ? 'border-[#D97745] bg-[#D97745] text-[#FAFAF8]' : 'border-[#E5E5E0] bg-[#FAFAF8]/90 text-[#737373] hover:text-[#D97745] hover:bg-white' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                    fill="{{ in_array($prod->id, $wishlistIds ?? []) ? 'currentColor' : 'none' }}"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                            </button>
                        </form>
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
                                                <linearGradient id="home-half-{{ $prod->id }}-{{ $r }}">
                                                    <stop offset="50%" stop-color="currentColor"/>
                                                    <stop offset="50%" stop-color="#E5E5E0"/>
                                                </linearGradient>
                                            </defs>
                                            <path fill="url(#home-half-{{ $prod->id }}-{{ $r }})" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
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
                <div class="col-span-full rounded-lg border border-[#E5E5E0] bg-white py-14 text-center">
                    <p class="text-sm font-medium text-[#737373]">Chưa có sản phẩm mới nào.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-5 text-center sm:hidden">
            <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 rounded-lg border border-[#E5E5E0] bg-white px-5 py-2.5 text-xs font-bold text-[#171717]">
                Xem tất cả sản phẩm <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>
        </div>
    </section>

    {{-- ===== ĐIỂM NHẤN ƯU ĐÃI / SẢN PHẨM NỔI BẬT (SPLIT EDITORIAL) ===== --}}
    @if(isset($discountProducts) && $discountProducts->count() > 0)
        <section class="overflow-hidden rounded-xl border border-[#E5E5E0] bg-[#F1F1EF]">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                {{-- Left: Khối thông điệp đen than --}}
                <div class="lg:col-span-5 flex flex-col justify-between bg-[#171717] px-7 py-9 sm:px-10 sm:py-12 text-[#FAFAF8]">
                    <div>
                        <div class="inline-flex items-center gap-2.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#D97745]">
                            <span class="h-px w-6 bg-[#D97745]"></span>
                            <span>Online Exclusive</span>
                        </div>
                        <h2 class="mt-4 text-3xl font-black leading-tight tracking-tight sm:text-4xl">
                            Ưu đãi đặc biệt<br>lên đến 50%
                        </h2>
                        <p class="mt-3 max-w-sm text-xs leading-relaxed text-[#A3A3A3] sm:text-sm">
                            Những đôi sneaker được săn đón nhiều nhất đang có mức giá tốt trong tuần này. Số lượng có hạn theo từng size.
                        </p>
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('shop', ['sort' => 'discount']) }}"
                            class="inline-flex items-center gap-2 rounded-lg bg-[#D97745] px-6 py-3 text-xs font-bold uppercase tracking-wider text-[#FAFAF8] transition-colors hover:bg-[#FAFAF8] hover:text-[#171717]">
                            <span>Xem ưu đãi</span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                {{-- Right: 4 sản phẩm nổi bật dạng danh sách/thẻ ngang tối giản --}}
                <div class="lg:col-span-7 p-5 sm:p-7">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">
                        @foreach($discountProducts->take(4) as $prod)
                            <a href="{{ route('products.show', $prod->slug) }}"
                                class="group flex items-center gap-3.5 rounded-lg border border-[#E5E5E0] bg-white p-3 transition-colors hover:border-[#171717]">
                                <div class="relative h-20 w-20 shrink-0 overflow-hidden rounded-md bg-[#F1F1EF]">
                                    @if($prod->image)
                                        <img src="{{ asset($prod->image) }}" alt="{{ $prod->name }}"
                                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center">
                                            <i data-lucide="image" class="h-6 w-6 text-[#737373]/40"></i>
                                        </div>
                                    @endif
                                    <span class="absolute left-1 top-1 rounded bg-[#D97745] px-1.5 py-0.5 text-[9px] font-bold uppercase text-[#FAFAF8]">
                                        Sale
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    @if($prod->brand)
                                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#737373] truncate">{{ $prod->brand->name }}</p>
                                    @endif
                                    <h4 class="mt-0.5 line-clamp-1 text-xs font-bold text-[#171717] transition-colors group-hover:text-[#D97745]">
                                        {{ $prod->name }}
                                    </h4>
                                    <div class="mt-1.5 flex items-baseline gap-2">
                                        <span class="text-sm font-black text-[#D97745]">{{ format_price($prod->final_price) }}</span>
                                        <span class="text-[10px] text-[#737373] line-through">{{ format_price($prod->price) }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ===== THƯƠNG HIỆU ===== --}}
    @if(isset($brands) && $brands->count() > 0)
        <section>
            <div class="mb-6 flex items-end justify-between border-b border-[#E5E5E0] pb-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D97745]">Đối tác</p>
                    <h2 class="mt-1 text-xl font-black tracking-tight text-[#171717] sm:text-2xl">Thương hiệu đồng hành</h2>
                </div>
                <a href="{{ route('shop') }}" class="hidden items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#171717] transition-colors hover:text-[#D97745] sm:inline-flex">
                    <span>Xem tất cả</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-8 sm:gap-4">
                @foreach($brands as $brand)
                    <a href="{{ route('shop', ['brand' => $brand->slug]) }}"
                        class="group flex flex-col items-center justify-center gap-2 rounded-lg border border-[#E5E5E0] bg-white px-4 py-5 transition-colors hover:border-[#171717]">
                        <div class="flex h-10 w-full items-center justify-center">
                            @if($brand->logo)
                                <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}"
                                    class="max-h-9 max-w-[78px] object-contain grayscale opacity-70 transition duration-300 group-hover:grayscale-0 group-hover:opacity-100">
                            @else
                                <span class="text-xs font-black uppercase tracking-widest text-[#171717] group-hover:text-[#D97745]">{{ $brand->name }}</span>
                            @endif
                        </div>
                        <span class="text-center text-[10px] font-bold uppercase tracking-[0.14em] text-[#737373] transition-colors group-hover:text-[#171717]">
                            {{ $brand->name }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ===== TIN TỨC DẠNG TẠP CHÍ THỜI TRANG ===== --}}
    @if(isset($latestNews) && $latestNews->count() > 0)
        <section>
            <div class="mb-6 flex flex-col gap-4 border-b border-[#E5E5E0] pb-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D97745]">Editorial & Journal</p>
                    <h2 class="mt-1 text-xl font-black tracking-tight text-[#171717] sm:text-2xl">Góc nhìn & Xu hướng</h2>
                </div>

                <div class="flex items-center justify-between gap-4 sm:justify-end">
                    @if(isset($blogCategories) && $blogCategories->count() > 0)
                        <div class="flex items-center gap-1 rounded-lg bg-[#F1F1EF] p-1 overflow-x-auto max-w-[280px] sm:max-w-none">
                            <button type="button" onclick="switchNewsTab('all')" id="tabNewsAllBtn"
                                class="news-tab-btn px-3 py-1.5 rounded-md text-xs font-bold transition-colors bg-[#171717] text-[#FAFAF8] whitespace-nowrap">
                                Tất cả
                            </button>
                            @foreach($blogCategories->take(5) as $bCat)
                                <button type="button" onclick="switchNewsTab({{ $bCat->id }})" id="tabNewsCat{{ $bCat->id }}Btn"
                                    class="news-tab-btn px-3 py-1.5 rounded-md text-xs font-medium transition-colors text-[#737373] hover:text-[#171717] whitespace-nowrap">
                                    {{ $bCat->name }}
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <a href="{{ route('blog') }}" class="hidden items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#171717] transition-colors hover:text-[#D97745] sm:inline-flex">
                        <span>Tất cả</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </div>

            <div id="homeNewsGrid" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 min-h-[220px]">
                @foreach($latestNews as $post)
                    <article class="group flex flex-col">
                        <a href="{{ route('blog.show', $post->slug) }}" class="relative block aspect-[4/3] overflow-hidden rounded-lg border border-[#E5E5E0] bg-[#F1F1EF]">
                            @if($post->thumbnail)
                                <img src="{{ asset($post->thumbnail) }}" alt="{{ $post->title }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-[#F1F1EF]">
                                    <i data-lucide="newspaper" class="h-9 w-9 text-[#737373]/40"></i>
                                </div>
                            @endif

                            @if($post->category)
                                <span class="absolute left-3 top-3 rounded bg-[#171717] px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider text-[#FAFAF8]">
                                    {{ $post->category->name }}
                                </span>
                            @endif
                        </a>

                        <div class="pt-3.5 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 text-[11px] font-medium text-[#737373]">
                                    <span>{{ $post->created_at->format('d/m/Y') }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $post->author ? $post->author->fullname : 'Veloce' }}</span>
                                </div>

                                <h3 class="mt-1.5 line-clamp-2 text-sm font-bold leading-snug text-[#171717] transition-colors group-hover:text-[#D97745]">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                            </div>

                            <a href="{{ route('blog.show', $post->slug) }}" class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-[#171717] transition-colors group-hover:text-[#D97745]">
                                <span>Đọc tiếp</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <a href="{{ route('blog') }}" class="mt-5 flex items-center justify-center gap-2 rounded-lg border border-[#E5E5E0] bg-white py-2.5 text-xs font-bold text-[#171717] sm:hidden">
                Xem tất cả bài viết <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>
        </section>
    @endif

    <div class="pb-4 sm:pb-6"></div>

</div>

<script>
// ==========================================
// HOME PAGE PRODUCT TABS
// ==========================================
let homeProductsCache = {
    latest: null,
    best_sellers: null,
    discount: null
};

const TAB_CONFIG = {
    latest: { title: 'Sản phẩm mới về', api: '/api/client/home/latest-products?per_page=8' },
    best_sellers: { title: 'Sản phẩm bán chạy', api: '/api/client/home/best-sellers?per_page=8' },
    discount: { title: 'Đang giảm giá', api: '/api/client/home/latest-products?discount=1&per_page=8' },
};

function switchHomeTab(type) {
    const grid = document.getElementById('homeProductsGrid');
    const title = document.getElementById('homeSectionTitle');

    ['latest', 'best_sellers', 'discount'].forEach(t => {
        const btn = document.getElementById('tab' + t.charAt(0).toUpperCase() + t.slice(1).replace('_s', 'S') + 'Btn');
        if (btn) {
            if (t === type) {
                btn.className = 'px-3 py-1.5 rounded-md text-xs font-bold transition-colors bg-[#171717] text-[#FAFAF8]';
            } else {
                btn.className = 'px-3 py-1.5 rounded-md text-xs font-medium transition-colors text-[#737373] hover:text-[#171717]';
            }
        }
    });

    if (title) title.textContent = TAB_CONFIG[type]?.title || 'Sản phẩm';

    if (homeProductsCache[type]) {
        renderHomeProducts(homeProductsCache[type]);
        return;
    }

    if (grid) grid.style.opacity = '0.5';

    const endpoint = TAB_CONFIG[type]?.api || '/api/client/home/latest-products?per_page=8';

    fetch(endpoint, { headers: { 'Accept': 'application/json' } })
        .then(res => res.json())
        .then(json => {
            if (json.success && json.data) {
                homeProductsCache[type] = json.data;
                renderHomeProducts(json.data);
            }
        })
        .catch(e => console.error('Tab error:', e))
        .finally(() => { if (grid) grid.style.opacity = '1'; });
}

function renderHomeProducts(products) {
    const grid = document.getElementById('homeProductsGrid');
    if (!grid) return;

    if (!products || products.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full rounded-lg border border-[#E5E5E0] bg-white py-14 text-center">
                <p class="text-sm text-[#737373]">Chưa có sản phẩm nào.</p>
            </div>`;
        return;
    }

    grid.innerHTML = products.map(prod => {
        const discountBadge = prod.has_discount
            ? `<span class="absolute left-2.5 top-2.5 rounded bg-[#D97745] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#FAFAF8]">Sale</span>`
            : '';

        const imgTag = prod.image_url
            ? `<img src="${prod.image_url}" alt="${prod.name}" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">`
            : `<div class="flex h-full w-full items-center justify-center bg-[#F1F1EF]"><i data-lucide="image" class="h-9 w-9 text-[#737373]/40"></i></div>`;

        const brandHtml = prod.brand
            ? `<span class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#737373] truncate">${prod.brand.name}</span>`
            : `<span></span>`;

        const viewsHtml = `
            <span class="flex shrink-0 items-center gap-1 text-[10px] text-[#737373]">
                <i data-lucide="eye" class="h-3 w-3"></i>
                ${prod.views || 0}
            </span>`;

        const oldPriceHtml = prod.has_discount
            ? `<div class="text-[10px] text-[#737373] line-through">${prod.formatted_price}</div>`
            : '';

        const avgRating = Number(prod.average_rating) || 0;
        const reviewCount = Number(prod.reviews_count) || 0;
        const fullStars = Math.floor(avgRating);
        const hasHalf = (avgRating - fullStars) >= 0.5;
        let starsHtml = '';
        for (let r = 1; r <= 5; r++) {
            if (r <= fullStars) {
                starsHtml += `<svg class="h-3 w-3 text-[#D97745]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
            } else if (r === fullStars + 1 && hasHalf) {
                starsHtml += `<svg class="h-3 w-3 text-[#D97745]" viewBox="0 0 20 20"><defs><linearGradient id="tab-half-${prod.id}-${r}"><stop offset="50%" stop-color="currentColor"/><stop offset="50%" stop-color="#E5E5E0"/></linearGradient></defs><path fill="url(#tab-half-${prod.id}-${r})" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
            } else {
                starsHtml += `<svg class="h-3 w-3 text-[#E5E5E0]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
            }
        }
        const ratingText = reviewCount > 0 ? `<span class="text-[10px] text-[#737373]">(${reviewCount})</span>` : `<span class="text-[10px] text-[#737373]/60">Chưa có đánh giá</span>`;

        return `
            <div class="group flex flex-col justify-between overflow-hidden rounded-lg border border-[#E5E5E0] bg-white transition-colors hover:border-[#171717]">
                <div class="relative aspect-[4/3] overflow-hidden bg-[#F1F1EF]">
                    <a href="${prod.detail_url}" class="block h-full w-full">
                        ${imgTag}
                    </a>
                    ${discountBadge}
                </div>
                <div class="flex flex-1 flex-col justify-between p-3.5">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            ${brandHtml}
                            ${viewsHtml}
                        </div>
                        <h3 class="mt-1.5 line-clamp-2 text-xs sm:text-sm font-bold leading-snug text-[#171717] transition-colors group-hover:text-[#D97745] min-h-[36px]">
                            <a href="${prod.detail_url}">${prod.name}</a>
                        </h3>
                        <div class="mt-1.5 flex items-center gap-1">
                            ${starsHtml}
                            ${ratingText}
                        </div>
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-2 border-t border-[#F1F1EF] pt-3">
                        <div class="min-w-0">
                            <div class="text-sm font-black text-[#171717] sm:text-base">${prod.formatted_final_price}</div>
                            ${oldPriceHtml}
                        </div>
                        <a href="${prod.detail_url}"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-md bg-[#171717] px-3 py-2 text-[11px] font-bold text-[#FAFAF8] transition-colors hover:bg-[#D97745]">
                            <i data-lucide="shopping-cart" class="h-3.5 w-3.5"></i>
                            <span>Chọn mua</span>
                        </a>
                    </div>
                </div>
            </div>`;
    }).join('');

    if (window.lucide) window.lucide.createIcons();
}

document.addEventListener('DOMContentLoaded', function() {
    fetch('/api/client/home', { headers: { 'Accept': 'application/json' } })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.data) {
                homeProductsCache.latest = data.data.latest_products;
                homeProductsCache.best_sellers = data.data.best_sellers;
            }
        })
        .catch(e => console.warn('Home API:', e));
});

// ==========================================
// HOME PAGE NEWS TABS FILTER
// ==========================================
let homeNewsCache = {};

function switchNewsTab(catId) {
    const grid = document.getElementById('homeNewsGrid');
    if (!grid) return;

    document.querySelectorAll('.news-tab-btn').forEach(btn => {
        btn.className = 'news-tab-btn px-3 py-1.5 rounded-md text-xs font-medium transition-colors text-[#737373] hover:text-[#171717] whitespace-nowrap';
    });
    const activeBtn = document.getElementById(catId === 'all' ? 'tabNewsAllBtn' : `tabNewsCat${catId}Btn`);
    if (activeBtn) {
        activeBtn.className = 'news-tab-btn px-3 py-1.5 rounded-md text-xs font-bold transition-colors bg-[#171717] text-[#FAFAF8] whitespace-nowrap';
    }

    if (homeNewsCache[catId]) {
        renderHomeNews(homeNewsCache[catId]);
        return;
    }

    grid.style.opacity = '0.5';

    const url = catId === 'all'
        ? '/api/client/news?per_page=4'
        : `/api/client/news?category=${catId}&per_page=4`;

    fetch(url, { headers: { 'Accept': 'application/json' } })
        .then(res => res.json())
        .then(json => {
            const posts = json.data?.data || json.data || [];
            homeNewsCache[catId] = posts;
            renderHomeNews(posts);
        })
        .catch(err => console.error('News filter error:', err))
        .finally(() => { grid.style.opacity = '1'; });
}

function renderHomeNews(posts) {
    const grid = document.getElementById('homeNewsGrid');
    if (!grid) return;

    if (!posts || posts.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full rounded-lg border border-[#E5E5E0] bg-white py-12 text-center">
                <p class="text-xs text-[#737373]">Không có bài viết nào thuộc danh mục này.</p>
            </div>
        `;
        return;
    }

    grid.innerHTML = posts.map(post => {
        const thumbHtml = post.thumbnail_url
            ? `<img src="${post.thumbnail_url}" alt="${post.title}" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">`
            : `<div class="flex h-full w-full items-center justify-center bg-[#F1F1EF]"><i data-lucide="newspaper" class="h-9 w-9 text-[#737373]/40"></i></div>`;

        const catName = post.category ? post.category.name : (post.category_name || '');
        const catBadge = catName
            ? `<span class="absolute left-3 top-3 rounded bg-[#171717] px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider text-[#FAFAF8]">${catName}</span>`
            : '';

        const authorName = (post.author ? post.author.name : null) || post.author_name || 'Veloce';
        const dateStr = post.created_at || '';
        const detailUrl = post.detail_url || `/blog/${post.slug || post.id}`;

        return `
            <article class="group flex flex-col">
                <a href="${detailUrl}" class="relative block aspect-[4/3] overflow-hidden rounded-lg border border-[#E5E5E0] bg-[#F1F1EF]">
                    ${thumbHtml}
                    ${catBadge}
                </a>
                <div class="pt-3.5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 text-[11px] font-medium text-[#737373]">
                            <span>${dateStr}</span>
                            <span>&bull;</span>
                            <span>${authorName}</span>
                        </div>
                        <h3 class="mt-1.5 line-clamp-2 text-sm font-bold leading-snug text-[#171717] transition-colors group-hover:text-[#D97745]">
                            <a href="${detailUrl}">${post.title}</a>
                        </h3>
                    </div>
                    <a href="${detailUrl}" class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-[#171717] transition-colors group-hover:text-[#D97745]">
                        <span>Đọc tiếp</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </article>
        `;
    }).join('');

    if (window.lucide) window.lucide.createIcons();
}
</script>
@endsection
