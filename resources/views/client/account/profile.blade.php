@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân - Veloce Store')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    {{-- Header --}}
    <div class="border-b border-[#E5E5E0] pb-4">
        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#737373]">Tài khoản</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-[#171717]">Hồ sơ cá nhân</h1>
    </div>

    {{-- Notifications --}}
    @if(session('success'))
        <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-md text-xs sm:text-sm flex items-center gap-2.5">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0 text-emerald-600"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs sm:text-sm flex items-center gap-2.5">
            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-[#D97745]"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- Dynamic API Alert Container --}}
    <div id="profileApiAlert" class="hidden"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        {{-- Left Sidebar (3 cols) --}}
        <div class="lg:col-span-3 space-y-4">
            <div class="bg-white p-6 rounded-lg border border-[#E5E5E0] text-center space-y-3.5">
                <div class="relative w-20 h-20 mx-auto">
                    @if($user->avatar)
                        <img id="sidebarUserAvatarImg" src="{{ asset($user->avatar) }}" alt="{{ $user->fullname }}" class="w-full h-full rounded-full object-cover border border-[#E5E5E0]">
                    @else
                        <div class="w-full h-full rounded-full bg-[#171717] text-white font-bold flex items-center justify-center text-2xl uppercase">
                            {{ substr($user->fullname ?? $user->email, 0, 1) }}
                        </div>
                    @endif
                </div>

                <div>
                    <h3 id="sidebarUserName" class="font-bold text-[#171717] text-base leading-tight">{{ $user->fullname ?? 'Chưa đặt tên' }}</h3>
                    <p id="sidebarUserEmail" class="text-xs text-[#737373] mt-1 break-all">{{ $user->email }}</p>
                </div>

                <div class="inline-block px-3 py-1 bg-[#F1F1EF] text-[#171717] rounded text-[11px] font-semibold">
                    {{ $user->isAdmin() ? 'Quản trị viên (Admin)' : 'Thành viên Veloce' }}
                </div>
            </div>

            {{-- Profile Navigation Links --}}
            <div class="bg-white p-2 rounded-lg border border-[#E5E5E0] space-y-1 text-xs font-semibold">
                <a href="#info-tab" onclick="switchTab('info')" id="tab-btn-info" class="tab-link flex items-center gap-3 px-3.5 py-2.5 rounded-md bg-[#171717] text-white transition-colors">
                    <i data-lucide="user" class="w-4 h-4"></i> Thông tin tài khoản
                </a>
                <a href="#address-tab" onclick="switchTab('address')" id="tab-btn-address" class="tab-link flex items-center gap-3 px-3.5 py-2.5 rounded-md text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717] transition-colors">
                    <i data-lucide="map-pin" class="w-4 h-4"></i> Địa chỉ giao hàng ({{ $user->addresses->count() }})
                </a>
                <a href="#password-tab" onclick="switchTab('password')" id="tab-btn-password" class="tab-link flex items-center gap-3 px-3.5 py-2.5 rounded-md text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717] transition-colors">
                    <i data-lucide="lock" class="w-4 h-4"></i> Đổi mật khẩu
                </a>
                <a href="{{ route('my-orders') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-[#737373] hover:bg-[#F1F1EF] hover:text-[#171717] transition-colors">
                    <i data-lucide="package" class="w-4 h-4"></i> Đơn hàng của tôi
                </a>
            </div>
        </div>

        {{-- Right Content Panels (9 cols) --}}
        <div class="lg:col-span-9 space-y-6">

            {{-- TAB 1: Personal Info & Bank Details --}}
            <div id="tab-content-info" class="tab-content bg-white p-6 sm:p-8 rounded-lg border border-[#E5E5E0] space-y-6">
                <div class="border-b border-[#E5E5E0] pb-4">
                    <h2 class="text-lg sm:text-xl font-bold text-[#171717]">Thông tin cá nhân &amp; Ngân hàng</h2>
                    <p class="text-xs text-[#737373] mt-0.5">Quản lý và cập nhật thông tin tài khoản của bạn</p>
                </div>

                <form id="formUpdateProfile" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" novalidate class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#737373]">Thông tin cơ bản</h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Họ và tên <span class="text-[#D97745]">*</span></label>
                                <input type="text" name="fullname" value="{{ old('fullname', $user->fullname) }}"
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                                @error('fullname') <p class="text-xs text-[#D97745] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Địa chỉ Email</label>
                                <div class="flex items-center gap-2">
                                    <input type="email" id="profileDisplayEmail" value="{{ $user->email }}" disabled
                                        class="w-full h-11 px-3.5 bg-[#F1F1EF] border border-[#E5E5E0] rounded-md text-sm text-[#737373] cursor-not-allowed">
                                    <button type="button" onclick="openChangeEmailModal()"
                                        class="shrink-0 h-11 px-4 bg-white border border-[#171717] hover:bg-[#171717] hover:text-white text-[#171717] rounded-md text-xs font-semibold transition-colors">
                                        Đổi Email
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Số điện thoại</label>
                                <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" placeholder="0912345678"
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Giới tính</label>
                                <select name="gender" class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] bg-white focus:outline-none focus:border-[#171717] transition-colors">
                                    <option value="">-- Chọn giới tính --</option>
                                    <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Nam</option>
                                    <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Nữ</option>
                                    <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Khác</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Ngày sinh</label>
                                <input type="date" name="birthday" value="{{ old('birthday', $user->birthday ? $user->birthday->format('Y-m-d') : '') }}"
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Ảnh đại diện</label>
                                <input type="file" name="avatar" accept="image/*"
                                    class="w-full py-2 px-3 border border-[#E5E5E0] rounded-md text-xs text-[#737373] file:mr-3 file:py-1.5 file:px-3 file:rounded file:border file:border-[#E5E5E0] file:text-xs file:font-semibold file:bg-[#F1F1EF] file:text-[#171717] hover:file:bg-[#E5E5E0] cursor-pointer">
                            </div>
                        </div>
                    </div>

                    {{-- Bank Account Info --}}
                    <div class="space-y-4 pt-6 border-t border-[#E5E5E0]">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#737373]">Thông tin Ngân hàng (Dùng cho hoàn tiền)</h4>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Tên ngân hàng</label>
                                <input type="text" name="bank_name" value="{{ old('bank_name', $user->bank_name) }}" placeholder="MB Bank, Vietcombank..."
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Tên chủ tài khoản</label>
                                <input type="text" name="user_bank_name" value="{{ old('user_bank_name', $user->user_bank_name) }}" placeholder="NGUYEN VAN A"
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Số tài khoản</label>
                                <input type="text" name="bank_account" value="{{ old('bank_account', $user->bank_account) }}" placeholder="123456789"
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-[#E5E5E0] flex justify-end">
                        <button type="submit" id="btnSubmitProfile" class="h-11 px-6 bg-[#171717] hover:bg-[#D97745] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors flex items-center gap-2">
                            <span id="btnProfileText">Lưu thay đổi</span>
                            <svg id="btnProfileSpinner" class="hidden animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            {{-- TAB 2: Shipping Addresses --}}
            <div id="tab-content-address" class="tab-content hidden bg-white p-6 sm:p-8 rounded-lg border border-[#E5E5E0] space-y-6">
                <div class="border-b border-[#E5E5E0] pb-4">
                    <h2 class="text-lg sm:text-xl font-bold text-[#171717]">Địa chỉ nhận hàng</h2>
                    <p class="text-xs text-[#737373] mt-0.5">Quản lý danh sách địa chỉ giao hàng của bạn</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($user->addresses as $addr)
                        <div class="address-card-item p-5 border rounded-lg relative space-y-2 {{ $addr->is_default ? 'border-[#171717] bg-[#F1F1EF]' : 'border-[#E5E5E0] bg-white' }}">
                            @if($addr->is_default)
                                <span class="absolute top-4 right-4 px-2 py-0.5 bg-[#171717] text-white rounded text-[10px] font-semibold">Mặc định</span>
                            @endif
                            <div class="flex items-center gap-2 pr-16">
                                <i data-lucide="map-pin" class="w-4 h-4 text-[#171717] shrink-0"></i>
                                <span class="font-semibold text-xs sm:text-sm text-[#171717]">{{ $addr->fullname }}</span>
                                <span class="text-[#737373] text-xs">({{ $addr->phone_number }})</span>
                            </div>
                            <p class="text-xs sm:text-sm text-[#171717] leading-relaxed">{{ $addr->address }}</p>
                            <div class="text-[11px] text-[#737373]">
                                {{ $addr->ward ? $addr->ward . ', ' : '' }}{{ $addr->district ? $addr->district . ', ' : '' }}{{ $addr->province }}
                            </div>

                            <div class="pt-2 flex justify-end">
                                <button type="button" onclick="deleteAddress({{ $addr->id }})" id="btn-del-addr-{{ $addr->id }}" class="text-[#737373] hover:text-[#D97745] text-xs font-semibold inline-flex items-center gap-1 transition-colors">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Xóa địa chỉ
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center py-8 text-[#737373] text-xs sm:text-sm">Bạn chưa thêm địa chỉ nhận hàng nào.</div>
                    @endforelse
                </div>

                {{-- Form Thêm Địa chỉ Mới --}}
                <div class="pt-6 border-t border-[#E5E5E0] space-y-4">
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-[#171717]">Thêm địa chỉ giao hàng mới</h4>

                    @if($errors->any() && old('fullname'))
                        <div class="p-3.5 bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717] rounded-md text-xs space-y-1">
                            @foreach($errors->all() as $error)
                                <p class="flex items-center gap-1.5"><i data-lucide="x-circle" class="w-4 h-4 text-[#D97745]"></i> {{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form id="formStoreAddress" action="{{ route('profile.address.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Họ tên người nhận <span class="text-[#D97745]">*</span></label>
                                <input type="text" name="fullname" value="{{ old('fullname', $user->fullname) }}" placeholder="Nguyễn Văn A"
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                                @error('fullname') <p class="text-xs text-[#D97745] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">SĐT người nhận <span class="text-[#D97745]">*</span></label>
                                <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" placeholder="0912345678"
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                                @error('phone_number') <p class="text-xs text-[#D97745] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="relative">
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Tỉnh / Thành phố <span class="text-[#D97745]">*</span></label>
                                <input type="text" id="provinceInput" name="province" autocomplete="off" placeholder="Gõ để tìm kiếm..."
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                                <div id="provinceList" class="absolute left-0 w-full max-h-60 overflow-y-auto bg-white border border-[#E5E5E0] rounded-md shadow-md z-50 mt-1 hidden divide-y divide-[#E5E5E0]"></div>
                                @error('province') <p class="text-xs text-[#D97745] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="relative">
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Quận / Huyện <span class="text-[#D97745]">*</span></label>
                                <input type="text" id="districtInput" name="district" disabled autocomplete="off" placeholder="Chọn tỉnh trước..."
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors disabled:bg-[#F1F1EF] disabled:text-[#737373] disabled:cursor-not-allowed">
                                <div id="districtList" class="absolute left-0 w-full max-h-60 overflow-y-auto bg-white border border-[#E5E5E0] rounded-md shadow-md z-50 mt-1 hidden divide-y divide-[#E5E5E0]"></div>
                                @error('district') <p class="text-xs text-[#D97745] mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="relative">
                                <label class="block text-xs font-semibold text-[#171717] mb-1.5">Phường / Xã <span class="text-[#D97745]">*</span></label>
                                <input type="text" id="wardInput" name="ward" disabled autocomplete="off" placeholder="Chọn huyện trước..."
                                    class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors disabled:bg-[#F1F1EF] disabled:text-[#737373] disabled:cursor-not-allowed">
                                <div id="wardList" class="absolute left-0 w-full max-h-60 overflow-y-auto bg-white border border-[#E5E5E0] rounded-md shadow-md z-50 mt-1 hidden divide-y divide-[#E5E5E0]"></div>
                                @error('ward') <p class="text-xs text-[#D97745] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#171717] mb-1.5">Tên đường, Tòa nhà, Số nhà <span class="text-[#D97745]">*</span></label>
                            <input type="text" id="streetInput" disabled placeholder="Nhập số nhà, tên đường cụ thể..."
                                class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors disabled:bg-[#F1F1EF] disabled:text-[#737373] disabled:cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#171717] mb-1.5">Địa chỉ hiển thị đầy đủ</label>
                            <input type="text" id="compiledAddressInput" name="address" readonly placeholder="Địa chỉ sẽ tự động tạo..."
                                class="w-full h-11 px-3.5 bg-[#F1F1EF] border border-[#E5E5E0] rounded-md text-sm text-[#737373] cursor-not-allowed">
                            @error('address') <p class="text-xs text-[#D97745] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_default" value="1" class="w-4 h-4 rounded accent-[#171717]">
                                <span class="text-xs font-semibold text-[#171717]">Đặt làm địa chỉ mặc định</span>
                            </label>
                            <select name="address_type" class="h-9 px-3 border border-[#E5E5E0] rounded-md text-xs font-medium text-[#171717] bg-white">
                                <option value="home">Nhà riêng</option>
                                <option value="office">Văn phòng</option>
                                <option value="other">Khác</option>
                            </select>
                        </div>

                        <button type="submit" id="btnSubmitAddress" class="h-11 px-6 bg-[#171717] hover:bg-[#D97745] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors flex items-center gap-2">
                            <span id="btnAddressText">Thêm địa chỉ mới</span>
                            <svg id="btnAddressSpinner" class="hidden animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            {{-- TAB 3: Change Password --}}
            <div id="tab-content-password" class="tab-content hidden bg-white p-6 sm:p-8 rounded-lg border border-[#E5E5E0] space-y-6">
                <div class="border-b border-[#E5E5E0] pb-4">
                    <h2 class="text-lg sm:text-xl font-bold text-[#171717]">Đổi mật khẩu</h2>
                    <p class="text-xs text-[#737373] mt-0.5">Cập nhật mật khẩu định kỳ để bảo vệ tài khoản của bạn</p>
                </div>

                <form id="formUpdatePassword" action="{{ route('profile.password.update') }}" method="POST" class="space-y-4 max-w-md">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-[#171717] mb-1.5">Mật khẩu hiện tại <span class="text-[#D97745]">*</span></label>
                        <input type="password" name="current_password" placeholder="••••••••"
                            class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                        @error('current_password') <p class="text-xs text-[#D97745] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#171717] mb-1.5">Mật khẩu mới <span class="text-[#D97745]">*</span></label>
                        <input type="password" name="password" placeholder="Tối thiểu 6 ký tự"
                            class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                        @error('password') <p class="text-xs text-[#D97745] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#171717] mb-1.5">Xác nhận mật khẩu mới <span class="text-[#D97745]">*</span></label>
                        <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu mới"
                            class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                    </div>

                    <div class="pt-2">
                        <button type="submit" id="btnSubmitPassword" class="h-11 px-6 bg-[#171717] hover:bg-[#D97745] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors flex items-center gap-2">
                            <span id="btnPasswordText">Cập nhật mật khẩu</span>
                            <svg id="btnPasswordSpinner" class="hidden animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>

<script>
function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-link').forEach(el => {
        el.classList.remove('bg-[#171717]', 'text-white');
        el.classList.add('text-[#737373]', 'hover:bg-[#F1F1EF]', 'hover:text-[#171717]');
    });

    const targetContent = document.getElementById('tab-content-' + tabName);
    const targetBtn = document.getElementById('tab-btn-' + tabName);

    if (targetContent) targetContent.classList.remove('hidden');
    if (targetBtn) {
        targetBtn.classList.add('bg-[#171717]', 'text-white');
        targetBtn.classList.remove('text-[#737373]', 'hover:bg-[#F1F1EF]', 'hover:text-[#171717]');
    }
}

@if($errors->any() && (old('province') !== null || $errors->has('province') || $errors->has('district') || $errors->has('ward') || $errors->has('address')))
    switchTab('address');
@elseif($errors->any() && ($errors->has('current_password') || $errors->has('password')))
    switchTab('password');
@endif

document.addEventListener('DOMContentLoaded', function () {
    const provinceInput = document.getElementById('provinceInput');
    const provinceList = document.getElementById('provinceList');
    const districtInput = document.getElementById('districtInput');
    const districtList = document.getElementById('districtList');
    const wardInput = document.getElementById('wardInput');
    const wardList = document.getElementById('wardList');
    const streetInput = document.getElementById('streetInput');
    const compiledInput = document.getElementById('compiledAddressInput');

    let allProvinces = [];
    let districts = [];
    let wards = [];

    if (!provinceInput) return;

    fetch('https://provinces.open-api.vn/api/?depth=1')
        .then(res => res.json())
        .then(data => {
            allProvinces = data;
        })
        .catch(err => {
            console.error('Không thể tải dữ liệu Tỉnh/Thành phố:', err);
        });

    function renderSuggestions(inputElement, listElement, getDataList, onSelect) {
        inputElement.addEventListener('focus', () => {
            filterAndShow();
        });

        document.addEventListener('click', (e) => {
            if (!inputElement.contains(e.target) && !listElement.contains(e.target)) {
                listElement.classList.add('hidden');
            }
        });

        inputElement.addEventListener('input', () => {
            filterAndShow();
        });

        function filterAndShow() {
            const dataList = getDataList();
            const query = inputElement.value.trim().toLowerCase();
            const filtered = dataList.filter(item => item.name.toLowerCase().includes(query));

            if (filtered.length > 0) {
                listElement.innerHTML = filtered.map(item => `
                    <div class="px-3.5 py-2.5 text-xs text-[#171717] hover:bg-[#F1F1EF] cursor-pointer font-medium transition-colors" data-code="${item.code}">
                        ${item.name}
                    </div>
                `).join('');
                listElement.classList.remove('hidden');

                listElement.querySelectorAll('[data-code]').forEach(el => {
                    el.addEventListener('click', () => {
                        const code = el.getAttribute('data-code');
                        const name = el.innerText.trim();
                        inputElement.value = name;
                        listElement.classList.add('hidden');
                        onSelect(code, name);
                    });
                });
            } else {
                listElement.innerHTML = `<div class="px-3.5 py-2.5 text-xs text-[#737373]">Không tìm thấy kết quả</div>`;
                listElement.classList.remove('hidden');
            }
        }
    }

    renderSuggestions(provinceInput, provinceList, () => allProvinces, (code, name) => {
        districtInput.value = '';
        districtInput.disabled = true;
        districtInput.placeholder = 'Đang tải danh sách quận/huyện...';
        districtList.classList.add('hidden');

        wardInput.value = '';
        wardInput.disabled = true;
        wardInput.placeholder = 'Chọn huyện trước...';
        wardList.classList.add('hidden');

        streetInput.value = '';
        streetInput.disabled = true;

        updateCompiledAddress();

        fetch(`https://provinces.open-api.vn/api/p/${code}?depth=2`)
            .then(res => res.json())
            .then(data => {
                districts = data.districts || [];
                districtInput.disabled = false;
                districtInput.placeholder = 'Gõ để tìm quận/huyện...';
                setupDistrictSuggestions();
            })
            .catch(err => {
                console.error('Lỗi tải danh sách Quận/Huyện:', err);
                districtInput.placeholder = 'Không thể tải quận/huyện';
            });
    });

    function setupDistrictSuggestions() {
        renderSuggestions(districtInput, districtList, () => districts, (code, name) => {
            wardInput.value = '';
            wardInput.disabled = true;
            wardInput.placeholder = 'Đang tải danh sách phường/xã...';
            wardList.classList.add('hidden');

            streetInput.value = '';
            streetInput.disabled = true;

            updateCompiledAddress();

            fetch(`https://provinces.open-api.vn/api/d/${code}?depth=2`)
                .then(res => res.json())
                .then(data => {
                    wards = data.wards || [];
                    wardInput.disabled = false;
                    wardInput.placeholder = 'Gõ để tìm phường/xã...';
                    setupWardSuggestions();
                })
                .catch(err => {
                    console.error('Lỗi tải danh sách Phường/Xã:', err);
                    wardInput.placeholder = 'Không thể tải phường/xã';
                });
        });
    }

    function setupWardSuggestions() {
        renderSuggestions(wardInput, wardList, () => wards, (code, name) => {
            streetInput.disabled = false;
            streetInput.placeholder = 'Nhập số nhà, ngõ ngách, tên đường...';
            updateCompiledAddress();
        });
    }

    streetInput.addEventListener('input', updateCompiledAddress);

    function updateCompiledAddress() {
        const p = provinceInput.value.trim();
        const d = districtInput.value.trim();
        const w = wardInput.value.trim();
        const s = streetInput.value.trim();

        const parts = [];
        if (s) parts.push(s);
        if (w) parts.push(w);
        if (d) parts.push(d);
        if (p) parts.push(p);

        compiledInput.value = parts.join(', ');
    }
});

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
    || document.querySelector('input[name="_token"]')?.value
    || '';

function showProfileAlert(message, type = 'success') {
    const alertBox = document.getElementById('profileApiAlert');
    if (!alertBox) return;
    const isSuccess = type === 'success';
    alertBox.className = 'p-3.5 rounded-md text-xs sm:text-sm flex items-center gap-2.5 transition-all ' +
        (isSuccess ? 'bg-emerald-50 border border-emerald-200 text-emerald-700' : 'bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717]');
    alertBox.innerHTML = '<i data-lucide="' + (isSuccess ? 'check-circle' : 'alert-circle') + '" class="w-4 h-4 shrink-0 ' +
        (isSuccess ? 'text-emerald-600' : 'text-[#D97745]') + '"></i><div>' + message + '</div>';
    alertBox.classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
    alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    setTimeout(() => {
        alertBox.classList.add('hidden');
    }, 5000);
}

document.addEventListener('DOMContentLoaded', function () {
    fetch('/api/client/profile', {
        headers: { 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .catch(e => console.log('Profile API check:', e));
});

const formProfile = document.getElementById('formUpdateProfile');
if (formProfile) {
    formProfile.addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn = document.getElementById('btnSubmitProfile');
        const btnText = document.getElementById('btnProfileText');
        const spinner = document.getElementById('btnProfileSpinner');

        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-not-allowed');
        if (spinner) spinner.classList.remove('hidden');
        if (btnText) btnText.textContent = 'Đang lưu...';

        const formData = new FormData(formProfile);

        try {
            const res = await fetch('/api/client/profile', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: formData,
            });
            const data = await res.json();
            if (!res.ok) throw data;

            showProfileAlert(data.message || 'Cập nhật thông tin cá nhân thành công!', 'success');

            if (data.data?.fullname) {
                const nameEl = document.getElementById('sidebarUserName');
                if (nameEl) nameEl.textContent = data.data.fullname;
            }
            if (data.data?.avatar_url) {
                const imgEl = document.getElementById('sidebarUserAvatarImg');
                if (imgEl) imgEl.src = data.data.avatar_url;
            }

        } catch (err) {
            let msg = err.message || 'Cập nhật thông tin thất bại.';
            if (err.errors) {
                const firstKey = Object.keys(err.errors)[0];
                if (firstKey && err.errors[firstKey][0]) {
                    msg = err.errors[firstKey][0];
                }
            }
            showProfileAlert(msg, 'error');
        } finally {
            btn.disabled = false;
            btn.classList.remove('opacity-75', 'cursor-not-allowed');
            if (spinner) spinner.classList.add('hidden');
            if (btnText) btnText.textContent = 'Lưu thay đổi';
        }
    });
}

const formPass = document.getElementById('formUpdatePassword');
if (formPass) {
    formPass.addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn = document.getElementById('btnSubmitPassword');
        const btnText = document.getElementById('btnPasswordText');
        const spinner = document.getElementById('btnPasswordSpinner');

        const currentPassword = formPass.querySelector('input[name="current_password"]')?.value;
        const password = formPass.querySelector('input[name="password"]')?.value;
        const passwordConfirmation = formPass.querySelector('input[name="password_confirmation"]')?.value;

        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-not-allowed');
        if (spinner) spinner.classList.remove('hidden');
        if (btnText) btnText.textContent = 'Đang đổi mật khẩu...';

        try {
            const res = await fetch('/api/client/profile/password', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    current_password: currentPassword,
                    password: password,
                    password_confirmation: passwordConfirmation,
                }),
            });
            const data = await res.json();
            if (!res.ok) throw data;

            showProfileAlert(data.message || 'Đổi mật khẩu thành công!', 'success');
            formPass.reset();

        } catch (err) {
            let msg = err.message || 'Đổi mật khẩu thất bại.';
            if (err.errors) {
                const firstKey = Object.keys(err.errors)[0];
                if (firstKey && err.errors[firstKey][0]) {
                    msg = err.errors[firstKey][0];
                }
            }
            showProfileAlert(msg, 'error');
        } finally {
            btn.disabled = false;
            btn.classList.remove('opacity-75', 'cursor-not-allowed');
            if (spinner) spinner.classList.add('hidden');
            if (btnText) btnText.textContent = 'Cập nhật mật khẩu';
        }
    });
}

const formAddr = document.getElementById('formStoreAddress');
if (formAddr) {
    formAddr.addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn = document.getElementById('btnSubmitAddress');
        const btnText = document.getElementById('btnAddressText');
        const spinner = document.getElementById('btnAddressSpinner');

        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-not-allowed');
        if (spinner) spinner.classList.remove('hidden');
        if (btnText) btnText.textContent = 'Đang thêm...';

        const payload = {
            fullname: formAddr.querySelector('input[name="fullname"]')?.value.trim(),
            phone_number: formAddr.querySelector('input[name="phone_number"]')?.value.trim(),
            province: document.getElementById('provinceInput')?.value.trim(),
            district: document.getElementById('districtInput')?.value.trim(),
            ward: document.getElementById('wardInput')?.value.trim(),
            street: document.getElementById('streetInput')?.value.trim(),
            address: document.getElementById('compiledAddressInput')?.value.trim(),
            is_default: formAddr.querySelector('input[name="is_default"]')?.checked ? 1 : 0,
            address_type: formAddr.querySelector('select[name="address_type"]')?.value || 'home',
        };

        try {
            const res = await fetch('/api/client/profile/addresses', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (!res.ok) throw data;

            showProfileAlert(data.message || 'Thêm địa chỉ giao hàng thành công!', 'success');
            setTimeout(() => {
                window.location.reload();
            }, 600);

        } catch (err) {
            let msg = err.message || 'Thêm địa chỉ thất bại.';
            if (err.errors) {
                const firstKey = Object.keys(err.errors)[0];
                if (firstKey && err.errors[firstKey][0]) {
                    msg = err.errors[firstKey][0];
                }
            }
            showProfileAlert(msg, 'error');
            btn.disabled = false;
            btn.classList.remove('opacity-75', 'cursor-not-allowed');
            if (spinner) spinner.classList.add('hidden');
            if (btnText) btnText.textContent = 'Thêm địa chỉ mới';
        }
    });
}

async function deleteAddress(addressId) {
    if (!confirm('Bạn có chắc muốn xóa địa chỉ này?')) return;

    const btn = document.getElementById('btn-del-addr-' + addressId);
    if (btn) btn.disabled = true;

    try {
        const res = await fetch('/api/client/profile/addresses/' + addressId, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
        });
        const data = await res.json();
        if (!res.ok) throw data;

        showProfileAlert(data.message || 'Đã xóa địa chỉ thành công.', 'success');
        const card = btn?.closest('.address-card-item');
        if (card) {
            card.style.transition = 'opacity 0.25s ease';
            card.style.opacity = '0';
            setTimeout(() => card.remove(), 250);
        }
    } catch (err) {
        if (btn) btn.disabled = false;
        showProfileAlert(err.message || 'Không thể xóa địa chỉ.', 'error');
    }
}

let changeEmailTimer = null;
let pendingNewEmail = '';

function openChangeEmailModal() {
    const modal = document.getElementById('changeEmailModal');
    if (!modal) return;
    resetChangeEmailModal();
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (window.lucide) lucide.createIcons();
}

function closeChangeEmailModal() {
    const modal = document.getElementById('changeEmailModal');
    if (!modal) return;
    if (changeEmailTimer) { clearInterval(changeEmailTimer); changeEmailTimer = null; }
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function resetChangeEmailModal() {
    if (changeEmailTimer) { clearInterval(changeEmailTimer); changeEmailTimer = null; }
    pendingNewEmail = '';
    const alertEl = document.getElementById('changeEmailAlert');
    if (alertEl) { alertEl.className = 'hidden'; alertEl.innerHTML = ''; }
    document.getElementById('changeEmailStep1').classList.remove('hidden');
    document.getElementById('changeEmailStep2').classList.add('hidden');
    document.getElementById('inputNewEmail').value = '';
    document.getElementById('inputChangeEmailOtp').value = '';
}

function showChangeEmailAlert(message, type) {
    const alertEl = document.getElementById('changeEmailAlert');
    if (!alertEl) return;
    const isOk = type === 'success';
    alertEl.className = 'p-3 rounded-md text-xs flex items-start gap-2 ' + (isOk
        ? 'bg-emerald-50 border border-emerald-200 text-emerald-700'
        : 'bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717]');
    alertEl.innerHTML = `<i data-lucide="${isOk ? 'check-circle' : 'alert-circle'}" class="w-4 h-4 shrink-0 mt-0.5"></i><span>${message}</span>`;
    alertEl.classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
}

function startChangeEmailCountdown(seconds) {
    if (changeEmailTimer) clearInterval(changeEmailTimer);
    let remaining = parseInt(seconds, 10) || 60;
    const countdownEl = document.getElementById('changeEmailCountdown');
    const resendBtn = document.getElementById('btnResendChangeEmailOtp');

    const update = () => {
        if (remaining > 0) {
            if (countdownEl) countdownEl.textContent = remaining + 's';
            if (resendBtn) {
                resendBtn.disabled = true;
                resendBtn.textContent = `Gửi lại mã (${remaining}s)`;
            }
        } else {
            clearInterval(changeEmailTimer);
            changeEmailTimer = null;
            if (countdownEl) countdownEl.textContent = 'Hết hạn';
            if (resendBtn) {
                resendBtn.disabled = false;
                resendBtn.textContent = 'Gửi lại mã OTP';
            }
        }
    };

    update();
    changeEmailTimer = setInterval(() => {
        remaining -= 1;
        update();
    }, 1000);
}

async function sendChangeEmailOtpRequest(email) {
    const res = await fetch('/api/client/profile/change-email/send-otp', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ new_email: email }),
    });
    const data = await res.json();
    if (!res.ok) throw data;
    return data;
}

