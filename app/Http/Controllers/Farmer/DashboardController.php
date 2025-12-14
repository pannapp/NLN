<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\NhatKyNongSan;
use App\Models\DonGia;
use App\Models\NongSan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $nongDan = $user->nongDan;
        
        if (!$nongDan) {
            return redirect()->route('login')->with('error', 'Không tìm thấy thông tin nông dân.');
        }
        
        // Thống kê tổng quan
        $tongNhatKy = NhatKyNongSan::where('ND_id', $nongDan->id)->count();
        
        // Tính tổng số lượng cung cấp (kilogram)
        $tongKgCungCap = NhatKyNongSan::where('ND_id', $nongDan->id)
            ->whereNotNull('SoLuongThucTe')
            ->sum('SoLuongThucTe');
        
        // Tính tổng KG trả về từ phiếu nhập
        $tongKgTraVe = DB::table('phieu_nhap as pn')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->where('nk.ND_id', $nongDan->id)
            ->sum('pn.SoLuongTraVe');
        
        // Tính doanh thu ước tính dựa trên giá thu mua gần nhất
        $doanhThu = DB::table('nhat_ky_nong_san as nk')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->join(DB::raw('(SELECT NS_id, MAX(Ngay) as MaxNgay FROM don_gia GROUP BY NS_id) as dg_max'), 'ns.id', '=', 'dg_max.NS_id')
            ->join('don_gia as dg', function($join) {
                $join->on('dg.NS_id', '=', 'dg_max.NS_id')
                     ->on('dg.Ngay', '=', 'dg_max.MaxNgay');
            })
            ->where('nk.ND_id', $nongDan->id)
            ->whereNotNull('nk.SoLuongThucTe')
            ->sum(DB::raw('nk.SoLuongThucTe * dg.DonGiaThuMua'));
        
        // Lấy 5 mùa vụ gần nhất (theo NgayThuHoach)
        $muaVuGanNhat = NhatKyNongSan::where('ND_id', $nongDan->id)
            ->whereNotNull('NgayThuHoach')
            ->whereNotNull('SoLuongThucTe')
            ->with('nongSan.loaiNongSan')
            ->orderBy('NgayThuHoach', 'desc')
            ->limit(5)
            ->get();
        
        // Lấy giá các loại nông sản (giá mới nhất)
        $bangGia = DB::table('don_gia as dg')
            ->join(DB::raw('(SELECT NS_id, MAX(Ngay) as MaxNgay FROM don_gia GROUP BY NS_id) as dg_max'), 
                'dg.NS_id', '=', 'dg_max.NS_id')
            ->join('nong_san as ns', 'dg.NS_id', '=', 'ns.id')
            ->join('loai_nong_san as lns', 'ns.LNS_id', '=', 'lns.id')
            ->where('dg.Ngay', '=', DB::raw('dg_max.MaxNgay'))
            ->select('ns.Ten as TenNongSan', 'lns.Ten as LoaiNongSan', 'dg.DonGiaThuMua', 'dg.DonGiaBan', 'dg.Ngay')
            ->orderBy('lns.Ten')
            ->orderBy('ns.Ten')
            ->get();
        
        return view('farmer.dashboard', compact(
            'tongNhatKy',
            'tongKgCungCap',
            'tongKgTraVe',
            'doanhThu',
            'muaVuGanNhat',
            'bangGia'
        ));
    }
}
