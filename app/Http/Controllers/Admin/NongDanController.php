<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NongDan;
use App\Models\TaiKhoan;
use Illuminate\Http\Request;

class NongDanController extends Controller
{
    public function index()
    {
        $nongDans = NongDan::with('taiKhoan')->paginate(15);
        return view('admin.nongdan.index', compact('nongDans'));
    }

    public function create()
    {
        // Lấy tài khoản có vai trò "Nông dân" và chưa được gán cho nông dân nào
        $usedAccounts = NongDan::pluck('Ten_TK')->toArray();
        $taiKhoans = TaiKhoan::whereHas('vaiTro', function($query) {
            $query->where('Ten', 'Nông dân');
        })->whereNotIn('Ten', $usedAccounts)->get();
        
        return view('admin.nongdan.create', compact('taiKhoans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Ten' => 'required|string|max:100',
            'NgaySinh' => 'required|date|before_or_equal:today',
            'DiaChi' => 'required|string|max:255',
            'SDT' => 'required|string|size:10|regex:/^[0-9]{10}$/',
            'Email' => 'required|email|max:100',
            'Ten_TK' => 'required|exists:tai_khoan,Ten'
        ], [
            'SDT.size' => 'Số điện thoại phải có đúng 10 chữ số',
            'SDT.regex' => 'Số điện thoại chỉ chứa số',
            'NgaySinh.required' => 'Ngày sinh không được để trống',
            'NgaySinh.before_or_equal' => 'Ngày sinh không được là ngày tương lai',
            'Email.required' => 'Email không được để trống',
            'Email.email' => 'Email không hợp lệ'
        ]);

        NongDan::create($request->all());

        return redirect()->route('admin.nongdan.index')
            ->with('success', 'Thêm nông dân thành công');
    }

    public function edit($id)
    {
        $nongDan = NongDan::findOrFail($id);
        
        // Lấy tài khoản có vai trò "Nông dân" và chưa được gán (hoặc đang dùng cho nông dân này)
        $usedAccounts = NongDan::where('Ten_TK', '!=', $nongDan->Ten_TK)->pluck('Ten_TK')->toArray();
        $taiKhoans = TaiKhoan::whereHas('vaiTro', function($query) {
            $query->where('Ten', 'Nông dân');
        })->whereNotIn('Ten', $usedAccounts)->get();
        
        return view('admin.nongdan.edit', compact('nongDan', 'taiKhoans'));
    }

    public function update(Request $request, $id)
    {
        $nongDan = NongDan::findOrFail($id);
        
        $request->validate([
            'Ten' => 'required|string|max:100',
            'NgaySinh' => 'required|date|before_or_equal:today',
            'DiaChi' => 'required|string|max:255',
            'SDT' => 'required|string|size:10|regex:/^[0-9]{10}$/',
            'Email' => 'required|email|max:100',
            'Ten_TK' => 'required|exists:tai_khoan,Ten'
        ], [
            'SDT.size' => 'Số điện thoại phải có đúng 10 chữ số',
            'SDT.regex' => 'Số điện thoại chỉ chứa số',
            'NgaySinh.required' => 'Ngày sinh không được để trống',
            'NgaySinh.before_or_equal' => 'Ngày sinh không được là ngày tương lai',
            'Email.required' => 'Email không được để trống',
            'Email.email' => 'Email không hợp lệ'
        ]);

        $nongDan->update($request->all());

        return redirect()->route('admin.nongdan.index')
            ->with('success', 'Cập nhật nông dân thành công');
    }

    public function destroy($id)
    {
        $nongDan = NongDan::findOrFail($id);
        $nongDan->delete();

        return redirect()->route('admin.nongdan.index')
            ->with('success', 'Xóa nông dân thành công');
    }
}
