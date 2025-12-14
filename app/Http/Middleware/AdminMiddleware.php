<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để tiếp tục.');
        }

        $user = Auth::user();
        $vaiTro = $user->vaiTro;

        // Kiểm tra vai trò Admin hoặc Nhân viên kho
        if ($vaiTro && in_array($vaiTro->Ten, ['Admin', 'Nhân viên kho'])) {
            return $next($request);
        }

        return redirect()->route('customer.home')->with('error', 'Bạn không có quyền truy cập trang này.');
    }
}
