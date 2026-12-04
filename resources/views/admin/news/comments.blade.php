@extends('layouts.admin')

@section('title', 'Quản lý Bình luận - Veloce Admin')
@section('page_title', 'Trang con 2: Quản lý Bình luận Bài viết')

@section('content')
<div class="space-y-5 text-[#171717]">
    <div class="flex flex-col gap-3 border-b border-[#EAEAE7] pb-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-[#171717]">Quản lý Bình luận Bài viết</h2>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.news.index') }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-[#EAEAE7] bg-[#FFFFFF] px-3.5 py-2 text-xs font-medium text-[#171717] transition-colors hover:border-[#D97745] hover:text-[#D97745]">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                <span>Danh sách bài viết</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-2 rounded-md border border-[#D97745] bg-[#FFFFFF] px-4 py-3 text-xs font-medium text-[#171717]">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0 text-[#D97745]"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Search Bar -->
    <div class="rounded-lg border border-[#EAEAE7] bg-[#FFFFFF] p-4">
        <form method="GET" action="{{ route('admin.news.comments') }}" class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#737373]">
                    <i data-lucide="search" class="h-4 w-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm theo nội dung, tên hoặc email người bình luận..."
                    class="w-full rounded-md border border-[#EAEAE7] bg-[#FAFAF8] py-2 pr-3.5 pl-9 text-xs text-[#171717] placeholder:text-[#737373] transition-colors focus:border-[#D97745] focus:bg-[#FFFFFF] focus:outline-none">
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-[#D97745] px-4 py-2 text-xs font-medium text-[#FFFFFF] transition-colors hover:bg-[#c56737]">
                Tìm kiếm
            </button>
        </form>
    </div>

    <!-- Comments List -->
    <div class="divide-y divide-[#EAEAE7] overflow-hidden rounded-lg border border-[#EAEAE7] bg-[#FFFFFF]">
        @forelse($comments as $comment)
            <div class="space-y-3.5 p-4 transition-colors hover:bg-[#FAFAF8] sm:p-5">
                <div class="flex flex-col justify-between gap-2 border-b border-[#EAEAE7] pb-3 sm:flex-row sm:items-center">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-medium text-[#171717]">{{ $comment->user_name ?? 'Khách' }}</span>
                        <span class="text-xs text-[#737373]">({{ $comment->user_email ?? 'Không có email' }})</span>
                        @if($comment->user && $comment->user->isAdmin())
                            <span class="rounded border border-[#171717] bg-[#171717] px-2 py-0.5 text-[11px] font-medium text-[#FFFFFF]">Quản trị viên</span>
                        @endif
                        @if($comment->parent_id)
                            <span class="rounded border border-[#EAEAE7] bg-[#FAFAF8] px-2 py-0.5 text-[11px] font-medium text-[#737373]">Phản hồi bình luận #{{ $comment->parent_id }}</span>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5 text-xs text-[#737373]">
                        <span>{{ $comment->created_at ? $comment->created_at->format('d/m/Y H:i:s') : '' }}</span>
                        @if($comment->is_active)
                            <span class="rounded border border-[#D97745]/40 bg-[#FAFAF8] px-2.5 py-0.5 text-[11px] font-medium text-[#D97745]">Đang hiển thị</span>
                        @else
                            <span class="rounded border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-0.5 text-[11px] font-medium text-[#737373]">Đã ẩn</span>
                        @endif
                    </div>
                </div>

                <div class="space-y-2">
                    <p class="text-xs font-medium text-[#737373]">
                        Bài viết:
                        <a href="{{ route('blog.show', $comment->post->slug ?? $comment->post_id) }}" target="_blank" class="font-medium text-[#D97745] hover:underline">
                            {{ $comment->post->title ?? 'Bài viết #' . $comment->post_id }}
                        </a>
                    </p>
                    <div class="rounded-md border border-[#EAEAE7] bg-[#FAFAF8] p-3.5 text-xs leading-relaxed text-[#171717]">
                        {{ $comment->content }}
                    </div>
                </div>

                <!-- Admin Action Buttons (Reply Form, Toggle Hide/Show, Delete) -->
                <div class="flex flex-col justify-between gap-3 pt-1 lg:flex-row lg:items-center">
                    <!-- Inline Reply Form -->
                    <form action="{{ route('admin.news.comments.reply', $comment->id) }}" method="POST" class="flex flex-1 flex-col gap-2 sm:flex-row sm:items-start sm:max-w-xl">
                        @csrf
                        <div class="relative flex-1">
                            <input type="text" name="reply_content" placeholder="Nhập câu trả lời của Admin..."
                                class="w-full rounded-md border border-[#EAEAE7] bg-[#FFFFFF] px-3 py-1.5 text-xs text-[#171717] placeholder:text-[#737373] transition-colors focus:border-[#D97745] focus:outline-none">
                            @error('reply_content') <p class="mt-1 text-[11px] text-[#D97745] sm:absolute">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-md bg-[#D97745] px-3 py-1.5 text-xs font-medium text-[#FFFFFF] transition-colors hover:bg-[#c56737]">
                            <i data-lucide="corner-down-right" class="h-3.5 w-3.5"></i>
                            <span>Trả lời</span>
                        </button>
                    </form>

                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Toggle Hide/Show Form -->
                        <form action="{{ route('admin.news.comments.toggle', $comment->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-md border px-3 py-1.5 text-xs font-medium transition-colors {{ $comment->is_active ? 'border-[#EAEAE7] bg-[#FFFFFF] text-[#171717] hover:border-[#D97745] hover:text-[#D97745]' : 'border-[#D97745] bg-[#FFFFFF] text-[#D97745] hover:bg-[#FAFAF8]' }}">
                                <i data-lucide="{{ $comment->is_active ? 'eye-off' : 'eye' }}" class="h-3.5 w-3.5"></i>
                                <span>{{ $comment->is_active ? 'Ẩn bình luận' : 'Hiển thị' }}</span>
                            </button>
                        </form>

                        <!-- Delete Comment Form -->
                        <form action="{{ route('admin.news.comments.destroy', $comment->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bình luận này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-md border border-[#EAEAE7] bg-[#FAFAF8] px-3 py-1.5 text-xs font-medium text-[#737373] transition-colors hover:border-[#171717] hover:bg-[#171717] hover:text-[#FFFFFF]">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                <span>Xóa</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-10 text-center text-xs text-[#737373]">Chưa có bình luận nào cho các bài viết.</div>
        @endforelse

        @if($comments->hasPages())
            <div class="border-t border-[#EAEAE7] bg-[#FAFAF8] px-4 py-3">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection