@extends('layouts.app')

@section('title', 'Sản phẩm yêu thích - Veloce Store')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E5E5E0] pb-5">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#737373]">Veloce Store</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-[#171717]">Sản phẩm yêu thích</h1>
            <p class="mt-1 text-xs sm:text-sm text-[#737373]">Danh sách các mẫu sneaker bạn đã lưu lại để mua sau</p>
        </div>
        <a href="{{ route('shop') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#171717] hover:text-[#D97745] transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Tiếp tục mua sắm</span>
        </a>
    </div>

    {{-- Dynamic Notification Alert --}}
    <div id="wishlist-alert" class="hidden"></div>

    {{-- Flash Session Alerts --}}
    @if(session('success'))
        <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-md text-xs sm:text-sm flex items-center gap-2.5">
            <i data-lucide="check-circle" class="w-4 h-4 shrink-0 text-emerald-600"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- Main Container --}}
    <div id="wishlist-container">
        @if(isset($wishlists) && $wishlists->count() > 0)
            <div id="wishlist-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-5">
                @foreach($wishlists as $item)
                    @php $product = $item->product; @endphp
                    @if($product)
                        <article id="wishlist-card-{{ $product->id }}"
                             class="wishlist-item group bg-white rounded-lg border border-[#E5E5E0] overflow-hidden hover:border-[#171717] transition-colors duration-200 flex flex-col justify-between relative">

                            {{-- Remove from Wishlist Button --}}
                            <button type="button"
                                    onclick="removeWishlist({{ $product->id }})"
                                    id="btn-remove-{{ $product->id }}"
                                    class="absolute top-2.5 right-2.5 z-10 w-8 h-8 bg-white border border-[#E5E5E0] rounded-full text-[#D97745] hover:bg-[#171717] hover:text-white hover:border-[#171717] flex items-center justify-center transition-colors"
                                    title="Xóa khỏi yêu thích">
                                <i data-lucide="heart" class="w-4 h-4 fill-current"></i>
                            </button>

                            <div>
                                {{-- Product Image --}}
                                <a href="{{ route('products.show', $product->slug ?? $product->id) }}" class="block relative aspect-[4/3] bg-[#F1F1EF] overflow-hidden flex items-center justify-center">
                                    @if($product->image)
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-3 group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <i data-lucide="package" class="w-10 h-10 text-[#737373]"></i>
                                    @endif

                                    @if($product->discount > 0)
                                        <span class="absolute left-2.5 top-2.5 rounded bg-[#D97745] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-white">
                                            Giảm {{ format_price($product->discount) }}
                                        </span>
                                    @endif
                                </a>

                                {{-- Product Info --}}
                                <div class="p-3.5 sm:p-4 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#737373] truncate">
                                            {{ $product->brand->name ?? ($product->sku ? 'SKU: ' . $product->sku : 'Veloce') }}
                                        </span>
                                        @if($product->stock > 0)
                                            <span class="text-[10px] font-semibold text-emerald-700 shrink-0">Còn hàng</span>
                                        @else
                                            <span class="text-[10px] font-semibold text-[#D97745] shrink-0">Hết hàng</span>
                                        @endif
                                    </div>

                                    <h3 class="font-semibold text-xs sm:text-sm text-[#171717] group-hover:text-[#D97745] transition-colors line-clamp-2 leading-snug">
                                        <a href="{{ route('products.show', $product->slug ?? $product->id) }}">{{ $product->name }}</a>
                                    </h3>

                                    <div class="flex items-baseline gap-2 pt-1">
                                        <span class="text-sm sm:text-base font-bold text-[#171717]">{{ format_price($product->final_price) }}</span>
                                        @if($product->discount > 0)
                                            <span class="text-[11px] text-[#737373] line-through">{{ format_price($product->price) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Add to Cart Action --}}
                            <div class="p-3.5 sm:p-4 pt-0">
                                @if($product->stock > 0)
                                    <button type="button"
                                            onclick="addToCartFromWishlist({{ $product->id }})"
                                            id="btn-add-cart-{{ $product->id }}"
                                            class="w-full h-10 bg-[#171717] hover:bg-[#D97745] text-white font-semibold rounded-md text-xs flex items-center justify-center gap-1.5 transition-colors">
                                        <i data-lucide="shopping-bag" class="w-3.5 h-3.5"></i>
                                        <span>Thêm vào giỏ</span>
                                    </button>
                                @else
                                    <a href="{{ route('products.show', $product->slug ?? $product->id) }}"
                                       class="w-full h-10 bg-[#F1F1EF] border border-[#E5E5E0] text-[#737373] font-semibold rounded-md text-xs flex items-center justify-center">
                                        Xem chi tiết
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>

            @if($wishlists->hasPages())
                <div id="wishlist-pagination" class="pt-4">
                    {{ $wishlists->links() }}
                </div>
            @endif
        @else
            {{-- Empty State --}}
            <div id="wishlist-empty-state" class="bg-white p-10 sm:p-12 rounded-lg border border-[#E5E5E0] text-center max-w-md mx-auto space-y-4 my-6">
                <div class="w-16 h-16 bg-[#F1F1EF] border border-[#E5E5E0] text-[#171717] rounded-full flex items-center justify-center mx-auto">
                    <i data-lucide="heart" class="w-7 h-7"></i>
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-[#171717]">Danh sách yêu thích đang trống</h3>
                <p class="text-xs sm:text-sm text-[#737373] leading-relaxed">Bạn chưa lưu mẫu giày nào. Hãy nhấn vào biểu tượng trái tim trên sản phẩm bạn thích để lưu lại.</p>
                <a href="{{ route('shop') }}" class="inline-flex items-center justify-center gap-2 h-11 px-6 bg-[#171717] hover:bg-[#D97745] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors">
                    <span>Khám phá cửa hàng</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
        || document.querySelector('input[name="_token"]')?.value
        || '';

    function showWishlistAlert(message, type) {
        const alertBox = document.getElementById('wishlist-alert');
        if (!alertBox) return;
        const isSuccess = type === 'success';
        alertBox.className = 'p-3.5 rounded-md text-xs sm:text-sm flex items-center gap-2.5 transition-all ' +
            (isSuccess ? 'bg-emerald-50 border border-emerald-200 text-emerald-700' : 'bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717]');
        alertBox.innerHTML = '<i data-lucide="' + (isSuccess ? 'check-circle' : 'alert-circle') + '" class="w-4 h-4 shrink-0 ' +
            (isSuccess ? 'text-emerald-600' : 'text-[#D97745]') + '"></i><div>' + message + '</div>';
        alertBox.classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
        setTimeout(() => {
            alertBox.classList.add('hidden');
        }, 4000);
    }

    function checkEmptyGrid() {
        const remainingItems = document.querySelectorAll('.wishlist-item');
        if (remainingItems.length === 0) {
            const container = document.getElementById('wishlist-container');
            if (container) {
                container.innerHTML = `
                    <div id="wishlist-empty-state" class="bg-white p-10 sm:p-12 rounded-lg border border-[#E5E5E0] text-center max-w-md mx-auto space-y-4 my-6">
                        <div class="w-16 h-16 bg-[#F1F1EF] border border-[#E5E5E0] text-[#171717] rounded-full flex items-center justify-center mx-auto">
                            <i data-lucide="heart" class="w-7 h-7"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-[#171717]">Danh sách yêu thích đang trống</h3>
                        <p class="text-xs sm:text-sm text-[#737373] leading-relaxed">Bạn chưa lưu mẫu giày nào. Hãy nhấn vào biểu tượng trái tim trên sản phẩm bạn thích để lưu lại.</p>
                        <a href="{{ route('shop') }}" class="inline-flex items-center justify-center gap-2 h-11 px-6 bg-[#171717] hover:bg-[#D97745] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors">
                            <span>Khám phá cửa hàng</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                `;
                if (window.lucide) lucide.createIcons();
            }
        }
    }

    function removeWishlist(productId) {
        if (!confirm('Bạn có chắc muốn xóa sản phẩm này khỏi danh sách yêu thích?')) {
            return;
        }

        const btn = document.getElementById('btn-remove-' + productId);
        if (btn) btn.disabled = true;

        fetch('/api/client/wishlist/' + productId, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
        })
        .then(async (res) => {
            const data = await res.json();
            if (!res.ok) throw data;
            return data;
        })
        .then((result) => {
            showWishlistAlert(result.message || 'Đã xóa sản phẩm khỏi danh sách yêu thích.', 'success');
            const card = document.getElementById('wishlist-card-' + productId);
            if (card) {
                card.style.transition = 'opacity 0.25s ease';
                card.style.opacity = '0';
                setTimeout(() => {
                    card.remove();
                    checkEmptyGrid();
                }, 250);
            }
        })
        .catch((err) => {
            if (btn) btn.disabled = false;
            showWishlistAlert(err.message || 'Không thể xóa sản phẩm. Vui lòng thử lại.', 'error');
        });
    }

    function addToCartFromWishlist(productId) {
        const btn = document.getElementById('btn-add-cart-' + productId);
        const originalHtml = btn ? btn.innerHTML : '';
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span>Đang thêm...</span>';
        }

        fetch('/api/client/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: 1,
            }),
        })
        .then(async (res) => {
            const data = await res.json();
            if (!res.ok) throw data;
            return data;
        })
        .then((result) => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
            showWishlistAlert(result.message || 'Đã thêm sản phẩm vào giỏ hàng!', 'success');
            if (result.cart_count !== undefined) {
                document.querySelectorAll('[data-cart-count], .cart-count-badge, #cart-count').forEach(el => {
                    el.textContent = result.cart_count;
                    el.classList.remove('hidden');
                });
            }
        })
        .catch((err) => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
            if (err.status === 401 || err.message?.includes('đăng nhập')) {
                window.location.href = '/login';
            } else {
                showWishlistAlert(err.message || 'Không thể thêm vào giỏ hàng. Vui lòng kiểm tra phân loại sản phẩm.', 'error');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        fetch('/api/client/wishlist?per_page=12', {
            headers: {
                'Accept': 'application/json',
            },
        })
        .then(res => res.json())
        .catch(err => {
            console.log('Wishlist API check:', err);
        });
    });
</script>
@endpush
