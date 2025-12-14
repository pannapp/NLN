<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PhieuXuatController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $nongDan = $user->nongDan;
        
        if (!$nongDan) {
            return redirect()->route('login')->with('error', 'Không tìm thấy thông tin nông dân.');
        }
        
        // Lấy thông tin phiếu xuất liên quan đến nông sản của nông dân
        // Thông qua: phiếu xuất -> chi tiết phiếu xuất -> lô hàng -> phiếu nhập -> nhật ký nông sản
        $phieuXuat = DB::table('phieu_xuat as px')
            ->join('chi_tiet_px as ctpx', 'px.id', '=', 'ctpx.PX_id')
            ->join('lo_hang as lh', 'ctpx.LH_id', '=', 'lh.id')
            ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->where('nk.ND_id', '=', $nongDan->id)
            ->select(
                'px.id',
                'px.Ngay',
                'px.TriGia',
                'ns.Ten as TenNongSan',
                DB::raw('SUM(ctpx.SoLuongXuat) as TongSoLuong')
            )
            ->groupBy('px.id', 'px.Ngay', 'px.TriGia', 'ns.Ten')
            ->orderBy('px.Ngay', 'desc')
            ->get();
        
        return view('farmer.phieuxuat.index', compact('phieuXuat'));
    }
}
