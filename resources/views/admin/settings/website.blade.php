@extends('layouts.admin')

@section('title', 'Cài đặt Website - Veloce')
@section('page_title', 'Cài đặt Website')

@section('content')
<div class="mb-6 flex items-center justify-between border-b border-[#EAEAE7] pb-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.settings.index') }}" class="p-1.5 rounded-md border border-[#EAEAE7] bg-white text-[#737373] hover:text-[#171717] hover:border-[#171717] transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
        </a>
        <h2 class="text-base font-semibold text-[#171717] tracking-tight">Thông tin & trạng thái Website</h2>
    </div>
</div>

@if(session('success'))
<div class="mb-6 px-4 py-3 rounded-lg bg-white border border-[#EAEAE7] border-l-4 border-l-[#D97745] flex items-center gap-3 auto-hide-error">
    <i data-lucide="check-circle-2" class="w-4 h-4 text-[#D97745] shrink-0"></i>
    <p class="text-sm font-medium text-[#171717]">{{ session('success') }}</p>
</div>
@endif

<form action="{{ route('admin.settings.website.save') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Thông tin website --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-lg border border-[#EAEAE7] space-y-5">
                <div class="border-b border-[#EAEAE7] pb-3.5 flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-md bg-[#D97745]/10 text-[#D97745] flex items-center justify-center shrink-0">
                        <i data-lucide="info" class="w-4 h-4"></i>
                    </div>
                    <h3 class="text-sm font-semibold text-[#171717]">Thông tin website</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-medium text-[#171717] mb-1.5">Tên website <span class="text-[#D97745]">*</span></label>
                        <input type="text" name="site_name" value="{{ old('site_name', \App\Models\Setting::get('site_name', 'Veloce')) }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm">
                        @error('site_name') <p class="text-[#D97745] text-xs font-medium mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#171717] mb-1.5">Email liên hệ <span class="text-[#D97745]">*</span></label>
                        <input type="email" name="site_email" value="{{ old('site_email', \App\Models\Setting::get('site_email', 'contact@veloce.vn')) }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm">
                        @error('site_email') <p class="text-[#D97745] text-xs font-medium mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#171717] mb-1.5">Số điện thoại <span class="text-[#D97745]">*</span></label>
                        <input type="text" name="site_phone" value="{{ old('site_phone', \App\Models\Setting::get('site_phone', '0123456789')) }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm">
                        @error('site_phone') <p class="text-[#D97745] text-xs font-medium mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-[#171717] mb-1.5">Địa chỉ <span class="text-[#D97745]">*</span></label>
                        <input type="text" name="site_address" value="{{ old('site_address', \App\Models\Setting::get('site_address', 'Hà Nội')) }}" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm">
                        @error('site_address') <p class="text-[#D97745] text-xs font-medium mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-[#171717] mb-1.5">Mô tả website</label>
                        <textarea name="site_description" rows="3" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm">{{ old('site_description', \App\Models\Setting::get('site_description')) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg border border-[#EAEAE7] space-y-5">
                <div class="border-b border-[#EAEAE7] pb-3.5 flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-md bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                        <i data-lucide="image" class="w-4 h-4"></i>
                    </div>
                    <h3 class="text-sm font-semibold text-[#171717]">Nhận diện thương hiệu</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-medium text-[#171717] mb-2">Logo</label>
                        @if(\App\Models\Setting::get('logo'))
                            <div class="mb-3 h-16 bg-[#FAFAF8] border border-[#EAEAE7] rounded-md flex items-center justify-center p-2">
                                <img src="{{ asset(\App\Models\Setting::get('logo')) }}" alt="Logo" class="max-h-full object-contain">
                            </div>
                        @endif
                        <input type="file" name="logo" accept="image/*" class="w-full text-xs text-[#737373] file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-[#EAEAE7] file:text-xs file:font-medium file:bg-[#FAFAF8] file:text-[#171717] hover:file:border-[#D97745] hover:file:text-[#D97745] transition">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#171717] mb-2">Favicon</label>
                        @if(\App\Models\Setting::get('favicon'))
                            <div class="mb-3 w-16 h-16 bg-[#FAFAF8] border border-[#EAEAE7] rounded-md flex items-center justify-center p-2">
                                <img src="{{ asset(\App\Models\Setting::get('favicon')) }}" alt="Favicon" class="max-h-full object-contain">
                            </div>
                        @endif
                        <input type="file" name="favicon" accept="image/*" class="w-full text-xs text-[#737373] file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-[#EAEAE7] file:text-xs file:font-medium file:bg-[#FAFAF8] file:text-[#171717] hover:file:border-[#D97745] hover:file:text-[#D97745] transition">
                    </div>
                </div>
            </div>
        </div>

        {{-- Trạng thái website --}}
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-lg border border-[#EAEAE7] space-y-5">
                <div class="border-b border-[#EAEAE7] pb-3.5 flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <i data-lucide="power" class="w-4 h-4"></i>
                    </div>
                    <h3 class="text-sm font-semibold text-[#171717]">Trạng thái website</h3>
                </div>

                <div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="maintenance_mode" value="1" class="sr-only peer" onchange="document.getElementById('maintenance_msg_div').style.display = this.checked ? 'block' : 'none'" {{ \App\Models\Setting::get('maintenance_mode', '0') == '1' ? 'checked' : '' }}>
                        <div class="w-10 h-5 bg-[#EAEAE7] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:border-[#EAEAE7] after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#D97745]"></div>
                        <span class="ml-3 text-sm font-medium text-[#171717]">Chế độ bảo trì</span>
                    </label>
                    <p class="text-xs text-[#737373] mt-2 leading-relaxed">Bật chế độ này để tạm dừng khách truy cập website. Quản trị viên vẫn có thể đăng nhập.</p>
                </div>

                <div id="maintenance_msg_div" style="display: {{ \App\Models\Setting::get('maintenance_mode', '0') == '1' ? 'block' : 'none' }};">
                    <label class="block text-xs font-medium text-[#171717] mb-1.5">Nội dung thông báo bảo trì</label>
                    <textarea name="maintenance_message" rows="4" class="w-full px-3.5 py-2 rounded-md bg-[#FAFAF8] border border-[#EAEAE7] text-[#171717] placeholder-[#737373] focus:bg-white focus:outline-none focus:border-[#D97745] transition text-sm">{{ old('maintenance_message', \App\Models\Setting::get('maintenance_message', 'Website đang được bảo trì. Vui lòng quay lại sau.')) }}</textarea>
                </div>
            </div>

            <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-2.5 bg-[#D97745] text-white text-sm font-medium rounded-md hover:bg-[#c56737] focus:outline-none focus:ring-2 focus:ring-[#D97745]/30 transition disabled:opacity-70" onclick="this.disabled=true; this.innerHTML='<i data-lucide=\'loader-2\' class=\'w-4 h-4 animate-spin\'></i> Đang lưu...'; this.form.submit();">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Lưu thay đổi</span>
            </button>
        </div>

    </div>
</form>
@endsection