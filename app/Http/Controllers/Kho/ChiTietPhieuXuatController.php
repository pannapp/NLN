<?php

namespace App\Http\Controllers\Kho;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChiTietPhieuXuatController extends Controller
{
    public function create($px_id)
    {
        // Lấy thông tin phiếu xuất
        $phieuXuat = DB::table('phieu_xuat as px')
            ->join('don_dat_hang as dh', 'px.DH_id', '=', 'dh.id')
            ->where('px.id', $px_id)
            ->select('px.*', 'dh.id as DonHangId')
            ->first();
        
        if (!$phieuXuat) {
            return redirect()->route('kho.phieuxuat.index')
                ->with('error', 'Không tìm thấy phiếu xuất!');
        }
        
        // Lấy danh sách lô hàng còn tồn kho với đơn giá bán mới nhất
        $loHang = DB::table('lo_hang as lh')
            ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->join('kho as k', 'pn.K_id', '=', 'k.id')
            ->join('don_vi_tinh as dvt', 'lh.DV_id', '=', 'dvt.id')
            ->leftJoin('don_gia as dg', function($join) {
                $join->on('ns.id', '=', 'dg.NS_id')
                     ->whereRaw('dg.Ngay = (SELECT MAX(Ngay) FROM don_gia WHERE NS_id = ns.id)');
            })
            ->where('k.id', $phieuXuat->K_id)
            ->where('lh.SoLuongTon', '>', 0)
            ->select(
                'lh.id',
                'ns.id as NS_id',
                'ns.Ten as TenNongSan',
                'lh.id as MaLoHang',
                'lh.SoLuongTon',
                'dvt.Ten as DonViTinh',
                'dg.DonGiaBan'
            )
            ->orderBy('lh.HSD', 'asc')
            ->get();
        
        return view('kho.phieuxuat.chitiet.create', compact('phieuXuat', 'loHang'));
    }
    
    public function store(Request $request, $px_id)
    {
        $request->validate([
            'LH_id' => 'required|exists:lo_hang,id',
            'SoLuongXuat' => 'required|integer|min:1',
            'DonViTinh' => 'required|string|max:50'
        ]);
        
        // Kiểm tra số lượng tồn
        $loHang = DB::table('lo_hang')->where('id', $request->LH_id)->first();
        if ($loHang->SoLuongTon < $request->SoLuongXuat) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Số lượng xuất vượt quá số lượng tồn kho!');
        }
        
