@extends('layouts.app')

@section('title', 'Giỏ hàng của bạn - Veloce Store')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    {{-- Page Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E5E5E0] pb-5">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#737373]">Veloce Store</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-[#171717]">Giỏ hàng của bạn</h1>
            <p class="mt-1 text-xs sm:text-sm text-[#737373]">Kiểm tra sản phẩm, size và số lượng trước khi thanh toán</p>
        </div>
        <a href="{{ route('shop') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#171717] hover:text-[#D97745] transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Tiếp tục mua sắm</span>
        </a>
    </div>

    {{-- Alert Container --}}
    <div id="cart-alert" class="hidden"></div>

    {{-- Loading skeleton --}}
    <div id="cart-loading" class="text-center py-20">
        <div class="inline-flex items-center gap-3 text-[#737373] text-sm font-medium">
            <svg class="animate-spin w-5 h-5 text-[#171717]" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
            </svg>
            Đang tải giỏ hàng...
        </div>
    </div>

    {{-- Main Cart Layout (hidden until JS loaded) --}}
    <div id="cart-main" class="hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

            {{-- LEFT: Items (8 cols) --}}
            <div class="lg:col-span-8 space-y-4">

                {{-- Top Action Bar --}}
                <div class="bg-[#F1F1EF] px-4 py-3 rounded-lg border border-[#E5E5E0] flex items-center justify-between gap-4">
                    <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-xs text-[#171717] select-none">
                        <input type="checkbox" id="select_all" onchange="toggleSelectAll(this)"
                            class="w-4 h-4 accent-[#171717] rounded border-[#E5E5E0] cursor-pointer">
                        <span>Chọn tất cả (<span id="total-items-count">0</span> sản phẩm)</span>
                    </label>
                    <button id="bulk_delete_btn" disabled onclick="bulkDelete()"
                        class="px-3.5 py-2 bg-white border border-[#E5E5E0] hover:border-[#D97745] hover:text-[#D97745] text-[#171717] rounded-md text-xs font-semibold opacity-40 cursor-not-allowed transition-colors flex items-center gap-1.5">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        <span class="hidden sm:inline">Xóa đã chọn</span>
                        (<span id="selected_count">0</span>)
                    </button>
                </div>

                {{-- Items Container --}}
                <div id="cart-items-container" class="bg-white rounded-lg border border-[#E5E5E0] overflow-hidden">
                    <div id="cart-items-list" class="divide-y divide-[#E5E5E0]"></div>
                </div>

                {{-- Clear All Button --}}
                <div id="cart-actions-bar" class="flex items-center justify-between pt-1 hidden">
                    <button onclick="clearCart()"
                        class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-[#E5E5E0] hover:border-[#D97745] hover:text-[#D97745] text-[#737373] rounded-md text-xs font-semibold transition-colors">
                        <i data-lucide="trash" class="w-3.5 h-3.5"></i> Xóa toàn bộ giỏ hàng
                    </button>
                </div>
            </div>

            {{-- RIGHT: Summary Sidebar (4 cols, desktop only) --}}
            <div class="hidden lg:block lg:col-span-4">
                <div class="bg-white p-6 rounded-lg border border-[#E5E5E0] space-y-5 sticky top-24">
                    <h2 class="text-base font-bold text-[#171717] border-b border-[#E5E5E0] pb-3.5">Tóm tắt đơn hàng</h2>
                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="flex items-center justify-between text-[#737373]">
                            <span>Số lượng đã chọn</span>
                            <span class="font-semibold text-[#171717] summary-total-qty">0 món</span>
                        </div>
                        <div class="flex items-center justify-between text-[#737373]">
                            <span>Tạm tính</span>
                            <span class="font-semibold text-[#171717] summary-subtotal">0 đ</span>
                        </div>
                        <div class="flex items-center justify-between text-[#737373]">
                            <span>Phí vận chuyển</span>
                            <span class="font-medium text-[#171717]">Tính ở bước thanh toán</span>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-[#E5E5E0] flex items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-[#171717] block">Tổng tạm tính</span>
                            <small class="text-[11px] text-[#737373]">(Đã bao gồm VAT)</small>
                        </div>
                        <span class="text-xl font-bold text-[#171717] summary-grand-total">0 đ</span>
                    </div>
                    <button type="button" onclick="proceedToCheckout()"
                        class="w-full h-11 bg-[#171717] hover:bg-[#D97745] text-white font-semibold rounded-md text-xs sm:text-sm flex items-center justify-center gap-2 transition-colors">
                        <span>Tiến hành thanh toán</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- Empty Cart State --}}
    <div id="cart-empty" class="hidden py-8">
        <div class="bg-white p-10 sm:p-12 rounded-lg border border-[#E5E5E0] text-center max-w-md mx-auto space-y-4">
            <div class="w-16 h-16 bg-[#F1F1EF] text-[#171717] rounded-full flex items-center justify-center mx-auto border border-[#E5E5E0]">
                <i data-lucide="shopping-bag" class="w-7 h-7"></i>
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-[#171717]">Giỏ hàng của bạn đang trống</h3>
            <p class="text-xs sm:text-sm text-[#737373] leading-relaxed">Hãy khám phá các mẫu sneaker mới nhất tại Veloce Store.</p>
            <a href="{{ route('shop') }}" class="inline-flex items-center justify-center gap-2 h-11 px-6 bg-[#171717] hover:bg-[#D97745] text-white font-semibold rounded-md text-xs sm:text-sm transition-colors">
                <span>Khám phá cửa hàng</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>

</div>

{{-- Mobile Sticky Checkout Bar --}}
<div id="mobile-sticky-bar"
    class="lg:hidden fixed bottom-0 left-0 right-0 z-50 bg-[#FAFAF8]/95 backdrop-blur-sm border-t border-[#E5E5E0] px-4 py-3 hidden">
    <div class="max-w-lg mx-auto flex items-center justify-between gap-3">
        <div>
            <div class="text-[11px] text-[#737373] font-medium">Tổng tạm tính (<span class="mobile-total-qty">0 món</span>)</div>
            <div class="text-base font-bold text-[#171717] mobile-grand-total">0 đ</div>
        </div>
        <button onclick="proceedToCheckout()"
            class="flex-1 h-11 bg-[#171717] hover:bg-[#D97745] text-white font-semibold rounded-md text-xs sm:text-sm flex items-center justify-center gap-2 transition-colors">
            <span>Thanh toán</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>
    </div>
</div>
<div id="mobile-sticky-spacer" class="lg:hidden h-24 hidden"></div>

@endsection

@push('scripts')
<script>
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '';
const API_CART   = '/api/client/cart';
const CHECKOUT_URL = '{{ route("checkout") }}';

function apiFetch(url, options) {
    options = options || {};
    return fetch(url, Object.assign({
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN,
        }
    }, options)).then(function(res) {
        return res.json().then(function(json) {
            if (!res.ok) {
                var err = new Error(json.message || 'Có lỗi xảy ra.');
                err.status = res.status;
                throw err;
            }
            return json;
        });
    });
}

function showAlert(message, type) {
    var el = document.getElementById('cart-alert');
    var isSuccess = type !== 'error';
    el.className = 'p-3.5 rounded-md text-xs flex items-center gap-2.5 ' +
        (isSuccess ? 'bg-emerald-50 border border-emerald-200 text-emerald-700' : 'bg-[#D97745]/10 border border-[#D97745]/40 text-[#171717]');
    el.innerHTML = '<i data-lucide="' + (isSuccess ? 'check-circle' : 'alert-circle') + '" class="w-4 h-4 shrink-0 ' +
        (isSuccess ? 'text-emerald-600' : 'text-[#D97745]') + '"></i><div>' + message + '</div>';
    el.classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
    setTimeout(function() { el.classList.add('hidden'); }, 5000);
}

function formatPrice(val) {
    return Number(val).toLocaleString('vi-VN') + ' đ';
}

function renderCart(data) {
    var items   = data.items || [];
    var summary = data.summary || {};

    var loading      = document.getElementById('cart-loading');
    var main         = document.getElementById('cart-main');
    var empty        = document.getElementById('cart-empty');
    var actBar       = document.getElementById('cart-actions-bar');
    var stickyBar    = document.getElementById('mobile-sticky-bar');
    var stickySpacer = document.getElementById('mobile-sticky-spacer');

    loading.classList.add('hidden');

    if (!items.length) {
        main.classList.add('hidden');
        empty.classList.remove('hidden');
        stickyBar.classList.add('hidden');
        stickySpacer.classList.add('hidden');
        updateNavCartCount(0);
        return;
    }

    main.classList.remove('hidden');
    empty.classList.add('hidden');
    actBar.classList.remove('hidden');

    document.getElementById('cart-items-list').innerHTML = items.map(renderItem).join('');
    document.getElementById('total-items-count').textContent = items.length;

    updateSummaryDisplay(summary);

    stickyBar.classList.remove('hidden');
    stickySpacer.classList.remove('hidden');

    if (window.lucide) lucide.createIcons();

    document.querySelectorAll('.item-checkbox').forEach(function(cb) { cb.checked = true; });
    updateSelectedCount();
}

function renderItem(item) {
    var attrs = (item.attributes || []).map(function(a) {
        return '<span class="inline-block px-2 py-0.5 bg-[#F1F1EF] text-[#171717] rounded text-[11px] font-medium">' + a.attribute + ': ' + a.value + '</span>';
    }).join('');

    var sku = item.sku
        ? '<span class="inline-block px-2 py-0.5 bg-[#F1F1EF] text-[#737373] rounded text-[11px] font-mono">SKU: ' + item.sku + '</span>'
        : '';

    var brandHtml = item.brand_name
        ? '<span class="block text-[10px] font-semibold uppercase tracking-wider text-[#737373]">' + item.brand_name + '</span>'
        : '';

    var imgEl = item.image
        ? '<img src="' + item.image + '" alt="' + item.product_name + '" class="w-full h-full object-contain p-1.5">'
        : '<i data-lucide="package" class="w-7 h-7 text-[#737373]"></i>';

    var stockClass = item.max_stock > 0 ? 'text-emerald-700' : 'text-[#D97745]';

    return '<div class="p-4 sm:p-5 hover:bg-[#FAFAF8]/60 transition-colors" data-item-id="' + item.id + '">' +
        '<div class="flex items-start gap-3 sm:gap-4">' +

        '<input type="checkbox" class="item-checkbox mt-1.5 w-4 h-4 accent-[#171717] rounded border-[#E5E5E0] cursor-pointer shrink-0"' +
        ' data-item-id="' + item.id + '" data-price="' + item.price_at_time + '" data-quantity="' + item.quantity + '"' +
        ' checked onchange="updateSelectedCount()">' +

        '<a href="' + item.product_url + '" class="w-20 h-20 bg-[#F1F1EF] rounded-md overflow-hidden shrink-0 flex items-center justify-center border border-[#E5E5E0]">' +
        imgEl + '</a>' +

        '<div class="flex-1 min-w-0 space-y-1.5">' +
        brandHtml +
        '<h3 class="font-semibold text-sm text-[#171717] leading-snug">' +
        '<a href="' + item.product_url + '" class="hover:text-[#D97745] transition-colors">' + item.product_name + '</a></h3>' +
        '<div class="flex flex-wrap items-center gap-1.5">' + sku + attrs +
        '<span class="inline-block text-[11px] font-medium ' + stockClass + '">• Tồn kho: ' + item.max_stock + '</span></div>' +

        // Mobile: price inline
        '<p class="text-xs font-semibold text-[#737373] sm:hidden">Đơn giá: <span class="text-[#171717]">' + item.price_formatted + '</span></p>' +

        // Mobile: qty + subtotal + delete row
        '<div class="flex items-center justify-between gap-3 pt-2 sm:hidden">' +
        renderQtyControls(item) +
        '<span class="text-sm font-bold text-[#171717]" id="subtotal-' + item.id + '">' + item.subtotal_formatted + '</span>' +
        '<button onclick="removeItem(' + item.id + ')" aria-label="Xóa sản phẩm" class="p-2 text-[#737373] hover:text-[#D97745] rounded-md transition-colors">' +
        '<i data-lucide="trash-2" class="w-4 h-4"></i></button></div>' +

        '</div>' +

        // Desktop: price + qty + subtotal + delete
        '<div class="hidden sm:flex items-center gap-5 lg:gap-6 shrink-0">' +
        '<div class="text-right"><span class="text-[11px] text-[#737373] block">Đơn giá</span>' +
        '<span class="text-xs font-semibold text-[#171717]">' + item.price_formatted + '</span></div>' +
        renderQtyControls(item) +
        '<div class="text-right min-w-[90px]"><span class="text-[11px] text-[#737373] block">Thành tiền</span>' +
        '<span class="text-sm font-bold text-[#171717]" id="subtotal-' + item.id + '">' + item.subtotal_formatted + '</span></div>' +
        '<button onclick="removeItem(' + item.id + ')" aria-label="Xóa sản phẩm" class="p-2 text-[#737373] hover:text-[#D97745] hover:bg-[#F1F1EF] rounded-md transition-colors">' +
        '<i data-lucide="trash-2" class="w-4 h-4"></i></button>' +
        '</div>' +

        '</div></div>';
}

function renderQtyControls(item) {
    var isMax = item.quantity >= item.max_stock;
    return '<div class="flex items-center border border-[#E5E5E0] rounded-md overflow-hidden bg-white">' +
        '<button onclick="updateQuantity(' + item.id + ', ' + (item.quantity - 1) + ')"' +
        (item.quantity <= 1 ? ' disabled' : '') +
        ' class="min-w-[34px] min-h-[34px] flex items-center justify-center text-[#171717] hover:bg-[#F1F1EF] disabled:opacity-30 disabled:cursor-not-allowed transition-colors font-semibold text-sm">−</button>' +
        '<span class="w-9 text-center text-xs font-semibold text-[#171717] bg-white py-1.5 border-x border-[#E5E5E0] select-none">' + item.quantity + '</span>' +
        '<button onclick="updateQuantity(' + item.id + ', ' + (item.quantity + 1) + ')"' +
        (isMax ? ' disabled title="Đã đạt giới hạn tồn kho"' : '') +
        ' class="min-w-[34px] min-h-[34px] flex items-center justify-center text-[#171717] hover:bg-[#F1F1EF] disabled:opacity-30 disabled:cursor-not-allowed transition-colors font-semibold text-sm">+</button>' +
        '</div>';
}

function updateSummaryDisplay(summary) {
    document.querySelectorAll('.summary-total-qty').forEach(function(el) {
        el.textContent = (summary.total_quantity || 0) + ' món';
    });
    document.querySelectorAll('.summary-subtotal').forEach(function(el) {
        el.textContent = summary.subtotal_formatted || formatPrice(summary.subtotal || 0);
    });
    document.querySelectorAll('.summary-grand-total').forEach(function(el) {
        el.textContent = summary.total_formatted || formatPrice(summary.total || 0);
    });
    document.querySelectorAll('.mobile-grand-total').forEach(function(el) {
        el.textContent = summary.total_formatted || formatPrice(summary.total || 0);
    });
    document.querySelectorAll('.mobile-total-qty').forEach(function(el) {
        el.textContent = (summary.total_quantity || 0) + ' món';
    });
}

function updateNavCartCount(count) {
    document.querySelectorAll('[data-cart-count], .cart-count-badge, #cart-count').forEach(function(el) {
        el.textContent = count;
        el.classList.toggle('hidden', count === 0);
    });
}

function fetchCart() {
    document.getElementById('cart-loading').classList.remove('hidden');
    document.getElementById('cart-main').classList.add('hidden');
    document.getElementById('cart-empty').classList.add('hidden');

    apiFetch(API_CART)
        .then(function(res) {
            if (res.success) renderCart(res.data);
        })
        .catch(function(err) {
            document.getElementById('cart-loading').classList.add('hidden');
            if (err.status === 401) {
                document.getElementById('cart-empty').querySelector('h3').textContent = 'Vui lòng đăng nhập';
                document.getElementById('cart-empty').querySelector('p').textContent = 'Bạn cần đăng nhập để xem giỏ hàng.';
                document.getElementById('cart-empty').querySelector('a').href = '/login';
                document.getElementById('cart-empty').querySelector('a span').textContent = 'Đăng nhập ngay';
                document.getElementById('cart-empty').classList.remove('hidden');
            } else {
                showAlert(err.message || 'Không thể tải giỏ hàng. Vui lòng thử lại.', 'error');
            }
        });
}

function updateQuantity(itemId, newQty) {
    if (newQty < 1) return;
    apiFetch(API_CART + '/' + itemId, {
        method: 'PUT',
        body: JSON.stringify({ quantity: newQty }),
    })
    .then(function(res) {
        if (res.success) {
            renderCart(res.data);
            updateNavCartCount(res.data.summary.total_quantity);
        }
    })
    .catch(function(err) {
        showAlert(err.message || 'Không thể cập nhật số lượng.', 'error');
    });
}

function removeItem(itemId) {
    if (!confirm('Bạn có muốn xóa sản phẩm này khỏi giỏ hàng?')) return;
    apiFetch(API_CART + '/' + itemId, { method: 'DELETE' })
        .then(function(res) {
            if (res.success) {
                renderCart(res.data);
                updateNavCartCount(res.data.summary.total_quantity);
                showAlert(res.message || 'Đã xóa sản phẩm.', 'success');
            }
        })
        .catch(function(err) { showAlert(err.message || 'Không thể xóa sản phẩm.', 'error'); });
}

function clearCart() {
    if (!confirm('Bạn có chắc muốn xóa TẤT CẢ sản phẩm trong giỏ hàng?')) return;
    apiFetch(API_CART + '/clear', { method: 'DELETE' })
        .then(function(res) {
            if (res.success) {
                renderCart(res.data);
                updateNavCartCount(0);
                showAlert(res.message || 'Đã dọn sạch giỏ hàng.', 'success');
            }
        })
        .catch(function(err) { showAlert(err.message || 'Có lỗi xảy ra.', 'error'); });
}

function bulkDelete() {
    var selectedIds = Array.from(document.querySelectorAll('.item-checkbox:checked')).map(function(cb) { return cb.dataset.itemId; });
    if (!selectedIds.length) return;
    if (!confirm('Bạn có chắc muốn xóa ' + selectedIds.length + ' sản phẩm đã chọn?')) return;
    apiFetch(API_CART + '/remove-multiple', {
        method: 'DELETE',
        body: JSON.stringify({ item_ids: selectedIds }),
    })
    .then(function(res) {
        if (res.success) {
            renderCart(res.data);
            updateNavCartCount(res.data.summary.total_quantity);
            showAlert(res.message || 'Đã xóa sản phẩm đã chọn.', 'success');
        }
    })
    .catch(function(err) { showAlert(err.message || 'Không thể xóa sản phẩm đã chọn.', 'error'); });
}

function toggleSelectAll(master) {
    document.querySelectorAll('.item-checkbox').forEach(function(cb) { cb.checked = master.checked; });
    updateSelectedCount();
}

function updateSelectedCount() {
    var checked = document.querySelectorAll('.item-checkbox:checked');
    var all     = document.querySelectorAll('.item-checkbox');
    var count   = checked.length;
    var btn     = document.getElementById('bulk_delete_btn');
    var master  = document.getElementById('select_all');

    document.getElementById('selected_count').textContent = count;

    if (btn) {
        if (count > 0) {
            btn.disabled = false;
            btn.classList.remove('opacity-40', 'cursor-not-allowed');
            btn.classList.add('opacity-100', 'cursor-pointer');
        } else {
            btn.disabled = true;
            btn.classList.add('opacity-40', 'cursor-not-allowed');
            btn.classList.remove('opacity-100', 'cursor-pointer');
        }
    }

    if (master && all.length > 0) master.checked = count === all.length;

    var totalQty = 0, totalPrice = 0;
    checked.forEach(function(cb) {
        totalQty   += parseInt(cb.dataset.quantity) || 0;
        totalPrice += (parseInt(cb.dataset.quantity) || 0) * (parseFloat(cb.dataset.price) || 0);
    });
    document.querySelectorAll('.summary-total-qty').forEach(function(el) { el.textContent = totalQty + ' món'; });
    document.querySelectorAll('.summary-subtotal').forEach(function(el) { el.textContent = formatPrice(totalPrice); });
    document.querySelectorAll('.summary-grand-total').forEach(function(el) { el.textContent = formatPrice(totalPrice); });
    document.querySelectorAll('.mobile-grand-total').forEach(function(el) { el.textContent = formatPrice(totalPrice); });
    document.querySelectorAll('.mobile-total-qty').forEach(function(el) { el.textContent = totalQty + ' món'; });
}

function proceedToCheckout() {
    var selected = Array.from(document.querySelectorAll('.item-checkbox:checked')).map(function(cb) { return cb.dataset.itemId; });
    if (!selected.length) {
        showAlert('Vui lòng chọn ít nhất một sản phẩm để thanh toán.', 'error');
        return;
    }
    window.location.href = CHECKOUT_URL + '?items=' + selected.join(',');
}

document.addEventListener('DOMContentLoaded', function() {
    fetchCart();
});
</script>
@endpush
