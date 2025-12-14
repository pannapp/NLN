<?php

namespace App\Http\Controllers\Kho;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class NhatKyNongSanController extends Controller
{
    public function index(Request $request)
    {
        // Lấy nhật ký nông sản sao cho ngày thu hoạch trừ 2 ngày là ngày hiện tại
        $ngayHienTai = Carbon::now()->toDateString();
        $ngaySau2Ngay = Carbon::now()->addDays(2)->toDateString();
        
        $query = DB::table('nhat_ky_nong_san as nk')
            ->join('nong_dan as nd', 'nk.ND_id', '=', 'nd.id')
            ->join('tai_khoan as tk', 'nd.Ten_TK', '=', 'tk.Ten')
            ->join('nong_san as ns', 'nk.NS_id', '=', 'ns.id')
            ->whereDate('nk.NgayThuHoach', '>=', $ngayHienTai)
            ->whereDate('nk.NgayThuHoach', '<=', $ngaySau2Ngay)
            ->select(
                'nk.id',
                'nk.NgayBatDau',
                'nk.NgayThuHoach',
                'nk.UocLuongSoLuong',
                'nk.SoLuongThucTe',
                'nk.DienTichThuHoach',
                'nk.GhiChu',
                'nd.Ten as TenNongDan',
                'ns.Ten as TenNongSan',
                DB::raw('DATEDIFF(nk.NgayThuHoach, CURDATE()) as SoNgayConLai')
            );
        
        // Tìm kiếm theo ID
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nk.id', 'like', '%' . $search . '%');
        }
        
        $nhatKy = $query->orderBy('nk.NgayThuHoach')->get();
        
        return view('kho.nhatky.index', compact('nhatKy'));
    }
}
