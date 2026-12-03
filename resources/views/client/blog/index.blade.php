@extends('layouts.app')

@section('title', 'Tin tức & Blog Thời trang - Veloce Store')

@section('content')
<div class="max-w-7xl mx-auto space-y-8 sm:space-y-10">

    {{-- Editorial Header --}}
    <div class="border-b border-[#E5E5E0] pb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#D97745]">Veloce Journal</p>
            <h1 class="mt-1.5 text-2xl sm:text-4xl font-bold tracking-tight text-[#171717]">Tin tức &amp; Văn hóa Sneaker</h1>
            <p class="mt-2 max-w-xl text-xs sm:text-sm leading-relaxed text-[#737373]">
                Cập nhật xu hướng phối đồ, câu chuyện thiết kế và tin tức mới nhất từ thế giới giày thể thao.
            </p>
        </div>
        <div class="text-xs text-[#737373] font-medium shrink-0">
            <span class="font-bold text-[#171717]">{{ isset($posts) ? $posts->total() : 0 }}</span> bài viết
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 items-start">

        {{-- SIDEBAR (3 cols) --}}
        <aside class="lg:col-span-3 space-y-6 lg:sticky lg:top-24">

            {{-- Search --}}
            <div class="rounded-lg border border-[#E5E5E0] bg-white p-4 space-y-3">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[#171717]">Tìm kiếm bài viết</h3>
                <form action="{{ route('blog') }}" method="GET">
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#737373]"></i>
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Nhập từ khóa..."
                            class="w-full h-10 rounded-md border border-[#E5E5E0] bg-[#FAFAF8] pl-9 pr-3 text-xs text-[#171717] placeholder:text-[#737373] focus:border-[#171717] focus:bg-white focus:outline-none transition-colors">
                    </div>
                </form>
            </div>

            {{-- Categories --}}
            @if(isset($categories) && $categories->count() > 0)
                <div class="rounded-lg border border-[#E5E5E0] bg-white p-4 space-y-3">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-[#171717]">Chuyên mục</h3>
                    <ul class="space-y-1 text-xs">
                        <li>
                            <a href="{{ route('blog') }}"
                                class="flex items-center justify-between rounded-md px-3 py-2 transition-colors
                                {{ !request('category')
                                    ? 'bg-[#171717] font-semibold text-white'
                                    : 'text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]' }}">
                                <span>Tất cả bài viết</span>
                                @if(!request('category'))
                                    <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                @endif
                            </a>
                        </li>

                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('blog', ['category' => $cat->id]) }}"
                                    class="flex items-center justify-between rounded-md px-3 py-2 transition-colors
                                    {{ request('category') == $cat->id
                                        ? 'bg-[#171717] font-semibold text-white'
                                        : 'text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]' }}">
                                    <span class="truncate">{{ $cat->name }}</span>
                                    @if(request('category') == $cat->id)
                                        <i data-lucide="check" class="h-3.5 w-3.5 shrink-0"></i>
                                    @else
                                        <span class="ml-2 text-[11px] font-medium text-[#737373]">{{ $cat->posts_count }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Recent Posts --}}
            @if(isset($recentPosts) && $recentPosts->count() > 0)
                <div class="rounded-lg border border-[#E5E5E0] bg-white p-4 space-y-3">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-[#171717]">Đọc gần đây</h3>
                    <div class="divide-y divide-[#E5E5E0]">
                        @foreach($recentPosts as $rPost)
                            <a href="{{ route('blog.show', $rPost->slug) }}"
                                class="group flex items-start gap-3 py-3 first:pt-1 last:pb-1">
                                <div class="h-14 w-14 shrink-0 overflow-hidden rounded bg-[#F1F1EF] border border-[#E5E5E0]">
                                    @if($rPost->thumbnail)
                                        <img src="{{ asset($rPost->thumbnail) }}" alt="{{ $rPost->title }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-[#737373]">
                                            <i data-lucide="newspaper" class="h-4 w-4"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h4 class="line-clamp-2 text-xs font-semibold leading-snug text-[#171717] transition-colors group-hover:text-[#D97745]">
                                        {{ $rPost->title }}
                                    </h4>
                                    <p class="mt-1 text-[11px] text-[#737373]">
                                        {{ $rPost->created_at ? $rPost->created_at->format('d/m/Y') : '' }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </aside>

        {{-- MAIN EDITORIAL LIST (9 cols) --}}
        <div class="lg:col-span-9 space-y-8">
            @if(isset($posts) && $posts->count() > 0)
                @php
                    $showFeatured = $posts->count() >= 3 && $posts->currentPage() === 1;
                    $featuredPost = $showFeatured ? $posts->first() : null;
                    $gridPosts = $showFeatured ? $posts->slice(1) : $posts;
                @endphp

                {{-- Featured Lead Story (khi có từ 3 bài trở lên ở trang 1) --}}
                @if($featuredPost)
                <article class="group grid grid-cols-1 md:grid-cols-12 rounded-lg border border-[#E5E5E0] bg-white overflow-hidden hover:border-[#171717] transition-colors">
                    <a href="{{ route('blog.show', $featuredPost->slug) }}" class="block md:col-span-6 relative w-full h-56 sm:h-64 md:h-[270px] overflow-hidden bg-white border-b md:border-b-0 md:border-r border-[#E5E5E0]">
                        @if($featuredPost->thumbnail)
                            <img src="{{ asset($featuredPost->thumbnail) }}" alt="{{ $featuredPost->title }}" class="h-full w-full object-contain p-4 transition-transform duration-500 group-hover:scale-[1.03]">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-[#F1F1EF] text-[#737373]">
                                <i data-lucide="newspaper" class="h-12 w-12"></i>
                            </div>
                        @endif
                    </a>

                    <div class="md:col-span-6 p-5 sm:p-6 flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                @if($featuredPost->category)
                                    <span class="font-semibold uppercase tracking-wider text-[#D97745]">
                                        {{ $featuredPost->category->name }}
                                    </span>
                                    <span class="text-[#D4D4CE]">•</span>
                                @endif
                                <span class="text-[#737373]">{{ $featuredPost->created_at ? $featuredPost->created_at->format('d/m/Y') : 'N/A' }}</span>
                                <span class="text-[#D4D4CE]">•</span>
                                <span class="text-[#737373]">{{ number_format($featuredPost->views) }} lượt xem</span>
                            </div>

                            <h2 class="text-xl sm:text-2xl font-bold leading-snug text-[#171717] group-hover:text-[#D97745] transition-colors">
                                <a href="{{ route('blog.show', $featuredPost->slug) }}">{{ $featuredPost->title }}</a>
                            </h2>

                            <p class="line-clamp-3 text-xs sm:text-sm leading-relaxed text-[#737373]">
                                {{ Str::limit(strip_tags($featuredPost->content), 170) }}
                            </p>
                        </div>

                        <div>
                            <a href="{{ route('blog.show', $featuredPost->slug) }}"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#171717] hover:text-[#D97745] transition-colors">
                                <span>Đọc bài viết</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                    </div>
                </article>
                @endif

                {{-- Editorial Grid --}}
                @if($gridPosts->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($gridPosts as $post)
                            <article class="group flex flex-col overflow-hidden rounded-lg border border-[#E5E5E0] bg-white hover:border-[#171717] transition-colors">
                                <a href="{{ route('blog.show', $post->slug) }}" class="block relative w-full h-52 sm:h-56 overflow-hidden bg-white border-b border-[#E5E5E0]">
                                    @if($post->thumbnail)
                                        <img src="{{ asset($post->thumbnail) }}" alt="{{ $post->title }}" class="h-full w-full object-contain p-4 transition-transform duration-500 group-hover:scale-[1.03]">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center bg-[#F1F1EF] text-[#737373]">
                                            <i data-lucide="newspaper" class="h-10 w-10"></i>
                                        </div>
                                    @endif
                                </a>

                                <div class="flex flex-1 flex-col p-5 space-y-3">
                                    <div class="flex flex-wrap items-center gap-2 text-[11px] text-[#737373]">
                                        @if($post->category)
                                            <span class="font-semibold uppercase tracking-wider text-[#D97745]">
                                                {{ $post->category->name }}
                                            </span>
                                            <span class="text-[#D4D4CE]">•</span>
                                        @endif
                                        <span>{{ $post->created_at ? $post->created_at->format('d/m/Y') : 'N/A' }}</span>
                                        <span class="text-[#D4D4CE]">•</span>
                                        <span>{{ number_format($post->views) }} xem</span>
                                    </div>

                                    <h3 class="line-clamp-2 text-base font-bold leading-snug text-[#171717] group-hover:text-[#D97745] transition-colors">
                                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h3>

                                    <p class="line-clamp-3 text-xs sm:text-sm leading-relaxed text-[#737373]">
                                        {{ Str::limit(strip_tags($post->content), 130) }}
                                    </p>

                                    <div class="mt-auto pt-2">
                                        <a href="{{ route('blog.show', $post->slug) }}"
                                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#171717] hover:text-[#D97745] transition-colors">
                                            <span>Đọc tiếp</span>
                                            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                {{-- Pagination --}}
                @if($posts->hasPages())
                    <div class="pt-4">
                        {{ $posts->links() }}
                    </div>
                @endif

            @else
                <div class="rounded-lg border border-[#E5E5E0] bg-white px-6 py-16 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full border border-[#E5E5E0] bg-[#F1F1EF] text-[#171717]">
                        <i data-lucide="newspaper" class="h-6 w-6"></i>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-[#171717]">Chưa có bài viết nào</h3>
                    <p class="mx-auto mt-1.5 max-w-sm text-xs sm:text-sm leading-relaxed text-[#737373]">
                        Hiện tại chưa có bài viết phù hợp. Vui lòng thử lại với từ khóa khác.
                    </p>
                    @if(request()->anyFilled(['q', 'category']))
                        <a href="{{ route('blog') }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-md bg-[#171717] hover:bg-[#D97745] px-5 py-2.5 text-xs font-semibold text-white transition-colors">
                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                            <span>Xóa bộ lọc</span>
                        </a>
                    @endif
                </div>
            @endif
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const apiUrl = '/api/client/news' + (urlParams.toString() ? '?' + urlParams.toString() : '');

    fetch(apiUrl, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        console.log('[API Client News List]', data);
    })
    .catch(err => {
        console.warn('Lỗi API Tin tức:', err);
    });
});
</script>
@endsection
