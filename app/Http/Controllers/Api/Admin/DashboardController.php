<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Refund;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get overall dashboard statistics with optional period filter.
     */
    public function overview(Request $request)
    {
        // Phân quyền Admin
        if (Auth::check() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền truy cập dữ liệu quản trị.',
            ], 403);
        }

        $now = Carbon::now();
        $period = $request->get('period', 'this_month');
        $customStart = $request->get('start_date');
        $customEnd = $request->get('end_date');

        // Xác định khoảng thời gian hiện tại và kỳ trước để so sánh
        [$startDate, $endDate, $prevStartDate, $prevEndDate, $periodLabel] = $this->resolveDateRanges($period, $customStart, $customEnd, $now);

        // ── 1. Thống kê 4 thẻ chính ──
        $currentRevenue = $this->calculateRevenue($startDate, $endDate);
        $prevRevenue = $this->calculateRevenue($prevStartDate, $prevEndDate);
        $revenueGrowth = $this->calculateGrowthRate($currentRevenue, $prevRevenue);

        $currentOrdersCount = $this->countOrders($startDate, $endDate);
        $prevOrdersCount = $this->countOrders($prevStartDate, $prevEndDate);
        $ordersGrowth = $this->calculateGrowthRate($currentOrdersCount, $prevOrdersCount);

        $totalCustomers = User::where('role', 'client')->count();
        $newCustomersPeriod = User::where('role', 'client')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $lowStockCount = Product::where('stock', '<=', 5)
            ->where('status', true)
            ->count();

        // ── 2. Thông báo nhanh ──
        $pendingOrders = Order::whereHas('statuses', function ($q) {
            $q->where('order_status_id', 1)
              ->where('order_order_status.is_current', true);
        })->count();

        $pendingRefunds = Refund::where('status', 'pending')->count();

        $newReviews = Review::where('is_active', true)
            ->whereDate('created_at', '>=', $now->copy()->subDays(7))
            ->count();

        $pendingContacts = Contact::where('status', 'pending')->count();

        // ── 3. Biểu đồ doanh thu 12 tháng gần nhất (hoặc theo ngày nếu lọc ngắn) ──
        $revenueChart = $this->buildRevenueChart($period, $startDate, $endDate, $now);

        // ── 4. Biểu đồ trạng thái đơn hàng hiện tại ──
        $orderStatusChart = $this->buildOrderStatusChart();

        // ── 5. Biểu đồ số lượng đơn hàng 12 tháng gần nhất ──
        $ordersChart = $this->buildOrdersChart($period, $startDate, $endDate, $now);

        // ── 6. Top 10 sản phẩm bán chạy ──
        $topProducts = $this->getTopProducts(10, $startDate, $endDate);

        // ── 7. Đơn hàng mới nhất ──
        $latestOrders = $this->getLatestOrders(10);

        // ── 8. Sản phẩm sắp hết hàng ──
        $lowStockProducts = $this->getLowStockProducts(10);

        return response()->json([
            'success' => true,
            'message' => 'Lấy dữ liệu thống kê tổng quan thành công.',
            'data' => [
                'period_info' => [
                    'key'         => $period,
                    'label'       => $periodLabel,
                    'start_date'  => $startDate->format('Y-m-d H:i:s'),
                    'end_date'    => $endDate->format('Y-m-d H:i:s'),
                ],
                'cards' => [
                    'revenue' => [
                        'amount'           => (float) $currentRevenue,
                        'formatted'        => number_format($currentRevenue, 0, ',', '.') . ' đ',
                        'previous_amount'  => (float) $prevRevenue,
                        'growth_rate'      => $revenueGrowth['rate'],
                        'growth_type'      => $revenueGrowth['type'], // 'increase', 'decrease', 'neutral'
                    ],
                    'orders' => [
                        'count'            => (int) $currentOrdersCount,
                        'previous_count'   => (int) $prevOrdersCount,
                        'growth_rate'      => $ordersGrowth['rate'],
                        'growth_type'      => $ordersGrowth['type'],
                    ],
                    'customers' => [
                        'total'            => (int) $totalCustomers,
                        'new_this_period'  => (int) $newCustomersPeriod,
                    ],
                    'low_stock' => [
                        'count'            => (int) $lowStockCount,
                    ],
                ],
                'notifications' => [
                    'pending_orders'   => (int) $pendingOrders,
                    'pending_refunds'  => (int) $pendingRefunds,
                    'new_reviews'      => (int) $newReviews,
                    'pending_contacts' => (int) $pendingContacts,
                ],
                'charts' => [
                    'revenue'      => $revenueChart,
                    'order_status' => $orderStatusChart,
                    'orders'       => $ordersChart,
                ],
                'top_products'        => $topProducts,
                'latest_orders'       => $latestOrders,
                'low_stock_products'  => $lowStockProducts,
            ],
        ]);
    }

    /**
     * Calculate revenue for a given date range.
     * Doanh thu thực tế:
     * - Đơn hàng hợp lệ đã thanh toán (is_paid = true HOẶC status là 4: Giao hàng thành công, 10: Nhận hàng thành công)
     * - Loại trừ đơn bị hủy (status = 8 hoặc cancelled_at is not null)
     * - Trừ tiền hoàn trả thành công (nếu có refund completed với is_send_money = true)
     */
    protected function calculateRevenue(Carbon $startDate, Carbon $endDate): float
    {
        // Doanh thu từ đơn hàng đã thanh toán thành công
        $grossRevenue = (float) Order::where(function ($q) {
                $q->where('is_paid', true)
                  ->orWhereHas('statuses', function ($sq) {
                      $sq->whereIn('order_status_id', [4, 10])
                         ->where('order_order_status.is_current', true);
                  });
            })
            // Loại trừ đơn bị hủy
            ->whereNull('cancelled_at')
            ->whereDoesntHave('statuses', function ($sq) {
                $sq->where('order_status_id', 8)
                   ->where('order_order_status.is_current', true);
            })
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum(DB::raw('total_amount + shipping_fee - discount_amount'));

        // Trừ tiền hoàn trả thành công trong kỳ (nếu có)
        $refundedAmount = (float) Refund::where('status', 'completed')
            ->where('is_send_money', true)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');

        return max(0, $grossRevenue - $refundedAmount);
    }

    /**
     * Count orders within a date range.
     */
    protected function countOrders(Carbon $startDate, Carbon $endDate): int
    {
        return (int) Order::whereBetween('created_at', [$startDate, $endDate])->count();
    }

    /**
     * Calculate growth rate percentage between current and previous periods.
     */
    protected function calculateGrowthRate(float $current, float $previous): array
    {
        if ($previous <= 0) {
            if ($current > 0) {
                return ['rate' => 100.0, 'type' => 'increase'];
            }
            return ['rate' => 0.0, 'type' => 'neutral'];
        }

        $change = (($current - $previous) / $previous) * 100;
        $rounded = round($change, 1);

        if ($rounded > 0) {
            return ['rate' => $rounded, 'type' => 'increase'];
        } elseif ($rounded < 0) {
            return ['rate' => abs($rounded), 'type' => 'decrease'];
        }

        return ['rate' => 0.0, 'type' => 'neutral'];
    }

    /**
     * Build revenue chart.
     */
    protected function buildRevenueChart(string $period, Carbon $startDate, Carbon $endDate, Carbon $now): array
    {
        $labels = [];
        $data = [];

        // Nếu lọc 12 tháng gần nhất (mặc định)
        for ($i = 11; $i >= 0; $i--) {
            $dt = $now->copy()->subMonths($i);
            $labels[] = 'T' . $dt->month . '/' . $dt->year;

            $monthStart = $dt->copy()->startOfMonth();
            $monthEnd = $dt->copy()->endOfMonth();

            $data[] = $this->calculateRevenue($monthStart, $monthEnd);
        }

        return [
            'labels' => $labels,
            'data'   => $data,
        ];
    }

    /**
     * Build order status doughnut chart data.
     */
    protected function buildOrderStatusChart(): array
    {
        $statusLabels = [
            1  => 'Chờ xác nhận',
            2  => 'Chờ lấy hàng',
            3  => 'Đang giao',
            4  => 'Đã giao',
            5  => 'Chờ trả hàng',
            6  => 'Đã trả hàng',
            7  => 'Hoàn tiền',
            8  => 'Đã hủy',
            9  => 'Gửi hàng',
            10 => 'Nhận thành công',
        ];

        $statusColors = [
            1  => '#f59e0b', // amber
            2  => '#fb923c', // orange
            3  => '#3b82f6', // blue
            4  => '#10b981', // emerald
            5  => '#a855f7', // purple
            6  => '#ec4899', // pink
            7  => '#ef4444', // red
            8  => '#64748b', // slate
            9  => '#0ea5e9', // sky
            10 => '#14b8a6', // teal
        ];

        $orderStatusCounts = DB::table('order_order_status')
            ->select('order_status_id', DB::raw('count(*) as total'))
            ->where('is_current', true)
            ->groupBy('order_status_id')
            ->pluck('total', 'order_status_id')
            ->toArray();

        $chartLabels = [];
        $chartData = [];
        $chartColors = [];

        foreach ($statusLabels as $id => $label) {
            $count = $orderStatusCounts[$id] ?? 0;
            if ($count > 0) {
                $chartLabels[] = $label;
                $chartData[] = (int) $count;
                $chartColors[] = $statusColors[$id] ?? '#64748b';
            }
        }

        return [
            'labels' => $chartLabels,
            'data'   => $chartData,
            'colors' => $chartColors,
        ];
    }

    /**
     * Build orders line chart data (12 months).
     */
    protected function buildOrdersChart(string $period, Carbon $startDate, Carbon $endDate, Carbon $now): array
    {
        $labels = [];
        $data = [];

        for ($i = 11; $i >= 0; $i--) {
            $dt = $now->copy()->subMonths($i);
            $labels[] = 'T' . $dt->month . '/' . $dt->year;

            $monthStart = $dt->copy()->startOfMonth();
            $monthEnd = $dt->copy()->endOfMonth();

            $data[] = $this->countOrders($monthStart, $monthEnd);
        }

        return [
            'labels' => $labels,
            'data'   => $data,
        ];
    }

    /**
     * Get top selling products.
     */
    protected function getTopProducts(int $limit = 10, ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $query = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->with(['product:id,name,image,price,stock'])
            ->whereHas('order', function ($oq) {
                $oq->whereNull('cancelled_at')
                   ->whereHas('statuses', function ($sq) {
                       $sq->whereIn('order_status_id', [4, 10])
                          ->where('order_order_status.is_current', true);
                   });
            });

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $items = $query->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit($limit)
            ->get();

        $maxSold = $items->max('total_sold') ?: 1;

        return $items->map(function ($item, $index) use ($maxSold) {
            $product = $item->product;
            $sold = (int) $item->total_sold;
            $percent = min(100, (int) round(($sold / $maxSold) * 100));

            $imagePath = $product?->image;
            $imageUrl = $imagePath ? (str_starts_with($imagePath, 'http') ? $imagePath : asset($imagePath)) : null;

            return [
                'rank'            => $index + 1,
                'product_id'      => $item->product_id,
                'name'            => $product?->name ?? 'Sản phẩm đã xóa',
                'image'           => $imageUrl,
                'stock'           => (int) ($product?->stock ?? 0),
                'price'           => (float) ($product?->price ?? 0),
                'formatted_price' => number_format($product?->price ?? 0, 0, ',', '.') . ' đ',
                'total_sold'      => $sold,
                'percent'         => $percent,
            ];
        })->toArray();
    }

    /**
     * Get latest orders.
     */
    protected function getLatestOrders(int $limit = 10): array
    {
        $orders = Order::with([
            'statuses' => function ($q) {
                $q->where('order_order_status.is_current', true);
            },
            'user:id,fullname,email'
        ])
        ->latest('id')
        ->limit($limit)
        ->get();

        $statusColors = Order::statusColors();

        return $orders->map(function ($order) use ($statusColors) {
            $currentStatus = $order->statuses->first();
            $statusId = $currentStatus ? (int) $currentStatus->id : null;
            $colors = $statusId && isset($statusColors[$statusId])
                ? $statusColors[$statusId]
                : ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'border' => 'border-slate-200'];

            $customerName = $order->user?->fullname ?: ($order->fullname ?: 'Khách vãng lai');

            return [
                'id'              => $order->id,
                'code'            => $order->code,
                'customer_name'   => $customerName,
                'created_at'      => $order->created_at?->format('H:i d/m/Y'),
                'created_at_human'=> $order->created_at?->diffForHumans(),
                'status_id'       => $statusId,
                'status_name'     => $currentStatus?->name ?? 'Không rõ',
                'status_colors'   => $colors,
                'grand_total'     => (float) $order->grand_total,
                'formatted_total' => number_format($order->grand_total, 0, ',', '.') . ' đ',
                'view_url'        => route('admin.orders.show', $order->id),
            ];
        })->toArray();
    }

    /**
     * Get low stock products (<= 10).
     */
    protected function getLowStockProducts(int $limit = 10): array
    {
        $products = Product::where('stock', '<=', 10)
            ->where('status', true)
            ->orderBy('stock', 'asc')
            ->limit($limit)
            ->get();

        return $products->map(function ($product) {
            $imagePath = $product->image ?? $product->thumbnail_image;
            $imageUrl = $imagePath ? (str_starts_with($imagePath, 'http') ? $imagePath : asset($imagePath)) : null;

            $stock = (int) $product->stock;
            $statusText = $stock === 0 ? 'HẾT HÀNG' : 'SẮP HẾT';
            $badgeColor = $stock === 0
                ? 'bg-red-100 text-red-700'
                : ($stock <= 5 ? 'bg-amber-100 text-amber-700' : 'bg-yellow-50 text-yellow-700');

            return [
                'id'              => $product->id,
                'name'            => $product->name,
                'image'           => $imageUrl,
                'stock'           => $stock,
                'price'           => (float) $product->price,
                'formatted_price' => number_format($product->price ?? 0, 0, ',', '.') . ' đ',
                'status_text'     => $statusText,
                'badge_color'     => $badgeColor,
                'edit_url'        => route('admin.products.edit', $product->id),
            ];
        })->toArray();
    }

    /**
     * Helper to resolve start & end dates and previous period dates.
     */
    protected function resolveDateRanges(string $period, ?string $customStart, ?string $customEnd, Carbon $now): array
    {
        switch ($period) {
            case 'today':
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                $prevStart = $now->copy()->subDay()->startOfDay();
                $prevEnd = $now->copy()->subDay()->endOfDay();
                $label = 'Hôm nay (' . $start->format('d/m/Y') . ')';
                break;

            case 'yesterday':
                $start = $now->copy()->subDay()->startOfDay();
                $end = $now->copy()->subDay()->endOfDay();
                $prevStart = $now->copy()->subDays(2)->startOfDay();
                $prevEnd = $now->copy()->subDays(2)->endOfDay();
                $label = 'Hôm qua (' . $start->format('d/m/Y') . ')';
                break;

            case '7_days':
                $start = $now->copy()->subDays(6)->startOfDay();
                $end = $now->copy()->endOfDay();
                $prevStart = $now->copy()->subDays(13)->startOfDay();
                $prevEnd = $now->copy()->subDays(7)->endOfDay();
                $label = '7 ngày qua';
                break;

            case '30_days':
                $start = $now->copy()->subDays(29)->startOfDay();
                $end = $now->copy()->endOfDay();
                $prevStart = $now->copy()->subDays(59)->startOfDay();
                $prevEnd = $now->copy()->subDays(30)->endOfDay();
                $label = '30 ngày qua';
                break;

            case 'last_month':
                $start = $now->copy()->subMonth()->startOfMonth();
                $end = $now->copy()->subMonth()->endOfMonth();
                $prevStart = $now->copy()->subMonths(2)->startOfMonth();
                $prevEnd = $now->copy()->subMonths(2)->endOfMonth();
                $label = 'Tháng trước (' . $start->format('m/Y') . ')';
                break;

            case 'this_year':
                $start = $now->copy()->startOfYear();
                $end = $now->copy()->endOfYear();
                $prevStart = $now->copy()->subYear()->startOfYear();
                $prevEnd = $now->copy()->subYear()->endOfYear();
                $label = 'Năm nay (' . $start->format('Y') . ')';
                break;

            case 'custom':
                if ($customStart && $customEnd) {
                    $start = Carbon::parse($customStart)->startOfDay();
                    $end = Carbon::parse($customEnd)->endOfDay();
                    $days = $start->diffInDays($end) + 1;
                    $prevStart = $start->copy()->subDays($days);
                    $prevEnd = $start->copy()->subSecond();
                    $label = 'Từ ' . $start->format('d/m/Y') . ' đến ' . $end->format('d/m/Y');
                    break;
                }
                // Fallback nếu không đủ tham số custom
                // fall through to this_month

            case 'this_month':
            default:
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                $prevStart = $now->copy()->subMonth()->startOfMonth();
                $prevEnd = $now->copy()->subMonth()->endOfMonth();
                $label = 'Tháng ' . $start->format('m/Y');
                break;
        }

        return [$start, $end, $prevStart, $prevEnd, $label];
    }
}
