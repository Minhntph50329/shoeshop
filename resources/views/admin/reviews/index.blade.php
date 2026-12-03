@extends('layouts.admin')

@section('title', 'Quản lý Đánh giá sản phẩm - Veloce')
@section('page_title', 'Quản lý Đánh giá & Bình luận')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden">
    <!-- Header -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <h2 class="text-xl font-bold text-slate-800">Đánh giá sản phẩm</h2>
            <p class="mt-1 text-sm leading-5 text-slate-500">Xem và quản lý các đánh giá sản phẩm từ người dùng</p>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toastNotification" class="fixed top-5 right-5 z-50 hidden max-w-sm rounded-xl p-4 text-xs font-semibold shadow-lg transition-all transform duration-300"></div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-2 lg:grid-cols-4 sm:gap-4">
        <!-- Tổng đánh giá -->
        <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tổng đánh giá</p>
                <h3 id="stat-total" class="text-2xl font-black text-slate-800 mt-1">--</h3>
            </div>
            <div class="h-11 w-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            </div>
        </div>

        <!-- Đang hiển thị -->
        <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Đang hiển thị</p>
                <h3 id="stat-active" class="text-2xl font-black text-emerald-600 mt-1">--</h3>
            </div>
            <div class="h-11 w-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- Đang ẩn -->
        <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Đang ẩn</p>
                <h3 id="stat-inactive" class="text-2xl font-black text-rose-600 mt-1">--</h3>
            </div>
            <div class="h-11 w-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
            </div>
        </div>

        <!-- Điểm trung bình -->
        <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Điểm đánh giá TB</p>
                <div class="flex items-center gap-1.5 mt-1">
                    <h3 id="stat-avg-rating" class="text-2xl font-black text-amber-500">--</h3>
                    <div class="flex text-amber-400">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                    </div>
                </div>
            </div>
            <div class="h-11 w-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="w-full rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4">
        <form id="filterForm" onsubmit="event.preventDefault(); fetchReviews(1);" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div class="min-w-0 sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tìm kiếm</label>
                <input type="text" id="filterKeyword" placeholder="Tên khách hàng, sản phẩm, nội dung..."
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition min-w-0">
            </div>
            <div class="min-w-0">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Số sao</label>
                <select id="filterRating" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition bg-white min-w-0">
                    <option value="">-- Tất cả sao --</option>
                    <option value="5">5 sao</option>
                    <option value="4">4 sao</option>
                    <option value="3">3 sao</option>
                    <option value="2">2 sao</option>
                    <option value="1">1 sao</option>
                </select>
            </div>
            <div class="min-w-0">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Trạng thái</label>
                <select id="filterStatus" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition bg-white min-w-0">
                    <option value="">-- Tất cả --</option>
                    <option value="1">Hiển thị</option>
                    <option value="0">Đang ẩn</option>
                </select>
            </div>
            <div class="min-w-0">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Sắp xếp</label>
                <select id="filterSort" class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition bg-white min-w-0">
                    <option value="created_at_desc">Mới nhất trước</option>
                    <option value="created_at_asc">Cũ nhất trước</option>
                    <option value="rating_desc">Số sao cao nhất</option>
                    <option value="rating_asc">Số sao thấp nhất</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-sm shadow-indigo-100">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                    <span>Lọc</span>
                </button>
                <button type="button" onclick="resetFilters()" class="py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition text-center shrink-0">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Loading Skeleton -->
    <div id="loadingSkeleton" class="space-y-4">
        <div class="animate-pulse space-y-3">
            <div class="h-20 bg-slate-100 rounded-2xl w-full"></div>
            <div class="h-20 bg-slate-100 rounded-2xl w-full"></div>
            <div class="h-20 bg-slate-100 rounded-2xl w-full"></div>
        </div>
    </div>

    <!-- Data Container (bọc cả mobile cards & desktop table) -->
    <div id="review-data-container" class="hidden space-y-4">
        <!-- MOBILE CARDS -->
        <div id="review-cards-mobile" class="space-y-4 md:hidden">
            <!-- Dynamic Mobile Content -->
        </div>

        {{-- DESKTOP TABLE --}}
        <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[950px] text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-xs font-semibold uppercase text-slate-500 tracking-wider">
                            <th class="py-3 px-6">Đánh giá</th>
                            <th class="py-3 px-6">Sản phẩm</th>
                            <th class="py-3 px-6">Nội dung & Hình ảnh</th>
                            <th class="py-3 px-6">Trạng thái</th>
                            <th class="py-3 px-6 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="review-table-body" class="divide-y divide-slate-100 text-sm text-slate-700">
                        <!-- Dynamic Desktop Content -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden rounded-2xl border border-slate-100 bg-white p-12 text-center text-xs text-slate-400 shadow-sm">
        <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 mb-3">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        </div>
        <p class="text-sm font-bold text-slate-700">Không tìm thấy đánh giá nào</p>
        <p class="mt-1 text-slate-400">Hãy thử thay đổi từ khóa hoặc bộ lọc tìm kiếm</p>
    </div>

    <!-- Pagination -->
    <div id="pagination-container" class="hidden rounded-2xl border border-slate-100 bg-white p-3 shadow-sm sm:p-4">
        <!-- Dynamic pagination -->
    </div>
