@extends('layouts.app')

@section('title', 'Tin nhắn của tôi - Veloce Store')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 sm:space-y-8">

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#737373]">
        <a href="{{ route('home') }}" class="hover:text-[#171717] transition-colors">Trang chủ</a>
        <span class="text-[#D4D4CE]">/</span>
        <span class="text-[#171717] font-medium">Tin nhắn của tôi</span>
    </nav>

    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E5E5E0] pb-5">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#737373]">Hỗ trợ khách hàng</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-[#171717]">Tin nhắn của tôi</h1>
            <p class="mt-1 text-xs sm:text-sm text-[#737373]">Xem lại các tin nhắn bạn đã gửi và phản hồi từ Veloce Store</p>
        </div>
        <a href="{{ route('contact') }}"
           class="inline-flex items-center gap-2 h-10 px-4 bg-[#171717] hover:bg-[#D97745] text-white rounded-md text-xs font-semibold transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Gửi tin nhắn mới</span>
        </a>
    </div>

    @if($contacts->isEmpty())
        <div class="bg-white rounded-lg border border-[#E5E5E0] py-16 px-6 flex flex-col items-center gap-3 text-center">
            <div class="w-14 h-14 rounded-full bg-[#F1F1EF] border border-[#E5E5E0] flex items-center justify-center text-[#737373]">
                <i data-lucide="mail" class="w-6 h-6"></i>
            </div>
            <p class="text-sm font-semibold text-[#171717]">Bạn chưa gửi tin nhắn liên hệ nào</p>
            <p class="text-xs text-[#737373]">Nếu có thắc mắc về sản phẩm hoặc đơn hàng, hãy gửi lời nhắn cho chúng tôi.</p>
            <a href="{{ route('contact') }}" class="mt-2 h-10 px-5 inline-flex items-center bg-[#171717] hover:bg-[#D97745] text-white rounded-md text-xs font-semibold transition-colors">
                Gửi liên hệ ngay
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($contacts as $contact)
            <div class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
                {{-- Header --}}
                <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3.5 bg-[#FAFAF8] border-b border-[#E5E5E0]">
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-semibold text-[#171717]">Gửi lúc {{ $contact->created_at->format('H:i, d/m/Y') }}</span>
                        @if($contact->phone)
                            <span class="text-xs text-[#737373]">• SĐT: {{ $contact->phone }}</span>
                        @endif
                    </div>
                    @if($contact->status === 'replied')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            Đã phản hồi
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-semibold bg-[#F1F1EF] text-[#D97745] border border-[#E5E5E0]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#D97745]"></span>
                            Đang chờ phản hồi
                        </span>
                    @endif
                </div>

                {{-- Body --}}
                <div class="p-5 space-y-4">
                    <div class="space-y-1.5">
                        <p class="text-xs font-semibold text-[#171717]">{{ auth()->user()->fullname ?? $contact->name }}</p>
                        <div class="bg-[#F1F1EF] border border-[#E5E5E0] rounded-md p-3.5 text-xs sm:text-sm text-[#171717] leading-relaxed">
                            {{ $contact->message }}
                        </div>
                    </div>

                    @if($contact->status === 'replied' && $contact->reply_message)
                        <div class="border-l-2 border-[#171717] pl-4 space-y-1.5">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-[#171717]">Phản hồi từ Veloce Store</span>
                                @if($contact->replied_at)
                                    <span class="text-[11px] text-[#737373]">• {{ $contact->replied_at->format('H:i, d/m/Y') }}</span>
                                @endif
                            </div>
                            <div class="bg-[#FAFAF8] border border-[#E5E5E0] rounded-md p-3.5 text-xs sm:text-sm text-[#171717] leading-relaxed">
                                {{ $contact->reply_message }}
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-[#737373]">
                            Chúng tôi đã nhận được tin nhắn và sẽ phản hồi bạn trong thời gian sớm nhất.
                        </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        @if($contacts->hasPages())
            <div class="pt-2">
                {{ $contacts->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
