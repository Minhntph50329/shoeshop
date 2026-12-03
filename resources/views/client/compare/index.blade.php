@extends('layouts.app')

@section('title', 'So sánh sản phẩm - Veloce Store')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#737373]">
        <a href="{{ route('home') }}" class="shrink-0 transition-colors hover:text-[#171717]">Trang chủ</a>
        <span class="text-[#D4D4CE]">/</span>
        <span class="truncate font-medium text-[#171717]">So sánh sản phẩm</span>
    </nav>

    {{-- Header --}}
    <div class="flex flex-col gap-4 border-b border-[#E5E5E0] pb-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#D97745]">Veloce Compare</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-[#171717]">So sánh sản phẩm</h1>
            <p class="mt-1 text-xs sm:text-sm text-[#737373]">
                Đối chiếu thông số, giá bán, phân loại size và màu sắc để chọn đôi giày phù hợp nhất.
            </p>
        </div>

        <a href="{{ route('shop') }}" class="inline-flex h-10 items-center justify-center gap-2 rounded-md border border-[#171717] bg-white px-4 text-xs font-semibold text-[#171717] transition-colors hover:bg-[#171717] hover:text-white shrink-0">
            <i data-lucide="plus" class="h-4 w-4"></i>
            <span>Thêm sản phẩm</span>
        </a>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-md border border-[#D97745]/40 bg-[#D97745]/10 px-4 py-3 text-xs sm:text-sm font-medium text-[#171717]">
            {{ session('error') }}
        </div>
    @endif
    @if(session('info'))
        <div class="rounded-md border border-[#E5E5E0] bg-[#F1F1EF] px-4 py-3 text-xs sm:text-sm font-medium text-[#171717]">
            {{ session('info') }}
        </div>
    @endif
    @if(session('warning'))
        <div class="rounded-md border border-[#D97745]/40 bg-[#D97745]/10 px-4 py-3 text-xs sm:text-sm font-medium text-[#171717]">
            {{ session('warning') }}
        </div>
    @endif

    @if($products->count() > 0)
        @php
            $hasMultiple  = $products->count() > 1;
            $diffBrand    = $hasMultiple && $products->pluck('brand_name')->unique()->count() > 1;
            $diffPrice    = $hasMultiple && $products->pluck('price')->unique()->count() > 1;
            $minPrice     = $products->min('price');
            $diffSize     = $hasMultiple && $products->pluck('size')->unique()->count() > 1;
            $diffColor    = $hasMultiple && $products->pluck('color')->unique()->count() > 1;
            $diffMaterial = $hasMultiple && $products->pluck('material')->unique()->count() > 1;
            $diffStock    = $hasMultiple && $products->map(fn($p) => $p->stock > 0)->unique()->count() > 1;
        @endphp

        @if($hasMultiple)
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#737373]">
                <span class="inline-flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-[#D97745]"></span>
                    <span>Các tiêu chí có điểm khác biệt giữa sản phẩm được đánh dấu màu cam đất.</span>
                </span>
                <span class="sm:hidden inline-flex items-center gap-1 text-[11px] font-medium">
                    <i data-lucide="arrow-left-right" class="h-3 w-3"></i> Vuốt ngang để xem đầy đủ
                </span>
            </div>
        @else
            <p class="sm:hidden flex items-center gap-1.5 text-[11px] font-medium text-[#737373]">
                <i data-lucide="arrow-left-right" class="h-3 w-3"></i> Vuốt ngang để xem đầy đủ
            </p>
        @endif

        <div class="overflow-hidden rounded-lg border border-[#E5E5E0] bg-white">
            <div class="compare-table-wrap overflow-x-auto overscroll-x-contain">
                <table class="w-full min-w-[640px] border-separate border-spacing-0 text-xs sm:min-w-[780px] sm:text-sm">
                    <thead>
                        <tr>
                            <th class="sticky left-0 z-20 w-[115px] min-w-[115px] border-b border-r border-[#E5E5E0] bg-[#FAFAF8] p-3 text-left text-[10px] font-semibold uppercase tracking-[0.12em] text-[#737373] sm:w-[180px] sm:min-w-[180px] sm:p-4 align-bottom">
                                Tiêu chí so sánh
                            </th>
                            @foreach($products as $item)
                                <th class="w-[175px] min-w-[175px] border-b border-r last:border-r-0 border-[#E5E5E0] p-3 align-top text-left sm:w-[220px] sm:min-w-[220px] sm:p-4">
                                    <div class="relative flex h-full flex-col justify-between space-y-3">
                                        {{-- Nút xóa theo key phân loại --}}
                                        <form action="{{ route('compare.remove', $item->key) }}" method="POST" class="absolute right-1.5 top-1.5 z-10">
                                            @csrf
                                            <button type="submit" aria-label="Xóa sản phẩm" title="Xóa khỏi so sánh"
                                                class="flex h-7 w-7 items-center justify-center rounded-full border border-[#E5E5E0] bg-white text-[#737373] transition-colors hover:border-[#171717] hover:bg-[#171717] hover:text-white">
                                                <i data-lucide="x" class="h-3.5 w-3.5"></i>
                                            </button>
                                        </form>

                                        <div class="space-y-2.5">
                                            <a href="{{ route('products.show', $item->slug) }}" class="block aspect-[4/3] w-full overflow-hidden rounded-md border border-[#E5E5E0] bg-[#F1F1EF]">
                                                @if($item->image)
                                                    <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="h-full w-full object-contain p-2.5 transition-transform duration-300 hover:scale-105">
                                                @else
                                                    <div class="flex h-full w-full items-center justify-center text-xs text-[#737373]">Không có ảnh</div>
                                                @endif
                                            </a>

                                            <a href="{{ route('products.show', $item->slug) }}" class="block line-clamp-2 text-xs sm:text-sm font-semibold leading-snug text-[#171717] transition-colors hover:text-[#D97745]">
                                                {{ $item->name }}
                                            </a>

                                            @if($item->variant_label)
                                                <span class="inline-block rounded bg-[#F1F1EF] px-2 py-0.5 text-[11px] font-medium text-[#171717]">
                                                    {{ $item->variant_label }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </th>
                            @endforeach

                            {{-- Fill empty columns up to 4 --}}
                            @for($i = $products->count(); $i < 4; $i++)
                                <th class="w-[175px] min-w-[175px] border-b border-r last:border-r-0 border-[#E5E5E0] p-3 sm:w-[220px] sm:min-w-[220px] sm:p-4 align-middle">
                                    <a href="{{ route('shop') }}" class="flex h-full min-h-[160px] flex-col items-center justify-center rounded-md border border-dashed border-[#E5E5E0] bg-[#FAFAF8] text-[#737373] transition-colors hover:border-[#171717] hover:text-[#171717]">
                                        <i data-lucide="plus" class="mb-1.5 h-5 w-5"></i>
                                        <span class="text-xs font-medium">Thêm sản phẩm</span>
                                    </a>
                                </th>
                            @endfor
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E5E5E0]">
                        {{-- Thương hiệu --}}
                        <tr class="{{ $diffBrand ? 'bg-[#D97745]/[0.04]' : '' }}">
                            <td class="sticky left-0 z-10 border-b border-r border-[#E5E5E0] bg-[#FAFAF8] p-3 text-xs font-semibold text-[#171717] sm:p-4 sm:text-sm">
                                <span class="flex items-center gap-1.5">
                                    @if($diffBrand)<span class="h-1.5 w-1.5 rounded-full bg-[#D97745] shrink-0"></span>@endif
                                    Thương hiệu
                                </span>
                            </td>
                            @foreach($products as $item)
                                <td class="border-b border-r last:border-r-0 border-[#E5E5E0] p-3 text-xs font-medium text-[#171717] sm:p-4 sm:text-sm">{{ $item->brand_name }}</td>
                            @endforeach
                            @for($i = $products->count(); $i < 4; $i++) <td class="border-b border-r last:border-r-0 border-[#E5E5E0]"></td> @endfor
                        </tr>

                        {{-- Giá bán --}}
                        <tr class="{{ $diffPrice ? 'bg-[#D97745]/[0.04]' : '' }}">
                            <td class="sticky left-0 z-10 border-b border-r border-[#E5E5E0] bg-[#FAFAF8] p-3 text-xs font-semibold text-[#171717] sm:p-4 sm:text-sm">
                                <span class="flex items-center gap-1.5">
                                    @if($diffPrice)<span class="h-1.5 w-1.5 rounded-full bg-[#D97745] shrink-0"></span>@endif
                                    Giá bán
                                </span>
                            </td>
                            @foreach($products as $item)
                                <td class="border-b border-r last:border-r-0 border-[#E5E5E0] p-3 sm:p-4">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="text-sm sm:text-base font-bold {{ ($diffPrice && $item->price == $minPrice) ? 'text-[#D97745]' : 'text-[#171717]' }}">
                                            {{ format_price($item->price) }}
                                        </span>
                                        @if($diffPrice && $item->price == $minPrice)
                                            <span class="rounded bg-[#D97745]/10 px-1.5 py-0.5 text-[10px] font-semibold text-[#D97745]">Tốt nhất</span>
                                        @endif
                                    </div>
                                    @if($item->discount > 0 && $item->original_price > $item->price)
                                        <div class="text-xs text-[#737373] line-through mt-0.5">{{ format_price($item->original_price) }}</div>
                                    @endif
                                </td>
                            @endforeach
                            @for($i = $products->count(); $i < 4; $i++) <td class="border-b border-r last:border-r-0 border-[#E5E5E0]"></td> @endfor
                        </tr>

                        {{-- Kích thước --}}
                        <tr class="{{ $diffSize ? 'bg-[#D97745]/[0.04]' : '' }}">
                            <td class="sticky left-0 z-10 border-b border-r border-[#E5E5E0] bg-[#FAFAF8] p-3 text-xs font-semibold text-[#171717] sm:p-4 sm:text-sm">
                                <span class="flex items-center gap-1.5">
                                    @if($diffSize)<span class="h-1.5 w-1.5 rounded-full bg-[#D97745] shrink-0"></span>@endif
                                    Kích thước
                                </span>
                            </td>
                            @foreach($products as $item)
                                <td class="border-b border-r last:border-r-0 border-[#E5E5E0] p-3 text-xs font-semibold text-[#171717] sm:p-4 sm:text-sm">
                                    @if($item->size !== '—')
                                        <span class="inline-flex items-center rounded border border-[#E5E5E0] bg-[#F1F1EF] px-2.5 py-1 text-xs font-semibold text-[#171717]">
                                            {{ $item->size }}
                                        </span>
                                    @else
                                        <span class="text-[#737373]">—</span>
                                    @endif
                                </td>
                            @endforeach
                            @for($i = $products->count(); $i < 4; $i++) <td class="border-b border-r last:border-r-0 border-[#E5E5E0]"></td> @endfor
                        </tr>

                        {{-- Màu sắc --}}
                        <tr class="{{ $diffColor ? 'bg-[#D97745]/[0.04]' : '' }}">
                            <td class="sticky left-0 z-10 border-b border-r border-[#E5E5E0] bg-[#FAFAF8] p-3 text-xs font-semibold text-[#171717] sm:p-4 sm:text-sm">
                                <span class="flex items-center gap-1.5">
                                    @if($diffColor)<span class="h-1.5 w-1.5 rounded-full bg-[#D97745] shrink-0"></span>@endif
                                    Màu sắc
                                </span>
                            </td>
                            @foreach($products as $item)
                                <td class="border-b border-r last:border-r-0 border-[#E5E5E0] p-3 text-xs font-medium text-[#171717] sm:p-4 sm:text-sm">
                                    @if($item->color !== '—')
                                        <span class="inline-flex items-center rounded bg-[#F1F1EF] px-2.5 py-1 text-xs font-semibold text-[#171717]">
                                            {{ $item->color }}
                                        </span>
                                    @else
                                        <span class="text-[#737373]">—</span>
                                    @endif
                                </td>
                            @endforeach
                            @for($i = $products->count(); $i < 4; $i++) <td class="border-b border-r last:border-r-0 border-[#E5E5E0]"></td> @endfor
                        </tr>

                        {{-- Chất liệu --}}
                        <tr class="{{ $diffMaterial ? 'bg-[#D97745]/[0.04]' : '' }}">
                            <td class="sticky left-0 z-10 border-b border-r border-[#E5E5E0] bg-[#FAFAF8] p-3 text-xs font-semibold text-[#171717] sm:p-4 sm:text-sm">
                                <span class="flex items-center gap-1.5">
                                    @if($diffMaterial)<span class="h-1.5 w-1.5 rounded-full bg-[#D97745] shrink-0"></span>@endif
                                    Chất liệu
                                </span>
                            </td>
                            @foreach($products as $item)
                                <td class="border-b border-r last:border-r-0 border-[#E5E5E0] p-3 text-xs leading-snug text-[#737373] sm:p-4 sm:text-sm">{{ $item->material }}</td>
                            @endforeach
                            @for($i = $products->count(); $i < 4; $i++) <td class="border-b border-r last:border-r-0 border-[#E5E5E0]"></td> @endfor
                        </tr>

                        {{-- Tình trạng --}}
                        <tr class="{{ $diffStock ? 'bg-[#D97745]/[0.04]' : '' }}">
                            <td class="sticky left-0 z-10 border-b border-r border-[#E5E5E0] bg-[#FAFAF8] p-3 text-xs font-semibold text-[#171717] sm:p-4 sm:text-sm">
                                <span class="flex items-center gap-1.5">
                                    @if($diffStock)<span class="h-1.5 w-1.5 rounded-full bg-[#D97745] shrink-0"></span>@endif
                                    Tình trạng
                                </span>
                            </td>
                            @foreach($products as $item)
                                <td class="border-b border-r last:border-r-0 border-[#E5E5E0] p-3 sm:p-4">
                                    @if($item->stock > 0)
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                            Còn hàng ({{ $item->stock }})
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#D97745]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#D97745]"></span>
                                            Hết hàng
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                            @for($i = $products->count(); $i < 4; $i++) <td class="border-b border-r last:border-r-0 border-[#E5E5E0]"></td> @endfor
                        </tr>

                        {{-- Hành động --}}
                        <tr>
                            <td class="sticky left-0 z-10 border-r border-[#E5E5E0] bg-[#FAFAF8] p-3 sm:p-4"></td>
                            @foreach($products as $item)
                                <td class="border-r last:border-r-0 border-[#E5E5E0] p-3 sm:p-4">
                                    <a href="{{ route('products.show', $item->slug) }}" class="flex h-10 w-full items-center justify-center gap-1.5 rounded-md bg-[#171717] hover:bg-[#D97745] px-3 text-xs font-semibold text-white transition-colors">
                                        <i data-lucide="shopping-bag" class="h-3.5 w-3.5"></i>
                                        <span>Xem chi tiết</span>
                                    </a>
                                </td>
                            @endforeach
                            @for($i = $products->count(); $i < 4; $i++) <td class="border-r last:border-r-0 border-[#E5E5E0]"></td> @endfor
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @else
        {{-- Empty State --}}
        <div class="rounded-lg border border-[#E5E5E0] bg-white flex flex-col items-center justify-center px-6 py-16 text-center max-w-lg mx-auto">
            <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full border border-[#E5E5E0] bg-[#F1F1EF] text-[#171717]">
                <i data-lucide="bar-chart-2" class="h-6 w-6"></i>
            </div>
            <h3 class="mb-2 text-lg font-bold text-[#171717]">Chưa có sản phẩm để so sánh</h3>
            <p class="mb-6 text-xs sm:text-sm leading-relaxed text-[#737373]">
                Hãy truy cập cửa hàng, chọn một mẫu giày và nhấn nút <strong class="text-[#171717]">So sánh</strong> (tối đa 4 sản phẩm) để đối chiếu thông số và giá bán.
            </p>
            <a href="{{ route('shop') }}" class="inline-flex h-11 items-center justify-center rounded-md bg-[#171717] hover:bg-[#D97745] px-6 text-xs sm:text-sm font-semibold text-white transition-colors">
                Đến cửa hàng ngay
            </a>
        </div>
    @endif
</div>

<style>
    .compare-table-wrap {
        scrollbar-width: thin;
        scrollbar-color: #D4D4CE transparent;
        -webkit-overflow-scrolling: touch;
    }

    .compare-table-wrap::-webkit-scrollbar {
        height: 5px;
    }

    .compare-table-wrap::-webkit-scrollbar-track {
        background: transparent;
    }

    .compare-table-wrap::-webkit-scrollbar-thumb {
        border-radius: 9999px;
        background: #D4D4CE;
    }

    @media (max-width: 640px) {
        .compare-table-wrap table {
            table-layout: fixed;
        }

        .compare-table-wrap th,
        .compare-table-wrap td {
            overflow-wrap: anywhere;
        }
    }
</style>
@endsection
