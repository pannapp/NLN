<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TaiKhoanController extends Controller
{
    public function index()
    {
        $taiKhoans = TaiKhoan::with('vaiTro')->paginate(15);
        return view('admin.taikhoan.index', compact('taiKhoans'));
    }

    public function create()
    {
        $vaiTros = VaiTro::all();
        return view('admin.taikhoan.create', compact('vaiTros'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Ten' => 'required|string|max:20|unique:tai_khoan,Ten',
            'MatKhau' => 'required|string|min:6|confirmed',
            'VT_id' => 'required|exists:vai_tro,id',
            'Anh' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'Ten.required' => 'Tên tài khoản không được để trống',
            'Ten.unique' => 'Tên tài khoản đã tồn tại',
            'MatKhau.required' => 'Mật khẩu không được để trống',
            'MatKhau.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
            'MatKhau.confirmed' => 'Xác nhận mật khẩu không khớp',
            'VT_id.required' => 'Vui lòng chọn vai trò',
            'Anh.image' => 'File phải là ảnh',
            'Anh.mimes' => 'Ảnh phải có định dạng: jpeg, png, jpg, gif',
            'Anh.max' => 'Ảnh không được vượt quá 2MB'
        ]);

        $data = [
            'Ten' => $request->Ten,
            'MatKhau' => Hash::make($request->MatKhau),
            'VT_id' => $request->VT_id
        ];

        // Xử lý upload ảnh
        if ($request->hasFile('Anh')) {
            $file = $request->file('Anh');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $filename = $originalName . '_' . time() . rand(1000, 9999) . '.' . $extension;
            $file->move(public_path('uploads'), $filename);
            $data['Anh'] = 'uploads/' . $filename;
        }

        TaiKhoan::create($data);

        return redirect()->route('admin.taikhoan.index')
            ->with('success', 'Thêm tài khoản thành công');
    }

    public function edit($id)
    {
        $taiKhoan = TaiKhoan::findOrFail($id);
        $vaiTros = VaiTro::all();
        return view('admin.taikhoan.edit', compact('taiKhoan', 'vaiTros'));
    }

    public function update(Request $request, $id)
    {
        $taiKhoan = TaiKhoan::findOrFail($id);
        
        $rules = [
            'VT_id' => 'required|exists:vai_tro,id',
            'Anh' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];
        
        if ($request->filled('MatKhau')) {
            $rules['MatKhau'] = 'string|min:6|confirmed';
        }
        
        $request->validate($rules, [
            'MatKhau.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
            'MatKhau.confirmed' => 'Xác nhận mật khẩu không khớp',
            'VT_id.required' => 'Vui lòng chọn vai trò',
            'Anh.image' => 'File phải là ảnh',
            'Anh.mimes' => 'Ảnh phải có định dạng: jpeg, png, jpg, gif',
            'Anh.max' => 'Ảnh không được vượt quá 2MB'
        ]);

        $data = ['VT_id' => $request->VT_id];
        
        if ($request->filled('MatKhau')) {
            $data['MatKhau'] = Hash::make($request->MatKhau);
        }

        // Xử lý upload ảnh mới
        if ($request->hasFile('Anh')) {
            // Xóa ảnh cũ nếu có
            if ($taiKhoan->Anh && file_exists(public_path($taiKhoan->Anh))) {
                unlink(public_path($taiKhoan->Anh));
            }

            // Upload ảnh mới với tên unique
            $file = $request->file('Anh');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $filename = $originalName . '_' . time() . rand(1000, 9999) . '.' . $extension;
            $file->move(public_path('uploads'), $filename);
            $data['Anh'] = 'uploads/' . $filename;
        }
        
        $taiKhoan->update($data);

        return redirect()->route('admin.taikhoan.index')
            ->with('success', 'Cập nhật tài khoản thành công');
    }

    public function destroy($id)
    {
        $taiKhoan = TaiKhoan::findOrFail($id);
        
        // Không cho xóa tài khoản admin đang đăng nhập
        if ($taiKhoan->Ten === auth()->user()->Ten) {
            return back()->with('error', 'Không thể xóa tài khoản đang đăng nhập');
        }

        // Xóa ảnh nếu có
        if ($taiKhoan->Anh && file_exists(public_path($taiKhoan->Anh))) {
            unlink(public_path($taiKhoan->Anh));
        }
        
        $taiKhoan->delete();

        return redirect()->route('admin.taikhoan.index')
            ->with('success', 'Xóa tài khoản thành công');
    }
}
