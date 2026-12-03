<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    /**
     * View danh sách Banner
     */
    public function index(Request $request)
    {
        return view('admin.banner.index');
    }

    /**
     * View form tạo Banner mới
     */
    public function create()
    {
        return view('admin.banner.create');
    }

    /**
     * View form sửa Banner
     */
    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banner.edit', compact('banner'));
    }

    /**
     * View thùng rác Banner
     */
    public function trash()
    {
        return view('admin.banner.trash');
    }

    /**
     * Fallback web store
     */
    public function store(Request $request)
    {
        return redirect()->route('admin.banner.index');
    }

    /**
     * Fallback web update
     */
    public function update(Request $request, $id)
    {
        return redirect()->route('admin.banner.index');
    }

    /**
     * Fallback web destroy
     */
    public function destroy($id)
    {
        return redirect()->route('admin.banner.index');
    }

    /**
     * Fallback web restore
     */
    public function restore($id)
    {
        return redirect()->route('admin.banner.trash');
    }

    /**
     * Fallback web force delete
     */
    public function forceDelete($id)
    {
        return redirect()->route('admin.banner.trash');
    }
}