</div>

{{-- Admin Reply Modal --}}
<div id="replyModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden transform transition-all duration-300">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-black text-slate-800">Trả lời đánh giá</h3>
            <button onclick="closeReplyModal()" class="p-2 hover:bg-slate-100 rounded-lg transition text-slate-400 hover:text-slate-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="replyForm" onsubmit="event.preventDefault(); submitReply();" class="p-6 space-y-4">
            <input type="hidden" id="reply_review_id" value="">
            <div>
                <p class="text-xs text-slate-500 font-medium">Đang trả lời đánh giá của:</p>
                <p id="reply_user_name" class="text-xs font-bold text-slate-800 mt-0.5"></p>
                <div class="mt-1 p-2.5 bg-slate-50 border border-slate-100 rounded-xl text-[11px] text-slate-600 italic">
                    "<span id="reply_review_text"></span>"
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nội dung phản hồi <span class="text-rose-500">*</span></label>
                <textarea id="reply_text_input" rows="4" placeholder="Cảm ơn quý khách đã tin dùng sản phẩm của Veloce..."
                    class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition resize-none"></textarea>
                <span id="reply_error" class="hidden text-[11px] text-rose-500 font-semibold mt-1"></span>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeReplyModal()"
                    class="flex-1 py-2.5 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                    Hủy bỏ
                </button>
                <button type="submit" id="submitReplyBtn"
                    class="flex-1 py-2.5 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition flex items-center justify-center gap-2">
                    <span>Gửi phản hồi</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Image Preview Modal --}}
<div id="imagePreviewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4">
    <div class="relative max-w-3xl max-h-[90vh] bg-transparent rounded-2xl overflow-hidden flex flex-col items-center">
        <button onclick="closeImagePreview()" class="absolute top-2 right-2 p-2 bg-black/60 hover:bg-black/90 text-white rounded-full transition z-10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <img id="previewImageSrc" src="" alt="Hình ảnh đánh giá" class="max-w-full max-h-[85vh] object-contain rounded-xl shadow-2xl">
    </div>
</div>

<script>
// State Management
let currentPage = 1;
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

document.addEventListener('DOMContentLoaded', function () {
    fetchReviews(1);

    // Modal click out to close
    document.getElementById('replyModal').addEventListener('click', function(e) {
        if (e.target === this) closeReplyModal();
    });
    document.getElementById('imagePreviewModal').addEventListener('click', function(e) {
        if (e.target === this) closeImagePreview();
    });
});

