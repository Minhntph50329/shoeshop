@extends('layouts.admin')

@section('title', 'Admin Dashboard - Veloce')
@section('page_title', 'Tổng quan hệ thống')

@section('content')
<style>
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
<div class="space-y-4 sm:space-y-5">

    {{-- BỘ LỌC THỜI GIAN (TIME FILTER TOOLBAR) --}}
    <div class="w-full rounded-2xl border border-slate-100 bg-white p-3 sm:p-4 shadow-sm">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-xs font-bold text-slate-800">Bộ lọc thời gian</h3>
                    <p id="current-period-text" class="text-[11px] text-slate-400 truncate">Đang hiển thị dữ liệu tháng này</p>
                </div>
            </div>

            <!-- Quick Period Buttons & Custom Range -->
            <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2 lg:gap-3">
                <!-- Quick Period Buttons (Scrollable on mobile) -->
                <div class="w-full sm:w-auto overflow-x-auto pb-0.5 sm:pb-0 no-scrollbar">
                    <div class="inline-flex rounded-xl bg-slate-100 p-1 text-[11px] font-semibold text-slate-600 whitespace-nowrap min-w-max">
                        <button type="button" onclick="changePeriod('today')" data-period="today" class="period-btn px-2.5 py-1.5 rounded-lg transition hover:text-indigo-600 whitespace-nowrap">Hôm nay</button>
                        <button type="button" onclick="changePeriod('7_days')" data-period="7_days" class="period-btn px-2.5 py-1.5 rounded-lg transition hover:text-indigo-600 whitespace-nowrap">7 ngày</button>
                        <button type="button" onclick="changePeriod('this_month')" data-period="this_month" class="period-btn px-2.5 py-1.5 rounded-lg transition bg-white text-indigo-600 font-bold shadow-xs whitespace-nowrap">Tháng này</button>
                        <button type="button" onclick="changePeriod('last_month')" data-period="last_month" class="period-btn px-2.5 py-1.5 rounded-lg transition hover:text-indigo-600 whitespace-nowrap">Tháng trước</button>
                        <button type="button" onclick="changePeriod('this_year')" data-period="this_year" class="period-btn px-2.5 py-1.5 rounded-lg transition hover:text-indigo-600 whitespace-nowrap">Năm nay</button>
                    </div>
                </div>

                <!-- Custom Date Inputs & Action Buttons -->
                <div class="flex items-center gap-1.5 w-full sm:w-auto">
                    <div class="flex items-center gap-1 flex-1 min-w-0">
                        <input type="date" id="custom-start-date" class="w-full min-w-0 py-1.5 px-2 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:ring-1 focus:ring-indigo-500 bg-white">
                        <span class="text-xs text-slate-400 shrink-0 font-medium">-</span>
                        <input type="date" id="custom-end-date" class="w-full min-w-0 py-1.5 px-2 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:ring-1 focus:ring-indigo-500 bg-white">
                    </div>
                    <button type="button" onclick="applyCustomDate()" class="py-1.5 px-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold transition whitespace-nowrap shrink-0 shadow-xs">
                        Áp dụng
                    </button>
                    <!-- Refresh Button -->
                    <button type="button" onclick="refreshDashboard()" title="Tải lại dữ liệu" class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition shrink-0">
                        <svg id="refresh-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- THÔNG BÁO NHANH (QUICK NOTIFICATIONS) --}}
    <div id="notifications-bar" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3">
        {{-- Đơn chờ xác nhận --}}
        <a id="notif-pending-orders" href="{{ route('admin.orders.index') }}"
           class="hidden flex items-center gap-2.5 sm:gap-3 p-3 sm:p-3.5 bg-amber-50 border border-amber-200 rounded-xl hover:shadow-md transition group">
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-amber-100 flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-4 h-4 text-amber-600"></i>
            </div>
            <div class="min-w-0">
                <p id="notif-pending-orders-text" class="text-xs font-bold text-amber-800 truncate">0 đơn chờ xác nhận</p>
                <p class="text-[10px] text-amber-600 group-hover:underline">Xem ngay →</p>
            </div>
        </a>

        {{-- Yêu cầu trả hàng --}}
        <a id="notif-pending-refunds" href="{{ route('admin.refunds.index') }}"
           class="hidden flex items-center gap-2.5 sm:gap-3 p-3 sm:p-3.5 bg-purple-50 border border-purple-200 rounded-xl hover:shadow-md transition group">
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-purple-100 flex items-center justify-center shrink-0">
                <i data-lucide="refresh-cw" class="w-4 h-4 text-purple-600"></i>
            </div>
            <div class="min-w-0">
                <p id="notif-pending-refunds-text" class="text-xs font-bold text-purple-800 truncate">0 yêu cầu trả hàng</p>
                <p class="text-[10px] text-purple-600 group-hover:underline">Xử lý ngay →</p>
            </div>
        </a>

        {{-- Đánh giá mới --}}
        <a id="notif-new-reviews" href="{{ route('admin.reviews.index') }}"
           class="hidden flex items-center gap-2.5 sm:gap-3 p-3 sm:p-3.5 bg-sky-50 border border-sky-200 rounded-xl hover:shadow-md transition group">
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-sky-100 flex items-center justify-center shrink-0">
                <i data-lucide="star" class="w-4 h-4 text-sky-600"></i>
            </div>
            <div class="min-w-0">
                <p id="notif-new-reviews-text" class="text-xs font-bold text-sky-800 truncate">0 đánh giá mới</p>
                <p class="text-[10px] text-sky-600 group-hover:underline">Xem đánh giá →</p>
            </div>
        </a>

        {{-- Liên hệ chờ phản hồi --}}
        <a id="notif-pending-contacts" href="{{ route('admin.contacts.index') }}"
           class="hidden flex items-center gap-2.5 sm:gap-3 p-3 sm:p-3.5 bg-rose-50 border border-rose-200 rounded-xl hover:shadow-md transition group">
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                <i data-lucide="mail" class="w-4 h-4 text-rose-600"></i>
            </div>
            <div class="min-w-0">
                <p id="notif-pending-contacts-text" class="text-xs font-bold text-rose-800 truncate">0 liên hệ chờ phản hồi</p>
                <p class="text-[10px] text-rose-600 group-hover:underline">Trả lời ngay →</p>
            </div>
        </a>
    </div>

    {{-- 4 THẺ THỐNG KÊ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">

        {{-- DOANH THU --}}
        <div class="bg-white p-3 sm:p-5 rounded-xl border border-slate-100 shadow-sm relative overflow-hidden hover:shadow-md transition">
            <div class="absolute top-0 right-0 w-16 h-16 sm:w-20 sm:h-20 bg-emerald-50 rounded-full -translate-y-5 translate-x-5 pointer-events-none"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0">
                        <i data-lucide="trending-up" class="w-4 h-4 text-emerald-600"></i>
                    </div>
                    <span id="stat-revenue-growth" class="hidden inline-flex items-center gap-0.5 px-1.5 sm:px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold"></span>
                </div>
                <p id="stat-revenue-label" class="text-[9px] sm:text-[10px] font-semibold text-slate-400 uppercase tracking-wide truncate" title="Doanh thu">
                    Doanh thu
                </p>
                <h3 id="stat-revenue-value" class="text-[17px] sm:text-xl font-black text-slate-800 mt-1 truncate">
                    --
                </h3>
            </div>
        </div>

        {{-- ĐƠN HÀNG --}}
        <a href="{{ route('admin.orders.index') }}"
           class="bg-white p-3 sm:p-5 rounded-xl border border-slate-100 shadow-sm relative overflow-hidden hover:shadow-md transition block">
            <div class="absolute top-0 right-0 w-16 h-16 sm:w-20 sm:h-20 bg-indigo-50 rounded-full -translate-y-5 translate-x-5 pointer-events-none"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-indigo-100 flex items-center justify-center shrink-0">
                        <i data-lucide="shopping-cart" class="w-4 h-4 text-indigo-600"></i>
                    </div>
                    <span id="stat-orders-growth" class="hidden inline-flex items-center gap-0.5 px-1.5 sm:px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold"></span>
                </div>
                <p id="stat-orders-label" class="text-[9px] sm:text-[10px] font-semibold text-slate-400 uppercase tracking-wide truncate" title="Đơn hàng">
                    Đơn hàng
                </p>
                <h3 id="stat-orders-value" class="text-[17px] sm:text-xl font-black text-indigo-600 mt-1 truncate">
                    --
                </h3>
            </div>
        </a>

        {{-- KHÁCH HÀNG --}}
        <a href="{{ route('admin.customers.index') }}"
           class="bg-white p-3 sm:p-5 rounded-xl border border-slate-100 shadow-sm relative overflow-hidden hover:shadow-md transition block">
            <div class="absolute top-0 right-0 w-16 h-16 sm:w-20 sm:h-20 bg-sky-50 rounded-full -translate-y-5 translate-x-5 pointer-events-none"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-sky-100 flex items-center justify-center shrink-0">
                        <i data-lucide="users" class="w-4 h-4 text-sky-600"></i>
                    </div>
                    <span id="stat-customers-new" class="hidden text-[9px] sm:text-[10px] font-bold text-sky-600 bg-sky-50 px-1.5 sm:px-2 py-0.5 rounded-full"></span>
                </div>
                <p class="text-[9px] sm:text-[10px] font-semibold text-slate-400 uppercase tracking-wide truncate" title="Tổng khách hàng">
                    Tổng khách hàng
                </p>
                <h3 id="stat-customers-value" class="text-[17px] sm:text-xl font-black text-slate-800 mt-1 truncate">
                    --
                </h3>
            </div>
        </a>

        {{-- SẮP HẾT HÀNG --}}
        <a href="{{ route('admin.products.index') }}"
           class="bg-white p-3 sm:p-5 rounded-xl border border-slate-100 shadow-sm relative overflow-hidden hover:shadow-md transition block">
            <div class="absolute top-0 right-0 w-16 h-16 sm:w-20 sm:h-20 bg-rose-50 rounded-full -translate-y-5 translate-x-5 pointer-events-none"></div>
            <div class="relative">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-rose-100 flex items-center justify-center mb-2 shrink-0">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                </div>
                <p class="text-[9px] sm:text-[10px] font-semibold text-slate-400 uppercase tracking-wide truncate" title="Sắp hết hàng">
                    Sắp hết hàng
                </p>
                <h3 id="stat-low-stock-value" class="text-[17px] sm:text-xl font-black text-rose-600 mt-1 truncate">
                    --
                </h3>
            </div>
        </a>
    </div>

    {{-- BIỂU ĐỒ HÀNG 1 --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 sm:gap-4">

        {{-- DOANH THU 12 THÁNG --}}
        <div class="lg:col-span-2 bg-white p-3.5 sm:p-5 rounded-xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-3 sm:mb-4">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-800">Doanh thu 12 tháng gần nhất</h3>
                    <p class="text-[10px] text-slate-400 mt-0.5">Tổng doanh thu đơn hàng hợp lệ đã thanh toán</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-indigo-600"></i>
                </div>
            </div>
            <div class="h-52 sm:h-64 lg:h-72">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        {{-- TRẠNG THÁI ĐƠN HÀNG --}}
        <div class="bg-white p-3.5 sm:p-5 rounded-xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-3 sm:mb-4">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-800">Trạng thái đơn hàng</h3>
                    <p class="text-[10px] text-slate-400 mt-0.5">Phân bố đơn hàng hiện tại</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                    <i data-lucide="pie-chart" class="w-4 h-4 text-emerald-600"></i>
                </div>
            </div>
            <div class="h-52 sm:h-64 lg:h-72 flex items-center justify-center">
                <canvas id="orderStatusChart"></canvas>
            </div>
        </div>
    </div>

    {{-- BIỂU ĐỒ SỐ LƯỢNG ĐƠN HÀNG --}}
    <div class="bg-white p-3.5 sm:p-5 rounded-xl border border-slate-100 shadow-sm">
        <div class="flex items-center justify-between mb-3 sm:mb-4">
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-slate-800">Số lượng đơn hàng 12 tháng gần nhất</h3>
                <p class="text-[10px] text-slate-400 mt-0.5">Theo dõi xu hướng số đơn hàng theo từng tháng</p>
            </div>
            <div class="w-8 h-8 rounded-lg bg-violet-50 flex items-center justify-center shrink-0">
                <i data-lucide="chart-line" class="w-4 h-4 text-violet-600"></i>
            </div>
        </div>
        <div class="h-52 sm:h-64">
            <canvas id="ordersChart"></canvas>
        </div>
    </div>

    {{-- TOP SẢN PHẨM & ĐƠN HÀNG MỚI --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-4">

        {{-- TOP 10 SẢN PHẨM BÁN CHẠY --}}
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-3.5 sm:px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-amber-100 flex items-center justify-center shrink-0">
                        <i data-lucide="trophy" class="w-4 h-4 text-amber-600"></i>
                    </div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-800">Top 10 sản phẩm bán chạy</h3>
                </div>
                <a href="{{ route('admin.products.index') }}" class="text-[10px] text-indigo-600 font-bold hover:underline whitespace-nowrap">
                    Xem tất cả →
                </a>
            </div>

            {{-- DANH SÁCH SẢN PHẨM DYNAMIC --}}
            <div id="top-products-list" class="divide-y divide-slate-100">
                <div class="py-10 text-center text-xs text-slate-400">Đang tải dữ liệu...</div>
            </div>
        </div>

        {{-- ĐƠN HÀNG MỚI NHẤT --}}
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-3.5 sm:px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-indigo-100 flex items-center justify-center shrink-0">
                        <i data-lucide="shopping-bag" class="w-4 h-4 text-indigo-600"></i>
                    </div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-800">Đơn hàng mới nhất</h3>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-[10px] text-indigo-600 font-bold hover:underline whitespace-nowrap">
                    Xem tất cả →
                </a>
            </div>

            <div id="latest-orders-list" class="divide-y divide-slate-50">
                <div class="py-10 text-center text-xs text-slate-400">Đang tải dữ liệu...</div>
            </div>
        </div>
    </div>

    {{-- SẢN PHẨM SẮP HẾT HÀNG --}}
    <div id="low-stock-container" class="hidden bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-3.5 sm:px-5 py-3 border-b border-slate-100 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 min-w-0">
                <div class="w-7 h-7 rounded-lg bg-rose-100 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                </div>

                <h3 class="text-xs sm:text-sm font-bold text-slate-800 truncate">
                    Sản phẩm sắp hết hàng
                    <span class="text-slate-400 font-medium hidden sm:inline">(tồn kho ≤ 10)</span>
                </h3>
            </div>

            <a href="{{ route('admin.products.index') }}"
               class="text-[10px] text-indigo-600 font-bold hover:underline whitespace-nowrap">
                Quản lý →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left min-w-[550px] sm:min-w-[700px]">
                <thead>
                    <tr class="bg-slate-50 text-[10px] font-semibold uppercase text-slate-500 tracking-wider">
                        <th class="py-2.5 px-3 sm:py-3 sm:px-5">Sản phẩm</th>
                        <th class="py-2.5 px-3 sm:py-3 sm:px-5 text-center">Tồn kho</th>
                        <th class="py-2.5 px-3 sm:py-3 sm:px-5 text-center">Giá bán</th>
                        <th class="py-2.5 px-3 sm:py-3 sm:px-5 text-center">Trạng thái</th>
                        <th class="py-2.5 px-3 sm:py-3 sm:px-5 text-right">Thao tác</th>
                    </tr>
                </thead>

                <tbody id="low-stock-tbody" class="divide-y divide-slate-50">
                    <!-- Dynamic low stock products -->
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Chart.js Script --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

<script>
// State Management
let currentPeriod = 'this_month';
let customStartDate = null;
let customEndDate = null;

// Chart Instances
let revenueChartInstance = null;
let orderStatusChartInstance = null;
let ordersChartInstance = null;

document.addEventListener('DOMContentLoaded', function () {
    fetchDashboardData(currentPeriod);
});

// Change Period via buttons
function changePeriod(period) {
    currentPeriod = period;
    customStartDate = null;
    customEndDate = null;
    document.getElementById('custom-start-date').value = '';
    document.getElementById('custom-end-date').value = '';

    // Update active button UI
    document.querySelectorAll('.period-btn').forEach(btn => {
        if (btn.getAttribute('data-period') === period) {
            btn.className = 'period-btn px-2.5 py-1.5 rounded-lg transition bg-white text-indigo-600 font-bold shadow-xs whitespace-nowrap';
        } else {
            btn.className = 'period-btn px-2.5 py-1.5 rounded-lg transition hover:text-indigo-600 whitespace-nowrap';
        }
    });

    fetchDashboardData(period);
}

// Apply Custom Date Range
function applyCustomDate() {
    const start = document.getElementById('custom-start-date').value;
    const end = document.getElementById('custom-end-date').value;

    if (!start || !end) {
        alert('Vui lòng chọn đầy đủ ngày bắt đầu và ngày kết thúc.');
        return;
    }

    if (new Date(start) > new Date(end)) {
        alert('Ngày bắt đầu không được lớn hơn ngày kết thúc.');
        return;
    }

    currentPeriod = 'custom';
    customStartDate = start;
    customEndDate = end;

    // Reset quick buttons UI
    document.querySelectorAll('.period-btn').forEach(btn => {
        btn.className = 'period-btn px-2.5 py-1.5 rounded-lg transition hover:text-indigo-600 whitespace-nowrap';
    });

    fetchDashboardData('custom', start, end);
}

// Refresh Dashboard
function refreshDashboard() {
    const icon = document.getElementById('refresh-icon');
    if (icon) icon.classList.add('animate-spin');
    
    fetchDashboardData(currentPeriod, customStartDate, customEndDate).finally(() => {
        if (icon) icon.classList.remove('animate-spin');
    });
}

// Fetch Dashboard Data from API
async function fetchDashboardData(period = 'this_month', startDate = null, endDate = null) {
    const params = new URLSearchParams();
    params.append('period', period);
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);

    try {
        const response = await fetch(`/api/dashboard/overview?${params.toString()}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();
        if (!result.success) {
            console.error('API Error:', result.message);
            return;
        }

        const data = result.data;

        // 1. Update Period Text
        if (data.period_info) {
            document.getElementById('current-period-text').innerText = `Đang hiển thị dữ liệu: ${data.period_info.label}`;
            document.getElementById('stat-revenue-label').innerText = `Doanh thu (${data.period_info.label})`;
            document.getElementById('stat-orders-label').innerText = `Đơn hàng (${data.period_info.label})`;
        }

        // 2. Update 4 Cards
        renderCards(data.cards);

        // 3. Update Quick Notifications
        renderNotifications(data.notifications);

        // 4. Update Charts
        renderCharts(data.charts);

        // 5. Update Top Products
        renderTopProducts(data.top_products);

        // 6. Update Latest Orders
        renderLatestOrders(data.latest_orders);

        // 7. Update Low Stock Products
        renderLowStockProducts(data.low_stock_products);

        // Re-render Lucide icons if available
        if (window.lucide) {
            window.lucide.createIcons();
        }

    } catch (error) {
        console.error('Error fetching dashboard data:', error);
    }
}

// Render 4 Stat Cards
function renderCards(cards) {
    if (!cards) return;

    // Doanh thu
    const rev = cards.revenue;
    document.getElementById('stat-revenue-value').innerText = rev.formatted;
    const revGrowthEl = document.getElementById('stat-revenue-growth');
    if (rev.growth_rate !== null && rev.growth_rate !== undefined) {
        const isUp = rev.growth_type === 'increase';
        const isDown = rev.growth_type === 'decrease';
        revGrowthEl.className = `inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold ${
            isUp ? 'bg-emerald-50 text-emerald-700' : (isDown ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600')
        }`;
        revGrowthEl.innerHTML = `${isUp ? '↑ +' : (isDown ? '↓ -' : '')}${rev.growth_rate}%`;
        revGrowthEl.classList.remove('hidden');
    } else {
        revGrowthEl.classList.add('hidden');
    }

    // Đơn hàng
    const ord = cards.orders;
    document.getElementById('stat-orders-value').innerText = `${ord.count.toLocaleString()} đơn`;
    const ordGrowthEl = document.getElementById('stat-orders-growth');
    if (ord.growth_rate !== null && ord.growth_rate !== undefined) {
        const isUp = ord.growth_type === 'increase';
        const isDown = ord.growth_type === 'decrease';
        ordGrowthEl.className = `inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold ${
            isUp ? 'bg-emerald-50 text-emerald-700' : (isDown ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600')
        }`;
        ordGrowthEl.innerHTML = `${isUp ? '↑ +' : (isDown ? '↓ -' : '')}${ord.growth_rate}%`;
        ordGrowthEl.classList.remove('hidden');
    } else {
        ordGrowthEl.classList.add('hidden');
    }

    // Khách hàng
    const cust = cards.customers;
    document.getElementById('stat-customers-value').innerText = cust.total.toLocaleString();
    const custNewEl = document.getElementById('stat-customers-new');
    if (cust.new_this_period > 0) {
        custNewEl.innerText = `+${cust.new_this_period} mới`;
        custNewEl.classList.remove('hidden');
    } else {
        custNewEl.classList.add('hidden');
    }

    // Sắp hết hàng
    const low = cards.low_stock;
    document.getElementById('stat-low-stock-value').innerText = `${low.count.toLocaleString()} sản phẩm`;
}

// Render Quick Notifications
function renderNotifications(notifs) {
    if (!notifs) return;

    let hasAny = false;
    const bar = document.getElementById('notifications-bar');

    // Pending Orders
    const poEl = document.getElementById('notif-pending-orders');
    if (notifs.pending_orders > 0) {
        document.getElementById('notif-pending-orders-text').innerText = `${notifs.pending_orders} đơn chờ xác nhận`;
        poEl.classList.remove('hidden');
        hasAny = true;
    } else {
        poEl.classList.add('hidden');
    }

    // Pending Refunds
    const prEl = document.getElementById('notif-pending-refunds');
    if (notifs.pending_refunds > 0) {
        document.getElementById('notif-pending-refunds-text').innerText = `${notifs.pending_refunds} yêu cầu trả hàng`;
        prEl.classList.remove('hidden');
        hasAny = true;
    } else {
        prEl.classList.add('hidden');
    }

    // New Reviews
    const nrEl = document.getElementById('notif-new-reviews');
    if (notifs.new_reviews > 0) {
        document.getElementById('notif-new-reviews-text').innerText = `${notifs.new_reviews} đánh giá mới`;
        nrEl.classList.remove('hidden');
        hasAny = true;
    } else {
        nrEl.classList.add('hidden');
    }

    // Pending Contacts
    const pcEl = document.getElementById('notif-pending-contacts');
    if (notifs.pending_contacts > 0) {
        document.getElementById('notif-pending-contacts-text').innerText = `${notifs.pending_contacts} liên hệ chờ phản hồi`;
        pcEl.classList.remove('hidden');
        hasAny = true;
    } else {
        pcEl.classList.add('hidden');
    }

    if (hasAny) {
        bar.classList.remove('hidden');
    } else {
        bar.classList.add('hidden');
    }
}

// Render Charts
function renderCharts(charts) {
    if (!charts) return;

    // 1. Biểu đồ Doanh thu (Bar)
    if (charts.revenue) {
        const ctx = document.getElementById('revenueChart');
        if (ctx) {
            if (revenueChartInstance) revenueChartInstance.destroy();

            revenueChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: charts.revenue.labels,
                    datasets: [{
                        label: 'Doanh thu',
                        data: charts.revenue.data,
                        backgroundColor: 'rgba(99, 102, 241, 0.65)',
                        borderColor: 'rgba(99, 102, 241, 1)',
                        borderWidth: 1,
                        borderRadius: 6,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    return new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' đ';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.04)' },
                            ticks: {
                                font: { size: window.innerWidth < 640 ? 9 : 10 },
                                color: '#94a3b8',
                                callback: function(value) {
                                    if (value >= 1000000) return (value / 1000000).toFixed(0) + 'M';
                                    if (value >= 1000) return (value / 1000).toFixed(0) + 'K';
                                    return value;
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { size: window.innerWidth < 640 ? 9 : 10 },
                                color: '#94a3b8',
                                maxRotation: 45,
                                autoSkip: true,
                                maxTicksLimit: window.innerWidth < 640 ? 6 : 12
                            }
                        }
                    }
                }
            });
        }
    }

    // 2. Biểu đồ Trạng thái đơn hàng (Doughnut)
    if (charts.order_status) {
        const ctx = document.getElementById('orderStatusChart');
        if (ctx) {
            if (orderStatusChartInstance) orderStatusChartInstance.destroy();

            orderStatusChartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: charts.order_status.labels,
                    datasets: [{
                        data: charts.order_status.data,
                        backgroundColor: charts.order_status.colors,
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 8,
                                padding: window.innerWidth < 640 ? 8 : 12,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: {
                                    size: window.innerWidth < 640 ? 9 : 10,
                                    weight: 'bold'
                                },
                                color: '#475569'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 10,
                            cornerRadius: 8
                        }
                    }
                }
            });
        }
    }

    // 3. Biểu đồ Số lượng đơn hàng (Line)
    if (charts.orders) {
        const ctx = document.getElementById('ordersChart');
        if (ctx) {
            if (ordersChartInstance) ordersChartInstance.destroy();

            ordersChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: charts.orders.labels,
                    datasets: [{
                        label: 'Số đơn hàng',
                        data: charts.orders.data,
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.12)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#8b5cf6'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + ' đơn hàng';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                font: { size: window.innerWidth < 640 ? 9 : 10 },
                                color: '#94a3b8'
                            },
                            grid: {
                                color: 'rgba(0,0,0,0.04)'
                            }
                        },
                        x: {
                            ticks: {
                                font: { size: window.innerWidth < 640 ? 9 : 10 },
                                color: '#94a3b8',
                                maxRotation: 45,
                                autoSkip: true,
                                maxTicksLimit: window.innerWidth < 640 ? 6 : 12
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    }
}

// Render Top Products List
function renderTopProducts(products) {
    const container = document.getElementById('top-products-list');
    if (!products || products.length === 0) {
        container.innerHTML = `
            <div class="py-10 text-center">
                <div class="w-10 h-10 mx-auto mb-2 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                    <i data-lucide="package" class="w-5 h-5"></i>
                </div>
                <p class="text-xs text-slate-400">Chưa có dữ liệu sản phẩm bán chạy</p>
            </div>
        `;
        return;
    }

    container.innerHTML = products.map((item, index) => {
        const rankClass = index === 0
            ? 'bg-amber-100 text-amber-700'
            : (index === 1 ? 'bg-slate-200 text-slate-600' : (index === 2 ? 'bg-orange-100 text-orange-700' : 'bg-slate-100 text-slate-500'));

        const barColor = index === 0
            ? 'bg-amber-500'
            : (index === 1 ? 'bg-indigo-500' : (index === 2 ? 'bg-orange-400' : 'bg-slate-400'));

        const imgHtml = item.image
            ? `<img src="${item.image}" class="w-full h-full object-cover" alt="${escapeHtml(item.name)}">`
            : `<div class="w-full h-full flex items-center justify-center text-slate-300"><i data-lucide="package" class="w-4 h-4"></i></div>`;

        return `
            <div class="px-3.5 sm:px-5 py-2.5 sm:py-3 hover:bg-slate-50/70 transition">
                <div class="flex items-center gap-2.5 sm:gap-3">
                    <div class="w-6 h-6 sm:w-7 sm:h-7 rounded-full flex items-center justify-center shrink-0 text-[10px] font-black ${rankClass}">
                        ${item.rank}
                    </div>

                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-lg overflow-hidden border border-slate-100 bg-slate-50 shrink-0">
                        ${imgHtml}
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2 sm:gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 truncate">
                                    ${escapeHtml(item.name)}
                                </p>
                                <p class="text-[10px] text-slate-400 mt-0.5">
                                    Tồn: ${item.stock}
                                </p>
                            </div>

                            <div class="text-right shrink-0">
                                <p class="text-xs font-black text-indigo-600">
                                    ${item.total_sold} đã bán
                                </p>
                                <p class="text-[10px] text-slate-400">
                                    ${item.formatted_price}
                                </p>
                            </div>
                        </div>

                        <div class="mt-1.5 sm:mt-2 w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 ${barColor}" style="width: ${item.percent}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Render Latest Orders List
function renderLatestOrders(orders) {
    const container = document.getElementById('latest-orders-list');
    if (!orders || orders.length === 0) {
        container.innerHTML = `
            <div class="p-6 text-center text-xs text-slate-400">
                Chưa có đơn hàng nào
            </div>
        `;
        return;
    }

    container.innerHTML = orders.map(order => {
        const colors = order.status_colors || { bg: 'bg-slate-100', text: 'text-slate-600' };

        return `
            <a href="${order.view_url}" class="flex items-center gap-2.5 sm:gap-3 px-3.5 sm:px-5 py-2.5 sm:py-3 hover:bg-slate-50/50 transition">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                        <span class="text-xs font-black text-indigo-600">#${escapeHtml(order.code)}</span>

                        <span class="inline-flex items-center gap-1 px-1.5 sm:px-2 py-0.5 rounded-full text-[9px] font-bold ${colors.bg} ${colors.text}">
                            <span class="w-1 h-1 rounded-full bg-current opacity-70"></span>
                            ${escapeHtml(order.status_name)}
                        </span>
                    </div>

                    <p class="text-[10px] text-slate-400 mt-0.5 truncate">
                        ${escapeHtml(order.customer_name)} • ${order.created_at_human}
                    </p>
                </div>

                <span class="text-xs font-bold text-slate-800 shrink-0">
                    ${order.formatted_total}
                </span>
            </a>
        `;
    }).join('');
}

// Render Low Stock Products Table
function renderLowStockProducts(products) {
    const container = document.getElementById('low-stock-container');
    const tbody = document.getElementById('low-stock-tbody');

    if (!products || products.length === 0) {
        container.classList.add('hidden');
        return;
    }

    tbody.innerHTML = products.map(product => {
        const imgHtml = product.image
            ? `<img src="${product.image}" class="w-full h-full object-cover">`
            : `<div class="w-full h-full flex items-center justify-center text-slate-300"><i data-lucide="package" class="w-3.5 h-3.5"></i></div>`;

        return `
            <tr class="hover:bg-slate-50/50 transition">
                <td class="py-2.5 px-3 sm:py-3 sm:px-5">
                    <div class="flex items-center gap-2.5 sm:gap-3">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg overflow-hidden border border-slate-100 bg-slate-50 shrink-0">
                            ${imgHtml}
                        </div>
                        <span class="text-xs font-semibold text-slate-800 truncate max-w-[180px] sm:max-w-xs">
                            ${escapeHtml(product.name)}
                        </span>
                    </div>
                </td>

                <td class="py-2.5 px-3 sm:py-3 sm:px-5 text-center">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold ${product.badge_color}">
                        ${product.stock}
                    </span>
                </td>

                <td class="py-2.5 px-3 sm:py-3 sm:px-5 text-center text-xs font-semibold text-slate-700 whitespace-nowrap">
                    ${product.formatted_price}
                </td>

                <td class="py-2.5 px-3 sm:py-3 sm:px-5 text-center">
                    <span class="text-[10px] font-bold ${product.stock === 0 ? 'text-red-600' : 'text-amber-600'} whitespace-nowrap">
                        ${product.status_text}
                    </span>
                </td>

                <td class="py-2.5 px-3 sm:py-3 sm:px-5 text-right">
                    <a href="${product.edit_url}" class="text-[10px] text-indigo-600 font-bold hover:underline whitespace-nowrap">
                        Cập nhật →
                    </a>
                </td>
            </tr>
        `;
    }).join('');

    container.classList.remove('hidden');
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
</script>
@endsection
