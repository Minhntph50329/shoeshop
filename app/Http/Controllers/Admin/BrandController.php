<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;

class BrandController extends Controller
{
    /**
     * Hiển thị giao diện danh sách thương hiệu (dữ liệu tải qua API)
     */
    public function index()
    {
        return view('admin.brand.index');
    }

    /**
     * Hiển thị giao diện thêm thương hiệu (gửi dữ liệu qua API)
     */
    public function create()
    {
        return view('admin.brand.create');
    }

    /**
     * Hiển thị chi tiết thương hiệu
     */
    public function show($id)
    {
        $brand = Brand::with(['products' => function($q) {
            $q->latest();
        }])->findOrFail($id);

        return view('admin.brand.show', compact('brand'));
    }

    /**
     * Hiển thị giao diện chỉnh sửa thương hiệu (tải và cập nhật qua API)
     */
    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.brand.edit', compact('brand'));
    }

    /**
     * Hiển thị giao diện thùng rác thương hiệu (dữ liệu tải qua API)
     */
    public function trash()
    {
        return view('admin.brand.trash');
    }
}
