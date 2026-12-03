<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AttributeController extends Controller
{
    /**
     * Hiển thị giao diện quản lý thuộc tính (dữ liệu tải qua API)
     */
    public function index()
    {
        return view('admin.attribute.index');
    }

    /**
     * Hiển thị giao diện thùng rác thuộc tính (dữ liệu tải qua API)
     */
    public function trash()
    {
        return view('admin.attribute.trash');
    }

    /**
     * Hiển thị giao diện thùng rác giá trị thuộc tính (dữ liệu tải qua API)
     */
    public function valueTrash()
    {
        return view('admin.attribute.value_trash');
    }
}
