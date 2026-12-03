<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Danh sách role nội bộ/nhân viên
     */
    protected array $staffRoleNames = ['Super Admin', 'Admin', 'Staff'];

    /**
     * Scope query chỉ lấy tài khoản khách hàng
     */
    protected function customerQuery()
    {
        return User::whereDoesntHave('roles', function ($q) {
            $q->whereIn('name', $this->staffRoleNames);
        })->whereNotIn('role', ['admin', 'staff', 'Super Admin', 'Admin', 'Staff']);
    }

    /**
     * Danh sách khách hàng (Giao diện tích hợp RESTful API)
     */
    public function index()
    {
        return view('admin.customers.index');
    }

    /**
     * Form tạo khách hàng mới
     */
    public function create()
    {
        return view('admin.customers.create');
    }

    /**
     * Chi tiết khách hàng (Thông tin cá nhân, địa chỉ, giỏ hàng & tích hợp API lịch sử đơn hàng)
     */
    public function show($id)
    {
        $customer = User::withTrashed()
            ->with(['addresses', 'carts.items.product', 'carts.items.variant'])
            ->findOrFail($id);

        return view('admin.customers.show', compact('customer'));
    }

    /**
     * Form chỉnh sửa thông tin khách hàng
     */
    public function edit($id)
    {
        $customer = $this->customerQuery()->findOrFail($id);

        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Thùng rác tài khoản khách hàng (Giao diện tích hợp RESTful API)
     */
    public function trash()
    {
        return view('admin.customers.trash');
    }
}
