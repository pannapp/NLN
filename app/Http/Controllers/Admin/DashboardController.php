<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DonDatHang;
use App\Models\KhachHang;
use App\Models\NongSan;
use App\Models\NongDan;
use App\Models\TrangThai;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Thống kê tổng quan
        $tongDonHang = DB::table('don_dat_hang')->count();
        $tongKhachHang = DB::table('khach_hang')->count();
        $tongLoHang = DB::table('lo_hang')->count();
        
        // Tính tổng doanh thu từ đơn hàng thành công
        $tongDoanhThu = DB::table('don_dat_hang as dh')
            ->join('trang_thai as tt', 'dh.TT_id', '=', 'tt.id')
            ->where('tt.Ten', 'Thành công')
            ->sum('dh.TongTien');

        // Đơn hàng gần đây (7 đơn mới nhất)
        $donHangGanDay = DB::table('don_dat_hang as dh')
            ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
            ->join('trang_thai as tt', 'dh.TT_id', '=', 'tt.id')
            ->select('dh.id', 'dh.NgayDat', 'dh.TongTien', 'kh.Ten as TenKhachHang', 'tt.Ten as TrangThai')
            ->orderBy('dh.NgayDat', 'desc')
            ->take(7)
            ->get();

        // Hàng gần hết hạn sử dụng (còn 30 ngày hoặc đã hết hạn)
        $hangGanHetHan = DB::table('lo_hang as lh')
            ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->join('don_vi_tinh as dv', 'lh.DV_id', '=', 'dv.id')
            ->select(
                'lh.id',
                'lh.SoLuongTon',
                'lh.NgaySX',
                'lh.HSD',
                'ns.Ten as TenNongSan',
                'dv.Ten as DonViTinh'
            )
            ->whereRaw('DATEDIFF(lh.HSD, NOW()) <= 30')
            ->orderBy('lh.HSD', 'asc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'tongDonHang',
            'tongKhachHang',
            'tongLoHang',
            'tongDoanhThu',
            'donHangGanDay',
            'hangGanHetHan'
        ));
    }
}