// Toast notification helper
function showToast(message, type = 'success') {
    const toast = document.getElementById('toastNotification');
    if (!toast) return;

    toast.className = `fixed top-5 right-5 z-50 max-w-sm rounded-xl p-4 text-xs font-semibold shadow-lg transition-all transform duration-300 flex items-center gap-2 ${
        type === 'success' 
            ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' 
            : 'bg-rose-50 text-rose-700 border border-rose-200'
    }`;
    
    const icon = type === 'success'
        ? `<svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`
        : `<svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;

    toast.innerHTML = `${icon}<span>${message}</span>`;
    toast.classList.remove('hidden');

    setTimeout(() => {
        toast.classList.add('hidden');
    }, 4000);
}

// Fetch Reviews API
async function fetchReviews(page = 1) {
    currentPage = page;
    const skeleton = document.getElementById('loadingSkeleton');
    const container = document.getElementById('review-data-container');
    const emptyState = document.getElementById('empty-state');
    const pagination = document.getElementById('pagination-container');

    skeleton.classList.remove('hidden');
    container.classList.add('hidden');
    emptyState.classList.add('hidden');
    pagination.classList.add('hidden');

    // Build Query Params
    const params = new URLSearchParams();
    params.append('page', page);

    const keyword = document.getElementById('filterKeyword').value.trim();
    if (keyword) params.append('keyword', keyword);

    const rating = document.getElementById('filterRating').value;
    if (rating) params.append('rating', rating);

    const status = document.getElementById('filterStatus').value;
    if (status !== '') params.append('status', status);

    const sortVal = document.getElementById('filterSort').value;
    if (sortVal) {
        const parts = sortVal.split('_');
        const sortOrder = parts.pop();
        const sortBy = parts.join('_');
        params.append('sort_by', sortBy);
        params.append('sort_order', sortOrder);
    }

    try {
        const response = await fetch(`/api/reviews?${params.toString()}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();
        skeleton.classList.add('hidden');

        if (!result.success) {
            showToast(result.message || 'Lỗi khi tải dữ liệu.', 'error');
            emptyState.classList.remove('hidden');
            return;
        }

        // Update stats
        if (result.stats) {
            document.getElementById('stat-total').innerText = result.stats.total.toLocaleString();
            document.getElementById('stat-active').innerText = result.stats.active.toLocaleString();
            document.getElementById('stat-inactive').innerText = result.stats.inactive.toLocaleString();
            document.getElementById('stat-avg-rating').innerText = result.stats.avg_rating || '0.0';
        }

        // Render Data
        const reviews = result.data || [];
        if (reviews.length === 0) {
            emptyState.classList.remove('hidden');
            return;
        }

        renderMobileCards(reviews);
        renderDesktopTable(reviews);
        renderPagination(result.meta);

        container.classList.remove('hidden');
        pagination.classList.remove('hidden');

    } catch (error) {
        console.error('Error fetching reviews:', error);
        skeleton.classList.add('hidden');
        emptyState.classList.remove('hidden');
        showToast('Có lỗi xảy ra khi kết nối máy chủ.', 'error');
    }
}

// Helper: render star rating SVGs
function renderStars(rating) {
    let html = '<div class="flex text-amber-400 shrink-0">';
    for (let i = 1; i <= 5; i++) {
        const isFilled = i <= rating;
        html += `<svg class="w-3.5 h-3.5 ${isFilled ? 'fill-current text-amber-400' : 'text-slate-200'}" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>`;
    }
    html += '</div>';
    return html;
}

