<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoaiNongSan;
use Illuminate\Http\Request;

class LoaiNongSanController extends Controller
{
    public function index()
    {
        $loaiNongSans = LoaiNongSan::paginate(15);
        return view('admin.loainongsan.index', compact('loaiNongSans'));
    }

    public function create()
    {
        return view('admin.loainongsan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Ten' => 'required|string|max:100|unique:loai_nong_san,Ten'
        ], [
            'Ten.required' => 'Tên loại nông sản không được để trống',
            'Ten.unique' => 'Loại nông sản này đã tồn tại'
        ]);

        LoaiNongSan::create($request->all());

        return redirect()->route('admin.loainongsan.index')
            ->with('success', 'Thêm loại nông sản thành công');
    }

    public function edit($id)
    {
        $loaiNongSan = LoaiNongSan::findOrFail($id);
        return view('admin.loainongsan.edit', compact('loaiNongSan'));
    }

    public function update(Request $request, $id)
    {
        $loaiNongSan = LoaiNongSan::findOrFail($id);
        
        $request->validate([
            'Ten' => 'required|string|max:100|unique:loai_nong_san,Ten,' . $loaiNongSan->id . ',id'
        ], [
            'Ten.required' => 'Tên loại nông sản không được để trống',
            'Ten.unique' => 'Loại nông sản này đã tồn tại'
        ]);

        $loaiNongSan->update($request->all());

        return redirect()->route('admin.loainongsan.index')
            ->with('success', 'Cập nhật loại nông sản thành công');
    }

    public function destroy($id)
    {
        $loaiNongSan = LoaiNongSan::findOrFail($id);
        $loaiNongSan->delete();

        return redirect()->route('admin.loainongsan.index')
            ->with('success', 'Xóa loại nông sản thành công');
    }
}
