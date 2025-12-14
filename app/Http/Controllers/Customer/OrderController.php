<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DonDatHang;
use App\Models\ChiTietDH;
use App\Models\NongSan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $khachHang = $user->khachHang;

        if (!$khachHang) {
            return redirect()->route('customer.home')->with('error', 'Không tìm thấy thông tin khách hàng!');
        }

        $orders = DonDatHang::with(['trangThai', 'chiTietDH.nongSan', 'chiTietDH.donViTinh'])
            ->where('KH_id', $khachHang->id)
            ->orderBy('NgayDat', 'desc')
            ->get();

        return view('customer.orders', compact('orders'));
    }

    public function detail($id)
    {
        $user = Auth::user();
        $khachHang = $user->khachHang;

        $order = DonDatHang::with(['trangThai', 'chiTietDH.nongSan', 'chiTietDH.donViTinh'])
            ->where('id', $id)
            ->where('KH_id', $khachHang->id)
            ->firstOrFail();

        return view('customer.order-detail', compact('order'));
    }

    public function cancel($id)
    {
        $user = Auth::user();
        $khachHang = $user->khachHang;

        $order = DonDatHang::where('id', $id)
            ->where('KH_id', $khachHang->id)
            ->firstOrFail();

        if ($order->TT_id == 1) {
            $order->TT_id = 4; // Hủy
            $order->save();
            return redirect()->route('customer.orders')->with('success', 'Hủy đơn hàng thành công!');
        }

        return redirect()->route('customer.orders')->with('error', 'Không thể hủy đơn hàng này!');
    }
}
