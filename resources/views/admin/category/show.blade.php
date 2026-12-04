@extends('layouts.admin')

@section('title', 'Chi tiết Danh mục - Admin')
@section('page_title', 'Chi tiết Danh mục')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Loading Skeleton -->
    <div id="loading-state" class="w-full py-12 flex flex-col items-center justify-center text-neutral-400">
        <div class="w-8 h-8 border-3 border-[#D97745] border-t-transparent rounded-full animate-spin"></div>
        <span class="mt-3 text-xs font-semibold">Đang tải chi tiết danh mục từ API...</span>
    </div>

    <!-- Alert / Toast Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <div id="detail-content" class="hidden space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="min-w-0">
                <h2 class="text-xl font-bold text-neutral-900 flex items-center gap-2" id="cat-title">
                    <!-- Icon + Name -->
                </h2>
                <p class="text-xs text-neutral-500 font-mono mt-1" id="cat-slug"></p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a id="btn-edit" href="#" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#D97745] hover:bg-[#BD6338] text-white rounded-xl text-sm font-semibold transition-colors shadow-sm">
                    <i data-lucide="edit-3" class="w-4 h-4"></i> Chỉnh sửa
                </a>
                <a href="{{ route('admin.category.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-neutral-100 hover:bg-neutral-200 text-neutral-700 rounded-xl text-sm font-semibold transition-colors">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Danh sách
                </a>
            </div>
        </div>

        <!-- Category Children & Parent Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-[#EAEAE7] shadow-sm space-y-3">
                <span class="text-xs text-neutral-500 font-semibold uppercase tracking-wide">Danh mục cha</span>
                <div class="font-bold text-neutral-900 text-sm" id="parent-info">
                    <!-- Parent Info -->
                </div>
            </div>
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-[#EAEAE7] shadow-sm space-y-3">
                <span class="text-xs text-neutral-500 font-semibold uppercase tracking-wide">Danh mục con</span>
                <div class="flex flex-wrap gap-2" id="children-info">
                    <!-- Children Info -->
                </div>
            </div>
        </div>

        <!-- Product list of this category -->
        <div class="bg-white rounded-2xl border border-[#EAEAE7] shadow-sm overflow-hidden">
            <div class="p-4 sm:p-5 bg-[#FAFAF8] border-b border-[#EAEAE7] flex items-center justify-between">
                <h3 class="font-bold text-neutral-900 text-base" id="products-heading">Sản phẩm thuộc danh mục</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAFAF8] border-b border-[#EAEAE7] text-xs font-semibold uppercase text-neutral-500 tracking-wider">
                            <th class="py-3 px-4 sm:px-6">Ảnh</th>
                            <th class="py-3 px-4 sm:px-6">Tên sản phẩm</th>
                            <th class="py-3 px-4 sm:px-6">Giá</th>
                            <th class="py-3 px-4 sm:px-6">Tồn kho</th>
                            <th class="py-3 px-4 sm:px-6 text-right">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody id="products-tbody" class="divide-y divide-[#EAEAE7] text-sm text-neutral-700">
                        <!-- Product rows -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryId = {{ $category->id }};
    const API_URL = `/api/categories/${categoryId}`;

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

    function formatPrice(price) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(price || 0);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    async function loadCategoryDetail() {
        try {
            const res = await fetch(API_URL, {
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();

            if (!json.success || !json.data) {
                throw new Error(json.message || 'Không tìm thấy thông tin danh mục');
            }

            const cat = json.data;

            // Render Title & Slug
            const titleEl = document.getElementById('cat-title');
            const iconHtml = cat.icon ? `<i data-lucide="${cat.icon}" class="w-6 h-6 text-[#D97745]"></i>` : '';
            titleEl.innerHTML = `${iconHtml} <span>${escapeHtml(cat.name)}</span>`;
            document.getElementById('cat-slug').textContent = `Slug: ${cat.slug}`;
            document.getElementById('btn-edit').href = `/admin/category/${cat.id}/edit`;

            // Parent info
            const parentEl = document.getElementById('parent-info');
            if (cat.parent) {
                parentEl.innerHTML = `<a href="/admin/category/${cat.parent.id}" class="text-[#D97745] hover:text-[#BD6338] underline underline-offset-2">${escapeHtml(cat.parent.name)}</a>`;
            } else {
                parentEl.innerHTML = `<span class="text-neutral-400 font-normal italic">(Danh mục gốc)</span>`;
            }

            // Children info
            const childrenEl = document.getElementById('children-info');
            if (cat.children && cat.children.length > 0) {
                childrenEl.innerHTML = cat.children.map(child => `
                    <a href="/admin/category/${child.id}" class="px-3 py-1.5 bg-neutral-100 hover:bg-[#F8E8DF] text-neutral-700 hover:text-[#BD6338] rounded-lg text-xs font-medium transition-colors">
                        ${escapeHtml(child.name)}
                    </a>
                `).join('');
            } else {
                childrenEl.innerHTML = `<span class="text-neutral-400 font-normal italic text-xs">Không có danh mục con</span>`;
            }

            // Products list
            const prodsHeading = document.getElementById('products-heading');
            const prodsTbody = document.getElementById('products-tbody');
            const products = cat.products || [];

            prodsHeading.textContent = `Sản phẩm thuộc danh mục ${cat.name} (${products.length})`;

            if (products.length > 0) {
                prodsTbody.innerHTML = products.map(prod => {
                    const imgSrc = getImageUrl(prod.image_url || prod.image);
                    const imgHtml = imgSrc
                        ? `<img src="${imgSrc}" alt="${escapeHtml(prod.name)}" class="w-10 h-10 object-cover rounded-lg border border-[#EAEAE7]" onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\\'w-10 h-10 bg-neutral-100 rounded-lg flex items-center justify-center text-[10px] text-neutral-400\\'>No img</div>';">`
                        : `<div class="w-10 h-10 bg-neutral-100 rounded-lg flex items-center justify-center text-[10px] text-neutral-400">No img</div>`;

                    const finalPrice = prod.final_price !== undefined ? prod.final_price : (prod.price - (prod.discount || 0));

                    return `
                        <tr class="hover:bg-[#FAFAF8] transition-colors">
                            <td class="py-3 px-4 sm:px-6">${imgHtml}</td>
                            <td class="py-3 px-4 sm:px-6 font-semibold text-neutral-900">
                                <a href="/admin/products/${prod.id}" class="hover:text-[#BD6338] transition-colors">
                                    ${escapeHtml(prod.name)}
                                </a>
                            </td>
                            <td class="py-3 px-4 sm:px-6 font-bold text-neutral-900">${formatPrice(finalPrice)}</td>
                            <td class="py-3 px-4 sm:px-6 font-medium text-neutral-600">${prod.stock ?? 0}</td>
                            <td class="py-3 px-4 sm:px-6 text-right">
                                <a href="/admin/products/${prod.id}" class="text-xs text-[#D97745] hover:text-[#BD6338] hover:underline font-semibold">Xem &rarr;</a>
                            </td>
                        </tr>
                    `;
                }).join('');
            } else {
                prodsTbody.innerHTML = `<tr><td colspan="5" class="py-10 text-center text-neutral-400">Chưa có sản phẩm nào thuộc danh mục này.</td></tr>`;
            }

            document.getElementById('loading-state').classList.add('hidden');
            document.getElementById('detail-content').classList.remove('hidden');
            lucide.createIcons();
        } catch (err) {
            document.getElementById('loading-state').innerHTML = `
                <div class="text-center text-rose-600 text-sm font-semibold">
                    <i data-lucide="alert-circle" class="w-8 h-8 mx-auto mb-2"></i>
                    ${err.message || 'Không thể tải chi tiết danh mục từ API'}
                </div>
            `;
            lucide.createIcons();
        }
    }

    loadCategoryDetail();
});
</script>
@endsection
