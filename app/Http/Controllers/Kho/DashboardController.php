<?php

namespace App\Http\Controllers\Kho;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Số lượng phiếu nhập
        $soLuongPhieuNhap = DB::table('phieu_nhap')->count();
        
        // Số lượng phiếu xuất
        $soLuongPhieuXuat = DB::table('phieu_xuat')->count();
        
        // Số lượng nhật ký nông sản cần duyệt (2 ngày nữa là ngày thu hoạch)
        $ngayHienTai = Carbon::now()->toDateString();
        $ngaySau2Ngay = Carbon::now()->addDays(2)->toDateString();
        
        $soLuongNhatKyCanDuyet = DB::table('nhat_ky_nong_san')
            ->whereDate('NgayThuHoach', '>=', $ngayHienTai)
            ->whereDate('NgayThuHoach', '<=', $ngaySau2Ngay)
            ->count();
        
        // Tổng trị giá phiếu xuất
        $tongTriGia = DB::table('phieu_xuat')->sum('TriGia');
        
        // Thống kê trị giá theo tháng (6 tháng gần nhất)
        $thongKeTheoThang = DB::table('phieu_xuat')
            ->select(
                DB::raw('MONTH(Ngay) as thang'),
                DB::raw('YEAR(Ngay) as nam'),
                DB::raw('SUM(TriGia) as tong_tri_gia')
            )
            ->where('Ngay', '>=', Carbon::now()->subMonths(6))
            ->groupBy('nam', 'thang')
            ->orderBy('nam')
            ->orderBy('thang')
            ->get();
        
        // Báo cáo tồn kho sắp hết hạn (lô hàng hết hạn trong 7 ngày)
        $tonKhoSapHetHan = DB::table('lo_hang as lh')
            ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->join('kho as k', 'pn.K_id', '=', 'k.id')
            ->where('lh.SoLuongTon', '>', 0)
            ->whereDate('lh.HSD', '<=', Carbon::now()->addDays(7))
            ->whereDate('lh.HSD', '>=', Carbon::now())
            ->select(
                'lh.id',
                'ns.Ten as TenNongSan',
                'k.Ten as TenKho',
                'lh.SoLuongTon',
                'lh.DinhLuong',
                'lh.HSD',
                DB::raw('DATEDIFF(lh.HSD, CURDATE()) as SoNgayConLai')
            )
            ->orderBy('lh.HSD')
            ->limit(10)
            ->get();
        
        return view('kho.dashboard', compact(
            'soLuongPhieuNhap',
            'soLuongPhieuXuat',
            'soLuongNhatKyCanDuyet',
            'tongTriGia',
            'thongKeTheoThang',
            'tonKhoSapHetHan'
        ));
    }
}
