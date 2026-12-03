<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * View danh sách Voucher / Coupon
     */
    public function index(Request $request)
    {
        return view('admin.voucher.index');
    }

    /**
     * View form tạo Voucher mới
     */
    public function create()
    {
        return view('admin.voucher.create');
    }

    /**
     * View form sửa Voucher
     */
    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.voucher.edit', compact('coupon'));
    }

    /**
     * View thùng rác Voucher
     */
    public function trash()
    {
        return view('admin.voucher.trash');
    }

    /**
     * Fallback web store
     */
    public function store(Request $request)
    {
        return redirect()->route('admin.voucher.index');
    }

    /**
     * Fallback web update
     */
    public function update(Request $request, $id)
    {
        return redirect()->route('admin.voucher.index');
    }

    /**
     * Fallback web destroy
     */
    public function destroy($id)
    {
        return redirect()->route('admin.voucher.index');
    }

    /**
     * Fallback web restore
     */
    public function restore($id)
    {
        return redirect()->route('admin.voucher.trash');
    }

    /**
     * Fallback web force delete
     */
    public function forceDelete($id)
    {
        return redirect()->route('admin.voucher.trash');
    }
}
