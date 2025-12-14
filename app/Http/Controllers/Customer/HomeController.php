<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NongSan;

class HomeController extends Controller
{
    public function index()
    {
        $products = NongSan::with('loaiNongSan')
            ->where('SoLuongTon', '>', 0)
            ->limit(8)
            ->get();

        return view('customer.home', compact('products'));
    }
}
