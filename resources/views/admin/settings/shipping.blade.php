@extends('layouts.admin')

@section('title', 'Cài đặt Vận chuyển - Veloce')
@section('page_title', 'Cài đặt Vận chuyển')

@section('content')
<div class="mb-6 flex items-center justify-between border-b border-[#EAEAE7] pb-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.settings.index') }}" class="p-1.5 rounded-md border border-[#EAEAE7] bg-white text-[#737373] hover:text-[#171717] hover:border-[#171717] transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </a>
        <h2 class="text-base font-semibold text-[#171717] tracking-tight">Cấu hình Vận chuyển</h2>
    </div>
</div>

@if(session('success'))
<div class="mb-6 px-4 py-3 rounded-lg bg-white border border-[#EAEAE7] border-l-4 border-l-[#D97745] flex items-center gap-3 auto-hide-error">
    <i data-lucide="check-circle-2" class="w-4 h-4 text-[#D97745] shrink-0"></i>
    <p class="text-sm font-medium text-[#171717]">{{ session('success') }}</p>
</div>
@endif

<form action="{{ route('admin.settings.shipping.save') }}" method="POST" class="max-w-3xl space-y-6">
    @csrf

    <div class="bg-white p-6 rounded-lg border border-[#EAEAE7] space-y-5">
        <div class="border-b border-[#EAEAE7] pb-3.5 flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-md bg-[#D97745]/10 text-[#D97745] flex items-center justify-center shrink-0">
                <i data-lucide="truck" class="w-4 h-4"></i>
            </div>
            <h3 class="text-sm font-semibold text-[#171717]">Phí vận chuyển & Giao hàng</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-medium text-[#171717] mb-1.5">Phí vận chuyển mặc định (VNĐ)</label>
                <input type="number" min="0" name="shipping_fee" value="{{ old('shipping_fee', \App\Models\Setting::get('shipping_fee', '30000')) }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm">
                <p class="text-xs text-[#737373] mt-1.5">Phí áp dụng chung cho tất cả các đơn hàng chưa đạt điều kiện miễn phí vận chuyển.</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-[#171717] mb-1.5">Miễn phí vận chuyển từ (VNĐ)</label>
                <input type="number" min="0" name="free_shipping_min" value="{{ old('free_shipping_min', \App\Models\Setting::get('free_shipping_min', '500000')) }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm">
            </div>

            <div>
                <label class="block text-xs font-medium text-[#171717] mb-1.5">Thời gian giao hàng dự kiến</label>
                <input type="text" name="shipping_time" value="{{ old('shipping_time', \App\Models\Setting::get('shipping_time', '2 - 5 ngày')) }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm">
            </div>

            <div class="md:col-span-2 pt-1">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="allow_national_shipping" value="1" class="sr-only peer" {{ \App\Models\Setting::get('allow_national_shipping', '1') == '1' ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-[#EAEAE7] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-[#EAEAE7] after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#D97745]"></div>
                    <span class="ml-3 text-sm font-medium text-[#171717]">Cho phép giao hàng toàn quốc</span>
                </label>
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