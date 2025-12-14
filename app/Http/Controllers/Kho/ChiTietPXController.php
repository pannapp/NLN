<?php

namespace App\Http\Controllers\Kho;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChiTietPXController extends Controller
{
    public function index(Request $request)
    {
        $pxId = $request->get('px_id');
        
        $chiTietPX = DB::table('chi_tiet_px as ct')
            ->join('lo_hang as lh', 'ct.LH_id', '=', 'lh.id')
            ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->leftJoin('don_vi_tinh as dvt', 'lh.DV_id', '=', 'dvt.id')
            ->select(
                'ct.PX_id',
                'ct.LH_id',
                'ct.SoLuong',
                'ct.DonViTinh',
                'lh.SoLuong as LH_SoLuong',
                'lh.SoLuongTon as LH_SoLuongTon',
                'lh.NgaySX',
                'lh.HSD',
                'ns.Ten as TenNongSan',
                'dvt.Ten as TenDonVi'
            );

        if ($pxId) {
            $chiTietPX = $chiTietPX->where('ct.PX_id', $pxId);
        }

        $chiTietPX = $chiTietPX->orderBy('ct.PX_id', 'desc')
            ->orderBy('ct.LH_id', 'desc')
            ->paginate(10);

        // Lấy thông tin phiếu xuất nếu có px_id
        $phieuXuat = null;
        if ($pxId) {
            $phieuXuat = DB::table('phieu_xuat as px')
                ->join('don_dat_hang as dh', 'px.DH_id', '=', 'dh.id')
                ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
                ->select('px.*', 'kh.Ten as TenKhachHang', 'dh.NgayDat')
                ->where('px.id', $pxId)
                ->first();
        }

        return view('kho.chitietpx.index', compact('chiTietPX', 'pxId', 'phieuXuat'));
    }

    public function create(Request $request)
    {
        $pxId = $request->get('px_id');
        
        if (!$pxId) {
            return redirect()->route('kho.phieuxuat.index')
                ->with('error', 'Vui lòng chọn phiếu xuất trước.');
        }

        // Lấy thông tin phiếu xuất
        $phieuXuat = DB::table('phieu_xuat as px')
            ->join('don_dat_hang as dh', 'px.DH_id', '=', 'dh.id')
            ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
            ->select('px.*', 'kh.Ten as TenKhachHang', 'dh.NgayDat')
            ->where('px.id', $pxId)
            ->first();

        if (!$phieuXuat) {
            return redirect()->route('kho.phieuxuat.index')
                ->with('error', 'Không tìm thấy phiếu xuất.');
        }

        // Lấy các lô hàng còn tồn kho
        $loHang = DB::table('lo_hang as lh')
            ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->leftJoin('don_vi_tinh as dvt', 'lh.DV_id', '=', 'dvt.id')
            ->select(
                'lh.id',
                'ns.Ten as TenNongSan',
                'lh.SoLuong',
                'lh.SoLuongTon',
                'lh.NgaySX',
                'lh.HSD',
                'dvt.Ten as TenDonVi'
            )
            ->where('lh.SoLuongTon', '>', 0)
            ->where('lh.TrangThai', 'Còn hàng')
            ->orderBy('lh.HSD', 'asc')
            ->get();

        return view('kho.chitietpx.create', compact('phieuXuat', 'loHang', 'pxId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'PX_id' => 'required|exists:phieu_xuat,id',
            'LH_id' => 'required|exists:lo_hang,id',
            'SoLuong' => 'required|integer|min:1',
            'DonViTinh' => 'required|string|max:50',
        ], [
            'PX_id.required' => 'Vui lòng chọn phiếu xuất.',
            'PX_id.exists' => 'Phiếu xuất không tồn tại.',
            'LH_id.required' => 'Vui lòng chọn lô hàng.',
            'LH_id.exists' => 'Lô hàng không tồn tại.',
            'SoLuong.required' => 'Vui lòng nhập số lượng.',
            'SoLuong.integer' => 'Số lượng phải là số nguyên.',
            'SoLuong.min' => 'Số lượng phải lớn hơn 0.',
            'DonViTinh.required' => 'Vui lòng nhập đơn vị tính.',
            'DonViTinh.max' => 'Đơn vị tính không được quá 50 ký tự.',
        ]);

        // Kiểm tra xem đã tồn tại chi tiết này chưa
        $exists = DB::table('chi_tiet_px')
            ->where('PX_id', $validated['PX_id'])
            ->where('LH_id', $validated['LH_id'])
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Chi tiết phiếu xuất với lô hàng này đã tồn tại.');
        }

