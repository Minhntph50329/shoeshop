@extends('layouts.admin')

@section('title', 'Tài khoản & Bảo mật - Veloce')
@section('page_title', 'Tài khoản & Bảo mật')

@section('content')
<div class="w-full max-w-full space-y-3.5 overflow-x-hidden">
    <!-- Top Section: Breadcrumb & Back Action -->
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-1 text-[10px] font-semibold tracking-wider text-[#D97745] uppercase">
                <span>VELOCE</span>
                <span>/</span>
                <span>HỆ THỐNG</span>
            </div>
            <h2 class="mt-0.5 text-lg font-bold tracking-tight text-[#171717]">Quản lý Tài khoản Admin</h2>
            <p class="text-xs text-[#737373]">Cập nhật ảnh đại diện, thông tin cá nhân và mật khẩu đăng nhập hệ thống.</p>
        </div>
        <div class="flex items-center">
            <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-1.5 rounded-md border border-[#EAEAE7] bg-white px-3.5 py-2 text-xs font-medium text-[#404040] transition-colors hover:bg-[#FAFAF8]">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5 text-[#737373]"></i>
                <span>Quay lại cài đặt</span>
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="flex items-center gap-2.5 rounded-lg border border-emerald-200 bg-emerald-50/70 px-4 py-3 text-xs font-medium text-emerald-800 auto-hide-error">
        <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-600"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <form action="{{ route('admin.settings.account.save') }}" method="POST" enctype="multipart/form-data" class="w-full max-w-5xl space-y-4">
        @csrf

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            {{-- Ảnh đại diện --}}
            <div class="md:col-span-1">
                <div class="flex flex-col items-center rounded-lg border border-[#EAEAE7] bg-white p-5 text-center">
                    <div class="group relative mb-3.5 h-28 w-28 overflow-hidden rounded-full border border-[#EAEAE7] bg-[#FAFAF8]">
                        <img id="avatar_preview" src="{{ auth()->user()->avatar ? asset(auth()->user()->avatar) : '' }}" alt="Avatar" class="h-full w-full object-cover {{ auth()->user()->avatar ? '' : 'hidden' }}">
                        <div id="avatar_placeholder" class="flex h-full w-full items-center justify-center text-[#737373] {{ auth()->user()->avatar ? 'hidden' : '' }}">
                            <i data-lucide="user" class="h-10 w-10"></i>
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center bg-[#171717]/60 opacity-0 transition-opacity group-hover:opacity-100">
                            <label for="avatar_upload" class="cursor-pointer px-2 py-1 text-[11px] font-medium text-white">
                                <i data-lucide="camera" class="mx-auto mb-1 h-4 w-4"></i>
                                Đổi ảnh
                            </label>
                            <input type="file" id="avatar_upload" name="avatar" class="hidden" accept="image/*">
                        </div>
                    </div>

                    <h3 class="text-sm font-semibold text-[#171717]">{{ auth()->user()->fullname }}</h3>
                    <span class="mt-1.5 inline-flex items-center gap-1.5 rounded-full border border-[#D97745]/30 bg-[#FDF6F2] px-2.5 py-0.5 text-[11px] font-medium text-[#D97745]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#D97745]"></span>
                        Administrator
                    </span>

                    <label for="avatar_upload" class="mt-3.5 inline-flex cursor-pointer items-center gap-1.5 rounded-md border border-[#EAEAE7] bg-white px-3 py-1.5 text-xs font-medium text-[#404040] transition-colors hover:bg-[#FAFAF8]">
                        <i data-lucide="upload" class="h-3.5 w-3.5 text-[#737373]"></i>
                        <span>Chọn ảnh đại diện</span>
                    </label>

                    @error('avatar') <p class="mt-2 text-xs text-[#D97745]">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Form Thông tin & Mật khẩu --}}
            <div class="space-y-4 md:col-span-2">

                {{-- Thông tin cá nhân --}}
                <div class="rounded-lg border border-[#EAEAE7] bg-white p-5">
                    <div class="border-b border-[#EAEAE7] pb-3">
                        <h3 class="text-sm font-semibold text-[#171717]">Thông tin cá nhân</h3>
                        <p class="mt-0.5 text-xs text-[#737373]">Thông tin hiển thị và liên hệ của tài khoản quản trị.</p>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-[#171717]">Họ tên</label>
                            <input type="text" name="fullname" value="{{ old('fullname', auth()->user()->fullname) }}" class="w-full rounded-md border border-[#EAEAE7] bg-white px-3 py-2 text-xs text-[#171717] transition-colors focus:border-[#D97745] focus:outline-none">
                            @error('fullname') <p class="mt-1 text-xs text-[#D97745]">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-[#171717]">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="w-full rounded-md border border-[#EAEAE7] bg-white px-3 py-2 text-xs text-[#171717] transition-colors focus:border-[#D97745] focus:outline-none">
                            @error('phone') <p class="mt-1 text-xs text-[#D97745]">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-medium text-[#171717]">Email đăng nhập</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="w-full rounded-md border border-[#EAEAE7] bg-white px-3 py-2 text-xs text-[#171717] transition-colors focus:border-[#D97745] focus:outline-none">
                            @error('email') <p class="mt-1 text-xs text-[#D97745]">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Đổi mật khẩu --}}
                <div class="rounded-lg border border-[#EAEAE7] bg-white p-5">
                    <div class="border-b border-[#EAEAE7] pb-3">
                        <h3 class="text-sm font-semibold text-[#171717]">Đổi mật khẩu</h3>
                        <p class="mt-0.5 text-xs text-[#737373]">Để trống nếu không muốn thay đổi mật khẩu hiện tại.</p>
                    </div>

                    <div class="mt-4 space-y-3.5">
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-[#171717]">Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" class="w-full rounded-md border border-[#EAEAE7] bg-white px-3 py-2 text-xs text-[#171717] transition-colors focus:border-[#D97745] focus:outline-none md:w-2/3">
                            @error('current_password') <p class="mt-1 text-xs text-[#D97745]">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-[#171717]">Mật khẩu mới</label>
                            <input type="password" name="new_password" class="w-full rounded-md border border-[#EAEAE7] bg-white px-3 py-2 text-xs text-[#171717] transition-colors focus:border-[#D97745] focus:outline-none md:w-2/3">
                            @error('new_password') <p class="mt-1 text-xs text-[#D97745]">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-[#171717]">Xác nhận mật khẩu mới</label>
                            <input type="password" name="new_password_confirmation" class="w-full rounded-md border border-[#EAEAE7] bg-white px-3 py-2 text-xs text-[#171717] transition-colors focus:border-[#D97745] focus:outline-none md:w-2/3">
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-md bg-[#D97745] px-4 py-2 text-xs font-medium text-white transition-colors hover:bg-[#C26536] disabled:opacity-70" onclick="this.disabled=true; this.innerHTML='<i data-lucide=\'loader-2\' class=\'h-3.5 w-3.5 animate-spin\'></i> Đang lưu...'; this.form.submit();">
                        <i data-lucide="save" class="h-3.5 w-3.5"></i>
                        <span>Cập nhật tài khoản</span>
                    </button>

                    <button type="button" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="inline-flex items-center justify-center gap-1.5 rounded-md border border-[#EAEAE7] bg-white px-4 py-2 text-xs font-medium text-[#404040] transition-colors hover:bg-[#FAFAF8]">
                        <i data-lucide="log-out" class="h-3.5 w-3.5 text-[#737373]"></i>
                        <span>Đăng xuất</span>
                    </button>
                </div>

            </div>
        </div>
    </form>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('avatar_upload').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatar_preview').src = e.target.result;
                document.getElementById('avatar_preview').classList.remove('hidden');
                document.getElementById('avatar_placeholder').classList.add('hidden');
            }
            reader.readAsDataURL(e.target.files[0]);
        }
    });
</script>
@endsection