@extends('layouts.admin')

@section('title', 'Cài đặt Thanh toán - Veloce')
@section('page_title', 'Cài đặt Thanh toán')

@section('content')
<div class="mb-6 flex items-center justify-between border-b border-[#EAEAE7] pb-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.settings.index') }}" class="p-1.5 rounded-md border border-[#EAEAE7] bg-white text-[#737373] hover:text-[#171717] hover:border-[#171717] transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </a>
        <h2 class="text-base font-semibold text-[#171717] tracking-tight">Cấu hình Thanh toán</h2>
    </div>
</div>

@if(session('success'))
<div class="mb-6 px-4 py-3 rounded-lg bg-white border border-[#EAEAE7] border-l-4 border-l-[#D97745] flex items-center gap-3 auto-hide-error">
    <i data-lucide="check-circle-2" class="w-4 h-4 text-[#D97745] shrink-0"></i>
    <p class="text-sm font-medium text-[#171717]">{{ session('success') }}</p>
</div>
@endif

<form action="{{ route('admin.settings.payment.save') }}" method="POST" class="space-y-6">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Thanh toán COD --}}
        <div class="bg-white p-6 rounded-lg border border-[#EAEAE7] flex flex-col">
            <div class="flex items-start justify-between gap-4 border-b border-[#EAEAE7] pb-4 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-md bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <i data-lucide="truck" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-[#171717]">Thanh toán khi nhận hàng</h3>
                        <p class="text-xs text-[#737373] mt-0.5">Khách hàng thanh toán khi nhận được hàng (COD).</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="payment_cod" value="1" class="sr-only peer" {{ \App\Models\Setting::get('payment_cod', '1') == '1' ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-[#EAEAE7] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-[#EAEAE7] after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#D97745]"></div>
                </label>
            </div>
            <div class="flex-1">
                <p class="text-sm text-[#737373] leading-relaxed">Đây là phương thức thanh toán phổ biến nhất. Khách hàng sẽ thanh toán tiền mặt cho nhân viên giao hàng sau khi kiểm tra và nhận sản phẩm.</p>
            </div>
        </div>

        {{-- Thanh toán VNPay --}}
        <div class="bg-white p-6 rounded-lg border border-[#EAEAE7] flex flex-col">
            <div class="flex items-start justify-between gap-4 border-b border-[#EAEAE7] pb-4 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-md bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-[#171717]">Thanh toán VNPay</h3>
                        <p class="text-xs text-[#737373] mt-0.5">Thanh toán trực tuyến thông qua cổng thanh toán VNPay.</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="payment_vnpay" value="1" class="sr-only peer" {{ \App\Models\Setting::get('payment_vnpay', '1') == '1' ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-[#EAEAE7] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-[#EAEAE7] after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#D97745]"></div>
                </label>
            </div>
            <div class="flex-1 space-y-3">
                <p class="text-sm text-[#737373] leading-relaxed">Cho phép khách hàng thanh toán nhanh chóng qua thẻ ATM, Visa/MasterCard hoặc quét mã QR VNPay.</p>
                <div class="p-3 bg-[#FAFAF8] border border-[#EAEAE7] border-l-2 border-l-sky-500 rounded-md flex items-start gap-2.5">
                    <i data-lucide="info" class="w-4 h-4 text-sky-600 shrink-0 mt-0.5"></i>
                    <p class="text-xs text-[#737373] leading-relaxed">Hệ thống đang sử dụng cấu hình VNPay hiện tại của project. Việc bật/tắt ở đây chỉ điều khiển việc hiển thị tùy chọn VNPay ở trang thanh toán.</p>
                </div>
            </div>
        </div>

        {{-- Chuyển khoản ngân hàng --}}
        <div class="lg:col-span-2 bg-white p-6 rounded-lg border border-[#EAEAE7] flex flex-col">
            <div class="flex items-start justify-between gap-4 border-b border-[#EAEAE7] pb-4 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-md bg-[#D97745]/10 text-[#D97745] flex items-center justify-center shrink-0">
                        <i data-lucide="building-2" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-[#171717]">Chuyển khoản ngân hàng</h3>
                        <p class="text-xs text-[#737373] mt-0.5">Khách hàng thanh toán bằng hình thức chuyển khoản.</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="payment_bank" value="1" class="sr-only peer" onchange="document.getElementById('bank_details').style.display = this.checked ? 'block' : 'none'" {{ \App\Models\Setting::get('payment_bank', '1') == '1' ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-[#EAEAE7] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-[#EAEAE7] after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#D97745]"></div>
                </label>
            </div>

            <div id="bank_details" style="display: {{ \App\Models\Setting::get('payment_bank', '1') == '1' ? 'block' : 'none' }};">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
                    <div>
                        <label class="block text-xs font-medium text-[#171717] mb-1.5">Tên ngân hàng (và Chi nhánh)</label>
                        <input type="text" name="bank_name" value="{{ old('bank_name', \App\Models\Setting::get('bank_name')) }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm" placeholder="VD: Vietcombank - Chi nhánh Hà Nội">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#171717] mb-1.5">Số tài khoản</label>
                        <input type="text" name="bank_account_number" value="{{ old('bank_account_number', \App\Models\Setting::get('bank_account_number')) }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#171717] mb-1.5">Tên chủ tài khoản</label>
                        <input type="text" name="bank_account_name" value="{{ old('bank_account_name', \App\Models\Setting::get('bank_account_name')) }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm uppercase">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-[#171717] mb-1.5">Hướng dẫn & Nội dung chuyển khoản</label>
                        <textarea name="bank_transfer_content" rows="3" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm" placeholder="VD: Nội dung chuyển khoản: [Mã đơn hàng] - [Số điện thoại]">{{ old('bank_transfer_content', \App\Models\Setting::get('bank_transfer_content', 'Vui lòng ghi rõ Mã đơn hàng trong nội dung chuyển khoản.')) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="pt-1">
        <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-[#D97745] text-white text-sm font-medium rounded-md hover:bg-[#c56737] focus:outline-none focus:ring-2 focus:ring-[#D97745]/30 transition disabled:opacity-70" onclick="this.disabled=true; this.innerHTML='<i data-lucide=\'loader-2\' class=\'w-4 h-4 animate-spin\'></i> Đang lưu...'; this.form.submit();">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Lưu thay đổi</span>
        </button>
    </div>
</form>
@endsection