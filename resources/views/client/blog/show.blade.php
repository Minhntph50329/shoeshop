@extends('layouts.app')

@section('title', $post->title . ' - Veloce Journal')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 overflow-hidden text-xs text-[#737373]">
        <a href="{{ route('home') }}" class="shrink-0 transition-colors hover:text-[#171717]">Trang chủ</a>
        <span class="text-[#D4D4CE]">/</span>
        <a href="{{ route('blog') }}" class="shrink-0 transition-colors hover:text-[#171717]">Tin tức</a>
        <span class="text-[#D4D4CE]">/</span>
        <span class="truncate font-medium text-[#171717]">{{ $post->title }}</span>
    </nav>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="flex items-center gap-2.5 rounded-md border border-emerald-200 bg-emerald-50 p-3.5 text-xs sm:text-sm text-emerald-700">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0 text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-2.5 rounded-md border border-[#D97745]/40 bg-[#D97745]/10 p-3.5 text-xs sm:text-sm text-[#171717]">
            <i data-lucide="alert-circle" class="h-4 w-4 shrink-0 text-[#D97745]"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 items-start">

        {{-- MAIN ARTICLE & COMMENTS (9 cols) --}}
        <main class="space-y-8 lg:col-span-9">

            <article class="overflow-hidden rounded-lg border border-[#E5E5E0] bg-white">
                {{-- Header --}}
                <div class="p-5 sm:p-8 lg:p-10 space-y-4">
                    @if($post->category)
                        <a href="{{ route('blog', ['category' => $post->category->id]) }}"
                           class="inline-block text-[11px] font-semibold uppercase tracking-[0.16em] text-[#D97745] hover:underline">
                            {{ $post->category->name }}
                        </a>
                    @endif

                    <h1 class="text-2xl font-bold leading-tight tracking-tight text-[#171717] sm:text-3xl lg:text-4xl">
                        {{ $post->title }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-[#E5E5E0] pt-4 text-xs text-[#737373]">
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="user" class="h-3.5 w-3.5 text-[#171717]"></i>
                            <span class="font-medium text-[#171717]">{{ $post->author->fullname ?? 'Admin Veloce' }}</span>
                        </span>
                        <span class="text-[#D4D4CE]">•</span>
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                            <span>{{ $post->created_at ? $post->created_at->format('d/m/Y H:i') : '' }}</span>
                        </span>
                        <span class="text-[#D4D4CE]">•</span>
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                            <span>{{ number_format($post->views) }} lượt xem</span>
                        </span>
                    </div>
                </div>

                {{-- Featured Image --}}
                @if($post->thumbnail)
                    <div class="border-y border-[#E5E5E0] bg-[#F1F1EF]">
                        <img src="{{ asset($post->thumbnail) }}" alt="{{ $post->title }}" class="max-h-[440px] w-full object-contain p-4 mx-auto">
                    </div>
                @endif

                {{-- Content --}}
                <div class="p-5 sm:p-8 lg:p-10">
                    <div class="max-w-3xl text-sm sm:text-base leading-8 text-[#171717]">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                </div>
            </article>

            {{-- COMMENTS --}}
            <section class="rounded-lg border border-[#E5E5E0] bg-white p-5 sm:p-8 space-y-6">
                <div class="flex items-center justify-between border-b border-[#E5E5E0] pb-4">
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-[#171717]">Bình luận</h3>
                        <p class="text-xs text-[#737373] mt-0.5">{{ $comments->count() }} bình luận</p>
                    </div>
                </div>

                <div class="divide-y divide-[#E5E5E0]">
                    @forelse($comments as $comment)
                        <div class="py-5 first:pt-1">
                            <div class="flex items-start gap-3 sm:gap-4">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#E5E5E0] bg-[#F1F1EF] text-xs font-bold text-[#171717]">
                                    {{ strtoupper(substr($comment->user_name ?? 'U', 0, 1)) }}
                                </div>

                                <div class="min-w-0 flex-1 space-y-2">
                                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                        <h4 class="flex flex-wrap items-center gap-2 text-xs sm:text-sm font-semibold text-[#171717]">
                                            <span>{{ $comment->user_name ?? 'Khách vãng lai' }}</span>
                                            @if($comment->user && $comment->user->isAdmin())
                                                <span class="rounded bg-[#171717] px-1.5 py-0.5 text-[10px] font-semibold text-white">QTV</span>
                                            @endif
                                        </h4>
                                        <span class="text-[11px] text-[#737373]">
                                            {{ $comment->created_at ? $comment->created_at->diffForHumans() : '' }}
                                        </span>
                                    </div>

                                    <div class="rounded-md bg-[#F1F1EF] px-4 py-3">
                                        <p class="text-xs sm:text-sm leading-relaxed text-[#171717]">
                                            {{ $comment->content }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            @if($comment->replies && $comment->replies->count() > 0)
                                <div class="ml-5 mt-4 space-y-3 border-l-2 border-[#171717] pl-4 sm:ml-12">
                                    @foreach($comment->replies as $reply)
                                        <div class="flex items-start gap-3 rounded-md border border-[#E5E5E0] bg-[#FAFAF8] p-3.5">
                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#171717] text-[11px] font-bold text-white">
                                                {{ strtoupper(substr($reply->user_name ?? 'A', 0, 1)) }}
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                                    <h5 class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-[#171717]">
                                                        <span>{{ $reply->user_name }}</span>
                                                        @if($reply->user && $reply->user->isAdmin())
                                                            <span class="rounded bg-[#171717] px-1.5 py-0.5 text-[9px] text-white">QTV</span>
                                                        @endif
                                                    </h5>
                                                    <span class="text-[10px] text-[#737373]">
                                                        {{ $reply->created_at ? $reply->created_at->diffForHumans() : '' }}
                                                    </span>
                                                </div>
                                                <p class="mt-1.5 text-xs leading-relaxed text-[#171717]">
                                                    {{ $reply->content }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <p class="text-xs sm:text-sm text-[#737373]">Chưa có bình luận nào cho bài viết này. Hãy là người đầu tiên chia sẻ cảm nhận!</p>
                        </div>
                    @endforelse
                </div>

                @if($post->alow_comments)
                    <div class="border-t border-[#E5E5E0] pt-6 space-y-4">
                        <div>
                            <h4 class="text-sm font-bold text-[#171717]">Viết bình luận của bạn</h4>
                            <p class="mt-0.5 text-xs text-[#737373]">Chia sẻ ý kiến của bạn về bài viết này.</p>
                        </div>

                        <form action="{{ route('blog.comment.store', $post->id) }}" method="POST" novalidate class="space-y-4">
                            @csrf

                            @if(!Auth::check())
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold text-[#171717]">Họ và tên <span class="text-[#D97745]">*</span></label>
                                        <input type="text" name="user_name" value="{{ old('user_name') }}" placeholder="Nguyễn Văn A"
                                            class="w-full h-11 rounded-md border border-[#E5E5E0] bg-white px-3.5 text-xs sm:text-sm text-[#171717] focus:border-[#171717] focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold text-[#171717]">Email <span class="text-[#D97745]">*</span></label>
                                        <input type="email" name="user_email" value="{{ old('user_email') }}" placeholder="email@example.com"
                                            class="w-full h-11 rounded-md border border-[#E5E5E0] bg-white px-3.5 text-xs sm:text-sm text-[#171717] focus:border-[#171717] focus:outline-none">
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center gap-2.5 rounded-md border border-[#E5E5E0] bg-[#F1F1EF] px-4 py-3 text-xs text-[#737373]">
                                    <i data-lucide="user" class="h-4 w-4 text-[#171717] shrink-0"></i>
                                    <div class="min-w-0">
                                        Đang bình luận dưới tên:
                                        <span class="font-semibold text-[#171717]">{{ Auth::user()->fullname }}</span>
                                        <span>({{ Auth::user()->email }})</span>
                                    </div>
                                </div>
                            @endif

                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#171717]">Nội dung bình luận <span class="text-[#D97745]">*</span></label>
                                <textarea name="content" rows="4" placeholder="Nhập nội dung bình luận tại đây..."
                                    class="w-full resize-none rounded-md border border-[#E5E5E0] bg-white px-3.5 py-3 text-xs sm:text-sm leading-relaxed text-[#171717] focus:border-[#171717] focus:outline-none"></textarea>
                            </div>

                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-md bg-[#171717] hover:bg-[#D97745] h-11 px-6 text-xs sm:text-sm font-semibold text-white transition-colors">
                                <i data-lucide="send" class="h-3.5 w-3.5"></i>
                                <span>Gửi bình luận</span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="mt-4 flex items-center justify-center gap-2 rounded-md border border-[#E5E5E0] bg-[#F1F1EF] px-4 py-4 text-xs text-[#737373]">
                        <i data-lucide="message-square-off" class="h-4 w-4"></i>
                        <span>Bài viết này đã tắt tính năng bình luận.</span>
                    </div>
                @endif
            </section>

        </main>

        {{-- SIDEBAR (3 cols) --}}
        <aside class="lg:col-span-3 space-y-6 lg:sticky lg:top-24">

            @if(isset($categories) && $categories->count() > 0)
                <div class="rounded-lg border border-[#E5E5E0] bg-white p-4 space-y-3">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-[#171717]">Danh mục tin tức</h3>
                    <ul class="space-y-1 text-xs">
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('blog', ['category' => $cat->id]) }}"
                                    class="flex items-center justify-between rounded-md px-3 py-2 transition-colors
                                    {{ $post->category_id == $cat->id
                                        ? 'bg-[#171717] font-semibold text-white'
                                        : 'text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717]' }}">
                                    <span class="truncate">{{ $cat->name }}</span>
                                    @if($post->category_id == $cat->id)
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

            @if(isset($recentPosts) && $recentPosts->count() > 0)
                <div class="rounded-lg border border-[#E5E5E0] bg-white p-4 space-y-3">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-[#171717]">Bài viết liên quan</h3>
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

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const postSlug = '{{ $post->slug }}' || '{{ $post->id }}';
    fetch(`/api/client/news/${postSlug}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        console.log('[API Client News Detail]', data);
    })
    .catch(err => {
        console.warn('Lỗi API Chi tiết tin tức:', err);
    });
});
</script>
@endsection
