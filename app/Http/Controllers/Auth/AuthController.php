<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\TaiKhoan;
use App\Models\KhachHang;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }
        return view('auth.register');
    }

    private function redirectBasedOnRole()
    {
        $vaiTro = Auth::user()->vaiTro;
        
        if ($vaiTro) {
            switch ($vaiTro->Ten) {
                case 'Admin':
                    return redirect()->route('admin.dashboard');
                case 'Nhân viên kho':
                    return redirect()->route('kho.dashboard');
                case 'Nông dân':
                    return redirect()->route('farmer.dashboard');
                case 'Khách hàng':
                    return redirect()->route('customer.home');
            }
        }
        
        return redirect()->route('customer.home');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $taiKhoan = TaiKhoan::where('Ten', $request->username)->first();

        if ($taiKhoan && Hash::check($request->password, $taiKhoan->MatKhau)) {
            Auth::login($taiKhoan);

            // Chuyển hướng theo vai trò
            $vaiTro = $taiKhoan->vaiTro;
            
            if ($vaiTro) {
                switch ($vaiTro->Ten) {
                    case 'Admin':
                        return redirect()->route('admin.dashboard');
                    case 'Nhân viên kho':
                        return redirect()->route('kho.dashboard');
                    case 'Nông dân':
                        return redirect()->route('farmer.dashboard');
                    case 'Khách hàng':
                        return redirect()->route('customer.home');
                    default:
                        return redirect()->route('customer.home');
                }
            }

            return redirect()->route('customer.home');
        }

        return back()->withErrors([
            'username' => 'Thông tin đăng nhập không chính xác.',
        ])->withInput();
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:tai_khoan,Ten',
            'password' => 'required|string|min:6|confirmed',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'required|string|max:15',
            'address' => 'nullable|string|max:255',
        ], [
            'username.required' => 'Vui lòng nhập tên tài khoản',
            'username.unique' => 'Tên tài khoản đã tồn tại',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
            'name.required' => 'Vui lòng nhập họ và tên',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không hợp lệ',
            'phone.required' => 'Vui lòng nhập số điện thoại',
        ]);

        // Tạo tài khoản
        $taiKhoan = TaiKhoan::create([
            'Ten' => $request->username,
            'VT_id' => 4, // Khách hàng
            'MatKhau' => Hash::make($request->password),
            'Anh' => null,
        ]);

        // Tạo thông tin khách hàng
        KhachHang::create([
            'Ten_TK' => $taiKhoan->Ten,
            'Ten' => $request->name,
            'Email' => $request->email,
            'SDT' => $request->phone,
            'DiaChi' => $request->address,
        ]);

        return redirect()->route('login')->with('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('customer.home');
    }
}
