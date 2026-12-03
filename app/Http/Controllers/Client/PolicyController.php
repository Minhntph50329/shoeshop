<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;

class PolicyController extends Controller
{
    /**
     * Chính sách đổi trả
     */
    public function returns()
    {
        return view('client.policies.returns');
    }

    /**
     * Chính sách bảo hành
     */
    public function warranty()
    {
        return view('client.policies.warranty');
    }

    /**
     * Điều khoản sử dụng
     */
    public function terms()
    {
        return view('client.policies.terms');
    }
}
