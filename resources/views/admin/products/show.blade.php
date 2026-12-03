@extends('layouts.admin')

@section('title', 'Chi tiết Sản phẩm - Admin')
@section('page_title', 'Chi tiết Sản phẩm')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Loading State -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-slate-400">
        <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải chi tiết sản phẩm từ API...</span>
    </div>

    <!-- Main Content Container -->
    <div id="detail-content" class="hidden space-y-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-bold text-slate-800" id="prod-name"></h2>
                <div id="prod-status-badge"></div>
            </div>
            <div class="flex items-center gap-3">
                <a id="btn-edit" href="#" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition">
                    <i data-lucide="edit-3" class="w-4 h-4"></i> Chỉnh sửa
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Danh sách
                </a>
            </div>
        </div>

        <!-- Product Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm space-y-1">
                <span class="text-xs text-slate-400 font-medium">Mã SKU</span>
                <div class="font-bold font-mono text-slate-800 text-base" id="prod-sku"></div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm space-y-1">
                <span class="text-xs text-slate-400 font-medium">Giá bán / Giảm giá</span>
                <div class="font-bold text-indigo-600 text-base" id="prod-price"></div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm space-y-1">
                <span class="text-xs text-slate-400 font-medium">Số lượng tồn kho</span>
                <div class="font-bold text-slate-800 text-base" id="prod-stock"></div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm space-y-1">
                <span class="text-xs text-slate-400 font-medium">Lượt xem</span>
                <div class="font-bold text-slate-800 text-base flex items-center gap-1" id="prod-views">
                    <i data-lucide="eye" class="w-4 h-4 text-slate-400"></i>
                    <span>0</span>
                </div>
            </div>
        </div>

        <!-- Details Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Images, Description, Variants -->
            <div class="md:col-span-2 space-y-6">
                <!-- Main Featured Image & Gallery -->
                <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm space-y-4">
                    <h3 class="font-bold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                        <i data-lucide="image" class="w-4 h-4 text-indigo-600"></i> Hình ảnh sản phẩm
                    </h3>
                    <div id="prod-main-image-box" class="h-64 bg-slate-50 rounded-xl overflow-hidden flex items-center justify-center border border-slate-100">
                        <!-- Main Image -->
                    </div>

                    <div id="prod-gallery-box" class="grid grid-cols-6 gap-2">
                        <!-- Gallery Images -->
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm space-y-3">
                    <h3 class="font-bold text-slate-800 text-base border-b border-slate-100 pb-3">Mô tả sản phẩm</h3>
                    <div id="prod-short-desc" class="p-3 bg-slate-50 rounded-lg text-xs text-slate-600 font-medium hidden">
                        <!-- Short desc -->
                    </div>
                    <div id="prod-desc" class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                        <!-- Full desc -->
                    </div>
                </div>

                <!-- Variants List -->
                <div id="prod-variants-card" class="hidden bg-white p-6 rounded-xl border border-slate-100 shadow-sm space-y-4">
                    <h3 class="font-bold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                        <i data-lucide="layers" class="w-4 h-4 text-indigo-600"></i> <span id="prod-variants-heading">Biến thể sản phẩm</span>
                    </h3>
                    <div id="prod-variants-list" class="divide-y divide-slate-100">
                        <!-- Variants -->
                    </div>
                </div>
            </div>

            <!-- Right Col: Brand & Categories -->
            <div class="space-y-6">
                <!-- Brand Info Card -->
                <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm space-y-3">
                    <h3 class="font-bold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                        <i data-lucide="tag" class="w-4 h-4 text-indigo-600"></i> Thương hiệu
                    </h3>
                    <div id="prod-brand-info">
                        <!-- Brand Info -->
                    </div>
                </div>

                <!-- Categories Info Card -->
                <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm space-y-3">
                    <h3 class="font-bold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                        <i data-lucide="folder" class="w-4 h-4 text-indigo-600"></i> Danh mục liên kết
                    </h3>
                    <div id="prod-categories-info" class="space-y-2">
                        <!-- Categories list -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const productId = {{ $product->id }};
    const API_URL = `/api/products/${productId}`;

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

    function formatPrice(amount) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount || 0);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    async function loadProductDetail() {
        try {
            const res = await fetch(API_URL, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();

            if (!json.success || !json.data) {
                throw new Error(json.message || 'Không tìm thấy sản phẩm');
            }

            const p = json.data;

            // Name & Status
            document.getElementById('prod-name').textContent = p.name || '';
            document.getElementById('btn-edit').href = `/admin/products/${p.id}/edit`;

            let statusBadge = '<span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Hiển thị</span>';
            if (p.status === 'draft') {
                statusBadge = '<span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">Bản nháp</span>';
            } else if (p.status === 'hidden') {
                statusBadge = '<span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">Ẩn</span>';
            }
            document.getElementById('prod-status-badge').innerHTML = statusBadge;

            // Summary cards
            document.getElementById('prod-sku').textContent = p.sku || 'N/A';

            let priceHtml = `<span>${formatPrice(p.final_price)}</span>`;
            if (p.discount > 0) {
                priceHtml += `<span class="text-xs text-slate-400 line-through ml-1.5">${formatPrice(p.price)}</span>`;
            }
            document.getElementById('prod-price').innerHTML = priceHtml;
            document.getElementById('prod-stock').textContent = p.stock ?? 0;
            document.getElementById('prod-views').querySelector('span').textContent = Number(p.views || 0).toLocaleString();

            // Main Image
            const mainImgBox = document.getElementById('prod-main-image-box');
            const mainImgSrc = getImageUrl(p.image_url || p.image);
            if (mainImgSrc) {
                mainImgBox.innerHTML = `<img src="${mainImgSrc}" alt="${escapeHtml(p.name)}" class="w-full h-full object-contain p-2" onerror="this.onerror=null;this.parentElement.innerHTML='<span class=\\'text-slate-400 text-xs\\'>Ảnh không tồn tại</span>';">`;
            } else {
                mainImgBox.innerHTML = `<span class="text-slate-400 text-xs">Chưa có ảnh chính</span>`;
            }

            // Gallery
            const galleryBox = document.getElementById('prod-gallery-box');
            const gallery = p.gallery_urls || p.gallery || [];
            if (Array.isArray(gallery) && gallery.length > 0) {
                galleryBox.innerHTML = gallery.map(url => {
                    const gSrc = getImageUrl(url);
                    return `<img src="${gSrc}" alt="Gallery" class="w-full h-16 object-cover rounded-lg border border-slate-200">`;
                }).join('');
                galleryBox.classList.remove('hidden');
            } else {
                galleryBox.classList.add('hidden');
            }

            // Description
            const shortDescEl = document.getElementById('prod-short-desc');
            if (p.short_description) {
                shortDescEl.innerHTML = `<strong>Mô tả ngắn:</strong> ${escapeHtml(p.short_description)}`;
                shortDescEl.classList.remove('hidden');
            } else {
                shortDescEl.classList.add('hidden');
            }
            document.getElementById('prod-desc').textContent = p.description || 'Chưa có mô tả chi tiết.';

            // Variants
            const variantsCard = document.getElementById('prod-variants-card');
            const variantsList = document.getElementById('prod-variants-list');
            if (p.variants && p.variants.length > 0) {
                document.getElementById('prod-variants-heading').textContent = `Biến thể sản phẩm (${p.variants.length})`;
                variantsList.innerHTML = p.variants.map(v => {
                    const vImgSrc = getImageUrl(v.image_url || v.image);
                    const vImg = vImgSrc
                        ? `<img src="${vImgSrc}" class="w-10 h-10 object-cover rounded-lg border bg-slate-50" alt="${v.sku}">`
                        : `<div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400 font-mono text-[9px] border">No Img</div>`;

                    const attrs = (v.attribute_values || v.attributeValues || []).map(val => `
                        <span class="bg-slate-100 text-slate-700 px-1.5 py-0.5 rounded text-[10px] mr-1">
                            ${val.attribute ? (val.attribute.name + ': ') : ''}${val.value}
                        </span>
                    `).join('');

                    return `
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-3">
                                ${vImg}
                                <div>
                                    <span class="font-mono font-semibold text-slate-600">#${v.sku}</span>
                                    <div class="font-bold text-slate-800 mt-0.5">${attrs}</div>
                                </div>
                            </div>
                            <div class="space-x-3">
                                <span class="font-bold text-indigo-600">${formatPrice(v.price || p.price)}</span>
                                <span class="text-slate-500">Kho: ${v.stock}</span>
                            </div>
                        </div>
                    `;
                }).join('');
                variantsCard.classList.remove('hidden');
            } else {
                variantsCard.classList.add('hidden');
            }

            // Brand
            const brandInfo = document.getElementById('prod-brand-info');
            if (p.brand) {
                brandInfo.innerHTML = `
                    <div class="flex items-center justify-between">
                        <div>
                            <a href="/admin/brand/${p.brand.id}" class="font-bold text-slate-800 hover:text-indigo-600 transition">
                                ${escapeHtml(p.brand.name)}
                            </a>
                            <p class="text-xs text-slate-400">Slug: ${escapeHtml(p.brand.slug || '')}</p>
                        </div>
                        <a href="/admin/brand/${p.brand.id}" class="text-xs text-indigo-600 hover:underline font-semibold">Xem chi tiết &rarr;</a>
                    </div>
                `;
            } else {
                brandInfo.innerHTML = `<p class="text-xs text-slate-400">Chưa chọn thương hiệu.</p>`;
            }

            // Categories
            const categoriesInfo = document.getElementById('prod-categories-info');
            if (p.categories && p.categories.length > 0) {
                categoriesInfo.innerHTML = p.categories.map(cat => `
                    <div class="flex items-center justify-between py-1 border-b border-slate-50 last:border-0">
                        <a href="/admin/category/${cat.id}" class="text-xs font-semibold text-slate-700 hover:text-indigo-600 transition">
                            ${escapeHtml(cat.name)}
                        </a>
                        <a href="/admin/category/${cat.id}" class="text-[11px] text-indigo-600 hover:underline">Chi tiết &rarr;</a>
                    </div>
                `).join('');
            } else {
                categoriesInfo.innerHTML = `<p class="text-xs text-slate-400">Chưa gắn danh mục nào.</p>`;
            }

            document.getElementById('loading-state').classList.add('hidden');
            document.getElementById('detail-content').classList.remove('hidden');
            lucide.createIcons();
        } catch (err) {
            document.getElementById('loading-state').innerHTML = `
                <div class="text-center text-rose-500 text-sm font-semibold">
                    <i data-lucide="alert-circle" class="w-8 h-8 mx-auto mb-2"></i>
                    ${err.message || 'Không thể tải chi tiết sản phẩm từ API.'}
                </div>
            `;
            lucide.createIcons();
        }
    }

    loadProductDetail();
});
</script>
@endsection