document.getElementById('formSendChangeEmailOtp')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const btn = document.getElementById('btnSendChangeEmailOtp');
    const email = document.getElementById('inputNewEmail').value.trim();

    btn.disabled = true;
    btn.textContent = 'Đang gửi mã...';

    try {
        const result = await sendChangeEmailOtpRequest(email);
        pendingNewEmail = result.data?.new_email || email;
        document.getElementById('displayTargetNewEmail').textContent = pendingNewEmail;
        document.getElementById('changeEmailStep1').classList.add('hidden');
        document.getElementById('changeEmailStep2').classList.remove('hidden');
        document.getElementById('inputChangeEmailOtp').value = '';
        document.getElementById('inputChangeEmailOtp').focus();
        startChangeEmailCountdown(result.data?.expires_in || 60);
        showChangeEmailAlert(result.message, 'success');
    } catch (err) {
        showChangeEmailAlert(err.message || 'Không thể gửi mã OTP.', 'error');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Gửi mã OTP';
    }
});

document.getElementById('btnResendChangeEmailOtp')?.addEventListener('click', async function () {
    if (!pendingNewEmail || this.disabled) return;
    this.disabled = true;
    this.textContent = 'Đang gửi lại...';
    try {
        const result = await sendChangeEmailOtpRequest(pendingNewEmail);
        document.getElementById('inputChangeEmailOtp').value = '';
        document.getElementById('inputChangeEmailOtp').focus();
        startChangeEmailCountdown(result.data?.expires_in || 60);
        showChangeEmailAlert(result.message, 'success');
    } catch (err) {
        this.disabled = false;
        this.textContent = 'Gửi lại mã OTP';
        showChangeEmailAlert(err.message || 'Không thể gửi lại mã OTP.', 'error');
    }
});

