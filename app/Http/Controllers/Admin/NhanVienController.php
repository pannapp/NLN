<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NhanVien;
use App\Models\TaiKhoan;
use Illuminate\Http\Request;

class NhanVienController extends Controller
{
    public function index()
    {
        $nhanViens = NhanVien::with('taiKhoan')->paginate(15);
        return view('admin.nhanvien.index', compact('nhanViens'));
    }

    public function create()
    {
        // Lấy tài khoản có vai trò "Nhân viên kho" và chưa được gán cho nhân viên nào
        $usedAccounts = NhanVien::pluck('Ten_TK')->toArray();
        $taiKhoans = TaiKhoan::whereHas('vaiTro', function($query) {
            $query->where('Ten', 'Nhân viên kho');
        })->whereNotIn('Ten', $usedAccounts)->get();
        
        return view('admin.nhanvien.create', compact('taiKhoans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Ten_TK' => 'required|exists:tai_khoan,Ten',
            'Ten' => 'required|string|max:100',
            'CCCD' => 'required|string|size:12|regex:/^[0-9]{12}$/',
            'NgaySinh' => 'required|date|before_or_equal:today',
            'SDT' => 'required|string|size:10|regex:/^[0-9]{10}$/',
            'Email' => 'required|email|max:100',
            'DiaChi' => 'required|string|max:255',
        ], [
            'CCCD.size' => 'CCCD phải là 12 số',
            'CCCD.regex' => 'CCCD chỉ được chứa số',
            'NgaySinh.before_or_equal' => 'Ngày sinh không được là ngày tương lai',
            'SDT.size' => 'Số điện thoại phải là 10 số',
            'SDT.regex' => 'Số điện thoại chỉ được chứa số',
        ]);

        NhanVien::create($request->all());

        return redirect()->route('admin.nhanvien.index')
            ->with('success', 'Thêm nhân viên thành công');
    }

    public function edit($id)
    {
        $nhanVien = NhanVien::findOrFail($id);
        
        // Lấy tài khoản có vai trò "Nhân viên kho" và chưa được gán (hoặc đang dùng cho nhân viên này)
        $usedAccounts = NhanVien::where('Ten_TK', '!=', $nhanVien->Ten_TK)->pluck('Ten_TK')->toArray();
        $taiKhoans = TaiKhoan::whereHas('vaiTro', function($query) {
            $query->where('Ten', 'Nhân viên kho');
        })->whereNotIn('Ten', $usedAccounts)->get();
        
        return view('admin.nhanvien.edit', compact('nhanVien', 'taiKhoans'));
    }

    public function update(Request $request, $id)
    {
        $nhanVien = NhanVien::findOrFail($id);
        
        $request->validate([
            'Ten_TK' => 'required|exists:tai_khoan,Ten',
            'Ten' => 'required|string|max:100',
            'CCCD' => 'required|string|size:12|regex:/^[0-9]{12}$/',
            'NgaySinh' => 'required|date|before_or_equal:today',
            'SDT' => 'required|string|size:10|regex:/^[0-9]{10}$/',
            'Email' => 'required|email|max:100',
            'DiaChi' => 'required|string|max:255',
        ], [
            'CCCD.size' => 'CCCD phải là 12 số',
            'CCCD.regex' => 'CCCD chỉ được chứa số',
            'NgaySinh.before_or_equal' => 'Ngày sinh không được là ngày tương lai',
            'SDT.size' => 'Số điện thoại phải là 10 số',
            'SDT.regex' => 'Số điện thoại chỉ được chứa số',
        ]);

        $nhanVien->update($request->all());

        return redirect()->route('admin.nhanvien.index')
            ->with('success', 'Cập nhật nhân viên thành công');
    }

    public function destroy($id)
    {
        $nhanVien = NhanVien::findOrFail($id);
        $nhanVien->delete();

        return redirect()->route('admin.nhanvien.index')
            ->with('success', 'Xóa nhân viên thành công');
    }
}
