<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonDatHang;
use App\Models\TrangThai;
use Illuminate\Http\Request;

class DonDatHangController extends Controller
{
    public function index()
    {
        $donHangs = \DB::table('don_dat_hang as dh')
            ->join('khach_hang as kh', 'dh.KH_id', '=', 'kh.id')
            ->join('trang_thai as tt', 'dh.TT_id', '=', 'tt.id')
            ->select(
                'dh.id',
                'dh.NgayDat',
                'dh.NgayGiao',
                'dh.TongTien',
                'dh.DiaChi',
                'dh.TinhThanh',
                'dh.TT_id',
                'kh.Ten as TenKhachHang',
                'tt.Ten as TrangThai'
            )
            ->orderBy('dh.NgayDat', 'desc')
            ->paginate(15);
        
        $trangThaiList = \DB::table('trang_thai')->get();
        
        return view('admin.dondathang.index', compact('donHangs', 'trangThaiList'));
    }

    public function show($id)
    {
        $donHang = DonDatHang::with(['khachHang', 'trangThai', 'chiTietDonHangs.nongSan'])->findOrFail($id);
        return view('admin.dondathang.show', compact('donHang'));
    }

    public function pending()
    {
        // Trạng thái: Chờ
        $trangThaiId = \DB::table('trang_thai')->where('Ten', 'Chờ')->value('id');
        $donHangs = DonDatHang::with(['khachHang', 'trangThai'])
            ->where('TT_id', $trangThaiId)
            ->orderBy('NgayDat', 'desc')
            ->paginate(15);
        $trangThaiTitle = 'Chờ';
        return view('admin.dondathang.index', compact('donHangs', 'trangThaiTitle'));
    }

    public function shipping()
    {
        // Trạng thái: Đang Giao
        $trangThaiId = \DB::table('trang_thai')->where('Ten', 'Đang Giao')->value('id');
        $donHangs = DonDatHang::with(['khachHang', 'trangThai'])
            ->where('TT_id', $trangThaiId)
            ->orderBy('NgayDat', 'desc')
            ->paginate(15);
        $trangThaiTitle = 'Đang giao';
        return view('admin.dondathang.index', compact('donHangs', 'trangThaiTitle'));
    }

    public function completed()
    {
        // Trạng thái: Thành công
        $trangThaiId = \DB::table('trang_thai')->where('Ten', 'Thành công')->value('id');
        $donHangs = DonDatHang::with(['khachHang', 'trangThai'])
            ->where('TT_id', $trangThaiId)
            ->orderBy('NgayDat', 'desc')
            ->paginate(15);
        $trangThaiTitle = 'Thành công';
        return view('admin.dondathang.index', compact('donHangs', 'trangThaiTitle'));
    }

    public function cancelled()
    {
        // Trạng thái: Hủy
        $trangThaiId = \DB::table('trang_thai')->where('Ten', 'Hủy')->value('id');
        $donHangs = DonDatHang::with(['khachHang', 'trangThai'])
            ->where('TT_id', $trangThaiId)
            ->orderBy('NgayDat', 'desc')
            ->paginate(15);
        $trangThaiTitle = 'Đã hủy';
        return view('admin.dondathang.index', compact('donHangs', 'trangThaiTitle'));
    }
    
    public function confirmed()
    {
        // Redirect đến shipping vì không còn trạng thái confirmed
        return redirect()->route('admin.dondathang.shipping');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'TT_id' => 'required|exists:trang_thai,id'
        ]);

        \DB::table('don_dat_hang')
            ->where('id', $id)
            ->update(['TT_id' => $request->TT_id]);

        return redirect()->back()->with('success', 'Cập nhật trạng thái đơn hàng thành công');
    }
}
