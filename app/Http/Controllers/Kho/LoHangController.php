<?php

namespace App\Http\Controllers\Kho;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class LoHangController extends Controller
{
    public function index()
    {
        $loHang = DB::table('lo_hang as lh')
            ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->join('kho as k', 'pn.K_id', '=', 'k.id')
            ->select(
                'lh.id',
                'lh.SoLuongTon',
                'lh.DinhLuong',
                'lh.HSD',
                'lh.NgaySX',
                'lh.QR',
                'ns.Ten as TenNongSan',
                'k.Ten as TenKho',
                'pn.id as PhieuNhapId'
            )
            ->orderBy('lh.id', 'desc')
            ->get();
        
        return view('kho.lohang.index', compact('loHang'));
    }
    
    public function create()
    {
        // Lấy danh sách phiếu nhập để chọn
        $phieuNhap = DB::table('phieu_nhap as pn')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->select('pn.id', 'ns.Ten as TenNongSan', 'pn.Ngay')
            ->orderBy('pn.id', 'desc')
            ->get();
        
        // Lấy danh sách đơn vị tính
        $donViTinh = DB::table('don_vi_tinh')->get();
        
        return view('kho.lohang.create', compact('phieuNhap', 'donViTinh'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'PN_id' => 'required|exists:phieu_nhap,id',
            'DV_id' => 'required|exists:don_vi_tinh,id',
            'NgaySX' => 'required|date',
            'HSD' => 'required|date',
            'SoLuong' => 'required|integer|min:0',
            'SoLuongTon' => 'required|integer|min:0|lte:SoLuong',
            'DinhLuong' => 'required|numeric|min:0',
            'TrangThai' => 'required|string|max:50'
        ], [
            'SoLuongTon.lte' => 'Số lượng tồn phải nhỏ hưn hoặc bằng số lượng.'
        ]);
        
        // Lấy thông tin nông dân từ phiếu nhập
        $thongTinLoHang = DB::table('phieu_nhap as pn')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->join('nong_dan as nd', 'nk.ND_id', '=', 'nd.id')
            ->join('kho as k', 'pn.K_id', '=', 'k.id')
            ->where('pn.id', $request->PN_id)
            ->select(
                'ns.Ten as TenNongSan',
                'nd.Ten as TenNongDan',
                'nd.SDT',
                'nd.DiaChi',
                'nd.Email',
                'k.Ten as TenKho'
            )
            ->first();
        
        // Tạo ID lô hàng mới
        $loHangId = DB::table('lo_hang')->max('id') + 1;
        
        // Tạo nội dung QR code
        $qrContent = "Mã lô hàng: LH-" . str_pad($loHangId, 5, '0', STR_PAD_LEFT) . "\n";
        $qrContent .= "Nông sản: " . $thongTinLoHang->TenNongSan . "\n";
        $qrContent .= "Nông dân: " . $thongTinLoHang->TenNongDan . "\n";
        $qrContent .= "Số điện thoại: " . $thongTinLoHang->SDT . "\n";
        $qrContent .= "Email: " . $thongTinLoHang->Email . "\n";
        $qrContent .= "Địa chỉ: " . $thongTinLoHang->DiaChi . "\n";
        $qrContent .= "Kho: " . $thongTinLoHang->TenKho . "\n";
        $qrContent .= "Số lượng: " . $request->SoLuong . "\n";
        $qrContent .= "Ngày sản xuất: " . date('d/m/Y', strtotime($request->NgaySX)) . "\n";
        $qrContent .= "Hạn sử dụng: " . date('d/m/Y', strtotime($request->HSD));
        
        // Tạo QR code với encoding UTF-8
        $renderer = new ImageRenderer(
            new RendererStyle(400),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        
        // Sử dụng encoding BYTE mode để hỗ trợ tiếng Việt
        $qrCodeSvg = $writer->writeString(
            $qrContent,
            'UTF-8'
        );
        
        // Lưu QR code vào file
        $qrFileName = 'qr_lohang_' . $loHangId . '_' . time() . '.svg';
        $qrFilePath = public_path('uploads/qrcodes/' . $qrFileName);
        file_put_contents($qrFilePath, $qrCodeSvg);
        
        // Lưu lô hàng vào database
        DB::table('lo_hang')->insert([
            'PN_id' => $request->PN_id,
            'DV_id' => $request->DV_id,
            'NgaySX' => $request->NgaySX,
            'HSD' => $request->HSD,
            'SoLuong' => $request->SoLuong,
            'SoLuongTon' => $request->SoLuongTon,
            'DinhLuong' => $request->DinhLuong,
            'TrangThai' => $request->TrangThai,
            'QR' => 'uploads/qrcodes/' . $qrFileName
        ]);
        
        return redirect()->route('kho.lohang.index')
            ->with('success', 'Thêm lô hàng thành công!');
    }
    
    public function edit($id)
    {
        $loHang = DB::table('lo_hang')->where('id', $id)->first();
        
        if (!$loHang) {
            return redirect()->route('kho.lohang.index')
                ->with('error', 'Không tìm thấy lô hàng!');
        }
        
        $phieuNhap = DB::table('phieu_nhap as pn')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->select('pn.id', 'ns.Ten as TenNongSan', 'pn.Ngay')
            ->orderBy('pn.id', 'desc')
            ->get();
        
        // Lấy danh sách đơn vị tính
        $donViTinh = DB::table('don_vi_tinh')->get();
        
        return view('kho.lohang.edit', compact('loHang', 'phieuNhap', 'donViTinh'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'PN_id' => 'required|exists:phieu_nhap,id',
            'DV_id' => 'required|exists:don_vi_tinh,id',
            'NgaySX' => 'required|date',
            'HSD' => 'required|date',
            'SoLuong' => 'required|integer|min:0',
            'SoLuongTon' => 'required|integer|min:0|lte:SoLuong',
            'DinhLuong' => 'required|numeric|min:0',
            'TrangThai' => 'required|string|max:50'
        ], [
            'SoLuongTon.lte' => 'Số lượng tồn phải nhỏ hưn hoặc bằng số lượng.'
        ]);
        
        DB::table('lo_hang')
            ->where('id', $id)
            ->update([
                'PN_id' => $request->PN_id,
                'DV_id' => $request->DV_id,
                'NgaySX' => $request->NgaySX,
                'HSD' => $request->HSD,
                'SoLuong' => $request->SoLuong,
                'SoLuongTon' => $request->SoLuongTon,
                'DinhLuong' => $request->DinhLuong,
                'TrangThai' => $request->TrangThai
            ]);
        
        return redirect()->route('kho.lohang.index')
            ->with('success', 'Cập nhật lô hàng thành công!');
    }
    
    public function destroy($id)
    {
        DB::table('lo_hang')->where('id', $id)->delete();
        
        return redirect()->route('kho.lohang.index')
            ->with('success', 'Xóa lô hàng thành công!');
    }
    
    public function canhBao()
    {
        // Tìm các lô hàng có hạn sử dụng còn 3 ngày và số lượng tồn > 0
        $loHangCanhBao = DB::table('lo_hang as lh')
            ->join('phieu_nhap as pn', 'lh.PN_id', '=', 'pn.id')
            ->join('nhat_ky_nong_san as nk', 'pn.NKNS_id', '=', 'nk.id')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->join('don_vi_tinh as dvt', 'lh.DV_id', '=', 'dvt.id')
            ->join('kho as k', 'pn.K_id', '=', 'k.id')
            ->where('lh.SoLuongTon', '>', 0)
            ->whereDate('lh.HSD', '<=', Carbon::now()->addDays(3))
            ->whereDate('lh.HSD', '>=', Carbon::now())
            ->select(
                'lh.id',
                'ns.Ten as TenNongSan',
                'k.Ten as TenKho',
                'lh.SoLuongTon',
                'lh.DinhLuong',
                'dvt.Ten as DonViTinh',
                'lh.HSD',
                'lh.NgaySX',
                DB::raw('DATEDIFF(lh.HSD, CURDATE()) as SoNgayConLai')
            )
            ->orderBy('lh.HSD')
            ->get();
        
        return view('kho.lohang.canhbao', compact('loHangCanhBao'));
    }
}
