<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PhieuNhapController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $nongDan = $user->nongDan;
        
        if (!$nongDan) {
            return redirect()->route('login')->with('error', 'Không tìm thấy thông tin nông dân.');
        }
        
        // Query cơ bản
        $query = DB::table('phieu_nhap as pn')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->join('kho as k', 'pn.K_id', '=', 'k.id')
            ->where('nk.ND_id', '=', $nongDan->id)
            ->select(
                'pn.id',
                'pn.Ngay',
                'pn.TrangThai',
                'pn.SoLuong',
                'pn.SoLuongTraVe',
                'pn.DonGia',
                'ns.Ten as TenNongSan',
                'k.Ten as TenKho',
                DB::raw('(pn.SoLuong * pn.DonGia) as ThanhTien')
            );
        
        // Tìm kiếm theo nông sản
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('ns.Ten', 'like', '%' . $search . '%');
        }
        
        // Lọc theo nông sản
        if ($request->has('nong_san_id') && $request->nong_san_id != '') {
            $query->where('ns.id', $request->nong_san_id);
        }
        
        // Lấy danh sách phiếu nhập
        $phieuNhap = $query->orderBy('pn.Ngay', 'desc')->get();
        
        // Lấy danh sách nông sản của nông dân để filter
        $danhSachNongSan = DB::table('nong_san as ns')
            ->join('nhat_ky_nong_san as nk', 'ns.id', '=', 'nk.NS_id')
            ->where('nk.ND_id', '=', $nongDan->id)
            ->select('ns.id', 'ns.Ten')
            ->distinct()
            ->get();
        
        return view('farmer.phieunhap.index', compact('phieuNhap', 'danhSachNongSan'));
    }
}