document.getElementById('formVerifyChangeEmailOtp')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const btn = document.getElementById('btnVerifyChangeEmailOtp');
    const otp = document.getElementById('inputChangeEmailOtp').value.trim();

    if (!/^\d{6}$/.test(otp)) {
        showChangeEmailAlert('Vui lòng nhập đủ 6 chữ số OTP.', 'error');
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Đang xác nhận...';

    try {
        const res = await fetch('/api/client/profile/change-email/verify-otp', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ new_email: pendingNewEmail, otp }),
        });
        const data = await res.json();
        if (!res.ok) throw data;

        const updatedEmail = data.data?.email || pendingNewEmail;
        const displayInput = document.getElementById('profileDisplayEmail');
        const sidebarEmail = document.getElementById('sidebarUserEmail');
        if (displayInput) displayInput.value = updatedEmail;
        if (sidebarEmail) sidebarEmail.textContent = updatedEmail;

        closeChangeEmailModal();
        showProfileAlert(data.message || 'Đổi địa chỉ email mới thành công!', 'success');
    } catch (err) {
        showChangeEmailAlert(err.message || 'Mã OTP không đúng hoặc đã hết hạn.', 'error');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Xác nhận đổi Email';
    }
});
</script>

{{-- Modal Đổi Email mới với OTP --}}
<div id="changeEmailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white w-full max-w-md rounded-lg border border-[#E5E5E0] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E5E5E0] flex items-center justify-between bg-[#FAFAF8]">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-md bg-[#F1F1EF] text-[#171717] flex items-center justify-center border border-[#E5E5E0]">
                    <i data-lucide="mail" class="w-4 h-4"></i>
                </span>
                <h3 class="text-sm font-bold text-[#171717]">Đổi địa chỉ Email mới</h3>
            </div>
            <button type="button" onclick="closeChangeEmailModal()" class="p-1.5 rounded-md text-[#737373] hover:text-[#171717] hover:bg-[#F1F1EF] transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-6 space-y-4">
            <div id="changeEmailAlert" class="hidden"></div>

            {{-- Step 1: Nhập Email mới --}}
            <div id="changeEmailStep1">
                <form id="formSendChangeEmailOtp" novalidate class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#171717] mb-1.5">Email mới <span class="text-[#D97745]">*</span></label>
                        <input type="email" id="inputNewEmail" placeholder="new-email@example.com"
                            class="w-full h-11 px-3.5 border border-[#E5E5E0] rounded-md text-sm text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                        <p class="text-[11px] text-[#737373] mt-1.5">Mã OTP gồm 6 chữ số (hiệu lực 1 phút) sẽ được gửi đến email mới này.</p>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeChangeEmailModal()" class="h-10 px-4 rounded-md border border-[#E5E5E0] bg-white hover:bg-[#F1F1EF] text-[#737373] text-xs font-semibold transition-colors">Hủy</button>
                        <button type="submit" id="btnSendChangeEmailOtp" class="h-10 px-5 rounded-md bg-[#171717] hover:bg-[#D97745] text-white text-xs font-semibold transition-colors">Gửi mã OTP</button>
                    </div>
                </form>
            </div>

            {{-- Step 2: Nhập mã OTP --}}
            <div id="changeEmailStep2" class="hidden space-y-4">
                <div class="p-3.5 bg-[#F1F1EF] border border-[#E5E5E0] rounded-md text-center space-y-1.5">
                    <p class="text-xs text-[#737373]">Mã OTP đã được gửi đến <strong id="displayTargetNewEmail" class="text-[#171717]"></strong></p>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-white border border-[#E5E5E0] text-[#D97745] text-[11px] font-semibold">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        <span>Hiệu lực còn: <span id="changeEmailCountdown" class="font-bold tabular-nums">60s</span></span>
                    </div>
                </div>

                <form id="formVerifyChangeEmailOtp" novalidate class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#171717] mb-1.5">Mã OTP (6 chữ số)</label>
                        <input type="text" id="inputChangeEmailOtp" maxlength="6" inputmode="numeric" placeholder="••••••"
                            class="w-full h-12 px-4 border border-[#E5E5E0] rounded-md text-center text-lg font-bold tracking-[0.5em] text-[#171717] focus:outline-none focus:border-[#171717] transition-colors">
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <button type="button" onclick="resetChangeEmailModal()" class="font-medium text-[#737373] hover:text-[#171717]">Đổi email khác</button>
                        <button type="button" id="btnResendChangeEmailOtp" disabled class="font-semibold text-[#171717] hover:text-[#D97745] disabled:text-[#737373] disabled:cursor-not-allowed">Gửi lại mã (60s)</button>
                    </div>
                    <button type="submit" id="btnVerifyChangeEmailOtp" class="w-full h-11 rounded-md bg-[#171717] hover:bg-[#D97745] text-white text-xs sm:text-sm font-semibold transition-colors">
                        Xác nhận đổi Email
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
