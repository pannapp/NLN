<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KhachHang;
use App\Models\TaiKhoan;
use Illuminate\Http\Request;

class KhachHangController extends Controller
{
    public function index()
    {
        $khachHangs = KhachHang::with('taiKhoan')->paginate(15);
        return view('admin.khachhang.index', compact('khachHangs'));
    }

    public function create()
    {
        // Lấy tài khoản có vai trò "Khách hàng" và chưa được gán cho khách hàng nào
        $usedAccounts = KhachHang::pluck('Ten_TK')->toArray();
        $taiKhoans = TaiKhoan::whereHas('vaiTro', function($query) {
            $query->where('Ten', 'Khách hàng');
        })->whereNotIn('Ten', $usedAccounts)->get();
        
        return view('admin.khachhang.create', compact('taiKhoans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Ten' => 'required|string|max:100',
            'Email' => 'required|email|max:100',
            'DiaChi' => 'nullable|string|max:255',
            'SDT' => 'required|string|size:10|regex:/^[0-9]{10}$/'
        ], [
            'SDT.size' => 'Số điện thoại phải có đúng 10 chữ số',
            'SDT.regex' => 'Số điện thoại chỉ chứa số',
            'Email.required' => 'Email không được để trống',
            'Email.email' => 'Email không hợp lệ'
        ]);

        KhachHang::create($request->all());

        return redirect()->route('admin.khachhang.index')
            ->with('success', 'Thêm khách hàng thành công');
    }

    public function edit($id)
    {
        $khachHang = KhachHang::findOrFail($id);
        
        // Lấy tài khoản có vai trò "Khách hàng" và chưa được gán (hoặc đang dùng cho khách hàng này)
        $usedAccounts = KhachHang::where('id', '!=', $id)->pluck('Ten_TK')->toArray();
        $taiKhoans = TaiKhoan::whereHas('vaiTro', function($query) {
            $query->where('Ten', 'Khách hàng');
        })->whereNotIn('Ten', $usedAccounts)->get();
        
        return view('admin.khachhang.edit', compact('khachHang', 'taiKhoans'));
    }

    public function update(Request $request, $id)
    {
        $khachHang = KhachHang::findOrFail($id);
        
        $request->validate([
            'Ten' => 'required|string|max:100',
            'Email' => 'required|email|max:100',
            'DiaChi' => 'nullable|string|max:255',
            'SDT' => 'required|string|size:10|regex:/^[0-9]{10}$/'
        ], [
            'SDT.size' => 'Số điện thoại phải có đúng 10 chữ số',
            'SDT.regex' => 'Số điện thoại chỉ chứa số',
            'Email.required' => 'Email không được để trống',
            'Email.email' => 'Email không hợp lệ'
        ]);

        $khachHang->update($request->all());

        return redirect()->route('admin.khachhang.index')
            ->with('success', 'Cập nhật khách hàng thành công');
    }

    public function destroy($id)
    {
        $khachHang = KhachHang::findOrFail($id);
        $khachHang->delete();

        return redirect()->route('admin.khachhang.index')
            ->with('success', 'Xóa khách hàng thành công');
    }
}
