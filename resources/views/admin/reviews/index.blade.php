
@extends('layouts.admin')

@section('title', 'Quản lý Đánh giá sản phẩm - Veloce')
@section('page_title', 'Quản lý Đánh giá & Bình luận')

@section('content')
<div class="w-full max-w-full space-y-6 overflow-x-hidden text-slate-800">

    {{-- HEADER --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#D97745]">Veloce / Customer experience</p>
            <h2 class="mt-1 text-xl font-bold tracking-tight text-[#242424]">Đánh giá sản phẩm</h2>
            <p class="mt-1 text-sm text-[#858585]">Theo dõi phản hồi và quản lý trải nghiệm khách hàng</p>
        </div>
    </div>

    {{-- TOAST --}}
    <div id="toastNotification"
        class="fixed right-5 top-5 z-[100] hidden max-w-sm rounded-xl border p-4 text-xs font-semibold shadow-lg transition-all duration-300">
    </div>

    {{-- STATISTICS --}}
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="flex items-center justify-between rounded-xl border border-[#EAEAE7] bg-white p-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#858585]">Tổng đánh giá</p>
                <h3 id="stat-total" class="mt-2 text-2xl font-bold tracking-tight text-[#242424]">--</h3>
            </div>
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#F5F4F1] text-[#D97745]">
                <i data-lucide="message-square" class="h-5 w-5"></i>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-xl border border-[#EAEAE7] bg-white p-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#858585]">Đang hiển thị</p>
                <h3 id="stat-active" class="mt-2 text-2xl font-bold tracking-tight text-emerald-600">--</h3>
            </div>
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <i data-lucide="eye" class="h-5 w-5"></i>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-xl border border-[#EAEAE7] bg-white p-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#858585]">Đang ẩn</p>
                <h3 id="stat-inactive" class="mt-2 text-2xl font-bold tracking-tight text-rose-600">--</h3>
            </div>
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                <i data-lucide="eye-off" class="h-5 w-5"></i>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-xl border border-[#EAEAE7] bg-white p-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#858585]">Điểm đánh giá TB</p>
                <div class="mt-2 flex items-center gap-1.5">
                    <h3 id="stat-avg-rating" class="text-2xl font-bold tracking-tight text-[#D97745]">--</h3>
                    <i data-lucide="star" class="h-4 w-4 fill-[#D97745] text-[#D97745]"></i>
                </div>
            </div>
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FBF1EB] text-[#D97745]">
                <i data-lucide="chart-no-axes-combined" class="h-5 w-5"></i>
            </div>
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="rounded-xl border border-[#EAEAE7] bg-white p-4 sm:p-5">
        <div class="mb-4 flex items-center gap-2">
            <i data-lucide="sliders-horizontal" class="h-4 w-4 text-[#D97745]"></i>
            <h3 class="text-sm font-bold text-[#242424]">Bộ lọc đánh giá</h3>
        </div>

        <form id="filterForm" onsubmit="event.preventDefault(); fetchReviews(1);"
            class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">

            <div class="min-w-0 sm:col-span-2">
                <label class="mb-1.5 block text-xs font-semibold text-[#555]">Tìm kiếm</label>
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#999]"></i>
                    <input type="text" id="filterKeyword"
                        placeholder="Tên khách hàng, sản phẩm, nội dung..."
                        class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] py-2.5 pl-9 pr-3 text-xs outline-none transition placeholder:text-[#aaa] focus:border-[#D97745] focus:bg-white focus:ring-2 focus:ring-[#D97745]/10">
                </div>
            </div>

            <div class="min-w-0">
                <label class="mb-1.5 block text-xs font-semibold text-[#555]">Số sao</label>
                <select id="filterRating"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3 py-2.5 text-xs outline-none transition focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10">
                    <option value="">Tất cả số sao</option>
                    <option value="5">5 sao</option>
                    <option value="4">4 sao</option>
                    <option value="3">3 sao</option>
                    <option value="2">2 sao</option>
                    <option value="1">1 sao</option>
                </select>
            </div>

            <div class="min-w-0">
                <label class="mb-1.5 block text-xs font-semibold text-[#555]">Trạng thái</label>
                <select id="filterStatus"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3 py-2.5 text-xs outline-none transition focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10">
                    <option value="">Tất cả trạng thái</option>
                    <option value="1">Hiển thị</option>
                    <option value="0">Đang ẩn</option>
                </select>
            </div>

            <div class="min-w-0">
                <label class="mb-1.5 block text-xs font-semibold text-[#555]">Sắp xếp</label>
                <select id="filterSort"
                    class="w-full rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] px-3 py-2.5 text-xs outline-none transition focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10">
                    <option value="created_at_desc">Mới nhất trước</option>
                    <option value="created_at_asc">Cũ nhất trước</option>
                    <option value="rating_desc">Số sao cao nhất</option>
                    <option value="rating_asc">Số sao thấp nhất</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-[#D97745] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#BF6335]">
                    <i data-lucide="filter" class="h-3.5 w-3.5"></i>
                    Lọc
                </button>
                <button type="button" onclick="resetFilters()"
                    class="flex h-[37px] w-[40px] shrink-0 items-center justify-center rounded-lg border border-[#EAEAE7] bg-white text-[#666] transition hover:border-[#D97745] hover:text-[#D97745]"
                    title="Đặt lại bộ lọc">
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                </button>
            </div>
        </form>
    </div>

    {{-- LOADING --}}
    <div id="loadingSkeleton" class="space-y-3">
        <div class="h-24 w-full animate-pulse rounded-xl bg-[#EAEAE7]"></div>
        <div class="h-24 w-full animate-pulse rounded-xl bg-[#EAEAE7]"></div>
        <div class="h-24 w-full animate-pulse rounded-xl bg-[#EAEAE7]"></div>
    </div>

    {{-- DATA --}}
    <div id="review-data-container" class="hidden space-y-4">

        {{-- MOBILE --}}
        <div id="review-cards-mobile" class="space-y-3 md:hidden"></div>

        {{-- DESKTOP --}}
        <div class="hidden overflow-hidden rounded-xl border border-[#EAEAE7] bg-white md:block">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#EAEAE7] bg-[#FAFAF8] text-[10px] font-bold uppercase tracking-wider text-[#858585]">
                            <th class="px-5 py-4">Khách hàng</th>
                            <th class="px-5 py-4">Sản phẩm</th>
                            <th class="px-5 py-4">Nội dung đánh giá</th>
                            <th class="px-5 py-4">Trạng thái</th>
                            <th class="px-5 py-4 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="review-table-body" class="divide-y divide-[#F0F0ED] text-sm text-[#444]"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- EMPTY STATE --}}
    <div id="empty-state" class="hidden rounded-xl border border-[#EAEAE7] bg-white px-5 py-14 text-center">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[#F5F4F1] text-[#D97745]">
            <i data-lucide="message-square-off" class="h-6 w-6"></i>
        </div>
        <h3 class="text-sm font-bold text-[#242424]">Không tìm thấy đánh giá nào</h3>
        <p class="mt-1 text-xs text-[#858585]">Hãy thử thay đổi từ khóa hoặc bộ lọc tìm kiếm</p>
    </div>

    {{-- PAGINATION --}}
    <div id="pagination-container"
        class="hidden flex-col items-center justify-between gap-3 rounded-xl border border-[#EAEAE7] bg-white p-4 sm:flex-row">
    </div>
</div>

{{-- REPLY MODAL --}}
<div id="replyModal"
    class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/50 p-4 backdrop-blur-[2px]">
    <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-[#EAEAE7] px-5 py-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#D97745]">Customer support</p>
                <h3 class="mt-1 text-base font-bold text-[#242424]">Trả lời đánh giá</h3>
            </div>
            <button type="button" onclick="closeReplyModal()"
                class="flex h-8 w-8 items-center justify-center rounded-lg text-[#888] transition hover:bg-[#F5F4F1] hover:text-[#242424]">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <form id="replyForm" onsubmit="event.preventDefault(); submitReply();" class="space-y-4 p-5">
            <input type="hidden" id="reply_review_id" value="">

            <div>
                <p class="text-xs text-[#858585]">Đang trả lời đánh giá của:</p>
                <p id="reply_user_name" class="mt-1 text-sm font-bold text-[#242424]"></p>
                <div class="mt-2 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] p-3 text-xs leading-relaxed text-[#666]">
                    <span id="reply_review_text"></span>
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#444]">
                    Nội dung phản hồi <span class="text-rose-500">*</span>
                </label>
                <textarea id="reply_text_input" rows="4"
                    placeholder="Cảm ơn quý khách đã tin dùng sản phẩm của Veloce..."
                    class="w-full resize-none rounded-lg border border-[#EAEAE7] bg-white px-3 py-2.5 text-xs outline-none transition placeholder:text-[#aaa] focus:border-[#D97745] focus:ring-2 focus:ring-[#D97745]/10"></textarea>
                <span id="reply_error" class="mt-1 hidden text-[11px] font-medium text-rose-500"></span>
            </div>

            <div class="flex gap-2 pt-1">
                <button type="button" onclick="closeReplyModal()"
                    class="flex-1 rounded-lg border border-[#EAEAE7] px-4 py-2.5 text-xs font-bold text-[#666] transition hover:bg-[#FAFAF8]">
                    Hủy bỏ
                </button>
                <button type="submit" id="submitReplyBtn"
                    class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-[#D97745] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#BF6335]">
                    Gửi phản hồi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- IMAGE PREVIEW --}}
<div id="imagePreviewModal"
    class="fixed inset-0 z-[90] hidden items-center justify-center bg-black/85 p-4">
    <div class="relative flex max-h-[90vh] max-w-4xl items-center justify-center">
        <button type="button" onclick="closeImagePreview()"
            class="absolute -right-3 -top-3 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white text-[#242424] shadow-lg transition hover:bg-[#D97745] hover:text-white">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
        <img id="previewImageSrc" src="" alt="Hình ảnh đánh giá"
            class="max-h-[85vh] max-w-full rounded-xl object-contain">
    </div>
</div>

<script>
/* =========================================================
   STATE & INITIALIZATION
========================================================= */
let currentPage = 1;

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
    || '{{ csrf_token() }}';

document.addEventListener('DOMContentLoaded', function () {
    fetchReviews(1);

    document.getElementById('replyModal').addEventListener('click', function (e) {
        if (e.target === this) closeReplyModal();
    });

    document.getElementById('imagePreviewModal').addEventListener('click', function (e) {
        if (e.target === this) closeImagePreview();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeReplyModal();
            closeImagePreview();
        }
    });

    if (window.lucide) lucide.createIcons();
});

/* =========================================================
   HELPERS
========================================================= */
function escapeHtml(str) {
    if (str === null || str === undefined) return '';

    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function escapeForJs(str) {
    if (str === null || str === undefined) return '';

    return String(str)
        .replace(/\\/g, '\\\\')
        .replace(/'/g, "\\'")
        .replace(/"/g, '\\"')
        .replace(/\n/g, ' ')
        .replace(/\r/g, ' ');
}

function renderStars(rating) {
    let html = '<div class="flex shrink-0 items-center gap-0.5">';

    for (let i = 1; i <= 5; i++) {
        const filled = i <= Number(rating);

        html += `
            <svg class="h-3.5 w-3.5 ${filled ? 'fill-[#D97745] text-[#D97745]' : 'fill-none text-[#D8D8D4]'}"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 3l2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3z"/>
            </svg>
        `;
    }

    html += '</div>';
    return html;
}

function renderStatusBadge(isActive) {
    return isActive
        ? `<span class="inline-flex items-center gap-1.5 rounded-md border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Hiển thị
           </span>`
        : `<span class="inline-flex items-center gap-1.5 rounded-md border border-rose-100 bg-rose-50 px-2.5 py-1 text-[10px] font-semibold text-rose-700">
                <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Đang ẩn
           </span>`;
}

function renderProduct(review) {
    if (!review.product) {
        return `<span class="text-xs italic text-[#999]">Sản phẩm đã bị xóa</span>`;
    }

    return `
        <a href="${escapeHtml(review.product.view_url)}" target="_blank"
            class="line-clamp-2 text-xs font-bold text-[#333] transition hover:text-[#D97745]">
            ${escapeHtml(review.product.name)}
        </a>

        ${review.order_item?.name_variant ? `
            <div class="mt-1.5">
                <span class="inline-block rounded-md border border-[#EAEAE7] bg-[#FAFAF8] px-2 py-1 text-[10px] text-[#777]">
                    ${escapeHtml(review.order_item.name_variant)}:
                    ${escapeHtml(review.order_item.attributes_variant || '')}
                </span>
            </div>
        ` : ''}

        ${review.order ? `
            <p class="mt-1.5 text-[10px] text-[#999]">
                Đơn hàng: #${escapeHtml(review.order.code)}
            </p>
        ` : ''}
    `;
}

function renderImages(review) {
    if (!review.images || !review.images.length) return '';

    return `
        <div class="mt-3 flex flex-wrap gap-2">
            ${review.images.map(img => `
                <button type="button" onclick="openImagePreview('${escapeForJs(img.image_url)}')"
                    class="h-12 w-12 overflow-hidden rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] transition hover:border-[#D97745]">
                    <img src="${escapeHtml(img.image_url)}" alt="Ảnh đánh giá"
                        class="h-full w-full object-cover">
                </button>
            `).join('')}
        </div>
    `;
}

function renderReplies(review) {
    if (!review.admin_replies || !review.admin_replies.length) return '';

    return `
        <div class="mt-3 space-y-2 border-l-2 border-[#D97745] pl-3">
            ${review.admin_replies.map(reply => `
                <div class="relative rounded-lg border border-[#F0E4DC] bg-[#FBF7F4] p-3 pr-8">
                    <div class="mb-1 flex flex-wrap items-center justify-between gap-1">
                        <span class="text-[10px] font-bold text-[#B9663C]">
                            ${escapeHtml(reply.user_name)}
                        </span>
                        <span class="text-[10px] text-[#999]">${escapeHtml(reply.created_at)}</span>
                    </div>
                    <p class="text-xs leading-relaxed text-[#666]">
                        ${escapeHtml(reply.reply_text)}
                    </p>
                    <button type="button" onclick="deleteReviewItem(${reply.id}, true)"
                        class="absolute right-2 top-2 text-[#aaa] transition hover:text-rose-600"
                        title="Xóa phản hồi">
                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                    </button>
                </div>
            `).join('')}
        </div>
    `;
}

function renderActionButtons(review, mobile = false) {
    const buttonClass = mobile
        ? 'flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] text-[#777] transition'
        : 'inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] text-[#777] transition';

    return `
        <button type="button"
            onclick="openReplyModal(${review.id}, '${escapeForJs(review.user?.fullname || 'Khách hàng ẩn danh')}', '${escapeForJs(review.review_text)}')"
            class="${buttonClass} hover:border-[#D97745] hover:bg-[#FBF1EB] hover:text-[#D97745]"
            title="Trả lời đánh giá">
            <i data-lucide="reply" class="h-4 w-4"></i>
        </button>

        <button type="button" onclick="toggleReviewStatus(${review.id})"
            class="${buttonClass} hover:border-amber-200 hover:bg-amber-50 hover:text-amber-600"
            title="${review.is_active ? 'Ẩn đánh giá' : 'Hiển thị đánh giá'}">
            <i data-lucide="${review.is_active ? 'eye-off' : 'eye'}" class="h-4 w-4"></i>
        </button>

        <button type="button" onclick="deleteReviewItem(${review.id}, false)"
            class="${buttonClass} hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
            title="Xóa đánh giá">
            <i data-lucide="trash-2" class="h-4 w-4"></i>
        </button>
    `;
}

function showToast(message, type = 'success') {
    const toast = document.getElementById('toastNotification');
    if (!toast) return;

    const isSuccess = type === 'success';

    toast.className = `fixed right-5 top-5 z-[100] flex max-w-sm items-center gap-2 rounded-xl border p-4 text-xs font-semibold shadow-lg transition-all duration-300 ${
        isSuccess
            ? 'border-emerald-200 bg-white text-emerald-700'
            : 'border-rose-200 bg-white text-rose-700'
    }`;

    toast.innerHTML = `
        <i data-lucide="${isSuccess ? 'check-circle-2' : 'alert-circle'}"
            class="h-5 w-5 shrink-0"></i>
        <span>${escapeHtml(message)}</span>
    `;

    toast.classList.remove('hidden');

    if (window.lucide) lucide.createIcons();

    clearTimeout(window.reviewToastTimer);
    window.reviewToastTimer = setTimeout(() => {
        toast.classList.add('hidden');
    }, 4000);
}

/* =========================================================
   FETCH REVIEWS
========================================================= */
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

    const params = new URLSearchParams();
    params.append('page', page);

    const keyword = document.getElementById('filterKeyword').value.trim();
    const rating = document.getElementById('filterRating').value;
    const status = document.getElementById('filterStatus').value;
    const sortVal = document.getElementById('filterSort').value;

    if (keyword) params.append('keyword', keyword);
    if (rating) params.append('rating', rating);
    if (status !== '') params.append('status', status);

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

        if (result.stats) {
            document.getElementById('stat-total').innerText =
                Number(result.stats.total || 0).toLocaleString();

            document.getElementById('stat-active').innerText =
                Number(result.stats.active || 0).toLocaleString();

            document.getElementById('stat-inactive').innerText =
                Number(result.stats.inactive || 0).toLocaleString();

            document.getElementById('stat-avg-rating').innerText =
                result.stats.avg_rating || '0.0';
        }

        const reviews = result.data || [];

        if (reviews.length === 0) {
            emptyState.classList.remove('hidden');
            return;
        }

        renderMobileCards(reviews);
        renderDesktopTable(reviews);
        renderPagination(result.meta);

        container.classList.remove('hidden');

        if (window.lucide) lucide.createIcons();

    } catch (error) {
        console.error('Error fetching reviews:', error);

        skeleton.classList.add('hidden');
        emptyState.classList.remove('hidden');

        showToast('Có lỗi xảy ra khi kết nối máy chủ.', 'error');
    }
}

/* =========================================================
   MOBILE REVIEW CARDS
========================================================= */
function renderMobileCards(reviews) {
    const container = document.getElementById('review-cards-mobile');

    container.innerHTML = reviews.map(review => {
        const userName = review.user?.fullname || 'Khách hàng ẩn danh';
        const userEmail = review.user?.email || '';

        return `
            <div id="review-card-${review.id}"
                class="overflow-hidden rounded-xl border border-[#EAEAE7] bg-white p-4">

                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <h4 class="truncate text-sm font-bold text-[#242424]">
                            ${escapeHtml(userName)}
                        </h4>
                        <p class="mt-0.5 truncate text-[10px] text-[#999]">
                            ${escapeHtml(userEmail)}
                        </p>
                        <p class="mt-1 text-[10px] text-[#999]">
                            ${escapeHtml(review.created_at || '')}
                        </p>
                    </div>

                    <div class="shrink-0">
                        ${renderStars(review.rating)}
                        <p class="mt-1 text-right text-[10px] font-semibold text-[#D97745]">
                            ${Number(review.rating || 0)}/5
                        </p>
                    </div>
                </div>

                <div class="mt-3 rounded-lg border border-[#EAEAE7] bg-[#FAFAF8] p-3">
                    <p class="mb-1 text-[10px] font-bold uppercase tracking-wider text-[#999]">
                        Sản phẩm
                    </p>
                    ${renderProduct(review)}
                </div>

                <div class="mt-4">
                    <p class="whitespace-pre-line break-words text-xs leading-relaxed text-[#555]">
                        ${escapeHtml(review.review_text)}
                    </p>

                    ${renderImages(review)}
                    ${renderReplies(review)}
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-[#F0F0ED] pt-3">
                    ${renderStatusBadge(review.is_active)}

                    <div class="flex items-center gap-1.5">
                        ${renderActionButtons(review, true)}
                    </div>
                </div>
            </div>
        `;
    }).join('');

    if (window.lucide) lucide.createIcons();
}

/* =========================================================
   DESKTOP REVIEW TABLE
========================================================= */
function renderDesktopTable(reviews) {
    const tbody = document.getElementById('review-table-body');

    tbody.innerHTML = reviews.map(review => {
        const userName = review.user?.fullname || 'Khách hàng ẩn danh';
        const userEmail = review.user?.email || '';

        return `
            <tr id="review-row-${review.id}" class="align-top transition hover:bg-[#FAFAF8]">

                <td class="px-5 py-5">
                    <div class="min-w-[150px]">
                        <p class="font-bold text-[#242424]">
                            ${escapeHtml(userName)}
                        </p>
                        <p class="mt-1 text-[11px] text-[#999]">
                            ${escapeHtml(userEmail)}
                        </p>
                        <p class="mt-1 text-[10px] text-[#aaa]">
                            ${escapeHtml(review.created_at || '')}
                        </p>
                        <div class="mt-2">
                            ${renderStars(review.rating)}
                        </div>
                    </div>
                </td>

                <td class="max-w-[220px] px-5 py-5">
                    ${renderProduct(review)}
                </td>

                <td class="max-w-[420px] px-5 py-5">
                    <p class="whitespace-pre-line break-words text-xs leading-relaxed text-[#555]">
                        ${escapeHtml(review.review_text)}
                    </p>

                    ${renderImages(review)}
                    ${renderReplies(review)}
                </td>

                <td class="whitespace-nowrap px-5 py-5">
                    ${renderStatusBadge(review.is_active)}
                </td>

                <td class="whitespace-nowrap px-5 py-5">
                    <div class="flex items-center justify-end gap-1.5">
                        ${renderActionButtons(review, false)}
                    </div>
                </td>
            </tr>
        `;
    }).join('');

    if (window.lucide) lucide.createIcons();
}

/* =========================================================
   PAGINATION
========================================================= */
function renderPagination(meta) {
    const container = document.getElementById('pagination-container');

    if (!container || !meta) return;

    const current = Number(meta.current_page || 1);
    const last = Number(meta.last_page || 1);
    const total = Number(meta.total || 0);
    const perPage = Number(meta.per_page || 10);

    if (total === 0) {
        container.classList.add('hidden');
        return;
    }

    const from = meta.from || ((current - 1) * perPage + 1);
    const to = meta.to || Math.min(current * perPage, total);

    let html = `
        <div class="text-center text-xs text-[#858585] sm:text-left">
            Hiển thị
            <span class="font-bold text-[#242424]">${from} - ${to}</span>
            trong tổng số
            <span class="font-bold text-[#242424]">${total}</span> đánh giá
        </div>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
    `;

    if (current > 1) {
        html += `
            <button type="button" onclick="window.goToPage(${current - 1})"
                class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] text-[#777] transition hover:border-[#D97745] hover:text-[#D97745]">
                <i data-lucide="chevron-left" class="h-4 w-4"></i>
            </button>
        `;
    }

    for (let i = 1; i <= last; i++) {
        if (i === 1 || i === last || (i >= current - 1 && i <= current + 1)) {
            if (i === current) {
                html += `
                    <span class="flex h-8 min-w-8 items-center justify-center rounded-lg bg-[#D97745] px-2 text-xs font-bold text-white">
                        ${i}
                    </span>
                `;
            } else {
                html += `
                    <button type="button" onclick="window.goToPage(${i})"
                        class="flex h-8 min-w-8 items-center justify-center rounded-lg border border-[#EAEAE7] px-2 text-xs font-medium text-[#666] transition hover:border-[#D97745] hover:text-[#D97745]">
                        ${i}
                    </button>
                `;
            }
        } else if (i === current - 2 || i === current + 2) {
            html += `<span class="px-1 text-xs text-[#aaa]">...</span>`;
        }
    }

    if (current < last) {
        html += `
            <button type="button" onclick="window.goToPage(${current + 1})"
                class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#EAEAE7] text-[#777] transition hover:border-[#D97745] hover:text-[#D97745]">
                <i data-lucide="chevron-right" class="h-4 w-4"></i>
            </button>
        `;
    }

    html += '</div>';

    container.innerHTML = html;
    container.classList.remove('hidden');

    if (window.lucide) lucide.createIcons();
}

window.goToPage = window.gotoPage = function (page) {
    fetchReviews(page);
};

/* =========================================================
   FILTERS
========================================================= */
function resetFilters() {
    document.getElementById('filterKeyword').value = '';
    document.getElementById('filterRating').value = '';
    document.getElementById('filterStatus').value = '';
    document.getElementById('filterSort').value = 'created_at_desc';

    fetchReviews(1);
}

/* =========================================================
   TOGGLE REVIEW STATUS
========================================================= */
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
            showToast(result.message || 'Đã cập nhật trạng thái.', 'success');
            fetchReviews(currentPage);
        } else {
            showToast(result.message || 'Không thể thay đổi trạng thái.', 'error');
        }

    } catch (error) {
        console.error('Error toggling status:', error);
        showToast('Lỗi kết nối khi cập nhật trạng thái.', 'error');
    }
}

/* =========================================================
   DELETE REVIEW / REPLY
========================================================= */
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
            showToast(result.message || 'Không thể xóa dữ liệu.', 'error');
        }

    } catch (error) {
        console.error('Error deleting review:', error);
        showToast('Lỗi kết nối khi xóa dữ liệu.', 'error');
    }
}

/* =========================================================
   REPLY MODAL
========================================================= */
function openReplyModal(reviewId, userName, reviewText) {
    document.getElementById('reply_review_id').value = reviewId;
    document.getElementById('reply_user_name').innerText = userName;
    document.getElementById('reply_review_text').innerText = reviewText;
    document.getElementById('reply_text_input').value = '';

    const errorEl = document.getElementById('reply_error');
    errorEl.innerText = '';
    errorEl.classList.add('hidden');

    const modal = document.getElementById('replyModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    if (window.lucide) lucide.createIcons();
}

function closeReplyModal() {
    const modal = document.getElementById('replyModal');

    if (!modal) return;

    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

/* =========================================================
   SUBMIT REPLY
========================================================= */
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
        <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10"
                stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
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
        submitBtn.innerHTML = 'Gửi phản hồi';

        if (result.success) {
            closeReplyModal();
            showToast(result.message || 'Đã gửi phản hồi đánh giá.', 'success');
            fetchReviews(currentPage);
        } else {
            errorEl.innerText = result.message || 'Có lỗi khi gửi phản hồi.';
            errorEl.classList.remove('hidden');
        }

    } catch (error) {
        console.error('Error submitting reply:', error);

        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Gửi phản hồi';

        errorEl.innerText = 'Lỗi kết nối khi gửi phản hồi.';
        errorEl.classList.remove('hidden');
    }
}

/* =========================================================
   IMAGE PREVIEW
========================================================= */
function openImagePreview(url) {
    const modal = document.getElementById('imagePreviewModal');
    const img = document.getElementById('previewImageSrc');

    img.src = url;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeImagePreview() {
    const modal = document.getElementById('imagePreviewModal');

    if (!modal) return;

    modal.classList.add('hidden');
    modal.classList.remove('flex');

    document.getElementById('previewImageSrc').src = '';
}
</script>
@endsection
