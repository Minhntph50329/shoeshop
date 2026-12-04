@extends('layouts.admin')

@section('title', 'Quản lý Sản phẩm')
@section('page_title', 'Danh sách Sản phẩm')

@section('content')
<div class="w-full max-w-full space-y-3.5 overflow-x-hidden">
    <!-- Toast Notification Container -->
    <div id="toast-container" class="pointer-events-none fixed top-5 right-5 z-50 flex flex-col gap-2"></div>

    <!-- Top Section: Breadcrumb, Title & Action Buttons -->
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-1 text-[10px] font-semibold tracking-wider text-[#D97745] uppercase">
                <span>VELOCE</span>
                <span>/</span>
                <span>KHO HÀNG &amp; SẢN PHẨM</span>
            </div>
            <h2 class="mt-0.5 text-lg font-bold tracking-tight text-[#171717]">Sản phẩm</h2>
            <p class="text-xs text-[#737373]">Quản lý kho hàng, giá cả và biến thể sản phẩm trên hệ thống.</p>
        </div>
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
            <a href="{{ route('admin.products.trash') }}"
               class="flex min-w-0 items-center justify-center gap-1.5 rounded-md border border-[#EAEAE7] bg-white px-3.5 py-2 text-xs font-medium text-[#404040] transition-colors hover:bg-[#FAFAF8]">
                <i data-lucide="trash-2" class="h-3.5 w-3.5 shrink-0 text-[#737373]"></i>
                <span>Thùng rác</span>
            </a>
            <a href="{{ route('admin.products.create') }}"
               class="flex min-w-0 items-center justify-center gap-1.5 rounded-md bg-[#D97745] px-3.5 py-2 text-xs font-medium text-white transition-colors hover:bg-[#C26536]">
                <i data-lucide="plus" class="h-3.5 w-3.5 shrink-0"></i>
                <span>Thêm sản phẩm</span>
            </a>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="w-full rounded-lg border border-[#EAEAE7] bg-white p-4">
        <div class="mb-2.5 flex items-center gap-1.5 text-xs font-semibold text-[#171717]">
            <i data-lucide="filter" class="h-3.5 w-3.5 text-[#737373]"></i>
            <span>Bộ lọc Sản phẩm</span>
        </div>
        <form id="product-filter-form" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12" onsubmit="event.preventDefault(); window.submitProductFilter();">
            <!-- Keyword / SKU -->
            <div class="relative min-w-0 lg:col-span-4">
                <i data-lucide="search" class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-[#737373]"></i>
                <input type="text" id="filter-keyword" name="keyword" value="{{ request('keyword') }}"
                       placeholder="Tìm kiếm tên sản phẩm hoặc mã SKU..."
                       class="w-full min-w-0 rounded-md border border-[#EAEAE7] bg-white py-2 pr-3 pl-8 text-xs text-[#171717] placeholder-[#737373] transition-colors focus:border-[#D97745] focus:outline-none">
            </div>

            <!-- Category -->
            <div class="min-w-0 lg:col-span-2">
                <select id="filter-category" name="category_id" class="w-full min-w-0 rounded-md border border-[#EAEAE7] bg-white px-3 py-2 text-xs text-[#171717] transition-colors focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả danh mục</option>
                    @if(isset($categories))
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }} class="font-semibold">{{ $cat->name }}</option>
                            @if($cat->children && $cat->children->count() > 0)
                                @foreach($cat->children as $child)
                                    <option value="{{ $child->id }}" {{ request('category_id') == $child->id ? 'selected' : '' }}>&nbsp;&nbsp;-- {{ $child->name }}</option>
                                @endforeach
                            @endif
                        @endforeach
                    @endif
                </select>
            </div>

            <!-- Brand -->
            <div class="min-w-0 lg:col-span-2">
                <select id="filter-brand" name="brand_id" class="w-full min-w-0 rounded-md border border-[#EAEAE7] bg-white px-3 py-2 text-xs text-[#171717] transition-colors focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả thương hiệu</option>
                    @if(isset($brands))
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>

            <!-- Status -->
            <div class="min-w-0 lg:col-span-2">
                <select id="filter-status" name="status" class="w-full min-w-0 rounded-md border border-[#EAEAE7] bg-white px-3 py-2 text-xs text-[#171717] transition-colors focus:border-[#D97745] focus:outline-none">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Hiển thị</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                    <option value="hidden" {{ request('status') == 'hidden' ? 'selected' : '' }}>Ẩn</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2 lg:col-span-2">
                <button type="submit" id="btn-submit-filter" class="flex flex-1 items-center justify-center gap-1.5 rounded-md bg-[#171717] px-3 py-2 text-xs font-medium text-white transition-colors hover:bg-[#2A2A2A]" title="Lọc sản phẩm">
                    <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                    <span>Lọc dữ liệu</span>
                </button>
                <button type="button" id="btn-reset-filter" class="inline-flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-md border border-[#EAEAE7] bg-white text-[#737373] transition-colors hover:bg-[#FAFAF8] hover:text-[#171717]" title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="rounded-lg border border-[#EAEAE7] bg-white">
        <!-- Loading Skeleton -->
        <div id="loading-state" class="flex w-full flex-col items-center justify-center py-12 text-[#737373]">
            <div class="h-6 w-6 animate-spin rounded-full border-2 border-[#D97745] border-t-transparent"></div>
            <span class="mt-2.5 text-xs font-medium">Đang tải sản phẩm từ API...</span>
        </div>

        <!-- DATA CONTAINER (TABLE & MOBILE CARDS) -->
        <div id="product-data-container" class="hidden">
            <!-- MOBILE: PRODUCT CARDS -->
            <div id="mobile-product-list" class="divide-y divide-[#EAEAE7] md:hidden">
                <!-- Rendered via JS -->
            </div>

            <!-- DESKTOP: TABLE -->
            <div id="desktop-product-table-container" class="hidden md:block">
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[960px] border-collapse text-left">
                        <thead>
                            <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[11px] font-semibold tracking-wider text-[#737373] uppercase">
                                <th class="px-5 py-3">Ảnh</th>
                                <th class="px-5 py-3">Tên sản phẩm</th>
                                <th class="px-5 py-3">SKU</th>
                                <th class="px-5 py-3">Giá bán</th>
                                <th class="px-5 py-3">Tồn kho</th>
                                <th class="px-5 py-3">Thương hiệu</th>
                                <th class="px-5 py-3">Lượt xem</th>
                                <th class="px-5 py-3">Trạng thái</th>
                                <th class="px-5 py-3 text-right">Hành động</th>
                            </tr>
                        </thead>
                        <tbody id="desktop-product-tbody" class="divide-y divide-[#EAEAE7] text-xs text-[#171717]">
                            <!-- Rendered via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="hidden px-6 py-12 text-center">
            <div class="mx-auto mb-2.5 flex h-10 w-10 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[#737373]">
                <i data-lucide="package-x" class="h-5 w-5"></i>
            </div>
            <h4 class="text-sm font-medium text-[#171717]">Chưa có sản phẩm nào</h4>
            <p class="mt-1 text-xs text-[#737373]">Không tìm thấy sản phẩm phù hợp với bộ lọc hiện tại.</p>
        </div>

        <!-- Pagination -->
        <div id="pagination-container" class="hidden w-full flex-col items-center justify-between gap-3 bg-white px-5 py-3.5 text-xs sm:flex-row">
            <!-- Rendered via JS -->
        </div>
    </div>
</div>

<script>
(function() {
    const API_URL = "{{ url('/api/products') }}";
    let currentPage = 1;

    // Toast Notification Helper
    window.showToast = function(type, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2 rounded-md border bg-white px-3.5 py-2.5 text-xs font-medium transition-all duration-200 ${
            type === 'success' ? 'border-[#EAEAE7] text-[#171717]' : 'border-[#D97745]/50 text-[#D97745]'
        }`;
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        toast.innerHTML = `<i data-lucide="${iconName}" class="h-4 w-4 shrink-0 text-[#D97745]"></i><span>${message}</span>`;
        container.appendChild(toast);
        if (window.lucide) lucide.createIcons();

        setTimeout(() => toast.classList.remove('translate-y-2', 'opacity-0'), 10);
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 250);
        }, 3500);
    };

    function formatPrice(amount) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount || 0);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    // Chuẩn hóa đường dẫn hình ảnh an toàn
    function getImageUrl(path) {
        if (!path || typeof path !== 'string') return null;
        if (path.startsWith('http://') || path.startsWith('https://')) {
            try {
                const u = new URL(path);
                if (u.hostname === 'localhost' || u.hostname === '127.0.0.1' || u.hostname.endsWith('.test')) {
                    return u.pathname;
                }
            } catch(e) {}
            return path;
        }
        return '/' + path.replace(/^\/+/, '');
    }

    // Đọc query parameters từ URL và gán vào các ô lọc
    function syncInputsFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        const kw = document.getElementById('filter-keyword');
        const st = document.getElementById('filter-status');
        const cat = document.getElementById('filter-category');
        const br = document.getElementById('filter-brand');

        if (kw && urlParams.has('keyword')) kw.value = urlParams.get('keyword');
        if (st && urlParams.has('status')) st.value = urlParams.get('status');
        if (cat && urlParams.has('category_id')) cat.value = urlParams.get('category_id');
        if (br && urlParams.has('brand_id')) br.value = urlParams.get('brand_id');
        if (urlParams.has('page')) currentPage = parseInt(urlParams.get('page')) || 1;
    }

    // Hàm gọi khi nhấn Lọc hoặc submit
    window.submitProductFilter = function() {
        const keyword = document.getElementById('filter-keyword').value.trim();
        const status = document.getElementById('filter-status').value;
        const categoryId = document.getElementById('filter-category') ? document.getElementById('filter-category').value : '';
        const brandId = document.getElementById('filter-brand') ? document.getElementById('filter-brand').value : '';

        const params = new URLSearchParams();
        if (keyword) params.append('keyword', keyword);
        if (status) params.append('status', status);
        if (categoryId) params.append('category_id', categoryId);
        if (brandId) params.append('brand_id', brandId);

        // Cập nhật URL trên thanh địa chỉ trình duyệt
        const queryStr = params.toString();
        const newUrl = queryStr ? `${window.location.pathname}?${queryStr}` : window.location.pathname;
        window.history.pushState({}, '', newUrl);

        currentPage = 1;
        fetchProducts(1);
    };

    // Tải dữ liệu sản phẩm từ API
    async function fetchProducts(page = 1) {
        const loadingState = document.getElementById('loading-state');
        const dataContainer = document.getElementById('product-data-container');
        const emptyState = document.getElementById('empty-state');
        const paginationContainer = document.getElementById('pagination-container');
        const tbody = document.getElementById('desktop-product-tbody');
        const mobileList = document.getElementById('mobile-product-list');

        if (loadingState) loadingState.classList.remove('hidden');
        if (dataContainer) dataContainer.classList.add('hidden');
        if (emptyState) emptyState.classList.add('hidden');
        if (paginationContainer) {
            paginationContainer.classList.add('hidden');
            paginationContainer.classList.remove('flex');
        }

        const keyword = document.getElementById('filter-keyword').value.trim();
        const status = document.getElementById('filter-status').value;
        const categoryId = document.getElementById('filter-category') ? document.getElementById('filter-category').value : '';
        const brandId = document.getElementById('filter-brand') ? document.getElementById('filter-brand').value : '';

        const params = new URLSearchParams({
            page: page,
            per_page: 10
        });
        if (keyword) params.append('keyword', keyword);
        if (status) params.append('status', status);
        if (categoryId) params.append('category_id', categoryId);
        if (brandId) params.append('brand_id', brandId);

        try {
            const res = await fetch(`${API_URL}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();

            if (loadingState) loadingState.classList.add('hidden');

            if (json.success && json.data && json.data.length > 0) {
                renderDesktopTable(json.data);
                renderMobileList(json.data);
                renderPagination(json.meta);
                if (dataContainer) dataContainer.classList.remove('hidden');
                if (paginationContainer) {
                    paginationContainer.classList.remove('hidden');
                    paginationContainer.classList.add('flex');
                }
                if (emptyState) emptyState.classList.add('hidden');
            } else {
                if (tbody) tbody.innerHTML = '';
                if (mobileList) mobileList.innerHTML = '';
                if (dataContainer) dataContainer.classList.add('hidden');
                if (paginationContainer) {
                    paginationContainer.classList.add('hidden');
                    paginationContainer.classList.remove('flex');
                }
                if (emptyState) emptyState.classList.remove('hidden');
            }
            if (window.lucide) lucide.createIcons();
        } catch (err) {
            if (loadingState) loadingState.classList.add('hidden');
            if (tbody) tbody.innerHTML = '';
            if (mobileList) mobileList.innerHTML = '';
            if (dataContainer) dataContainer.classList.add('hidden');
            if (paginationContainer) {
                paginationContainer.classList.add('hidden');
                paginationContainer.classList.remove('flex');
            }
            if (emptyState) emptyState.classList.remove('hidden');
            showToast('error', 'Không thể kết nối đến API sản phẩm.');
            console.error(err);
        }
    }

    // Render Bảng Desktop
    function renderDesktopTable(products) {
        const tbody = document.getElementById('desktop-product-tbody');
        if (!tbody) return;

        tbody.innerHTML = products.map(p => {
            const imgSrc = getImageUrl(p.image_url || p.image);
            const imgHtml = imgSrc
                ? `<img src="${imgSrc}" alt="${escapeHtml(p.name)}" class="h-10 w-10 rounded-md border border-[#EAEAE7] object-cover" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="hidden h-10 w-10 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-medium text-[#737373]">No Img</div>`
                : `<div class="flex h-10 w-10 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-medium text-[#737373]">No Img</div>`;

            const categoriesHtml = (p.categories || []).map(cat => `
                <a href="/admin/category/${cat.id}" class="inline-flex items-center rounded border border-[#EAEAE7] bg-[#FAFAF8] px-2 py-0.5 text-[10px] font-medium text-[#737373] transition-colors hover:border-[#D97745] hover:text-[#D97745]">
                    ${escapeHtml(cat.name)}
                </a>
            `).join('');

            const brandHtml = p.brand
                ? `<a href="/admin/brand/${p.brand.id}" class="font-medium text-[#171717] transition-colors hover:text-[#D97745]">${escapeHtml(p.brand.name)}</a>`
                : `<span class="text-[#737373]">-</span>`;

            const discountPriceHtml = (p.discount > 0)
                ? `<div class="text-[11px] text-[#737373] line-through tabular-nums">${formatPrice(p.price)}</div>`
                : '';

            let stockBadge = `<span class="font-medium text-emerald-700 tabular-nums">${p.stock}</span>`;
            if (p.stock <= 0) {
                stockBadge = `<span class="inline-flex items-center rounded-full border border-[#D97745]/30 bg-[#FDF6F2] px-2 py-0.5 text-[11px] font-medium text-[#D97745]">Hết hàng</span>`;
            } else if (p.stock <= 10) {
                stockBadge = `<span class="font-medium text-[#D97745] tabular-nums">${p.stock} (Sắp hết)</span>`;
            }

            let statusBadge = `<span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50/70 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Hiển thị</span>`;
            if (p.status === 'draft') {
                statusBadge = `<span class="inline-flex items-center gap-1.5 rounded-full border border-[#D97745]/30 bg-[#FDF6F2] px-2.5 py-0.5 text-[11px] font-medium text-[#D97745]"><span class="h-1.5 w-1.5 rounded-full bg-[#D97745]"></span>Nháp</span>`;
            } else if (p.status === 'hidden') {
                statusBadge = `<span class="inline-flex items-center gap-1.5 rounded-full border border-[#EAEAE7] bg-[#FAFAF8] px-2.5 py-0.5 text-[11px] font-medium text-[#737373]"><span class="h-1.5 w-1.5 rounded-full bg-[#A3A3A3]"></span>Ẩn</span>`;
            }

            return `
                <tr class="transition-colors hover:bg-[#FAFAF8]">
                    <td class="px-5 py-3.5">
                        <a href="/admin/products/${p.id}" class="block shrink-0">
                            ${imgHtml}
                        </a>
                    </td>
                    <td class="px-5 py-3.5">
                        <a href="/admin/products/${p.id}" class="block font-medium text-[#171717] transition-colors hover:text-[#D97745]">
                            ${escapeHtml(p.name)}
                        </a>
                        <div class="mt-1 flex flex-wrap gap-1">
                            ${categoriesHtml}
                        </div>
                    </td>
                    <td class="px-5 py-3.5 font-mono text-[11px] text-[#737373]">${p.sku || 'N/A'}</td>
                    <td class="px-5 py-3.5">
                        <div class="font-medium text-[#171717] tabular-nums">${formatPrice(p.final_price)}</div>
                        ${discountPriceHtml}
                    </td>
                    <td class="px-5 py-3.5">${stockBadge}</td>
                    <td class="px-5 py-3.5 text-xs">${brandHtml}</td>
                    <td class="px-5 py-3.5 text-xs text-[#737373] tabular-nums">
                        <span class="inline-flex items-center gap-1">
                            <i data-lucide="eye" class="h-3.5 w-3.5 text-[#737373]"></i> ${Number(p.views || 0).toLocaleString()}
                        </span>
                    </td>
                    <td class="px-5 py-3.5">${statusBadge}</td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-1">
                            <a href="/admin/products/${p.id}" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#171717]" title="Xem chi tiết">
                                <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                            </a>
                            <a href="/admin/products/${p.id}/edit" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#D97745]" title="Chỉnh sửa">
                                <i data-lucide="edit-3" class="h-3.5 w-3.5"></i>
                            </a>
                            <button type="button" onclick="window.deleteProduct(${p.id}, '${escapeHtml(p.name)}')" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#171717]" title="Chuyển vào thùng rác">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Render Danh sách Mobile
    function renderMobileList(products) {
        const container = document.getElementById('mobile-product-list');
        if (!container) return;

        container.innerHTML = products.map(p => {
            const imgSrc = getImageUrl(p.image_url || p.image);
            const imgHtml = imgSrc
                ? `<img src="${imgSrc}" alt="${escapeHtml(p.name)}" class="h-12 w-12 shrink-0 rounded-md border border-[#EAEAE7] object-cover" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="hidden h-12 w-12 shrink-0 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-medium text-[#737373]">No Img</div>`
                : `<div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md border border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-medium text-[#737373]">No Img</div>`;

            const categoriesHtml = (p.categories || []).map(cat => `
                <span class="rounded border border-[#EAEAE7] bg-[#FAFAF8] px-1.5 py-0.5 text-[10px] font-medium text-[#737373]">${escapeHtml(cat.name)}</span>
            `).join('');

            let statusBadge = `<span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50/70 px-2 py-0.5 text-[11px] font-medium text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Hiển thị</span>`;
            if (p.status === 'draft') {
                statusBadge = `<span class="inline-flex items-center gap-1 rounded-full border border-[#D97745]/30 bg-[#FDF6F2] px-2 py-0.5 text-[11px] font-medium text-[#D97745]"><span class="h-1.5 w-1.5 rounded-full bg-[#D97745]"></span>Nháp</span>`;
            } else if (p.status === 'hidden') {
                statusBadge = `<span class="inline-flex items-center gap-1 rounded-full border border-[#EAEAE7] bg-[#FAFAF8] px-2 py-0.5 text-[11px] font-medium text-[#737373]"><span class="h-1.5 w-1.5 rounded-full bg-[#A3A3A3]"></span>Ẩn</span>`;
            }

            return `
                <div class="w-full overflow-hidden bg-white p-4">
                    <div class="flex min-w-0 items-start justify-between gap-2.5">
                        <div class="flex min-w-0 items-start gap-2.5">
                            <a href="/admin/products/${p.id}" class="shrink-0">
                                ${imgHtml}
                            </a>
                            <div class="min-w-0 flex-1">
                                <a href="/admin/products/${p.id}" class="block truncate text-xs font-semibold text-[#171717] transition-colors hover:text-[#D97745]">
                                    ${escapeHtml(p.name)}
                                </a>
                                <p class="mt-0.5 truncate font-mono text-[11px] text-[#737373]">SKU: ${p.sku || 'N/A'}</p>
                                <div class="mt-1 flex flex-wrap gap-1">${categoriesHtml}</div>
                            </div>
                        </div>
                        <div class="shrink-0">${statusBadge}</div>
                    </div>

                    <div class="mt-3 grid grid-cols-3 gap-2 border-t border-[#EAEAE7] pt-3 text-xs">
                        <div class="min-w-0">
                            <p class="text-[11px] text-[#737373]">Giá bán</p>
                            <p class="mt-0.5 truncate font-medium text-[#171717] tabular-nums">${formatPrice(p.final_price)}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] text-[#737373]">Tồn kho</p>
                            <p class="mt-0.5 font-medium text-[#171717] tabular-nums">${p.stock}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] text-[#737373]">Thương hiệu</p>
                            <p class="mt-0.5 truncate font-medium text-[#171717]">${p.brand ? escapeHtml(p.brand.name) : '-'}</p>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-end gap-1 border-t border-[#EAEAE7] pt-2.5">
                        <a href="/admin/products/${p.id}" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#171717]" title="Xem">
                            <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                        </a>
                        <a href="/admin/products/${p.id}/edit" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#D97745]" title="Sửa">
                            <i data-lucide="edit-3" class="h-3.5 w-3.5"></i>
                        </a>
                        <button type="button" onclick="window.deleteProduct(${p.id}, '${escapeHtml(p.name)}')" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#F3F3F0] hover:text-[#171717]" title="Xóa">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    // Render Phân trang
    function renderPagination(meta) {
        const container = document.getElementById('pagination-container');
        if (!container || !meta) return;

        const { current_page, last_page, total, per_page } = meta;
        currentPage = current_page || 1;
        if (!total || total === 0) {
            container.classList.add('hidden');
            container.classList.remove('flex');
            return;
        }

        const lastPage = last_page || 1;
        const from = meta.from || ((currentPage - 1) * (per_page || 10) + 1);
        const to = meta.to || Math.min(currentPage * (per_page || 10), total);

        let paginationHtml = `
            <div class="text-center text-[11px] text-[#737373] sm:text-left tabular-nums">
                Hiển thị <span class="font-medium text-[#171717]">${from}–${to}</span> trong tổng số <span class="font-medium text-[#171717]">${total}</span> sản phẩm
            </div>
            <div class="flex items-center gap-1">
        `;

        if (currentPage > 1) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${currentPage - 1})" class="inline-flex h-7 w-7 items-center justify-center rounded bg-white text-[#404040] transition-colors hover:bg-[#FAFAF8]">
                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                </button>
            `;
        }

        for (let i = 1; i <= lastPage; i++) {
            if (i === 1 || i === lastPage || (i >= currentPage - 1 && i <= currentPage + 1)) {
                if (i === currentPage) {
                    paginationHtml += `<span class="inline-flex h-7 min-w-[1.75rem] items-center justify-center rounded bg-[#171717] px-2 text-[11px] font-medium text-white tabular-nums">${i}</span>`;
                } else {
                    paginationHtml += `<button type="button" onclick="window.goToPage(${i})" class="inline-flex h-7 min-w-[1.75rem] items-center justify-center rounded bg-white px-2 text-[11px] font-medium text-[#404040] transition-colors hover:bg-[#FAFAF8] tabular-nums">${i}</button>`;
                }
            } else if (i === currentPage - 2 || i === currentPage + 2) {
                paginationHtml += `<span class="px-1 text-[#737373]">...</span>`;
            }
        }

        if (currentPage < lastPage) {
            paginationHtml += `
                <button type="button" onclick="window.goToPage(${currentPage + 1})" class="inline-flex h-7 w-7 items-center justify-center rounded bg-white text-[#404040] transition-colors hover:bg-[#FAFAF8]">
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                </button>
            `;
        }

        paginationHtml += `</div>`;
        container.innerHTML = paginationHtml;
        container.classList.remove('hidden');
        container.classList.add('flex');
        if (window.lucide) lucide.createIcons();
    }

    window.goToPage = function(page) {
        currentPage = page;
        const newUrl = new URL(window.location.href);
        newUrl.searchParams.set('page', page);
        window.history.pushState({}, '', newUrl.toString());
        fetchProducts(page);
    };

    // Xóa mềm sản phẩm qua API
    window.deleteProduct = async function(id, name) {
        if (!confirm(`Bạn có chắc muốn chuyển sản phẩm "${name}" vào thùng rác?`)) return;

        try {
            const res = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast('success', json.message || 'Đã chuyển sản phẩm vào thùng rác.');
                fetchProducts(currentPage);
            } else {
                showToast('error', json.message || 'Không thể xóa sản phẩm.');
            }
        } catch (e) {
            showToast('error', 'Lỗi khi gọi API xóa sản phẩm.');
        }
    };

    // Nút Reset bộ lọc
    const btnReset = document.getElementById('btn-reset-filter');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            document.getElementById('filter-keyword').value = '';
            document.getElementById('filter-status').value = '';
            if (document.getElementById('filter-category')) document.getElementById('filter-category').value = '';
            if (document.getElementById('filter-brand')) document.getElementById('filter-brand').value = '';

            const newUrl = new URL(window.location.href);
            newUrl.search = '';
            window.history.pushState({}, '', newUrl.pathname);

            currentPage = 1;
            fetchProducts(1);
        });
    }

    // Lắng nghe nút Back / Forward trên trình duyệt
    window.addEventListener('popstate', function() {
        syncInputsFromUrl();
        fetchProducts(currentPage);
    });

    // Khởi tạo ban đầu
    syncInputsFromUrl();
    fetchProducts(currentPage);

    if (typeof window.initAdminSearchSuggest === 'function') {
        window.initAdminSearchSuggest({
            inputId: 'filter-keyword',
            apiUrl: "{{ url('/api/products') }}",
            paramName: 'keyword',
            headerTitle: 'Gợi ý sản phẩm',
            mapItem: (p) => ({
                title: p.name,
                subtitle: `SKU: ${p.sku || 'N/A'} • Kho: ${p.stock ?? 0}`,
                image: p.image_url,
                icon: 'package',
                rightText: new Intl.NumberFormat('vi-VN').format(p.final_price || p.price || 0) + ' đ',
                fillValue: p.name
            }),
            onSelect: () => window.submitProductFilter()
        });
    }
})();
</script>
@endsection