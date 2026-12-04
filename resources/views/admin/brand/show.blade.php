@extends('layouts.admin')

@section('title', 'Chi tiết Thương hiệu - Admin')
@section('page_title', 'Chi tiết Thương hiệu')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-16 h-16 shrink-0 flex items-center justify-center bg-white rounded-2xl border border-[#EAEAE7] shadow-sm p-2">
                @if($brand->logo)
                    <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}" class="w-full h-full object-contain">
                @else
                    <i data-lucide="tags" class="w-7 h-7 text-[#B5B5AE]"></i>
                @endif
            </div>
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#D97745] mb-1.5">Hồ sơ thương hiệu</p>
                <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#242424] truncate">{{ $brand->name }}</h2>
                <p class="text-xs text-[#858585] font-mono mt-1">Slug: {{ $brand->slug }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.brand.edit', $brand->id) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#D97745] hover:bg-[#BD6338] text-white rounded-xl text-sm font-semibold transition-colors shadow-sm shadow-[#D97745]/15">
                <i data-lucide="edit-3" class="w-4 h-4"></i> Chỉnh sửa
            </a>
            <a href="{{ route('admin.brand.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-[#F4F4F1] text-[#404040] border border-[#EAEAE7] rounded-xl text-sm font-semibold transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Danh sách
            </a>
        </div>
    </div>

    <!-- Product list of this brand -->
    <section class="bg-white rounded-2xl border border-[#EAEAE7] shadow-[0_8px_30px_rgba(0,0,0,0.035)] overflow-hidden">
        <div class="px-5 sm:px-6 py-5 border-b border-[#EAEAE7] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#A0A09A] mb-1">Danh mục liên kết</p>
                <h3 class="font-semibold text-[#242424] text-base">Sản phẩm thuộc thương hiệu {{ $brand->name }}</h3>
            </div>
            <span class="inline-flex items-center self-start sm:self-center px-3 py-1.5 rounded-full bg-[#FDF3ED] text-[#B85F36] text-xs font-semibold">
                {{ $brand->products->count() }} sản phẩm
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[650px]">
                <thead>
                    <tr class="bg-[#FAFAF8] border-b border-[#EAEAE7] text-[11px] font-semibold uppercase text-[#858585] tracking-[0.12em]">
                        <th class="py-3.5 px-6">Ảnh</th>
                        <th class="py-3.5 px-6">Tên sản phẩm</th>
                        <th class="py-3.5 px-6">Giá</th>
                        <th class="py-3.5 px-6">Tồn kho</th>
                        <th class="py-3.5 px-6 text-right">Chi tiết</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0F0ED] text-sm text-[#525252]">
                    @forelse($brand->products as $product)
                        <tr class="hover:bg-[#FAFAF8] transition-colors">
                            <td class="py-3.5 px-6">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-11 h-11 object-cover rounded-xl border border-[#EAEAE7] bg-[#FAFAF8]">
                                @else
                                    <div class="w-11 h-11 bg-[#F4F4F1] rounded-xl border border-[#EAEAE7] flex items-center justify-center text-[9px] font-medium text-[#A3A39D]">No img</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-6 font-semibold text-[#303030]">
                                <a href="{{ route('admin.products.show', $product->id) }}" class="hover:text-[#D97745] transition-colors">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td class="py-3.5 px-6 font-semibold text-[#303030] whitespace-nowrap">{{ format_price($product->final_price) }}</td>
                            <td class="py-3.5 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#F5F5F2] text-[#62625D] text-xs font-semibold">{{ $product->stock }}</span>
                            </td>
                            <td class="py-3.5 px-6 text-right">
                                <a href="{{ route('admin.products.show', $product->id) }}" class="inline-flex items-center gap-1 text-xs text-[#C66A3D] hover:text-[#A94F2B] font-semibold transition-colors">
                                    Xem chi tiết <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-14 px-6 text-center">
                                <div class="mx-auto w-12 h-12 rounded-2xl bg-[#FAFAF8] border border-[#EAEAE7] flex items-center justify-center text-[#A3A39D]">
                                    <i data-lucide="package-search" class="w-5 h-5"></i>
                                </div>
                                <p class="mt-3 text-sm font-semibold text-[#525252]">Chưa có sản phẩm nào</p>
                                <p class="mt-1 text-xs text-[#92928C]">Các sản phẩm thuộc thương hiệu này sẽ hiển thị tại đây.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
