<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     * All metrics and charts will be loaded via /api/dashboard/overview.
     */
    public function index()
    {
        return view('admin.dashboard.index');
    }
}