        // Kiểm tra số lượng tồn kho
        $loHang = DB::table('lo_hang')->where('id', $validated['LH_id'])->first();
        
        if ($loHang->SoLuongTon < $validated['SoLuong']) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Số lượng xuất không được vượt quá số lượng tồn kho (' . $loHang->SoLuongTon . ').');
        }

        DB::beginTransaction();
        try {
            // Thêm chi tiết phiếu xuất
            DB::table('chi_tiet_px')->insert([
                'PX_id' => $validated['PX_id'],
                'LH_id' => $validated['LH_id'],
                'SoLuong' => $validated['SoLuong'],
                'DonViTinh' => $validated['DonViTinh'],
            ]);

            // Cập nhật số lượng tồn kho
            DB::table('lo_hang')
                ->where('id', $validated['LH_id'])
                ->decrement('SoLuongTon', $validated['SoLuong']);

            // Cập nhật trạng thái lô hàng nếu hết hàng
            $loHangMoi = DB::table('lo_hang')->where('id', $validated['LH_id'])->first();
            if ($loHangMoi->SoLuongTon == 0) {
                DB::table('lo_hang')
                    ->where('id', $validated['LH_id'])
                    ->update(['TrangThai' => 'Hết hàng']);
            }

            DB::commit();

            return redirect()->route('kho.chitietpx.index', ['px_id' => $validated['PX_id']])
                ->with('success', 'Đã thêm chi tiết phiếu xuất thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function edit($pxId, $lhId)
    {
        $chiTiet = DB::table('chi_tiet_px')
            ->where('PX_id', $pxId)
            ->where('LH_id', $lhId)
            ->first();

        if (!$chiTiet) {
            return redirect()->route('kho.chitietpx.index', ['px_id' => $pxId])
                ->with('error', 'Không tìm thấy chi tiết phiếu xuất.');
        }

        // Lấy thông tin phiếu xuất
        $phieuXuat = DB::table('phieu_xuat as px')
            ->join('don_dat_hang as dh', 'px.DH_id', '=', 'dh.id')
            ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
            ->select('px.*', 'kh.Ten as TenKhachHang', 'dh.NgayDat')
            ->where('px.id', $pxId)
            ->first();

        // Lấy thông tin lô hàng
        $loHang = DB::table('lo_hang as lh')
            ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->leftJoin('don_vi_tinh as dvt', 'lh.DV_id', '=', 'dvt.id')
            ->select(
                'lh.id',
                'ns.Ten as TenNongSan',
                'lh.SoLuong',
                'lh.SoLuongTon',
                'lh.NgaySX',
                'lh.HSD',
                'dvt.Ten as TenDonVi'
            )
            ->where('lh.id', $lhId)
            ->first();

        return view('kho.chitietpx.edit', compact('chiTiet', 'phieuXuat', 'loHang', 'pxId', 'lhId'));
    }

    public function update(Request $request, $pxId, $lhId)
    {
        $validated = $request->validate([
            'SoLuong' => 'required|integer|min:1',
            'DonViTinh' => 'required|string|max:50',
        ], [
            'SoLuong.required' => 'Vui lòng nhập số lượng.',
            'SoLuong.integer' => 'Số lượng phải là số nguyên.',
            'SoLuong.min' => 'Số lượng phải lớn hơn 0.',
            'DonViTinh.required' => 'Vui lòng nhập đơn vị tính.',
            'DonViTinh.max' => 'Đơn vị tính không được quá 50 ký tự.',
        ]);

        $chiTiet = DB::table('chi_tiet_px')
            ->where('PX_id', $pxId)
            ->where('LH_id', $lhId)
            ->first();

        if (!$chiTiet) {
            return redirect()->route('kho.chitietpx.index', ['px_id' => $pxId])
                ->with('error', 'Không tìm thấy chi tiết phiếu xuất.');
        }

        // Lấy thông tin lô hàng
        $loHang = DB::table('lo_hang')->where('id', $lhId)->first();

        // Tính số lượng thay đổi
        $soLuongThayDoi = $validated['SoLuong'] - $chiTiet->SoLuong;

        // Kiểm tra số lượng tồn kho
        if ($soLuongThayDoi > 0 && $loHang->SoLuongTon < $soLuongThayDoi) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Số lượng tồn kho không đủ. Còn lại: ' . $loHang->SoLuongTon);
        }

        DB::beginTransaction();
        try {
            // Cập nhật chi tiết phiếu xuất
            DB::table('chi_tiet_px')
                ->where('PX_id', $pxId)
                ->where('LH_id', $lhId)
                ->update([
                    'SoLuong' => $validated['SoLuong'],
                    'DonViTinh' => $validated['DonViTinh'],
                ]);

            // Cập nhật số lượng tồn kho
            if ($soLuongThayDoi != 0) {
                DB::table('lo_hang')
                    ->where('id', $lhId)
                    ->decrement('SoLuongTon', $soLuongThayDoi);

                // Cập nhật trạng thái lô hàng
                $loHangMoi = DB::table('lo_hang')->where('id', $lhId)->first();
                if ($loHangMoi->SoLuongTon == 0) {
                    DB::table('lo_hang')
                        ->where('id', $lhId)
                        ->update(['TrangThai' => 'Hết hàng']);
                } elseif ($loHangMoi->SoLuongTon > 0 && $loHangMoi->TrangThai == 'Hết hàng') {
                    DB::table('lo_hang')
                        ->where('id', $lhId)
                        ->update(['TrangThai' => 'Còn hàng']);
                }
            }

            DB::commit();

            return redirect()->route('kho.chitietpx.index', ['px_id' => $pxId])
                ->with('success', 'Đã cập nhật chi tiết phiếu xuất thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function destroy($pxId, $lhId)
    {
        $chiTiet = DB::table('chi_tiet_px')
            ->where('PX_id', $pxId)
            ->where('LH_id', $lhId)
            ->first();

        if (!$chiTiet) {
            return redirect()->route('kho.chitietpx.index', ['px_id' => $pxId])
                ->with('error', 'Không tìm thấy chi tiết phiếu xuất.');
        }

        DB::beginTransaction();
        try {
            // Hoàn trả số lượng về kho
            DB::table('lo_hang')
                ->where('id', $lhId)
                ->increment('SoLuongTon', $chiTiet->SoLuong);

            // Cập nhật trạng thái lô hàng
            $loHang = DB::table('lo_hang')->where('id', $lhId)->first();
            if ($loHang->SoLuongTon > 0 && $loHang->TrangThai == 'Hết hàng') {
                DB::table('lo_hang')
                    ->where('id', $lhId)
                    ->update(['TrangThai' => 'Còn hàng']);
            }

            // Xóa chi tiết phiếu xuất
            DB::table('chi_tiet_px')
                ->where('PX_id', $pxId)
                ->where('LH_id', $lhId)
                ->delete();

            DB::commit();

            return redirect()->route('kho.chitietpx.index', ['px_id' => $pxId])
                ->with('success', 'Đã xóa chi tiết phiếu xuất thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('kho.chitietpx.index', ['px_id' => $pxId])
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}
