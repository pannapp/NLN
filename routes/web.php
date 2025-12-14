<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\ProductController;
use App\Http\Controllers\Customer\OrderController;

// Trang chủ khách hàng
Route::get('/', [HomeController::class, 'index'])->name('customer.home');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Customer routes (yêu cầu đăng nhập)
Route::middleware(['auth'])->group(function () {
    // Products & Cart
    Route::get('/products', [ProductController::class, 'index'])->name('customer.products');
    Route::post('/cart/add', [ProductController::class, 'addToCart'])->name('customer.cart.add');
    Route::get('/cart', [ProductController::class, 'cart'])->name('customer.cart');
    Route::get('/cart/remove/{id}', [ProductController::class, 'removeFromCart'])->name('customer.cart.remove');
    Route::post('/checkout', [ProductController::class, 'checkout'])->name('customer.checkout');
    
    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('customer.orders');
    Route::get('/orders/{id}', [OrderController::class, 'detail'])->name('customer.order.detail');
    Route::put('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('customer.order.cancel');
});

// Admin routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Tài khoản
    Route::resource('taikhoan', App\Http\Controllers\Admin\TaiKhoanController::class)->names('admin.taikhoan');
    Route::resource('vaitro', App\Http\Controllers\Admin\VaiTroController::class)->names('admin.vaitro');
    Route::resource('nongdan', App\Http\Controllers\Admin\NongDanController::class)->names('admin.nongdan');
    Route::resource('khachhang', App\Http\Controllers\Admin\KhachHangController::class)->names('admin.khachhang');
    Route::resource('nhanvien', App\Http\Controllers\Admin\NhanVienController::class)->names('admin.nhanvien');
    
    // Quản lý nông sản
    Route::resource('loainongsan', App\Http\Controllers\Admin\LoaiNongSanController::class)->names('admin.loainongsan');
    Route::resource('nongsan', App\Http\Controllers\Admin\NongSanController::class)->names('admin.nongsan');
    Route::resource('dongia', App\Http\Controllers\Admin\DonGiaController::class)->names('admin.dongia');
    
    // Quản lý kho
    Route::resource('kho', App\Http\Controllers\Admin\KhoController::class)->only(['index', 'update'])->names('admin.kho');
    
    // Quản lý đơn đặt hàng
    Route::get('dondathang', [App\Http\Controllers\Admin\DonDatHangController::class, 'index'])->name('admin.dondathang.index');
    Route::get('dondathang/pending', [App\Http\Controllers\Admin\DonDatHangController::class, 'pending'])->name('admin.dondathang.pending');
    Route::get('dondathang/confirmed', [App\Http\Controllers\Admin\DonDatHangController::class, 'confirmed'])->name('admin.dondathang.confirmed');
    Route::get('dondathang/shipping', [App\Http\Controllers\Admin\DonDatHangController::class, 'shipping'])->name('admin.dondathang.shipping');
    Route::get('dondathang/completed', [App\Http\Controllers\Admin\DonDatHangController::class, 'completed'])->name('admin.dondathang.completed');
    Route::get('dondathang/cancelled', [App\Http\Controllers\Admin\DonDatHangController::class, 'cancelled'])->name('admin.dondathang.cancelled');
    Route::get('dondathang/{id}', [App\Http\Controllers\Admin\DonDatHangController::class, 'show'])->name('admin.dondathang.show');
    Route::put('dondathang/{id}/update-status', [App\Http\Controllers\Admin\DonDatHangController::class, 'updateStatus'])->name('admin.dondathang.updateStatus');
});

// Farmer routes
Route::prefix('farmer')->middleware(['auth', 'farmer'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Farmer\DashboardController::class, 'index'])->name('farmer.dashboard');
    
    // Nhật ký nông sản
    Route::resource('nhatky', App\Http\Controllers\Farmer\NhatKyController::class)->names('farmer.nhatky');
    
    // Phiếu nhập
    Route::get('phieunhap', [App\Http\Controllers\Farmer\PhieuNhapController::class, 'index'])->name('farmer.phieunhap.index');
});

