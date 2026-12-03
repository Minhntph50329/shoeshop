<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use Illuminate\Http\Request;

class RefundController extends Controller
{
    /**
     * Danh sách các yêu cầu trả hàng (Giao diện tích hợp RESTful API)
     */
    public function index()
    {
        return view('admin.refunds.index');
    }

    /**
     * Xem chi tiết yêu cầu trả hàng (Giao diện tích hợp RESTful API xử lý hành động)
     */
    public function show($id)
    {
        $refund = Refund::with([
            'order.items',
            'user',
            'items.product.images',
            'items.productVariant',
        ])->findOrFail($id);

        $statusColors = Refund::statusColors();
        $statusLabels = Refund::statusLabels();

        return view('admin.refunds.show', compact('refund', 'statusColors', 'statusLabels'));
    }
}
