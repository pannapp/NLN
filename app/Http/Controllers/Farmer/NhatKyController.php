<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\NhatKyNongSan;
use App\Models\NongSan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NhatKyController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $nongDan = $user->nongDan;
        
        if (!$nongDan) {
            return redirect()->route('login')->with('error', 'Không tìm thấy thông tin nông dân.');
        }
        
        $nhatKy = NhatKyNongSan::where('ND_id', $nongDan->id)
            ->with('nongSan.loaiNongSan')
            ->orderBy('NgayBatDau', 'desc')
            ->get();
        
        return view('farmer.nhatky.index', compact('nhatKy'));
    }
    
    public function create()
    {
        $nongSan = NongSan::with('loaiNongSan')->orderBy('Ten')->get();
        return view('farmer.nhatky.create', compact('nongSan'));
    }
    
    public function store(Request $request)
    {
        $user = Auth::user();
        $nongDan = $user->nongDan;
        
        if (!$nongDan) {
            return redirect()->route('login')->with('error', 'Không tìm thấy thông tin nông dân.');
        }
        
        $validated = $request->validate([
            'NS_id' => 'required|exists:nong_san,id',
            'NgayBatDau' => 'required|date',
            'NgayThuHoach' => 'nullable|date|after_or_equal:NgayBatDau',
            'UocLuongSoLuong' => 'nullable|integer|min:0',
            'SoLuongThucTe' => 'nullable|integer|min:0',
            'DienTichThuHoach' => 'nullable|numeric|min:0',
            'GhiChu' => 'nullable|string|max:255'
        ], [
            'NS_id.required' => 'Vui lòng chọn nông sản.',
            'NS_id.exists' => 'Nông sản không hợp lệ.',
            'NgayBatDau.required' => 'Vui lòng nhập ngày bắt đầu.',
            'NgayBatDau.date' => 'Ngày bắt đầu không hợp lệ.',
            'NgayThuHoach.date' => 'Ngày thu hoạch không hợp lệ.',
            'NgayThuHoach.after_or_equal' => 'Ngày thu hoạch phải sau hoặc bằng ngày bắt đầu.',
            'UocLuongSoLuong.integer' => 'Ước lượng số lượng phải là số nguyên.',
            'UocLuongSoLuong.min' => 'Ước lượng số lượng phải lớn hơn hoặc bằng 0.',
            'SoLuongThucTe.integer' => 'Số lượng thực tế phải là số nguyên.',
            'SoLuongThucTe.min' => 'Số lượng thực tế phải lớn hơn hoặc bằng 0.',
            'DienTichThuHoach.numeric' => 'Diện tích thu hoạch phải là số.',
            'DienTichThuHoach.min' => 'Diện tích thu hoạch phải lớn hơn hoặc bằng 0.',
            'GhiChu.max' => 'Ghi chú không được vượt quá 255 ký tự.'
        ]);
        
        NhatKyNongSan::create([
            'ND_id' => $nongDan->id,
            'NS_id' => $validated['NS_id'],
            'NgayBatDau' => $validated['NgayBatDau'],
            'NgayThuHoach' => $validated['NgayThuHoach'],
            'UocLuongSoLuong' => $validated['UocLuongSoLuong'],
            'SoLuongThucTe' => $validated['SoLuongThucTe'],
            'DienTichThuHoach' => $validated['DienTichThuHoach'],
            'GhiChu' => $validated['GhiChu']
        ]);
        
        return redirect()->route('farmer.nhatky.index')->with('success', 'Thêm nhật ký thành công!');
    }
    
    public function edit($id)
    {
        $user = Auth::user();
        $nongDan = $user->nongDan;
        
        if (!$nongDan) {
            return redirect()->route('login')->with('error', 'Không tìm thấy thông tin nông dân.');
        }
        
        $nhatKy = NhatKyNongSan::where('ND_id', $nongDan->id)->findOrFail($id);
        $nongSan = NongSan::with('loaiNongSan')->orderBy('Ten')->get();
        
        return view('farmer.nhatky.edit', compact('nhatKy', 'nongSan'));
    }
    
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $nongDan = $user->nongDan;
        
        if (!$nongDan) {
            return redirect()->route('login')->with('error', 'Không tìm thấy thông tin nông dân.');
        }
        
        $nhatKy = NhatKyNongSan::where('ND_id', $nongDan->id)->findOrFail($id);
        
        $validated = $request->validate([
            'NS_id' => 'required|exists:nong_san,id',
            'NgayBatDau' => 'required|date',
            'NgayThuHoach' => 'nullable|date|after_or_equal:NgayBatDau',
            'UocLuongSoLuong' => 'nullable|integer|min:0',
            'SoLuongThucTe' => 'nullable|integer|min:0',
            'DienTichThuHoach' => 'nullable|numeric|min:0',
            'GhiChu' => 'nullable|string|max:255'
        ], [
            'NS_id.required' => 'Vui lòng chọn nông sản.',
            'NS_id.exists' => 'Nông sản không hợp lệ.',
            'NgayBatDau.required' => 'Vui lòng nhập ngày bắt đầu.',
            'NgayBatDau.date' => 'Ngày bắt đầu không hợp lệ.',
            'NgayThuHoach.date' => 'Ngày thu hoạch không hợp lệ.',
            'NgayThuHoach.after_or_equal' => 'Ngày thu hoạch phải sau hoặc bằng ngày bắt đầu.',
            'UocLuongSoLuong.integer' => 'Ước lượng số lượng phải là số nguyên.',
            'UocLuongSoLuong.min' => 'Ước lượng số lượng phải lớn hơn hoặc bằng 0.',
            'SoLuongThucTe.integer' => 'Số lượng thực tế phải là số nguyên.',
            'SoLuongThucTe.min' => 'Số lượng thực tế phải lớn hơn hoặc bằng 0.',
            'DienTichThuHoach.numeric' => 'Diện tích thu hoạch phải là số.',
            'DienTichThuHoach.min' => 'Diện tích thu hoạch phải lớn hơn hoặc bằng 0.',
            'GhiChu.max' => 'Ghi chú không được vượt quá 255 ký tự.'
        ]);
        
        $nhatKy->update($validated);
        
        return redirect()->route('farmer.nhatky.index')->with('success', 'Cập nhật nhật ký thành công!');
    }
    
    public function destroy($id)
    {
        $user = Auth::user();
        $nongDan = $user->nongDan;
        
        if (!$nongDan) {
            return redirect()->route('login')->with('error', 'Không tìm thấy thông tin nông dân.');
        }
        
        $nhatKy = NhatKyNongSan::where('ND_id', $nongDan->id)->findOrFail($id);
        $nhatKy->delete();
        
        return redirect()->route('farmer.nhatky.index')->with('success', 'Xóa nhật ký thành công!');
    }
}
