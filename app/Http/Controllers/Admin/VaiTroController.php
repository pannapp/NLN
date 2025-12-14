<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VaiTro;
use Illuminate\Http\Request;

class VaiTroController extends Controller
{
    public function index()
    {
        $vaiTros = VaiTro::paginate(15);
        return view('admin.vaitro.index', compact('vaiTros'));
    }

    public function create()
    {
        return view('admin.vaitro.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Ten' => 'required|string|max:50|unique:vai_tro,Ten'
        ], [
            'Ten.required' => 'Tên vai trò không được để trống',
            'Ten.unique' => 'Tên vai trò đã tồn tại',
            'Ten.max' => 'Tên vai trò không được vượt quá 50 ký tự'
        ]);

        VaiTro::create([
            'Ten' => $request->Ten
        ]);

        return redirect()->route('admin.vaitro.index')
            ->with('success', 'Thêm vai trò thành công');
    }

    public function edit($id)
    {
        $vaiTro = VaiTro::findOrFail($id);
        return view('admin.vaitro.edit', compact('vaiTro'));
    }

    public function update(Request $request, $id)
    {
        $vaiTro = VaiTro::findOrFail($id);
        
        $request->validate([
            'Ten' => 'required|string|max:50|unique:vai_tro,Ten,' . $id
        ], [
            'Ten.required' => 'Tên vai trò không được để trống',
            'Ten.unique' => 'Tên vai trò đã tồn tại',
            'Ten.max' => 'Tên vai trò không được vượt quá 50 ký tự'
        ]);

        $vaiTro->update([
            'Ten' => $request->Ten
        ]);

        return redirect()->route('admin.vaitro.index')
            ->with('success', 'Cập nhật vai trò thành công');
    }

    public function destroy($id)
    {
        $vaiTro = VaiTro::findOrFail($id);
        
        // Kiểm tra xem vai trò có đang được sử dụng không
        if ($vaiTro->taiKhoans()->count() > 0) {
            return back()->with('error', 'Không thể xóa vai trò đang được sử dụng');
        }
        
        $vaiTro->delete();

        return redirect()->route('admin.vaitro.index')
            ->with('success', 'Xóa vai trò thành công');
    }
}
