<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NongSan;
use App\Models\LoaiNongSan;
use App\Models\DonViTinh;
use App\Models\NongDan;
use Illuminate\Http\Request;

class NongSanController extends Controller
{
    public function index()
    {
        $nongSans = NongSan::with(['loaiNongSan'])->paginate(15);
        return view('admin.nongsan.index', compact('nongSans'));
    }

    public function create()
    {
        $loaiNongSans = LoaiNongSan::all();
        return view('admin.nongsan.create', compact('loaiNongSans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Ten' => 'required|string|max:100',
            'LNS_id' => 'required|exists:loai_nong_san,id',
            'Anh' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'SoLuongTon' => 'nullable|numeric|min:0',
            'SoLuongUocTinh' => 'nullable|numeric|min:0',
            'DinhLuong' => 'nullable|numeric|min:0'
        ], [
            'Ten.required' => 'Tên nông sản không được để trống',
            'LNS_id.required' => 'Vui lòng chọn loại nông sản',
            'Anh.image' => 'Ảnh phải là file hình ảnh',
            'Anh.max' => 'Ảnh không được vượt quá 2MB'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('Anh')) {
            $image = $request->file('Anh');
            $imageName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME) . '_' . time() . '_' . rand(1000, 9999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $data['Anh'] = 'uploads/' . $imageName;
        }

        NongSan::create($data);

        return redirect()->route('admin.nongsan.index')
            ->with('success', 'Thêm nông sản thành công');
    }

    public function edit($id)
    {
        $nongSan = NongSan::findOrFail($id);
        $loaiNongSans = LoaiNongSan::all();
        return view('admin.nongsan.edit', compact('nongSan', 'loaiNongSans'));
    }

    public function update(Request $request, $id)
    {
        $nongSan = NongSan::findOrFail($id);
        
        $request->validate([
            'Ten' => 'required|string|max:100',
            'LNS_id' => 'required|exists:loai_nong_san,id',
            'Anh' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'SoLuongTon' => 'nullable|numeric|min:0',
            'SoLuongUocTinh' => 'nullable|numeric|min:0',
            'DinhLuong' => 'nullable|numeric|min:0'
        ], [
            'Ten.required' => 'Tên nông sản không được để trống',
            'LNS_id.required' => 'Vui lòng chọn loại nông sản',
            'Anh.image' => 'Ảnh phải là file hình ảnh',
            'Anh.max' => 'Ảnh không được vượt quá 2MB'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('Anh')) {
            // Xóa ảnh cũ
            if ($nongSan->Anh && file_exists(public_path($nongSan->Anh))) {
                unlink(public_path($nongSan->Anh));
            }
            
            $image = $request->file('Anh');
            $imageName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME) . '_' . time() . '_' . rand(1000, 9999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $data['Anh'] = 'uploads/' . $imageName;
        }

        $nongSan->update($data);

        return redirect()->route('admin.nongsan.index')
            ->with('success', 'Cập nhật nông sản thành công');
    }

    public function destroy($id)
    {
        $nongSan = NongSan::findOrFail($id);
        
        // Xóa ảnh nếu có
        if ($nongSan->Anh && file_exists(public_path($nongSan->Anh))) {
            unlink(public_path($nongSan->Anh));
        }
        
        $nongSan->delete();

        return redirect()->route('admin.nongsan.index')
            ->with('success', 'Xóa nông sản thành công');
    }
}
