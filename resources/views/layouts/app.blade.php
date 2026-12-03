<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Veloce eCommerce')</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#FAFAF8] text-[#171717] antialiased min-h-screen flex flex-col selection:bg-[#D97745]/20 selection:text-[#171717]">

    <!-- Header / Navigation -->
    <header class="sticky top-0 z-50 bg-[#FAFAF8]/95 backdrop-blur-md border-b border-[#E5E5E0] text-[#171717] transition-colors">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 h-16 sm:h-[72px] flex items-center justify-between gap-3 sm:gap-6">
            <div class="flex items-center gap-3 shrink-0">
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 -ml-2 hover:bg-[#F1F1EF] rounded-lg text-[#171717] focus:outline-none transition-colors" aria-label="Menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <a href="/" class="flex items-center gap-2.5 group">
                    <span class="w-7 h-7 rounded-md bg-[#171717] text-[#FAFAF8] font-black text-xs flex items-center justify-center tracking-tight transition-colors group-hover:bg-[#D97745]">V</span>
                    <span class="font-black text-lg sm:text-xl tracking-[0.14em] text-[#171717]">VELOCE<span class="text-[#D97745]">.</span></span>
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="hidden lg:flex items-center gap-6 xl:gap-8 text-[13px] tracking-wide shrink-0">
                <a href="/" class="py-1.5 transition-colors {{ request()->is('/') ? 'text-[#171717] font-bold border-b-2 border-[#D97745]' : 'text-[#737373] font-medium hover:text-[#171717]' }}">Trang chủ</a>
                <a href="/shop" class="py-1.5 transition-colors {{ request()->is('shop*') ? 'text-[#171717] font-bold border-b-2 border-[#D97745]' : 'text-[#737373] font-medium hover:text-[#171717]' }}">Cửa hàng</a>
                <a href="/blog" class="py-1.5 transition-colors {{ request()->is('blog*') ? 'text-[#171717] font-bold border-b-2 border-[#D97745]' : 'text-[#737373] font-medium hover:text-[#171717]' }}">Tin tức</a>
                <a href="/contact" class="py-1.5 transition-colors {{ request()->is('contact*') ? 'text-[#171717] font-bold border-b-2 border-[#D97745]' : 'text-[#737373] font-medium hover:text-[#171717]' }}">Liên hệ</a>
            </nav>

            <!-- Search Bar (Desktop) -->
            <div class="relative flex-1 max-w-sm md:max-w-md lg:max-w-lg hidden md:block">
                <form action="{{ route('shop') }}" method="GET" class="relative w-full" id="header-search-form">
                    <input type="text"
                           name="q"
                           id="header-search-input"
                           value="{{ request('q') }}"
                           autocomplete="off"
                           placeholder="Tìm kiếm giày, thương hiệu, danh mục..."
                           class="w-full bg-white text-[#171717] placeholder-[#737373] text-xs sm:text-[13px] rounded-lg pl-10 pr-9 py-2.5 border border-[#E5E5E0] focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 focus:outline-none transition-colors">
                    <div class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-[#737373]">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <button type="button" id="header-search-clear" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-[#737373] hover:text-[#171717] p-0.5 rounded-full">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </form>

                <!-- Live Search Dropdown Popup -->
                <div id="header-search-results" class="hidden absolute left-0 right-0 top-full mt-2 bg-[#FAFAF8] border border-[#E5E5E0] rounded-lg shadow-lg overflow-hidden z-50 text-[#171717]">
                    <!-- Dynamic Content -->
                </div>
            </div>

            <!-- Action Icons (Right) -->
            <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                <!-- Mobile Search Toggle Button -->
                <button id="mobile-search-toggle" class="md:hidden p-2 hover:bg-[#F1F1EF] rounded-lg text-[#171717] transition-colors" aria-label="Tìm kiếm">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </button>

                <!-- Mini Cart Dropdown -->
                <div class="relative group">
                    @php
                        $cart = auth()->check() ? auth()->user()->activeCart : null;
                        $cartCount = $cart ? $cart->items->sum('quantity') : 0;
                        $cartItems = $cart ? $cart->items()->with(['product.images', 'variant'])->get() : collect();
                    @endphp
                    <a href="{{ route('cart') }}" class="relative p-2 hover:bg-[#F1F1EF] rounded-lg text-[#171717] block focus:outline-none transition-colors" title="Giỏ hàng">
                        <i data-lucide="shopping-bag" class="w-5 h-5 stroke-[1.75]"></i>
                        @if($cartCount > 0)
                            <span class="absolute top-0.5 right-0.5 bg-[#D97745] text-white text-[9px] font-bold min-w-[16px] h-4 px-1 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                        @else
                            <span class="absolute top-0.5 right-0.5 bg-[#F1F1EF] text-[#737373] border border-[#E5E5E0] text-[9px] font-bold min-w-[16px] h-4 px-1 rounded-full flex items-center justify-center">0</span>
                        @endif
                    </a>

                    <!-- Dropdown Content -->
                    <div class="absolute right-0 top-full pt-2 w-80 bg-white text-[#171717] rounded-xl shadow-lg shadow-black/5 border border-[#E5E5E0] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="px-5 py-3.5 border-b border-[#F1F1EF] flex items-center justify-between">
                            <h4 class="font-bold text-[#171717] text-xs uppercase tracking-wider">Giỏ hàng</h4>
                            <span class="text-[11px] font-semibold text-[#737373] bg-[#F1F1EF] px-2 py-0.5 rounded">{{ $cartCount }} sản phẩm</span>
                        </div>

                        <div class="max-h-[60vh] overflow-y-auto overscroll-contain">
                            @if($cartItems->count() > 0)
                                <div class="divide-y divide-[#F1F1EF]">
                                    @foreach($cartItems as $item)
                                        @php
                                            $variant = $item->variant;
                                            if ($variant && $variant->image) {
                                                $img = asset($variant->image);
                                            } elseif ($item->product && $item->product->image) {
                                                $img = asset($item->product->image);
                                            } elseif ($item->product && $item->product->images->first()) {
                                                $img = asset($item->product->images->first()->url);
                                            } else {
                                                $img = 'https://placehold.co/80x80/f1f1ef/737373?text=No+Img';
                                            }
                                            $variantAttributes = $variant ? $variant->attributeValues->map(fn($av) => $av->value)->implode(', ') : null;
                                        @endphp
                                        <div class="px-5 py-3.5 flex gap-3.5 hover:bg-[#FAFAF8] transition-colors">
                                            <div class="w-14 h-14 rounded-lg border border-[#E5E5E0] bg-[#F1F1EF] overflow-hidden shrink-0">
                                                <img src="{{ $img }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                            </div>
                                            <div class="flex-1 min-w-0 flex flex-col justify-between py-0.5">
                                                <div>
                                                    <h5 class="text-xs font-semibold text-[#171717] line-clamp-2 leading-tight">
                                                        <a href="{{ route('products.show', $item->product->slug ?? $item->product->id) }}" class="hover:text-[#D97745] transition-colors">{{ $item->product->name }}</a>
                                                    </h5>
                                                    @if($variantAttributes)
                                                        <p class="text-[10px] text-[#737373] mt-1 font-medium">{{ $variantAttributes }}</p>
                                                    @endif
                                                </div>
                                                <div class="flex items-center justify-between mt-1.5">
                                                    <span class="text-xs font-bold text-[#171717]">{{ format_price($item->price_at_time) }}</span>
                                                    <span class="text-[11px] font-medium text-[#737373]">SL: {{ $item->quantity }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="px-5 py-8 text-center flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-[#F1F1EF] rounded-full flex items-center justify-center mb-3">
                                        <i data-lucide="shopping-cart" class="w-5 h-5 text-[#737373]"></i>
                                    </div>
                                    <p class="text-xs font-semibold text-[#171717]">Giỏ hàng trống</p>
                                    <p class="text-[11px] text-[#737373] mt-1">Chưa có sản phẩm nào trong giỏ</p>
                                </div>
                            @endif
                        </div>

                        @if($cartItems->count() > 0)
                            <div class="p-4 border-t border-[#F1F1EF] bg-[#FAFAF8] rounded-b-xl space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] font-semibold text-[#737373] uppercase tracking-wider">Tổng tạm tính</span>
                                    @php
                                        $subtotal = $cartItems->sum(function($item) {
                                            return $item->price_at_time * $item->quantity;
                                        });
                                    @endphp
                                    <span class="text-sm font-black text-[#171717]">{{ format_price($subtotal) }}</span>
                                </div>
                                <a href="{{ route('cart') }}" class="flex items-center justify-center w-full py-2.5 bg-[#171717] hover:bg-[#D97745] text-[#FAFAF8] text-xs font-bold rounded-lg transition-colors">
                                    Xem giỏ hàng
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                @php
                    $wishlistCount = auth()->check()
                        ? \App\Models\Wishlist::where('user_id', auth()->id())->count()
                        : 0;
                @endphp
                <a href="{{ route('wishlist') }}" class="relative p-2 hover:bg-[#F1F1EF] rounded-lg text-[#171717] transition-colors" title="Yêu thích">
                    <i data-lucide="heart" class="w-5 h-5 stroke-[1.75] {{ $wishlistCount > 0 ? 'text-[#D97745]' : '' }}"></i>
                    @if($wishlistCount > 0)
                        <span class="absolute top-0.5 right-0.5 bg-[#D97745] text-white text-[9px] font-bold min-w-[16px] h-4 px-1 rounded-full flex items-center justify-center">
                            {{ $wishlistCount > 99 ? '99+' : $wishlistCount }}
                        </span>
                    @endif
                </a>

                @php
                    $compareCount = count(session()->get('compare', []));
                @endphp
                <a href="{{ route('compare.index') }}" class="relative p-2 hover:bg-[#F1F1EF] rounded-lg text-[#171717] transition-colors hidden sm:inline-flex" title="So sánh">
                    <i data-lucide="bar-chart-2" class="w-5 h-5 stroke-[1.75] {{ $compareCount > 0 ? 'text-[#D97745]' : '' }}"></i>
                    @if($compareCount > 0)
                        <span class="absolute top-0.5 right-0.5 bg-[#171717] text-[#FAFAF8] text-[9px] font-bold min-w-[16px] h-4 px-1 rounded-full flex items-center justify-center">
                            {{ $compareCount }}
                        </span>
                    @endif
                </a>

                @auth
                    <div class="relative group pl-1">
                        <button class="flex items-center gap-2 p-1 hover:bg-[#F1F1EF] rounded-lg text-[#171717] transition-colors focus:outline-none">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset(auth()->user()->avatar) }}" alt="{{ auth()->user()->fullname }}" class="w-8 h-8 rounded-full object-cover border border-[#E5E5E0]">
                            @else
                                <div class="w-8 h-8 rounded-full bg-[#171717] text-[#FAFAF8] font-bold flex items-center justify-center text-xs">
                                    {{ substr(auth()->user()->fullname ?? auth()->user()->email, 0, 1) }}
                                </div>
                            @endif
                        </button>

                        <div class="absolute right-0 top-full pt-2 w-60 bg-white text-[#171717] rounded-xl shadow-lg shadow-black/5 border border-[#E5E5E0] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-200 overflow-hidden z-50">
                            <div class="px-4 py-3.5 bg-[#FAFAF8] border-b border-[#F1F1EF]">
                                <div class="flex items-center gap-3">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ asset(auth()->user()->avatar) }}" alt="{{ auth()->user()->fullname }}" class="w-9 h-9 rounded-full object-cover border border-[#E5E5E0]">
                                    @else
                                        <div class="w-9 h-9 rounded-full bg-[#171717] text-[#FAFAF8] flex items-center justify-center font-bold text-xs">
                                            {{ substr(auth()->user()->fullname ?? auth()->user()->email, 0, 1) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <h6 class="font-bold text-[#171717] text-xs line-clamp-1">
                                            {{ auth()->user()->fullname ?? auth()->user()->email }}
                                        </h6>
                                        <small class="text-[#737373] text-[11px]">
                                            {{ auth()->user()->isAdmin() ? 'Quản trị viên' : 'Thành viên' }}
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="py-1.5 text-xs">
                                @hasanyrole('Admin|Super Admin|Staff')
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-[#D97745] font-bold hover:bg-[#FAFAF8]">
                                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Trang quản trị Admin
                                    </a>
                                @endhasanyrole
                                <a href="{{ route('profile') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-[#F1F1EF] text-[#171717]">
                                    <i data-lucide="user-circle" class="w-4 h-4 text-[#737373]"></i> Hồ sơ cá nhân
                                </a>
                                <a href="{{ route('my-orders') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-[#F1F1EF] text-[#171717]">
                                    <i data-lucide="package-check" class="w-4 h-4 text-[#737373]"></i> Đơn hàng của tôi
                                </a>
                                @unless(auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'Staff']))
                                <a href="{{ route('my-contacts') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-[#F1F1EF] text-[#171717]">
                                    <i data-lucide="mail" class="w-4 h-4 text-[#737373]"></i> Tin nhắn của tôi
                                </a>
                                @endunless
                            </div>

                            <div class="border-t border-[#F1F1EF]">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs text-rose-600 font-semibold hover:bg-rose-50 text-left transition-colors">
                                        <i data-lucide="log-out" class="w-4 h-4"></i> Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="hidden sm:flex items-center gap-2 pl-1">
                        <a href="{{ route('login') }}" class="px-3.5 py-2 hover:bg-[#F1F1EF] text-[#171717] rounded-lg text-xs font-semibold transition-colors">
                            Đăng nhập
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-[#171717] hover:bg-[#D97745] text-[#FAFAF8] rounded-lg text-xs font-semibold transition-colors">
                            Đăng ký
                        </a>
                    </div>
                @endauth
            </div>
        </div>

        <!-- Mobile Search Dropdown Bar -->
        <div id="mobile-search-bar" class="hidden md:hidden px-4 pb-3 border-t border-[#E5E5E0] pt-2.5 bg-[#FAFAF8]">
            <div class="relative w-full">
                <form action="{{ route('shop') }}" method="GET" class="relative w-full" id="mobile-search-form">
                    <input type="text"
                           name="q"
                           id="mobile-search-input"
                           value="{{ request('q') }}"
                           autocomplete="off"
                           placeholder="Tìm kiếm giày, thương hiệu, danh mục..."
                           class="w-full bg-white text-[#171717] placeholder-[#737373] text-xs rounded-lg pl-9 pr-9 py-2.5 border border-[#E5E5E0] focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/15 focus:outline-none transition-colors">
                    <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none text-[#737373]">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <button type="button" id="mobile-search-clear" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-[#737373] hover:text-[#171717] p-0.5 rounded-full">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </form>
                <!-- Mobile Live Results -->
                <div id="mobile-search-results" class="hidden absolute left-0 right-0 top-full mt-2 bg-[#FAFAF8] border border-[#E5E5E0] rounded-lg shadow-lg overflow-hidden z-50 text-[#171717] max-h-[70vh] overflow-y-auto">
                    <!-- Dynamic Content -->
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-[#171717]/40 backdrop-blur-[2px] z-[100] opacity-0 invisible transition-all duration-300"></div>
    
    <!-- Mobile Menu Drawer -->
    <div id="mobile-menu" class="fixed top-0 left-0 bottom-0 w-72 bg-[#FAFAF8] border-r border-[#E5E5E0] text-[#171717] z-[101] shadow-xl -translate-x-full transition-transform duration-300 flex flex-col">
        <div class="px-5 h-16 border-b border-[#E5E5E0] flex items-center justify-between">
            <a href="/" class="flex items-center gap-2 font-black text-lg tracking-[0.14em] text-[#171717]">
                <span class="w-6 h-6 rounded-md bg-[#171717] text-[#FAFAF8] text-[11px] flex items-center justify-center">V</span>
                VELOCE<span class="text-[#D97745]">.</span>
            </a>
            <button id="close-menu-btn" class="p-2 hover:bg-[#F1F1EF] rounded-lg text-[#737373] hover:text-[#171717] transition-colors" aria-label="Đóng menu">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 flex flex-col">
            <div class="px-5 pb-2 text-[10px] font-bold text-[#737373] uppercase tracking-[0.16em]">Danh mục chính</div>
            <a href="/" class="flex items-center justify-between px-5 py-2.5 text-sm {{ request()->is('/') ? 'text-[#171717] font-bold bg-[#F1F1EF] border-l-2 border-[#D97745]' : 'text-[#737373] font-medium hover:bg-[#F1F1EF] hover:text-[#171717]' }} transition-colors">
                <span>Trang chủ</span>
            </a>
            <a href="/shop" class="flex items-center justify-between px-5 py-2.5 text-sm {{ request()->is('shop*') ? 'text-[#171717] font-bold bg-[#F1F1EF] border-l-2 border-[#D97745]' : 'text-[#737373] font-medium hover:bg-[#F1F1EF] hover:text-[#171717]' }} transition-colors">
                <span>Cửa hàng</span>
            </a>
            <a href="/blog" class="flex items-center justify-between px-5 py-2.5 text-sm {{ request()->is('blog*') ? 'text-[#171717] font-bold bg-[#F1F1EF] border-l-2 border-[#D97745]' : 'text-[#737373] font-medium hover:bg-[#F1F1EF] hover:text-[#171717]' }} transition-colors">
                <span>Tin tức</span>
            </a>
            <a href="/contact" class="flex items-center justify-between px-5 py-2.5 text-sm {{ request()->is('contact*') ? 'text-[#171717] font-bold bg-[#F1F1EF] border-l-2 border-[#D97745]' : 'text-[#737373] font-medium hover:bg-[#F1F1EF] hover:text-[#171717]' }} transition-colors">
                <span>Liên hệ</span>
            </a>
            <a href="/wishlist" class="flex items-center justify-between px-5 py-2.5 text-sm {{ request()->is('wishlist*') ? 'text-[#171717] font-bold bg-[#F1F1EF] border-l-2 border-[#D97745]' : 'text-[#737373] font-medium hover:bg-[#F1F1EF] hover:text-[#171717]' }} transition-colors">
                <span>Yêu thích</span>
                @if($wishlistCount > 0)<span class="text-[11px] font-bold text-[#D97745]">{{ $wishlistCount }}</span>@endif
            </a>
            <a href="/compare" class="flex items-center justify-between px-5 py-2.5 text-sm {{ request()->is('compare*') ? 'text-[#171717] font-bold bg-[#F1F1EF] border-l-2 border-[#D97745]' : 'text-[#737373] font-medium hover:bg-[#F1F1EF] hover:text-[#171717]' }} transition-colors">
                <span>So sánh</span>
                @if($compareCount > 0)<span class="text-[11px] font-bold text-[#171717]">{{ $compareCount }}</span>@endif
            </a>
            <a href="/cart" class="flex items-center justify-between px-5 py-2.5 text-sm {{ request()->is('cart*') ? 'text-[#171717] font-bold bg-[#F1F1EF] border-l-2 border-[#D97745]' : 'text-[#737373] font-medium hover:bg-[#F1F1EF] hover:text-[#171717]' }} transition-colors">
                <span>Giỏ hàng</span>
                @if($cartCount > 0)<span class="text-[11px] font-bold text-[#D97745]">{{ $cartCount }}</span>@endif
            </a>

            <div class="mt-4 px-5 pt-4 pb-2 text-[10px] font-bold text-[#737373] uppercase tracking-[0.16em] border-t border-[#E5E5E0]">Tài khoản</div>
            @auth
                @hasanyrole('Admin|Super Admin|Staff')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-5 py-2.5 text-sm font-bold text-[#D97745] hover:bg-[#F1F1EF] transition-colors">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Quản trị Admin
                    </a>
                @endhasanyrole
                <a href="{{ route('profile') }}" class="flex items-center gap-2.5 px-5 py-2.5 text-sm font-medium text-[#171717] hover:bg-[#F1F1EF] transition-colors">
                    <i data-lucide="user-circle" class="w-4 h-4 text-[#737373]"></i> Hồ sơ cá nhân
                </a>
                <a href="{{ route('my-orders') }}" class="flex items-center gap-2.5 px-5 py-2.5 text-sm font-medium text-[#171717] hover:bg-[#F1F1EF] transition-colors">
                    <i data-lucide="package-check" class="w-4 h-4 text-[#737373]"></i> Đơn hàng của tôi
                </a>
                @unless(auth()->user()->hasAnyRole(['Admin', 'Super Admin', 'Staff']))
                <a href="{{ route('my-contacts') }}" class="flex items-center gap-2.5 px-5 py-2.5 text-sm font-medium text-[#171717] hover:bg-[#F1F1EF] transition-colors">
                    <i data-lucide="mail" class="w-4 h-4 text-[#737373]"></i> Tin nhắn của tôi
                </a>
                @endunless
                <form action="{{ route('logout') }}" method="POST" class="mt-2 px-5">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors">
                        <i data-lucide="log-out" class="w-4 h-4"></i> Đăng xuất
                    </button>
                </form>
            @else
                <div class="px-5 pt-2 flex flex-col gap-2">
                    <a href="{{ route('login') }}" class="flex items-center justify-center w-full py-2.5 bg-[#F1F1EF] hover:bg-[#E5E5E0] text-[#171717] rounded-lg text-xs font-semibold transition-colors">
                        Đăng nhập
                    </a>
                    <a href="{{ route('register') }}" class="flex items-center justify-center w-full py-2.5 bg-[#171717] hover:bg-[#D97745] text-[#FAFAF8] rounded-lg text-xs font-semibold transition-colors">
                        Đăng ký
                    </a>
                </div>
            @endauth
        </nav>
    </div>

    <!-- Main Content Stage -->
    <main class="flex-1 max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 w-full py-6 sm:py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#E5E5E0] bg-[#171717] text-[#A3A3A3]">

        <!-- Nội dung chính -->
        <div class="max-w-[1440px] mx-auto px-4 py-12 sm:px-6 sm:py-16 lg:px-10">
            <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-12 lg:gap-10">

                <!-- Thông tin cửa hàng -->
                <div class="lg:col-span-4 space-y-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
                        <span class="w-7 h-7 rounded-md bg-[#FAFAF8] text-[#171717] font-black text-xs flex items-center justify-center tracking-tight">V</span>
                        <span class="text-lg font-black tracking-[0.14em] text-[#FAFAF8] group-hover:text-[#D97745] transition-colors">
                            {!! \App\Models\Setting::get('site_name', 'VELOCE') !!}<span class="text-[#D97745]">.</span>
                        </span>
                    </a>

                    <p class="max-w-sm text-xs leading-6 text-[#A3A3A3]">
                        {!! \App\Models\Setting::get(
                            'site_description',
                            'Cửa hàng giày thể thao & sneaker tuyển chọn theo phong cách tối giản, chú trọng chất lượng và trải nghiệm mang hàng ngày.'
                        ) !!}
                    </p>

                    <div class="pt-1 flex items-center gap-3">
                        <span class="h-px w-8 bg-[#D97745]"></span>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#737373]">
                            Modern Sneaker Store
                        </span>
                    </div>
                </div>

                <!-- Danh mục sản phẩm -->
                <div class="lg:col-span-3">
                    <h4 class="mb-4 text-[11px] font-bold uppercase tracking-[0.16em] text-[#FAFAF8]">
                        Danh mục sản phẩm
                    </h4>
                    <ul class="space-y-2.5 text-xs">
                        @foreach(\App\Models\Category::take(6)->get() as $category)
                            <li>
                                <a href="{{ route('shop', ['category' => $category->slug]) }}"
                                    class="inline-block text-[#A3A3A3] transition-colors hover:text-[#D97745]">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Hỗ trợ khách hàng & Chính sách -->
                <div class="lg:col-span-2">
                    <h4 class="mb-4 text-[11px] font-bold uppercase tracking-[0.16em] text-[#FAFAF8]">
                        Hỗ trợ & Chính sách
                    </h4>
                    <ul class="space-y-2.5 text-xs">
                        <li>
                            <a href="{{ route('policy.returns') }}" class="inline-block text-[#A3A3A3] transition-colors hover:text-[#D97745]">
                                Chính sách đổi trả
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('policy.warranty') }}" class="inline-block text-[#A3A3A3] transition-colors hover:text-[#D97745]">
                                Chính sách bảo hành
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('policy.terms') }}" class="inline-block text-[#A3A3A3] transition-colors hover:text-[#D97745]">
                                Điều khoản sử dụng
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contact') }}" class="inline-block text-[#A3A3A3] transition-colors hover:text-[#D97745]">
                                Liên hệ hỗ trợ
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Thông tin liên hệ -->
                <div class="lg:col-span-3">
                    <h4 class="mb-4 text-[11px] font-bold uppercase tracking-[0.16em] text-[#FAFAF8]">
                        Thông tin cửa hàng
                    </h4>
                    <div class="space-y-3 text-xs">
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-[#737373] mb-0.5">Email</p>
                            <p class="break-all text-[#FAFAF8] font-medium">
                                {{ \App\Models\Setting::get('site_email', 'contact@veloce.vn') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-[#737373] mb-0.5">Hotline</p>
                            <p class="text-[#FAFAF8] font-medium">
                                {{ \App\Models\Setting::get('site_phone', '0123456789') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-[#737373] mb-0.5">Địa chỉ</p>
                            <p class="leading-relaxed text-[#A3A3A3]">
                                {{ \App\Models\Setting::get('site_address', 'Hà Nội') }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="border-t border-white/10">
            <div class="max-w-[1440px] mx-auto flex flex-col gap-2 px-4 py-5 text-center sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:text-left lg:px-10">
                <p class="text-[11px] text-[#737373]">
                    © {{ date('Y') }} {!! \App\Models\Setting::get('site_name', 'VELOCE') !!}. All rights reserved.
                </p>
                <div class="flex items-center justify-center gap-2.5 text-[10px] uppercase tracking-[0.15em] text-[#737373] sm:justify-end">
                    <span>Authentic Sneakers</span>
                    <span class="h-1 w-1 rounded-full bg-[#D97745]"></span>
                    <span>Minimalist Footwear</span>
                </div>
            </div>
        </div>

    </footer>

    <!-- Toast Notification -->
    @if(session('success') || session('error') || session('info'))
    <div id="toast-notification"
        class="fixed top-5 right-5 z-[9999] flex items-center gap-3 px-5 py-4 rounded-2xl shadow-2xl text-sm font-semibold
            max-w-sm w-full border
            {{ session('success') ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : '' }}
            {{ session('error')   ? 'bg-rose-50 border-rose-200 text-rose-800'         : '' }}
            {{ session('info')    ? 'bg-indigo-50 border-indigo-200 text-indigo-800'   : '' }}
            translate-x-0 transition-all duration-500"
        style="animation: slideInRight 0.4s ease-out;">

        {{-- Icon --}}
        @if(session('success'))
            <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
            </div>
        @elseif(session('error'))
            <div class="w-9 h-9 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
            </div>
        @else
            <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
        @endif

        {{-- Message --}}
        <span class="flex-1 leading-snug">{{ session('success') ?? session('error') ?? session('info') }}</span>

        {{-- Close Button --}}
        <button onclick="closeToast()" class="ml-1 opacity-50 hover:opacity-100 transition shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>

        {{-- Progress Bar --}}
        <div class="absolute bottom-0 left-0 h-1 rounded-b-2xl
            {{ session('success') ? 'bg-emerald-400' : (session('error') ? 'bg-rose-400' : 'bg-indigo-400') }}"
            id="toast-progress" style="width: 100%; transition: width 3s linear;"></div>
    </div>
    @endif

    <style>
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(100px); }
            to   { opacity: 1; transform: translateX(0); }
        }
    </style>

    <script>
        lucide.createIcons();

        // Toast auto-dismiss
        (function() {
            const toast = document.getElementById('toast-notification');
            if (!toast) return;
            const bar = document.getElementById('toast-progress');

            // Start progress bar shrink
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    if (bar) bar.style.width = '0%';
                });
            });

            // Auto hide after 3.5s
            setTimeout(() => dismissToast(), 3500);
        })();

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const closeMenuBtn = document.getElementById('close-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');

        function toggleMobileMenu() {
            if (!mobileMenu) return;
            const isOpen = mobileMenu.classList.contains('translate-x-0');
            if (isOpen) {
                mobileMenu.classList.remove('translate-x-0');
                mobileMenu.classList.add('-translate-x-full');
                mobileMenuOverlay.classList.remove('opacity-100', 'visible');
                mobileMenuOverlay.classList.add('opacity-0', 'invisible');
            } else {
                mobileMenu.classList.remove('-translate-x-full');
                mobileMenu.classList.add('translate-x-0');
                mobileMenuOverlay.classList.remove('opacity-0', 'invisible');
                mobileMenuOverlay.classList.add('opacity-100', 'visible');
            }
        }

        if(mobileMenuBtn) mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        if(closeMenuBtn) closeMenuBtn.addEventListener('click', toggleMobileMenu);
        if(mobileMenuOverlay) mobileMenuOverlay.addEventListener('click', toggleMobileMenu);

        // Live Search Logic (Desktop & Mobile)
        (function() {
            const searchEndpoint = "{{ route('search.suggest') }}";

            function setupLiveSearch(inputId, resultsId, clearBtnId) {
                const input = document.getElementById(inputId);
                const results = document.getElementById(resultsId);
                const clearBtn = document.getElementById(clearBtnId);
                if (!input || !results) return;

                let debounceTimer = null;

                function updateClearBtn() {
                    if (!clearBtn) return;
                    if (input.value.trim().length > 0) {
                        clearBtn.classList.remove('hidden');
                    } else {
                        clearBtn.classList.add('hidden');
                    }
                }

                if (clearBtn) {
                    clearBtn.addEventListener('click', function() {
                        input.value = '';
                        updateClearBtn();
                        results.classList.add('hidden');
                        results.innerHTML = '';
                        input.focus();
                    });
                }

                input.addEventListener('input', function() {
                    const query = this.value.trim();
                    updateClearBtn();
                    clearTimeout(debounceTimer);

                    if (query.length < 1) {
                        results.classList.add('hidden');
                        results.innerHTML = '';
                        return;
                    }

                    results.classList.remove('hidden');
                    results.innerHTML = `
                        <div class="p-5 text-center text-[#737373] text-xs flex items-center justify-center gap-2 bg-white">
                            <svg class="animate-spin h-4 w-4 text-[#D97745]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Đang tìm kiếm...</span>
                        </div>
                    `;

                    debounceTimer = setTimeout(() => {
                        fetch(`${searchEndpoint}?q=${encodeURIComponent(query)}`)
                            .then(res => res.json())
                            .then(data => {
                                renderResults(data, results, query);
                            })
                            .catch(err => {
                                console.error('Search error:', err);
                                results.innerHTML = `
                                    <div class="p-4 text-center text-xs text-[#D97745] bg-white">
                                        Không thể tải kết quả. Vui lòng thử lại.
                                    </div>
                                `;
                            });
                    }, 250);
                });

                input.addEventListener('focus', function() {
                    if (this.value.trim().length >= 1 && results.innerHTML.trim() !== '') {
                        results.classList.remove('hidden');
                    }
                });

                document.addEventListener('click', function(e) {
                    if (!input.contains(e.target) && !results.contains(e.target)) {
                        results.classList.add('hidden');
                    }
                });

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        results.classList.add('hidden');
                    }
                });
            }

            function renderResults(data, container, query) {
                if (!data || data.total === 0) {
                    container.innerHTML = `
                        <div class="p-6 text-center text-[#737373] text-xs bg-white">
                            <i data-lucide="search-x" class="w-7 h-7 mx-auto mb-2 text-[#737373] opacity-60"></i>
                            <p>Không tìm thấy kết quả nào cho "<span class="text-[#171717] font-semibold">${query}</span>"</p>
                        </div>
                    `;
                    if (window.lucide) lucide.createIcons();
                    return;
                }

                let html = '<div class="divide-y divide-[#E5E5E0] max-h-[65vh] overflow-y-auto bg-[#FAFAF8]">';

                // 1. Categories & Brands
                if ((data.categories && data.categories.length > 0) || (data.brands && data.brands.length > 0)) {
                    html += `
                        <div class="p-3.5 bg-white">
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-[#737373] mb-2.5 flex items-center gap-1.5">
                                <i data-lucide="tag" class="w-3 h-3 text-[#D97745]"></i> Danh mục &amp; Thương hiệu
                            </div>
                            <div class="flex flex-wrap gap-1.5">
                    `;
                    if (data.categories) {
                        data.categories.forEach(cat => {
                            html += `
                                <a href="${cat.url}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#F1F1EF] hover:bg-[#171717] border border-[#E5E5E0] hover:border-[#171717] text-[11px] font-medium text-[#171717] hover:text-white transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#D97745]"></span>
                                    <span>${cat.name}</span>
                                </a>
                            `;
                        });
                    }
                    if (data.brands) {
                        data.brands.forEach(b => {
                            html += `
                                <a href="${b.url}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#F1F1EF] hover:bg-[#171717] border border-[#E5E5E0] hover:border-[#171717] text-[11px] font-medium text-[#171717] hover:text-white transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#171717]"></span>
                                    <span>${b.name}</span>
                                </a>
                            `;
                        });
                    }
                    html += `
                            </div>
                        </div>
                    `;
                }

                // 2. Products
                if (data.products && data.products.length > 0) {
                    html += `
                        <div class="py-2 bg-[#FAFAF8]">
                            <div class="px-4 py-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#737373] flex items-center justify-between">
                                <span class="flex items-center gap-1.5">
                                    <i data-lucide="package" class="w-3 h-3 text-[#D97745]"></i> Sản phẩm
                                </span>
                                <span class="text-[10px] text-[#D97745] font-semibold">${data.products.length} gợi ý</span>
                            </div>
                            <div class="divide-y divide-[#E5E5E0]">
                    `;
                    data.products.forEach(p => {
                        html += `
                            <a href="${p.url}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-white transition-colors group">
                                <div class="w-12 h-12 rounded-md bg-[#F1F1EF] border border-[#E5E5E0] overflow-hidden shrink-0 flex items-center justify-center">
                                    <img src="${p.image}" alt="${p.name}" class="w-full h-full object-contain p-1 group-hover:scale-105 transition-transform">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h5 class="text-xs font-semibold text-[#171717] group-hover:text-[#D97745] truncate transition-colors">${p.name}</h5>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <span class="text-xs font-bold text-[#171717]">${p.price}</span>
                                        ${p.brand ? `<span class="text-[10px] bg-[#F1F1EF] border border-[#E5E5E0] px-1.5 py-0.5 rounded text-[#737373] font-medium">${p.brand}</span>` : ''}
                                    </div>
                                </div>
                            </a>
                        `;
                    });
                    html += `
                            </div>
                        </div>
                    `;
                }

                // 3. Blog Posts
                if (data.posts && data.posts.length > 0) {
                    html += `
                        <div class="py-2 bg-[#FAFAF8]">
                            <div class="px-4 py-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#737373] flex items-center gap-1.5">
                                <i data-lucide="newspaper" class="w-3 h-3 text-[#D97745]"></i> Tin tức &amp; Bài viết
                            </div>
                            <div class="divide-y divide-[#E5E5E0]">
                    `;
                    data.posts.forEach(post => {
                        html += `
                            <a href="${post.url}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-white transition-colors group">
                                ${post.thumbnail ? `
                                    <img src="${post.thumbnail}" alt="${post.title}" class="w-10 h-8 rounded bg-[#F1F1EF] object-contain p-0.5 shrink-0 border border-[#E5E5E0]">
                                ` : `
                                    <div class="w-10 h-8 rounded bg-[#F1F1EF] text-[#737373] flex items-center justify-center shrink-0 border border-[#E5E5E0]">
                                        <i data-lucide="file-text" class="w-4 h-4"></i>
                                    </div>
                                `}
                                <div class="flex-1 min-w-0">
                                    <h5 class="text-xs font-semibold text-[#171717] group-hover:text-[#D97745] truncate transition-colors">${post.title}</h5>
                                    <span class="text-[10px] text-[#737373]">${post.date}</span>
                                </div>
                            </a>
                        `;
                    });
                    html += `
                            </div>
                        </div>
                    `;
                }

                html += '</div>';

                // Bottom CTA
                html += `
                    <a href="${data.shop_url}" class="block py-2.5 px-4 bg-[#171717] hover:bg-[#D97745] text-center text-xs font-semibold text-white transition-colors border-t border-[#E5E5E0] flex items-center justify-center gap-2">
                        <span>Xem tất cả kết quả cho "${data.keyword}"</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                `;

                container.innerHTML = html;
                if (window.lucide) lucide.createIcons();
            }

            // Setup desktop & mobile search
            setupLiveSearch('header-search-input', 'header-search-results', 'header-search-clear');
            setupLiveSearch('mobile-search-input', 'mobile-search-results', 'mobile-search-clear');

            // Mobile search toggle button
            const mobileSearchToggle = document.getElementById('mobile-search-toggle');
            const mobileSearchBar = document.getElementById('mobile-search-bar');
            const mobileSearchInput = document.getElementById('mobile-search-input');

            if (mobileSearchToggle && mobileSearchBar) {
                mobileSearchToggle.addEventListener('click', function() {
                    const isHidden = mobileSearchBar.classList.contains('hidden');
                    if (isHidden) {
                        mobileSearchBar.classList.remove('hidden');
                        if (mobileSearchInput) mobileSearchInput.focus();
                    } else {
                        mobileSearchBar.classList.add('hidden');
                    }
                });
            }
        })();


        function dismissToast() {
            const toast = document.getElementById('toast-notification');
            if (!toast) return;
            toast.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100px)';
            setTimeout(() => toast.remove(), 400);
        }

        function closeToast() { dismissToast(); }
    </script>
    @stack('scripts')
    @include('components.ai-chatbot')
</body>
</html>