// Kho routes
Route::prefix('kho')->middleware(['auth', 'kho'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Kho\DashboardController::class, 'index'])->name('kho.dashboard');
    
    // Nhật ký nông sản
    Route::get('nhatky', [App\Http\Controllers\Kho\NhatKyNongSanController::class, 'index'])->name('kho.nhatky.index');
    
    // Phiếu nhập
    Route::get('phieunhap', [App\Http\Controllers\Kho\PhieuNhapController::class, 'index'])->name('kho.phieunhap.index');
    Route::get('phieunhap/create', [App\Http\Controllers\Kho\PhieuNhapController::class, 'create'])->name('kho.phieunhap.create');
    Route::post('phieunhap', [App\Http\Controllers\Kho\PhieuNhapController::class, 'store'])->name('kho.phieunhap.store');
    Route::get('phieunhap/{id}/edit', [App\Http\Controllers\Kho\PhieuNhapController::class, 'edit'])->name('kho.phieunhap.edit');
    Route::put('phieunhap/{id}', [App\Http\Controllers\Kho\PhieuNhapController::class, 'update'])->name('kho.phieunhap.update');
    
    // Lô hàng
    Route::resource('lohang', App\Http\Controllers\Kho\LoHangController::class)->names('kho.lohang');
    Route::get('lohang-canhbao', [App\Http\Controllers\Kho\LoHangController::class, 'canhBao'])->name('kho.lohang.canhbao');
    
    // Đơn đặt hàng (chờ tạo phiếu xuất)
    Route::get('dondathang', [App\Http\Controllers\Kho\DonDatHangController::class, 'index'])->name('kho.dondathang.index');
    Route::get('dondathang/{id}', [App\Http\Controllers\Kho\DonDatHangController::class, 'show'])->name('kho.dondathang.show');
    
    // Phiếu xuất
    Route::get('phieuxuat', [App\Http\Controllers\Kho\PhieuXuatController::class, 'index'])->name('kho.phieuxuat.index');
    Route::get('phieuxuat/create', [App\Http\Controllers\Kho\PhieuXuatController::class, 'create'])->name('kho.phieuxuat.create');
    Route::post('phieuxuat', [App\Http\Controllers\Kho\PhieuXuatController::class, 'store'])->name('kho.phieuxuat.store');
    Route::get('phieuxuat/{id}/edit', [App\Http\Controllers\Kho\PhieuXuatController::class, 'edit'])->name('kho.phieuxuat.edit');
    Route::put('phieuxuat/{id}', [App\Http\Controllers\Kho\PhieuXuatController::class, 'update'])->name('kho.phieuxuat.update');
    Route::get('phieuxuat/{id}', [App\Http\Controllers\Kho\PhieuXuatController::class, 'show'])->name('kho.phieuxuat.show');
    
    // Chi tiết phiếu xuất
    Route::get('phieuxuat/{px_id}/chitiet/create', [App\Http\Controllers\Kho\ChiTietPhieuXuatController::class, 'create'])->name('kho.phieuxuat.chitiet.create');
    Route::post('phieuxuat/{px_id}/chitiet', [App\Http\Controllers\Kho\ChiTietPhieuXuatController::class, 'store'])->name('kho.phieuxuat.chitiet.store');
    Route::get('phieuxuat/{px_id}/chitiet/{id}/edit', [App\Http\Controllers\Kho\ChiTietPhieuXuatController::class, 'edit'])->name('kho.phieuxuat.chitiet.edit');
    Route::put('phieuxuat/{px_id}/chitiet/{id}', [App\Http\Controllers\Kho\ChiTietPhieuXuatController::class, 'update'])->name('kho.phieuxuat.chitiet.update');
    Route::delete('phieuxuat/{px_id}/chitiet/{id}', [App\Http\Controllers\Kho\ChiTietPhieuXuatController::class, 'destroy'])->name('kho.phieuxuat.chitiet.destroy');
});