// Render Mobile Cards
function renderMobileCards(reviews) {
    const container = document.getElementById('review-cards-mobile');
    container.innerHTML = reviews.map(review => {
        const userName = review.user ? review.user.fullname : 'Khách hàng ẩn danh';
        const userEmail = review.user?.email || '';
        const createdAt = review.created_at || '';
        
        // Product
        let productHtml = '';
        if (review.product) {
            productHtml = `
                <a href="${review.product.view_url}" target="_blank" class="font-bold text-slate-800 hover:text-indigo-600 transition text-xs line-clamp-2">
                    ${escapeHtml(review.product.name)}
                </a>
                ${review.order_item?.name_variant ? `
                    <div class="mt-1">
                        <span class="inline-block text-[10px] bg-white text-slate-600 font-semibold px-2 py-0.5 rounded border border-slate-200">
                            ${escapeHtml(review.order_item.name_variant)}: ${escapeHtml(review.order_item.attributes_variant || '')}
                        </span>
                    </div>
                ` : ''}
                ${review.order ? `<div class="text-[10px] text-slate-400 mt-1 font-mono">Đơn hàng: #${escapeHtml(review.order.code)}</div>` : ''}
            `;
        } else {
            productHtml = `<span class="text-slate-400 italic text-xs">Sản phẩm đã bị xóa</span>`;
        }

        // Images
        let imagesHtml = '';
        if (review.images && review.images.length > 0) {
            imagesHtml = `
                <div class="flex flex-wrap gap-1.5 mt-2">
                    ${review.images.map(img => `
                        <div onclick="openImagePreview('${img.image_url}')" class="w-12 h-12 rounded-lg overflow-hidden border border-slate-100 bg-slate-50 shrink-0 cursor-pointer hover:opacity-80 transition">
                            <img src="${img.image_url}" class="w-full h-full object-cover">
                        </div>
                    `).join('')}
                </div>
            `;
        }

        // Replies
        let repliesHtml = '';
        if (review.admin_replies && review.admin_replies.length > 0) {
            repliesHtml = `
                <div class="mt-2 pl-3 border-l-2 border-indigo-500 space-y-2">
                    ${review.admin_replies.map(reply => `
                        <div class="bg-indigo-50/40 p-3 rounded-xl border border-indigo-50/50 space-y-1 relative">
                            <div class="flex items-center justify-between text-[10px]">
                                <span class="font-bold text-indigo-700">Phản hồi bởi: ${escapeHtml(reply.user_name)}</span>
                                <span class="text-slate-400">${reply.created_at}</span>
                            </div>
                            <p class="text-[11px] text-slate-600 leading-relaxed">${escapeHtml(reply.reply_text)}</p>
                            <button onclick="deleteReviewItem(${reply.id}, true)" class="absolute top-1 right-2 text-rose-500 hover:text-rose-700 transition" title="Xóa phản hồi">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    `).join('')}
                </div>
            `;
        }

        // Status badge
        const statusBadge = review.is_active
            ? `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hiển thị
               </span>`
            : `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Đang ẩn
               </span>`;

        return `
            <div class="w-full overflow-hidden rounded-2xl border border-slate-100 bg-white p-4 shadow-sm" id="review-card-${review.id}">
                <!-- User & Rating Info -->
                <div class="flex justify-between items-start mb-3">
                    <div class="min-w-0 flex-1">
                        <div class="font-bold text-slate-800 text-sm truncate">${escapeHtml(userName)}</div>
                        <div class="text-[11px] text-slate-400 font-mono truncate">${escapeHtml(userEmail)}</div>
                        <div class="text-[10px] text-slate-400">${createdAt}</div>
                    </div>
                    <div class="shrink-0 ml-2">
                        ${renderStars(review.rating)}
                    </div>
                </div>

                <!-- Product Info -->
                <div class="bg-slate-50 rounded-xl p-3 mb-3 border border-slate-100">
                    ${productHtml}
                </div>

                <!-- Review Content -->
                <div class="space-y-2 mb-4">
                    <p class="text-xs text-slate-700 leading-relaxed font-semibold">
                        ${escapeHtml(review.review_text)}
                    </p>
                    ${imagesHtml}
                    ${repliesHtml}
                </div>

                <!-- Status & Actions -->
                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                    <div>
                        ${statusBadge}
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" 
                                onclick="openReplyModal(${review.id}, '${escapeForJs(userName)}', '${escapeForJs(review.review_text)}')"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-indigo-50 hover:text-indigo-600" 
                                title="Trả lời">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                        </button>
                        
                        <button type="button" 
                                onclick="toggleReviewStatus(${review.id})"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-amber-50 hover:text-amber-600" 
                                title="${review.is_active ? 'Ẩn đánh giá' : 'Hiển thị đánh giá'}">
                            ${review.is_active ? `
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            ` : `
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            `}
                        </button>

                        <button type="button" 
                                onclick="deleteReviewItem(${review.id}, false)"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" 
                                title="Xóa vĩnh viễn">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Render Desktop Table
function renderDesktopTable(reviews) {
    const tbody = document.getElementById('review-table-body');
    tbody.innerHTML = reviews.map(review => {
        const userName = review.user ? review.user.fullname : 'Khách hàng ẩn danh';
        const userEmail = review.user?.email || '';
        const createdAt = review.created_at || '';

        // Product
        let productHtml = '';
        if (review.product) {
            productHtml = `
                <a href="${review.product.view_url}" target="_blank" class="font-bold text-slate-800 hover:text-indigo-600 transition line-clamp-2">
                    ${escapeHtml(review.product.name)}
                </a>
                ${review.order_item?.name_variant ? `
                    <span class="inline-block mt-1 text-[10px] bg-slate-100 text-slate-600 font-semibold px-2 py-0.5 rounded">
                        ${escapeHtml(review.order_item.name_variant)}: ${escapeHtml(review.order_item.attributes_variant || '')}
                    </span>
                ` : ''}
                ${review.order ? `<div class="text-[10px] text-slate-400 mt-1 font-mono">Đơn hàng: #${escapeHtml(review.order.code)}</div>` : ''}
            `;
        } else {
            productHtml = `<span class="text-slate-400 italic">Sản phẩm đã bị xóa</span>`;
        }

        // Images
        let imagesHtml = '';
        if (review.images && review.images.length > 0) {
            imagesHtml = `
                <div class="flex flex-wrap gap-1.5 mt-2">
                    ${review.images.map(img => `
                        <div onclick="openImagePreview('${img.image_url}')" class="w-12 h-12 rounded-lg overflow-hidden border border-slate-100 bg-slate-50 shrink-0 cursor-pointer hover:opacity-80 transition">
                            <img src="${img.image_url}" class="w-full h-full object-cover">
                        </div>
                    `).join('')}
                </div>
            `;
        }

        // Replies
        let repliesHtml = '';
        if (review.admin_replies && review.admin_replies.length > 0) {
            repliesHtml = `
                <div class="mt-2 pl-3 border-l-2 border-indigo-500 space-y-2">
                    ${review.admin_replies.map(reply => `
                        <div class="bg-indigo-50/40 p-3 rounded-xl border border-indigo-50/50 space-y-1 relative">
                            <div class="flex items-center justify-between text-[10px]">
                                <span class="font-bold text-indigo-700">Phản hồi bởi: ${escapeHtml(reply.user_name)}</span>
                                <span class="text-slate-400">${reply.created_at}</span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">${escapeHtml(reply.reply_text)}</p>
                            <button onclick="deleteReviewItem(${reply.id}, true)" class="absolute top-1 right-2 text-rose-500 hover:text-rose-700 transition" title="Xóa phản hồi">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    `).join('')}
                </div>
            `;
        }

        // Status badge
        const statusBadge = review.is_active
            ? `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hiển thị
               </span>`
            : `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Đang ẩn
               </span>`;

        return `
            <tr class="hover:bg-slate-50/50 transition align-top" id="review-row-${review.id}">
                {{-- Reviewer & Time --}}
                <td class="py-4 px-6 space-y-1">
                    <div class="font-bold text-slate-800">${escapeHtml(userName)}</div>
                    <div class="text-xs text-slate-400 font-mono">${escapeHtml(userEmail)}</div>
                    <div class="text-[10px] text-slate-400">${createdAt}</div>
                    <div class="mt-1">
                        ${renderStars(review.rating)}
                    </div>
                </td>

                {{-- Product info --}}
                <td class="py-4 px-6 max-w-xs">
                    ${productHtml}
                </td>

                {{-- Text & images & replies --}}
                <td class="py-4 px-6 space-y-2 max-w-md">
                    <p class="text-xs text-slate-700 leading-relaxed font-semibold">
                        ${escapeHtml(review.review_text)}
                    </p>
                    ${imagesHtml}
                    ${repliesHtml}
                </td>

                {{-- Active Status --}}
                <td class="py-4 px-6 whitespace-nowrap">
                    ${statusBadge}
                </td>

                {{-- Actions --}}
                <td class="py-4 px-6 text-right space-x-1 whitespace-nowrap">
                    <button type="button" 
                            onclick="openReplyModal(${review.id}, '${escapeForJs(userName)}', '${escapeForJs(review.review_text)}')"
                            class="inline-flex items-center p-2 bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 rounded-lg transition" 
                            title="Trả lời đánh giá">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                    </button>
                    
                    <button type="button" 
                            onclick="toggleReviewStatus(${review.id})"
                            class="inline-flex items-center p-2 bg-slate-100 hover:bg-amber-50 text-slate-600 hover:text-amber-600 rounded-lg transition" 
                            title="${review.is_active ? 'Ẩn đánh giá' : 'Hiển thị đánh giá'}">
                        ${review.is_active ? `
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        ` : `
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        `}
                    </button>

                    <button type="button" 
                            onclick="deleteReviewItem(${review.id}, false)"
                            class="inline-flex items-center p-2 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 rounded-lg transition" 
                            title="Xóa vĩnh viễn">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

// Render Pagination
function renderPagination(meta) {
    const container = document.getElementById('pagination-container');
    if (!container || !meta) return;

    const { current_page, last_page, total, per_page } = meta;
    const currentPage = current_page || 1;
    if (!total || total === 0) {
        container.classList.add('hidden');
        return;
    }

    const lastPage = last_page || 1;
    const from = meta.from || ((currentPage - 1) * per_page + 1);
    const to = meta.to || Math.min(currentPage * per_page, total);

    let paginationHtml = `
        <div class="text-slate-500 text-center sm:text-left">
            Hiển thị từ <span class="font-bold text-slate-700">${from}</span> đến <span class="font-bold text-slate-700">${to}</span> trong tổng số <span class="font-bold text-slate-700">${total}</span> đánh giá
        </div>
        <div class="flex items-center gap-1">
    `;

    if (current_page > 1) {
        paginationHtml += `
            <button type="button" onclick="window.goToPage(${current_page - 1})" class="p-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-slate-600">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
            </button>
        `;
    }

    for (let i = 1; i <= last_page; i++) {
        if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
            if (i === current_page) {
                paginationHtml += `<span class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg font-bold">${i}</span>`;
            } else {
                paginationHtml += `<button type="button" onclick="window.goToPage(${i})" class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50 transition font-medium text-slate-600">${i}</button>`;
            }
        } else if (i === current_page - 2 || i === current_page + 2) {
            paginationHtml += `<span class="px-2 py-1 text-slate-400">...</span>`;
        }
    }

    if (current_page < last_page) {
        paginationHtml += `
            <button type="button" onclick="window.goToPage(${current_page + 1})" class="p-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-slate-600">
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>
        `;
    }

    paginationHtml += `</div>`;
    container.innerHTML = paginationHtml;
    container.classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
}

window.goToPage = window.gotoPage = function(page) {
    fetchReviews(page);
};

// Reset filters
function resetFilters() {
    document.getElementById('filterKeyword').value = '';
    document.getElementById('filterRating').value = '';
    document.getElementById('filterStatus').value = '';
    document.getElementById('filterSort').value = 'created_at_desc';
    fetchReviews(1);
}

// Toggle Review Status
async function toggleReviewStatus(id) {
    try {
        const response = await fetch(`/api/reviews/${id}/toggle-status`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();
        if (result.success) {
            showToast(result.message, 'success');
            fetchReviews(currentPage);
        } else {
            showToast(result.message || 'Không thể thay đổi trạng thái.', 'error');
        }
    } catch (error) {
        console.error('Error toggling status:', error);
        showToast('Lỗi kết nối khi cập nhật trạng thái.', 'error');
    }
}

// Delete Review or Reply
async function deleteReviewItem(id, isReply = false) {
    const confirmMsg = isReply
        ? 'Bạn có chắc chắn muốn xóa phản hồi này?'
        : 'Bạn có chắc chắn muốn xóa đánh giá này cùng toàn bộ các phản hồi đính kèm?';

    if (!confirm(confirmMsg)) return;

    try {
        const response = await fetch(`/api/reviews/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();
        if (result.success) {
            showToast(result.message || 'Đã xóa thành công.', 'success');
            fetchReviews(currentPage);
        } else {
            showToast(result.message || 'Không thể xóa đánh giá.', 'error');
        }
    } catch (error) {
        console.error('Error deleting review:', error);
        showToast('Lỗi kết nối khi xóa dữ liệu.', 'error');
    }
}

// Reply Modal Operations
function openReplyModal(reviewId, userName, reviewText) {
    document.getElementById('reply_review_id').value = reviewId;
    document.getElementById('reply_user_name').innerText = userName;
    document.getElementById('reply_review_text').innerText = reviewText;
    document.getElementById('reply_text_input').value = '';
    document.getElementById('reply_error').innerText = '';
    document.getElementById('reply_error').classList.add('hidden');

    const modal = document.getElementById('replyModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeReplyModal() {
    const modal = document.getElementById('replyModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Submit Reply
async function submitReply() {
    const reviewId = document.getElementById('reply_review_id').value;
    const replyText = document.getElementById('reply_text_input').value.trim();
    const errorEl = document.getElementById('reply_error');
    const submitBtn = document.getElementById('submitReplyBtn');

    if (!replyText) {
        errorEl.innerText = 'Vui lòng nhập nội dung phản hồi.';
        errorEl.classList.remove('hidden');
        return;
    }

    submitBtn.disabled = true;
    submitBtn.innerHTML = `
        <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span>Đang gửi...</span>
    `;

    try {
        const response = await fetch(`/api/reviews/${reviewId}/reply`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ reply_text: replyText })
        });

        const result = await response.json();
        submitBtn.disabled = false;
        submitBtn.innerHTML = `<span>Gửi phản hồi</span>`;

        if (result.success) {
            closeReplyModal();
            showToast(result.message || 'Đã gửi câu trả lời đánh giá.', 'success');
            fetchReviews(currentPage);
        } else {
            errorEl.innerText = result.message || 'Có lỗi khi gửi phản hồi.';
            errorEl.classList.remove('hidden');
        }
    } catch (error) {
        console.error('Error submitting reply:', error);
        submitBtn.disabled = false;
        submitBtn.innerHTML = `<span>Gửi phản hồi</span>`;
        errorEl.innerText = 'Lỗi kết nối khi gửi phản hồi.';
        errorEl.classList.remove('hidden');
    }
}

// Image Preview Modal Operations
function openImagePreview(url) {
    const modal = document.getElementById('imagePreviewModal');
    const img = document.getElementById('previewImageSrc');
    img.src = url;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeImagePreview() {
    const modal = document.getElementById('imagePreviewModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.getElementById('previewImageSrc').src = '';
}

// HTML Escape helper
function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// JS string escape helper
function escapeForJs(str) {
    if (!str) return '';
    return String(str)
        .replace(/\\/g, '\\\\')
        .replace(/'/g, "\\'")
        .replace(/"/g, '\\"')
        .replace(/\n/g, ' ');
}
</script>
@endsection
