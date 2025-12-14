<?php

namespace App\Http\Controllers\Kho;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonDatHangController extends Controller
{
    public function index()
    {
        // Lấy danh sách đơn đặt hàng có trạng thái "Chờ"
        $donDatHang = DB::table('don_dat_hang as dh')
            ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
            ->join('trang_thai as tt', 'dh.TT_id', '=', 'tt.id')
            ->select(
                'dh.id',
                'dh.NgayDat',
                'dh.NgayGiao',
                'dh.DatCoc',
                'dh.TongTien',
                'dh.DiaChi',
                'dh.TinhThanh',
                'kh.Ten as TenKhachHang',
                'kh.SDT as SDT',
                'tt.Ten as TrangThai'
            )
            ->where('tt.Ten', 'Chờ')
            ->orderBy('dh.NgayDat', 'desc')
            ->paginate(10);

        return view('kho.dondathang.index', compact('donDatHang'));
    }

    public function show($id)
    {
        $donHang = DB::table('don_dat_hang as dh')
            ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
            ->join('trang_thai as tt', 'dh.TT_id', '=', 'tt.id')
            ->select(
                'dh.*',
                'kh.Ten as TenKhachHang',
                'kh.Email',
                'kh.SDT',
                'tt.Ten as TrangThai'
            )
            ->where('dh.id', $id)
            ->first();

        if (!$donHang) {
            return redirect()->route('kho.dondathang.index')
                ->with('error', 'Không tìm thấy đơn đặt hàng.');
        }

        // Kiểm tra xem đơn hàng đã có phiếu xuất chưa
        $phieuXuat = DB::table('phieu_xuat')
            ->where('DH_id', $id)
            ->first();
        
        // Lấy chi tiết đơn hàng
        $chiTietDH = DB::table('chi_tiet_dh as ct')
            ->join('nong_san as ns', 'ct.NS_id', '=', 'ns.id')
            ->where('ct.DH_id', $id)
            ->select(
                'ct.NS_id',
                'ns.Ten as TenNongSan',
                'ns.DinhLuong',
                'ct.SoLuong',
                'ct.DonGia'
            )
            ->get();

        return view('kho.dondathang.show', compact('donHang', 'phieuXuat', 'chiTietDH'));
    }
}
