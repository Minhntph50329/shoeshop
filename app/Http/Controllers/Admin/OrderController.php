<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatus;

class OrderController extends Controller
{
    /**
     * Danh sách đơn hàng (Giao diện tích hợp API Fetch)
     */
    public function index()
    {
        return view('admin.orders.index');
    }

    /**
     * Chi tiết đơn hàng (Giao diện hiển thị đơn hàng và cập nhật qua API)
     */
    public function show($id)
    {
        $order = Order::with([
            'user',
            'payment',
            'coupon',
            'items.product.images',
            'items.productVariant',
            'statuses',
            'statusHistories.status',
            'statusHistories.modifier',
            'paymentLogs',
        ])->findOrFail($id);

        $currentStatus = $order->getCurrentStatus();
        $allowedNextStatusIds = $currentStatus ? (Order::getTransitionMap()[$currentStatus->id] ?? []) : [1];
        $allStatuses = OrderStatus::whereIn('id', array_merge($currentStatus ? [$currentStatus->id] : [], $allowedNextStatusIds))->get();
        $statusColors  = Order::statusColors();

        return view('admin.orders.show', compact('order', 'currentStatus', 'allStatuses', 'statusColors'));
    }
}
