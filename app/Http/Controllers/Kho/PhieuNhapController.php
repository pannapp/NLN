<?php

namespace App\Http\Controllers\Kho;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhieuNhapController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('phieu_nhap as pn')
            ->join('kho as k', 'pn.K_id', '=', 'k.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->join('nong_dan as nd', 'nk.ND_id', '=', 'nd.id')
            ->select(
                'pn.id',
                'pn.Ngay',
                'pn.TrangThai',
                'pn.SoLuong',
                'pn.DonGia',
                'pn.SoLuongTraVe',
                'k.Ten as TenKho',
                'ns.Ten as TenNongSan',
                'nd.Ten as TenNongDan',
                'nk.id as NhatKyId',
                DB::raw('(pn.SoLuong * pn.DonGia) as ThanhTien')
            )
            ->orderBy('pn.id', 'desc');
        
        // Tìm kiếm theo ID
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('pn.id', 'like', '%' . $search . '%');
        }
        
        $phieuNhap = $query->get();
        
        return view('kho.phieunhap.index', compact('phieuNhap'));
    }
    
    public function create()
    {
        $kho = DB::table('kho')->get();
        
        // Lấy nhật ký nông sản chưa có phiếu nhập và sẽ thu hoạch sau 2 ngày
        $ngaySau2Ngay = date('Y-m-d', strtotime('+2 days'));
        
        $nhatKy = DB::table('nhat_ky_nong_san as nk')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->join('nong_dan as nd', 'nk.ND_id', '=', 'nd.id')
            ->leftJoin('phieu_nhap as pn', 'nk.id', '=', 'pn.NKNS_id')
            ->whereNull('pn.id')
            ->where('nk.NgayThuHoach', '>=', $ngaySau2Ngay)
            ->select(
                'nk.id',
                'ns.Ten as TenNongSan',
                'nd.Ten as TenNongDan',
                'nk.NgayThuHoach',
                'nk.UocLuongSoLuong',
                DB::raw('DATEDIFF(nk.NgayThuHoach, CURDATE()) as SoNgayConLai')
            )
            ->orderBy('nk.NgayThuHoach', 'asc')
            ->get();
        
        return view('kho.phieunhap.create', compact('kho', 'nhatKy'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'K_id' => 'required|exists:kho,id',
            'NKNS_id' => 'required|exists:nhat_ky_nong_san,id',
            'Ngay' => 'required|date',
            'TrangThai' => 'required|string|max:50',
            'SoLuong' => 'required|integer|min:1',
            'DonGia' => 'required|numeric|min:0',
            'SoLuongTraVe' => 'required|numeric|min:0'
        ]);
        
        DB::table('phieu_nhap')->insert([
            'K_id' => $request->K_id,
            'NKNS_id' => $request->NKNS_id,
            'Ngay' => $request->Ngay,
            'TrangThai' => $request->TrangThai,
            'SoLuong' => $request->SoLuong,
            'DonGia' => $request->DonGia,
            'SoLuongTraVe' => $request->SoLuongTraVe
        ]);
        
        return redirect()->route('kho.phieunhap.index')
            ->with('success', 'Thêm phiếu nhập thành công!');
    }
    
    public function edit($id)
    {
        $phieuNhap = DB::table('phieu_nhap')->where('id', $id)->first();
        
        if (!$phieuNhap) {
            return redirect()->route('kho.phieunhap.index')
                ->with('error', 'Không tìm thấy phiếu nhập!');
        }
        
        $kho = DB::table('kho')->get();
        
        // Lấy thông tin nhật ký hiện tại (không cho phép thay đổi)
        $nhatKy = DB::table('nhat_ky_nong_san as nk')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->join('nong_dan as nd', 'nk.ND_id', '=', 'nd.id')
            ->where('nk.id', $phieuNhap->NKNS_id)
            ->select(
                'nk.id',
                'ns.Ten as TenNongSan',
                'nd.Ten as TenNongDan',
                'nk.NgayThuHoach',
                'nk.UocLuongSoLuong'
            )
            ->first();
        
        return view('kho.phieunhap.edit', compact('phieuNhap', 'kho', 'nhatKy'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'K_id' => 'required|exists:kho,id',
            'NKNS_id' => 'required|exists:nhat_ky_nong_san,id',
            'Ngay' => 'required|date',
            'TrangThai' => 'required|string|max:50',
            'SoLuong' => 'required|integer|min:1',
            'DonGia' => 'required|numeric|min:0',
            'SoLuongTraVe' => 'required|numeric|min:0'
        ]);
        
        DB::table('phieu_nhap')
            ->where('id', $id)
            ->update([
                'K_id' => $request->K_id,
                'NKNS_id' => $request->NKNS_id,
                'Ngay' => $request->Ngay,
                'TrangThai' => $request->TrangThai,
                'SoLuong' => $request->SoLuong,
                'DonGia' => $request->DonGia,
                'SoLuongTraVe' => $request->SoLuongTraVe
            ]);
        
        return redirect()->route('kho.phieunhap.index')
            ->with('success', 'Cập nhật phiếu nhập thành công!');
    }
}
