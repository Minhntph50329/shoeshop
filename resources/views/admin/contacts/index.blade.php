@extends('layouts.admin')

@section('title', 'Quản lý Liên hệ khách hàng - Veloce')
@section('page_title', 'Quản lý Liên hệ')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">
    {{-- Page heading --}}
    <div class="flex flex-col gap-2 border-b border-[#EAEAE7] pb-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#D97745]">Chăm sóc khách hàng</p>
            <h2 class="mt-1 text-lg font-semibold tracking-tight text-[#171717]">Liên hệ & Đóng góp ý kiến</h2>
            <p class="mt-1 text-sm leading-5 text-[#737373]">Theo dõi tin nhắn và phản hồi từ khách hàng của Veloce.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-start gap-3 rounded-lg border border-[#EAEAE7] border-l-4 border-l-emerald-600 bg-white p-4 text-sm text-[#171717]">
            <i data-lucide="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Filters --}}
    <div class="w-full rounded-lg border border-[#EAEAE7] bg-white p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.contacts.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="min-w-0 sm:col-span-2">
                <label class="mb-1.5 block text-xs font-medium text-[#171717]">Tìm kiếm</label>
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tên, email, số điện thoại, lời nhắn..."
                    class="w-full min-w-0 rounded-md border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-sm text-[#171717] placeholder:text-[#737373] transition focus:bg-white focus:border-[#D97745] focus:outline-none">
            </div>
            <div class="min-w-0">
                <label class="mb-1.5 block text-xs font-medium text-[#171717]">Trạng thái</label>
                <select name="status" class="w-full min-w-0 rounded-md border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-sm text-[#171717] transition focus:bg-white focus:border-[#D97745] focus:outline-none">
                    <option value="">-- Tất cả --</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chưa xử lý (Chờ phản hồi)</option>
                    <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Đã phản hồi</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 rounded-md bg-[#D97745] px-4 py-2 text-sm font-medium text-white transition hover:bg-[#c56737]">
                    Lọc kết quả
                </button>
                <a href="{{ route('admin.contacts.index') }}" class="shrink-0 rounded-md border border-[#EAEAE7] bg-white px-4 py-2 text-sm font-medium text-[#737373] text-center transition hover:border-[#171717] hover:text-[#171717]">
                    Xóa
                </a>
            </div>
        </form>
    </div>

    {{-- Mobile cards --}}
    <div class="space-y-3 md:hidden">
        @forelse($contacts as $contact)
            <div class="w-full overflow-hidden rounded-lg border border-[#EAEAE7] bg-white p-4">
                <div class="mb-4 flex items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-sm font-semibold text-[#171717]">{{ $contact->name }}</div>
                        <div class="mt-1 truncate text-xs text-[#737373]">{{ $contact->email }}</div>
                        @if($contact->phone)
                            <div class="mt-1 text-xs text-[#737373]">{{ $contact->phone }}</div>
                        @endif
                        <div class="mt-2 text-[11px] font-medium {{ $contact->user_id ? 'text-[#D97745]' : 'text-[#737373]' }}">
                            {{ $contact->user_id ? '✓ Thành viên' : '✗ Khách vãng lai' }}
                        </div>
                    </div>
                    <div class="shrink-0">
                        @if($contact->status === 'pending')
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Chờ xử lý
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-medium text-emerald-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Đã phản hồi
                            </span>
                        @endif
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="rounded-md border border-[#EAEAE7] bg-[#FAFAF8] p-3">
                        <p class="whitespace-pre-line break-words text-xs leading-relaxed text-[#171717]">{{ $contact->message }}</p>
                        <span class="mt-2 block text-[11px] text-[#737373]">Gửi lúc: {{ $contact->created_at->format('H:i d/m/Y') }}</span>
                    </div>

                    @if($contact->status === 'replied')
                        <div class="rounded-md border border-[#EAEAE7] border-l-2 border-l-[#D97745] bg-[#FAFAF8] p-3">
                            <p class="whitespace-pre-line break-words text-xs italic leading-relaxed text-[#171717]">"{{ $contact->reply_message }}"</p>
                            @if($contact->replied_at)
                                <span class="mt-2 block text-[11px] text-[#737373]">Phản hồi lúc: {{ $contact->replied_at->format('H:i d/m/Y') }}</span>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="mt-4 flex items-center justify-end gap-2 border-t border-[#EAEAE7] pt-3">
                    <button type="button"
                            onclick="openReplyModal({{ $contact->id }}, '{{ addslashes($contact->name) }}', '{{ addslashes($contact->message) }}')"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-[#EAEAE7] text-[#737373] transition hover:border-[#D97745] hover:bg-[#D97745]/10 hover:text-[#D97745]"
                            title="{{ $contact->status === 'replied' ? 'Phản hồi lại' : 'Trả lời' }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                    </button>

                    <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc muốn xóa liên hệ này?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-[#EAEAE7] text-[#737373] transition hover:border-red-200 hover:bg-red-50 hover:text-red-600" title="Xóa liên hệ">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-lg border border-[#EAEAE7] bg-white p-8 text-center text-sm text-[#737373]">Không tìm thấy tin nhắn liên hệ nào.</div>
        @endforelse
    </div>

    {{-- Desktop table --}}
    <div class="hidden overflow-hidden rounded-lg border border-[#EAEAE7] bg-white md:block">
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[900px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[11px] font-semibold uppercase tracking-[0.12em] text-[#737373]">
                        <th class="px-5 py-3.5">Khách hàng</th>
                        <th class="px-5 py-3.5">Nội dung liên hệ</th>
                        <th class="px-5 py-3.5">Trạng thái</th>
                        <th class="px-5 py-3.5">Phản hồi</th>
                        <th class="px-5 py-3.5 text-right">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAEAE7] text-sm text-[#171717]">
                    @forelse($contacts as $contact)
                        <tr class="align-top transition hover:bg-[#FAFAF8]">
                            <td class="space-y-1 px-5 py-4 whitespace-nowrap">
                                <div class="font-semibold text-[#171717]">{{ $contact->name }}</div>
                                <div class="text-xs text-[#737373]">{{ $contact->email }}</div>
                                @if($contact->phone)
                                    <div class="text-xs text-[#737373]">{{ $contact->phone }}</div>
                                @endif
                                <div class="mt-1 text-[11px] font-medium {{ $contact->user_id ? 'text-[#D97745]' : 'text-[#737373]' }}">
                                    {{ $contact->user_id ? '✓ Thành viên' : '✗ Khách vãng lai' }}
                                </div>
                            </td>

                            <td class="max-w-sm px-5 py-4">
                                <p class="whitespace-pre-line break-words rounded-md border border-[#EAEAE7] bg-[#FAFAF8] p-3 text-xs leading-relaxed text-[#171717]">{{ $contact->message }}</p>
                                <span class="mt-2 block text-[11px] text-[#737373]">Gửi lúc: {{ $contact->created_at->format('H:i d/m/Y') }}</span>
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($contact->status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Chờ phản hồi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Đã phản hồi
                                    </span>
                                @endif
                            </td>

                            <td class="max-w-sm px-5 py-4">
                                @if($contact->status === 'replied')
                                    <div class="space-y-1.5">
                                        <p class="whitespace-pre-line break-words rounded-md border border-[#EAEAE7] border-l-2 border-l-[#D97745] bg-[#FAFAF8] p-3 text-xs italic leading-relaxed text-[#171717]">"{{ $contact->reply_message }}"</p>
                                        @if($contact->replied_at)
                                            <span class="block text-[11px] text-[#737373]">Lúc: {{ $contact->replied_at->format('H:i d/m/Y') }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs italic text-[#737373]">Chưa phản hồi</span>
                                @endif
                            </td>

                            <td class="space-x-1.5 px-5 py-4 text-right whitespace-nowrap">
                                <button type="button"
                                        onclick="openReplyModal({{ $contact->id }}, '{{ addslashes($contact->name) }}', '{{ addslashes($contact->message) }}')"
                                        class="inline-flex items-center rounded-md border border-[#EAEAE7] bg-white p-2 text-[#737373] transition hover:border-[#D97745] hover:bg-[#D97745]/10 hover:text-[#D97745]"
                                        title="{{ $contact->status === 'replied' ? 'Phản hồi lại' : 'Trả lời' }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                </button>

                                <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc muốn xóa liên hệ này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md border border-[#EAEAE7] bg-white p-2 text-[#737373] transition hover:border-red-200 hover:bg-red-50 hover:text-red-600" title="Xóa liên hệ">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-[#737373]">Không tìm thấy tin nhắn liên hệ nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($contacts->hasPages())
        <div class="mt-4 rounded-lg border border-[#EAEAE7] bg-white p-3 sm:p-4">
            {{ $contacts->links() }}
        </div>
    @endif
</div>

{{-- Reply Modal --}}
<div id="replyModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#171717]/50 p-4">
    <div class="w-full max-w-md overflow-hidden rounded-lg border border-[#EAEAE7] bg-white">
        <div class="flex items-center justify-between border-b border-[#EAEAE7] px-5 py-4">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#D97745]">Hỗ trợ khách hàng</p>
                <h3 class="mt-1 text-base font-semibold text-[#171717]">Trả lời liên hệ</h3>
            </div>
            <button onclick="closeReplyModal()" class="rounded-md p-2 text-[#737373] transition hover:bg-[#FAFAF8] hover:text-[#171717]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="replyForm" method="POST" class="space-y-4 p-5">
            @csrf
            <div>
                <p class="text-xs font-medium text-[#737373]">Khách hàng</p>
                <p id="reply_user_name" class="mt-1 text-sm font-semibold text-[#171717]"></p>
                <div class="mt-2 rounded-md border border-[#EAEAE7] bg-[#FAFAF8] p-3 text-xs leading-relaxed text-[#737373]">
                    "<span id="reply_review_text"></span>"
                </div>
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-medium text-[#171717]">Nội dung phản hồi <span class="text-[#D97745]">*</span></label>
                <textarea name="reply_message" rows="4" required minlength="5" placeholder="Cảm ơn quý khách đã gửi phản hồi. Veloce xin được trả lời câu hỏi của quý khách..."
                    class="w-full resize-none rounded-md border border-[#EAEAE7] bg-[#FAFAF8] px-3.5 py-2 text-sm text-[#171717] placeholder:text-[#737373] transition focus:bg-white focus:border-[#D97745] focus:outline-none"></textarea>
            </div>
            <div class="flex gap-2 pt-1">
                <button type="button" onclick="closeReplyModal()"
                    class="flex-1 rounded-md border border-[#EAEAE7] bg-white px-4 py-2 text-sm font-medium text-[#737373] transition hover:border-[#171717] hover:text-[#171717]">
                    Hủy
                </button>
                <button type="submit"
                    class="flex-1 rounded-md bg-[#D97745] px-4 py-2 text-sm font-medium text-white transition hover:bg-[#c56737]">
                    Gửi phản hồi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openReplyModal(contactId, userName, messageText) {
    const form = document.getElementById('replyForm');
    form.action = `/admin/contacts/${contactId}/reply`;

    document.getElementById('reply_user_name').innerText = userName;
    document.getElementById('reply_review_text').innerText = messageText;
    form.querySelector('textarea').value = '';

    const modal = document.getElementById('replyModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeReplyModal() {
    const modal = document.getElementById('replyModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('replyModal').addEventListener('click', function(e) {
    if (e.target === this) closeReplyModal();
});
</script>
@endsection