        // Kiểm tra xem đã tồn tại chi tiết này chưa
        $existing = DB::table('chi_tiet_px')
            ->where('PX_id', $px_id)
            ->where('LH_id', $request->LH_id)
            ->first();
        
        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Lô hàng này đã được thêm vào phiếu xuất!');
        }
        
        DB::beginTransaction();
        try {
            // Thêm chi tiết phiếu xuất
            DB::table('chi_tiet_px')->insert([
                'PX_id' => $px_id,
                'LH_id' => $request->LH_id,
                'SoLuong' => $request->SoLuongXuat,
                'DonViTinh' => $request->DonViTinh
            ]);
            
            // Trừ số lượng tồn kho
            DB::table('lo_hang')
                ->where('id', $request->LH_id)
                ->decrement('SoLuongTon', $request->SoLuongXuat);
                
            // Cập nhật trị giá phiếu xuất
            $tongTriGia = DB::table('chi_tiet_px as ctpx')
                ->join('lo_hang as lh', 'ctpx.LH_id', '=', 'lh.id')
                ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
                ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
                ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
                ->leftJoin('don_gia as dg', function($join) {
                    $join->on('ns.id', '=', 'dg.NS_id')
                         ->whereRaw('dg.Ngay = (SELECT MAX(Ngay) FROM don_gia WHERE NS_id = ns.id)');
                })
                ->where('ctpx.PX_id', $px_id)
                ->sum(DB::raw('ctpx.SoLuong * COALESCE(dg.DonGiaBan, 0)'));
            
            DB::table('phieu_xuat')
                ->where('id', $px_id)
                ->update(['TriGia' => $tongTriGia]);
            
            DB::commit();
            return redirect()->route('kho.phieuxuat.show', $px_id)
                ->with('success', 'Thêm chi tiết phiếu xuất thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
    
    public function edit($px_id, $id)
    {
        $chiTiet = DB::table('chi_tiet_px as ct')
            ->join('lo_hang as lh', 'ct.LH_id', '=', 'lh.id')
            ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->where('ct.id', $id)
            ->select(
                'ct.*',
                'ns.Ten as TenNongSan',
                'lh.MaLoHang',
                'lh.SoLuongTon'
            )
            ->first();
        
        if (!$chiTiet) {
            return redirect()->route('kho.phieuxuat.show', $px_id)
                ->with('error', 'Không tìm thấy chi tiết!');
        }
        
        $phieuXuat = DB::table('phieu_xuat')->where('id', $px_id)->first();
        
        return view('kho.phieuxuat.chitiet.edit', compact('chiTiet', 'phieuXuat'));
    }
    
    public function update(Request $request, $px_id, $id)
    {
        $request->validate([
            'SoLuongXuat' => 'required|integer|min:1',
            'DonGiaXuat' => 'required|numeric|min:0'
        ]);
        
        $chiTiet = DB::table('chi_tiet_px')->where('id', $id)->first();
        if (!$chiTiet) {
            return redirect()->route('kho.phieuxuat.show', $px_id)
                ->with('error', 'Không tìm thấy chi tiết!');
        }
        
        // Lấy thông tin lô hàng
        $loHang = DB::table('lo_hang')->where('id', $chiTiet->LH_id)->first();
        
        // Tính số lượng tồn khả dụng (tồn hiện tại + số lượng đã xuất trước đó)
        $soLuongKhaDung = $loHang->SoLuongTon + $chiTiet->SoLuongXuat;
        
        if ($request->SoLuongXuat > $soLuongKhaDung) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Số lượng xuất vượt quá số lượng khả dụng (' . number_format($soLuongKhaDung, 0) . ')!');
        }
        
        DB::beginTransaction();
        try {
            // Hoàn trả số lượng cũ về kho
            DB::table('lo_hang')
                ->where('id', $chiTiet->LH_id)
                ->increment('SoLuongTon', $chiTiet->SoLuongXuat);
            
            // Cập nhật chi tiết
            DB::table('chi_tiet_px')
                ->where('id', $id)
                ->update([
                    'SoLuongXuat' => $request->SoLuongXuat,
                    'DonGiaXuat' => $request->DonGiaXuat
                ]);
            
            // Trừ số lượng mới
            DB::table('lo_hang')
                ->where('id', $chiTiet->LH_id)
                ->decrement('SoLuongTon', $request->SoLuongXuat);
            
            DB::commit();
            return redirect()->route('kho.phieuxuat.show', $px_id)
                ->with('success', 'Cập nhật chi tiết thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
    
    public function destroy($px_id, $id)
    {
        $chiTiet = DB::table('chi_tiet_px')->where('id', $id)->first();
        
        if (!$chiTiet) {
            return redirect()->route('kho.phieuxuat.show', $px_id)
                ->with('error', 'Không tìm thấy chi tiết!');
        }
        
        DB::beginTransaction();
        try {
            // Hoàn trả số lượng về kho
            DB::table('lo_hang')
                ->where('id', $chiTiet->LH_id)
                ->increment('SoLuongTon', $chiTiet->SoLuongXuat);
            
            // Xóa chi tiết
            DB::table('chi_tiet_px')->where('id', $id)->delete();
            
            DB::commit();
            return redirect()->route('kho.phieuxuat.show', $px_id)
                ->with('success', 'Xóa chi tiết thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('kho.phieuxuat.show', $px_id)
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}
