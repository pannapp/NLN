<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonGia;
use App\Models\Ngay;
use App\Models\NongSan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonGiaController extends Controller
{
    public function index()
    {
        // Lấy đơn giá mới nhất của mỗi nông sản
        $donGias = DonGia::select('don_gia.*')
            ->join(DB::raw('(SELECT NS_id, MAX(Ngay) as MaxNgay FROM don_gia GROUP BY NS_id) as latest'), function($join) {
                $join->on('don_gia.NS_id', '=', 'latest.NS_id')
                     ->on('don_gia.Ngay', '=', 'latest.MaxNgay');
            })
            ->with('nongSan')
            ->paginate(15);
        
        return view('admin.dongia.index', compact('donGias'));
    }

    public function create()
    {
        $nongSans = NongSan::all();
        return view('admin.dongia.create', compact('nongSans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NS_id' => 'required|exists:nong_san,id',
            'DonGiaThuMua' => 'required|numeric|min:0',
            'DonGiaBan' => 'required|numeric|min:0|gte:DonGiaThuMua',
        ], [
            'NS_id.required' => 'Vui lòng chọn nông sản',
            'DonGiaThuMua.required' => 'Giá thu mua không được để trống',
            'DonGiaBan.required' => 'Giá bán không được để trống',
            'DonGiaBan.gte' => 'Giá bán phải lớn hơn hoặc bằng giá thu mua',
        ]);

        // Tạo thời điểm hiện tại (datetime đầy đủ để tránh trùng primary key)
        $ngayHienTai = now();
        
        // Thêm vào bảng ngay
        Ngay::create(['Ngay' => $ngayHienTai]);
        
        // Thêm vào bảng don_gia
        DonGia::create([
            'Ngay' => $ngayHienTai,
            'NS_id' => $request->NS_id,
            'DonGiaThuMua' => $request->DonGiaThuMua,
            'DonGiaBan' => $request->DonGiaBan,
        ]);

        return redirect()->route('admin.dongia.index')
            ->with('success', 'Cập nhật đơn giá thành công');
    }
}
