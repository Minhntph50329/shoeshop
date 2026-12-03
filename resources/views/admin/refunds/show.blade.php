@extends('layouts.admin')

@section('title', 'Yêu cầu trả hàng #' . $refund->id . ' - Veloce Admin')
@section('page_title', 'Chi tiết Yêu cầu Trả hàng')

@section('content')
<div class="space-y-6">

    {{-- Breadcrumb + Back --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('admin.refunds.index') }}" class="hover:text-indigo-600 transition font-medium">Yêu cầu trả hàng</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <span class="font-black text-slate-800">Yêu cầu #{{ $refund->id }}</span>
        </div>
        <a href="{{ route('admin.refunds.index') }}" class="flex items-center gap-1.5 text-xs text-slate-500 hover:text-slate-800 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Quay lại
        </a>
    </div>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- LEFT COLUMN (2/3) --}}
        <div class="xl:col-span-2 space-y-6">

            {{-- Refund Request Info --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                    <div>
                        <h2 class="text-lg font-black text-slate-800">Đơn hàng #{{ $refund->order->code }}</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Yêu cầu tạo lúc: {{ $refund->created_at->format('H:i d/m/Y') }}</p>
                    </div>
                    @php
                        $refColor = $statusColors[$refund->status] ?? ['bg'=>'bg-slate-100','text'=>'text-slate-600','border'=>'border-slate-200'];
                    @endphp
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold border {{ $refColor['bg'] }} {{ $refColor['text'] }} {{ $refColor['border'] }}">
                        <span class="w-2 h-2 rounded-full bg-current opacity-70"></span>
                        {{ $statusLabels[$refund->status] ?? $refund->status }}
                    </span>
                </div>

                {{-- Bank account details --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-slate-100 bg-slate-50/50 p-4 rounded-xl">
                    <div>
                        <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wide">Ngân hàng</p>
                        <p class="text-xs font-bold text-slate-800 mt-1">{{ $refund->bank_name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wide">Số tài khoản</p>
                        <p class="text-xs font-bold text-slate-800 mt-1">{{ $refund->bank_account }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wide">Tên chủ tài khoản</p>
                        <p class="text-xs font-bold text-slate-800 mt-1 uppercase">{{ $refund->user_bank_name }}</p>
                    </div>
                </div>

                {{-- Reason and proof image --}}
                <div class="mt-6 space-y-4">
                    <div>
                        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Lý do từ khách hàng:</h4>
                        <p class="text-xs text-slate-700 bg-slate-50 p-3 rounded-lg border border-slate-100 italic">
                            "{{ $refund->reason }}"
                        </p>
                    </div>
                    @if($refund->reason_image)
                        <div>
                            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Hình ảnh minh chứng từ khách:</h4>
                            <div class="w-48 h-48 rounded-xl overflow-hidden border border-slate-100 bg-slate-50">
                                <a href="{{ asset('storage/' . $refund->reason_image) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $refund->reason_image) }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Refund Items --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="font-bold text-sm text-slate-800">Sản phẩm yêu cầu trả ({{ $refund->items->count() }})</h3>
                </div>
                <div class="divide-y divide-slate-50">
                    @foreach($refund->items as $item)
                        @php
                            $variant = $item->productVariant;
                            if ($variant && $variant->image) {
                                $img = asset($variant->image);
                            } elseif ($item->product && $item->product->images->first()) {
                                $img = asset('storage/' . $item->product->images->first()->url);
                            } else {
                                $img = 'https://placehold.co/80x80/f1f5f9/94a3b8?text=No+Img';
                            }
                            $variantAttributes = $variant ? $variant->attributeValues->map(fn($av) => $av->value)->implode(', ') : null;
                        @endphp
                        <div class="flex items-center gap-4 px-6 py-4">
                            <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-100 flex-shrink-0 bg-slate-50">
                                <img src="{{ $img }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-xs text-slate-800 line-clamp-1">{{ $item->name }}</h4>
                                @if($variantAttributes)
                                    <p class="text-[10px] text-slate-400 mt-0.5">
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 bg-slate-100 rounded text-[10px] font-semibold text-slate-600">{{ $variantAttributes }}</span>
                                    </p>
                                @elseif($item->name_variant)
                                    <p class="text-[10px] text-slate-400 mt-0.5">{{ $item->name_variant }}</p>
                                @endif
                            </div>
                            <div class="text-center flex-shrink-0 w-16">
                                <span class="text-xs text-slate-500 font-bold">x{{ $item->quantity }}</span>
                            </div>
                            <div class="text-right flex-shrink-0 w-28">
                                <p class="font-bold text-indigo-600 text-xs">{{ format_price($item->effective_price) }}</p>
                                <p class="text-[10px] text-slate-400">= {{ format_price($item->line_total) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between font-black text-sm text-slate-800">
                    <span>Tổng tiền hoàn trả:</span>
                    <span class="text-indigo-600 text-base">{{ format_price($refund->total_amount) }}</span>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN (1/3) --}}
        <div class="space-y-6">

            {{-- Customer info --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h3 class="font-bold text-sm text-slate-800">Thông tin người mua</h3>
                </div>
                <div class="p-5 space-y-3 text-xs">
                    <div class="flex items-center gap-2 text-slate-700">
                        <i data-lucide="user" class="w-4 h-4 text-slate-400"></i>
                        <span class="font-semibold">{{ $refund->user->fullname ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-slate-700">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-400"></i>
                        <span class="break-all">{{ $refund->user->email ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-slate-700">
                        <i data-lucide="phone" class="w-4 h-4 text-slate-400"></i>
                        <span>{{ $refund->order->phone_number ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            {{-- State Machine Actions (API Driven) --}}
            @if(in_array($refund->status, [\App\Models\Refund::STATUS_PENDING, \App\Models\Refund::STATUS_APPROVED]))
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden p-5 space-y-4">
                    <h3 class="font-bold text-sm text-slate-800 border-b border-slate-100 pb-2">Xử lý yêu cầu</h3>

                    {{-- Pending State: Approve or Reject --}}
                    @if($refund->status === \App\Models\Refund::STATUS_PENDING)
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wide">Phản hồi của Admin (Bắt buộc nếu Từ chối)</label>
                                <textarea id="aadmin_reason" rows="3" placeholder="Lý do từ chối hoặc lời nhắn gửi đến khách hàng..."
                                          class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none resize-none"></textarea>
                                <p id="reason-error" class="text-xs text-rose-500 mt-1 hidden"></p>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" id="btn-reject" onclick="window.handleRefundAction('reject')"
                                        class="py-2 px-3 border border-red-200 text-red-600 rounded-xl text-xs font-bold hover:bg-red-50 transition text-center flex items-center justify-center gap-1">
                                    <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                                    <span>Từ chối</span>
                                </button>
                                <button type="button" id="btn-approve" onclick="window.handleRefundAction('approve')"
                                        class="py-2 px-3 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition text-center shadow-lg shadow-indigo-100 flex items-center justify-center gap-1">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                    <span>Phê duyệt</span>
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- Approved State: Complete (Restock & Refund) --}}
                    @if($refund->status === \App\Models\Refund::STATUS_APPROVED)
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wide">Ảnh giao dịch hoàn tiền</label>
                                <input type="file" id="img_refunded_money" accept="image/*"
                                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>

                            <div class="p-3 bg-blue-50 border border-blue-100 text-blue-800 rounded-xl text-xs leading-relaxed">
                                <strong>Lưu ý quan trọng:</strong> Xác nhận này sẽ chuyển trạng thái đơn hàng thành <strong>Hoàn tiền</strong>, cập nhật số lượng tồn kho sản phẩm, và gửi email thông báo cho khách hàng.
                            </div>

                            <button type="button" id="btn-complete" onclick="window.handleRefundAction('complete')"
                                    class="w-full py-2.5 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 transition text-center shadow-lg shadow-emerald-100 flex items-center justify-center gap-1.5">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                                <span>Xác nhận hoàn thành</span>
                            </button>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Logs / Admin feedback history display --}}
            @if($refund->status === \App\Models\Refund::STATUS_REJECTED || $refund->status === \App\Models\Refund::STATUS_COMPLETED)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden p-5 space-y-4">
                    <h3 class="font-bold text-sm text-slate-800 border-b border-slate-100 pb-2">Lịch sử phản hồi</h3>
                    <div class="text-xs space-y-3">
                        <div>
                            <p class="text-slate-400">Ý kiến phản hồi từ Admin:</p>
                            <p class="text-slate-800 mt-1 font-semibold">{{ $refund->aadmin_reason ?? 'Không có ghi chú.' }}</p>
                        </div>
                        @if($refund->order && $refund->order->img_refunded_money)
                            <div>
                                <p class="text-slate-400 font-medium mb-1">Ảnh giao dịch hoàn tiền:</p>
                                <div class="w-32 h-32 rounded-lg overflow-hidden border border-slate-100 bg-slate-50">
                                    <a href="{{ asset('storage/' . $refund->order->img_refunded_money) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $refund->order->img_refunded_money) }}" class="w-full h-full object-cover">
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>

    </div>
</div>

<script>
(function() {
    const REFUND_ID = {{ $refund->id }};
    const API_ACTION_URL = "{{ url('/api/refunds') }}/" + REFUND_ID + "/action";
    const CSRF_TOKEN = '{{ csrf_token() }}';

    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg border text-xs font-semibold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'
        }`;
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        toast.innerHTML = `<i data-lucide="${iconName}" class="w-4 h-4 shrink-0"></i><span>${message}</span>`;
        container.appendChild(toast);
        if (window.lucide) lucide.createIcons();

        setTimeout(() => toast.classList.remove('translate-y-2', 'opacity-0'), 10);
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    };

    function setLoading(btn, loading, defaultText) {
        if (!btn) return;
        const span = btn.querySelector('span');
        btn.disabled = loading;
        btn.style.opacity = loading ? '0.6' : '';
        btn.style.cursor = loading ? 'not-allowed' : '';
        if (span) span.textContent = loading ? 'Đang xử lý...' : defaultText;
    }

    window.handleRefundAction = async function(action) {
        const reasonEl = document.getElementById('aadmin_reason');
        const reasonError = document.getElementById('reason-error');
        const reason = reasonEl ? reasonEl.value.trim() : '';

        if (reasonError) {
            reasonError.textContent = '';
            reasonError.classList.add('hidden');
        }

        if (action === 'reject') {
            if (!reason) {
                if (reasonError) {
                    reasonError.textContent = 'Vui lòng cung cấp lý do từ chối yêu cầu trả hàng.';
                    reasonError.classList.remove('hidden');
                }
                if (reasonEl) reasonEl.focus();
                return;
            }
            if (!confirm('Bạn có chắc chắn muốn TỪ CHỐI yêu cầu trả hàng này?')) return;
        } else if (action === 'approve') {
            if (!confirm('Bạn có chắc chắn muốn PHÊ DUYỆT yêu cầu trả hàng?')) return;
        } else if (action === 'complete') {
            if (!confirm('Bạn xác nhận đã nhận lại hàng và hoàn tiền cho khách hàng thành công?')) return;
        }

        const btnApprove = document.getElementById('btn-approve');
        const btnReject = document.getElementById('btn-reject');
        const btnComplete = document.getElementById('btn-complete');

        if (action === 'approve') setLoading(btnApprove, true, 'Phê duyệt');
        if (action === 'reject') setLoading(btnReject, true, 'Từ chối');
        if (action === 'complete') setLoading(btnComplete, true, 'Xác nhận hoàn thành');

        const formData = new FormData();
        formData.append('action', action);
        if (reason) formData.append('aadmin_reason', reason);

        const imgInput = document.getElementById('img_refunded_money');
        if (imgInput && imgInput.files[0]) {
            formData.append('img_refunded_money', imgInput.files[0]);
        }

        try {
            const res = await fetch(API_ACTION_URL, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: formData
            });

            const json = await res.json();

            if (json.success) {
                showToast('success', json.message || 'Thao tác thành công!');
                setTimeout(() => {
                    window.location.reload();
                }, 1200);
            } else {
                if (action === 'approve') setLoading(btnApprove, false, 'Phê duyệt');
                if (action === 'reject') setLoading(btnReject, false, 'Từ chối');
                if (action === 'complete') setLoading(btnComplete, false, 'Xác nhận hoàn thành');

                if (res.status === 422 && json.errors && json.errors.aadmin_reason && reasonError) {
                    reasonError.textContent = json.errors.aadmin_reason[0];
                    reasonError.classList.remove('hidden');
                }
                showToast('error', json.message || 'Có lỗi xảy ra khi xử lý yêu cầu.');
            }
        } catch (err) {
            if (action === 'approve') setLoading(btnApprove, false, 'Phê duyệt');
            if (action === 'reject') setLoading(btnReject, false, 'Từ chối');
            if (action === 'complete') setLoading(btnComplete, false, 'Xác nhận hoàn thành');
            showToast('error', 'Lỗi kết nối đến máy chủ.');
        }
    };
})();
</script>
@endsection
