@extends('layouts.admin')

@section('title', 'Cài đặt Thông báo - Veloce')
@section('page_title', 'Cài đặt Thông báo')

@section('content')
<div class="mb-6 flex items-center justify-between border-b border-[#EAEAE7] pb-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.settings.index') }}" class="p-1.5 rounded-md border border-[#EAEAE7] bg-white text-[#737373] hover:text-[#171717] hover:border-[#171717] transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </a>
        <h2 class="text-base font-semibold text-[#171717] tracking-tight">Cấu hình Thông báo</h2>
    </div>
</div>

@if(session('success'))
<div class="mb-6 px-4 py-3 rounded-lg bg-white border border-[#EAEAE7] border-l-4 border-l-[#D97745] flex items-center gap-3 auto-hide-error">
    <i data-lucide="check-circle-2" class="w-4 h-4 text-[#D97745] shrink-0"></i>
    <p class="text-sm font-medium text-[#171717]">{{ session('success') }}</p>
</div>
@endif

<form action="{{ route('admin.settings.notification.save') }}" method="POST" class="max-w-3xl space-y-6">
    @csrf

    <div class="bg-white p-6 rounded-lg border border-[#EAEAE7] space-y-4">
        <div class="border-b border-[#EAEAE7] pb-3">
            <h3 class="text-sm font-semibold text-[#171717] flex items-center gap-2">
                <i data-lucide="mail" class="w-4 h-4 text-[#D97745]"></i>
                <span>Email nhận thông báo</span>
            </h3>
        </div>

        <div>
            <label class="block text-xs font-medium text-[#171717] mb-1.5">Địa chỉ Email</label>
            <input type="email" name="notification_email" value="{{ old('notification_email', \App\Models\Setting::get('notification_email', 'admin@veloce.vn')) }}" class="w-full md:w-1/2 px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm">
            <p class="text-xs text-[#737373] mt-1.5">Hệ thống sẽ gửi các thông báo quan trọng đến địa chỉ email này.</p>
            @error('notification_email') <p class="text-[#D97745] text-xs font-medium mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="bg-white rounded-lg border border-[#EAEAE7] overflow-hidden">
        <div class="px-6 py-3.5 border-b border-[#EAEAE7] bg-[#FAFAF8]">
            <h3 class="text-sm font-semibold text-[#171717] flex items-center gap-2">
                <i data-lucide="bell" class="w-4 h-4 text-[#D97745]"></i>
                <span>Các sự kiện thông báo</span>
            </h3>
        </div>

        <div class="divide-y divide-[#EAEAE7]">
            {{-- Item 1 --}}
            <div class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-[#FAFAF8] transition">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-9 h-9 rounded-md bg-[#D97745]/10 text-[#D97745] flex items-center justify-center shrink-0">
                        <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-sm font-medium text-[#171717]">Đơn hàng mới</h4>
                        <p class="text-xs text-[#737373] mt-0.5">Nhận thông báo khi có đơn hàng mới.</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="notify_new_order" value="1" class="sr-only peer" {{ \App\Models\Setting::get('notify_new_order', '1') == '1' ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-[#EAEAE7] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-[#EAEAE7] after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#D97745]"></div>
                </label>
            </div>

            {{-- Item 2 --}}
            <div class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-[#FAFAF8] transition">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-9 h-9 rounded-md bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-sm font-medium text-[#171717]">Yêu cầu trả hàng</h4>
                        <p class="text-xs text-[#737373] mt-0.5">Nhận thông báo khi khách hàng yêu cầu hoàn trả.</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="notify_return" value="1" class="sr-only peer" {{ \App\Models\Setting::get('notify_return', '1') == '1' ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-[#EAEAE7] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-[#EAEAE7] after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#D97745]"></div>
                </label>
            </div>

            {{-- Item 3 --}}
            <div class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-[#FAFAF8] transition">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-9 h-9 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <i data-lucide="star" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-sm font-medium text-[#171717]">Đánh giá mới</h4>
                        <p class="text-xs text-[#737373] mt-0.5">Nhận thông báo khi có đánh giá sản phẩm mới.</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="notify_review" value="1" class="sr-only peer" {{ \App\Models\Setting::get('notify_review', '1') == '1' ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-[#EAEAE7] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-[#EAEAE7] after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#D97745]"></div>
                </label>
            </div>

            {{-- Item 4 --}}
            <div class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-[#FAFAF8] transition">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-9 h-9 rounded-md bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-sm font-medium text-[#171717]">Sản phẩm sắp hết hàng</h4>
                        <p class="text-xs text-[#737373] mt-0.5">Cảnh báo khi tồn kho sản phẩm xuống dưới mức tối thiểu.</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="notify_low_stock" value="1" class="sr-only peer" {{ \App\Models\Setting::get('notify_low_stock', '1') == '1' ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-[#EAEAE7] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-[#EAEAE7] after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#D97745]"></div>
                </label>
            </div>

            {{-- Item 5 --}}
            <div class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-[#FAFAF8] transition">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-9 h-9 rounded-md bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <i data-lucide="users" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-sm font-medium text-[#171717]">Khách hàng mới</h4>
                        <p class="text-xs text-[#737373] mt-0.5">Nhận thông báo khi có người dùng đăng ký tài khoản.</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="notify_new_customer" value="1" class="sr-only peer" {{ \App\Models\Setting::get('notify_new_customer', '1') == '1' ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-[#EAEAE7] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-[#EAEAE7] after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#D97745]"></div>
                </label>
            </div>

            {{-- Item 6 --}}
            <div class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-[#FAFAF8] transition">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-9 h-9 rounded-md bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                        <i data-lucide="message-square" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-sm font-medium text-[#171717]">Liên hệ mới</h4>
                        <p class="text-xs text-[#737373] mt-0.5">Nhận thông báo khi có khách hàng gửi liên hệ.</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="notify_contact" value="1" class="sr-only peer" {{ \App\Models\Setting::get('notify_contact', '1') == '1' ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-[#EAEAE7] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-[#EAEAE7] after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#D97745]"></div>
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