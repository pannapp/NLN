<?php

namespace App\Http\Controllers\Kho;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhieuXuatController extends Controller
{
    public function index()
    {
        $phieuXuat = DB::table('phieu_xuat as px')
            ->join('kho as k', 'px.K_id', '=', 'k.id')
            ->join('don_dat_hang as dh', 'px.DH_id', '=', 'dh.id')
            ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
            ->select(
                'px.id',
                'px.Ngay',
                'px.TriGia',
                'px.TrangThai',
                'k.Ten as TenKho',
                'kh.Ten as TenKhachHang',
                'dh.id as DonHangId'
            )
            ->orderBy('px.id', 'desc')
            ->get();
        
        return view('kho.phieuxuat.index', compact('phieuXuat'));
    }
    
    public function create(Request $request)
    {
        $kho = DB::table('kho')->get();
        
        // Lấy các đơn hàng có trạng thái "Chờ"
        $donHang = DB::table('don_dat_hang as dh')
            ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
            ->join('trang_thai as tt', 'dh.TT_id', '=', 'tt.id')
            ->select('dh.id', 'kh.Ten as TenKhachHang', 'dh.NgayDat', 'dh.TongTien')
            ->where('tt.Ten', 'Chờ')
            ->orderBy('dh.id', 'desc')
            ->get();
        
        // Nếu có dh_id từ request, lấy thông tin đơn hàng đó
        $selectedDH = null;
        $chiTietDH = collect();
        if ($request->has('dh_id')) {
            $selectedDH = DB::table('don_dat_hang as dh')
                ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
                ->select('dh.*', 'kh.Ten as TenKhachHang')
                ->where('dh.id', $request->dh_id)
                ->first();
            
            // Lấy chi tiết đơn hàng
            $chiTietDH = DB::table('chi_tiet_dh as ct')
                ->join('nong_san as ns', 'ct.NS_id', '=', 'ns.id')
                ->where('ct.DH_id', $request->dh_id)
                ->select(
                    'ct.NS_id',
                    'ns.Ten as TenNongSan',
                    'ct.SoLuong',
                    'ct.DonGia'
                )
                ->get();
        }
        
        return view('kho.phieuxuat.create', compact('kho', 'donHang', 'selectedDH', 'chiTietDH'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'K_id' => 'required|exists:kho,id',
            'DH_id' => 'required|exists:don_dat_hang,id',
            'Ngay' => 'required|date',
            'TriGia' => 'required|numeric|min:0',
            'TrangThai' => 'required|string|max:50'
        ]);
        
        DB::beginTransaction();
        try {
            // Thêm phiếu xuất
            DB::table('phieu_xuat')->insert([
                'K_id' => $request->K_id,
                'DH_id' => $request->DH_id,
                'Ngay' => $request->Ngay,
                'TriGia' => $request->TriGia,
                'TrangThai' => $request->TrangThai
            ]);
            
            // Cập nhật trạng thái đơn hàng sang "Đang Giao"
            $dangGiaoId = DB::table('trang_thai')->where('Ten', 'Đang Giao')->value('id');
            if ($dangGiaoId) {
                DB::table('don_dat_hang')
                    ->where('id', $request->DH_id)
                    ->update(['TT_id' => $dangGiaoId]);
            }
            
            DB::commit();
            return redirect()->route('kho.phieuxuat.index')
                ->with('success', 'Thêm phiếu xuất thành công! Trạng thái đơn hàng đã chuyển sang Đang Giao.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
    
    public function edit($id)
    {
        $phieuXuat = DB::table('phieu_xuat')->where('id', $id)->first();
        
        if (!$phieuXuat) {
            return redirect()->route('kho.phieuxuat.index')
                ->with('error', 'Không tìm thấy phiếu xuất!');
        }
        
        $kho = DB::table('kho')->get();
        $donHang = DB::table('don_dat_hang as dh')
            ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
            ->select('dh.id', 'kh.Ten as TenKhachHang', 'dh.NgayDat')
            ->orderBy('dh.id', 'desc')
            ->get();
        
        return view('kho.phieuxuat.edit', compact('phieuXuat', 'kho', 'donHang'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'TrangThai' => 'required|string|max:50'
        ]);
        
        DB::table('phieu_xuat')
            ->where('id', $id)
            ->update([
                'TrangThai' => $request->TrangThai
            ]);
        
        return redirect()->route('kho.phieuxuat.index')
            ->with('success', 'Cập nhật trạng thái phiếu xuất thành công!');
    }
    
    public function show(Request $request, $id)
    {
        $phieuXuat = DB::table('phieu_xuat as px')
            ->join('kho as k', 'px.K_id', '=', 'k.id')
            ->join('don_dat_hang as dh', 'px.DH_id', '=', 'dh.id')
            ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
            ->where('px.id', $id)
            ->select(
                'px.id',
                'px.Ngay',
                'px.TriGia',
                'px.TrangThai',
                'k.Ten as TenKho',
                'kh.Ten as TenKhachHang',
                'dh.id as DonHangId'
            )
            ->first();
        
        if (!$phieuXuat) {
            return redirect()->route('kho.phieuxuat.index')
                ->with('error', 'Không tìm thấy phiếu xuất!');
        }
        
        // Lấy chi tiết đơn hàng
        $chiTietDH = DB::table('chi_tiet_dh as ct')
            ->join('nong_san as ns', 'ct.NS_id', '=', 'ns.id')
            ->join('don_vi_tinh as dvt', 'ct.DV_id', '=', 'dvt.id')
            ->where('ct.DH_id', $phieuXuat->DonHangId)
            ->select(
                'ct.NS_id',
                'ns.Ten as TenNongSan',
                'ns.DinhLuong',
                'ct.SoLuong',
                'ct.DonGia',
                'dvt.Ten as DonViTinh',
                DB::raw('(ct.SoLuong * ct.DonGia) as ThanhTien')
            )
            ->get();
        
        // Lấy chi tiết phiếu xuất
        $query = DB::table('chi_tiet_px as ctpx')
            ->join('lo_hang as lh', 'ctpx.LH_id', '=', 'lh.id')
            ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->leftJoin('don_gia as dg', function($join) {
                $join->on('ns.id', '=', 'dg.NS_id')
                     ->whereRaw('dg.Ngay = (SELECT MAX(Ngay) FROM don_gia WHERE NS_id = ns.id)');
            })
            ->where('ctpx.PX_id', $id)
            ->select(
                'ctpx.PX_id',
                'ctpx.LH_id',
                'ns.Ten as TenNongSan',
                'lh.id as MaLoHang',
                'ctpx.SoLuong as SoLuongXuat',
                'dg.DonGiaBan as DonGiaXuat',
                'ctpx.DonViTinh',
                DB::raw('(ctpx.SoLuong * COALESCE(dg.DonGiaBan, 0)) as ThanhTien')
            );
        
        // Tìm kiếm theo tên nông sản
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('ns.Ten', 'like', '%' . $search . '%');
        }
        
        $chiTietPX = $query->get();
        
        return view('kho.phieuxuat.show', compact('phieuXuat', 'chiTietDH', 'chiTietPX'));
    }
}
