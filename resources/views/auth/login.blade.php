<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - AgriChain</title>
    <link rel="stylesheet" href="{{asset('assets/login/css/auth.css')}}">
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-left">
            <div class="auth-branding">
                <h1 class="brand-title">AgriChain</h1>
                <p class="brand-subtitle">Hệ thống quản lý chuỗi cung ứng nông sản</p>
                <div class="features">
                    <div class="feature-item">
                        <i class="lni lni-leaf"></i>
                        <span>Nông sản tươi ngon</span>
                    </div>
                    <div class="feature-item">
                        <i class="lni lni-handshake"></i>
                        <span>Kết nối nông dân</span>
                    </div>
                    <div class="feature-item">
                        <i class="lni lni-delivery"></i>
                        <span>Giao hàng nhanh chóng</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="auth-right">
            <div class="auth-form-wrapper">
                <a href="{{ route('customer.home') }}" class="back-home">
                    <i class="lni lni-arrow-left"></i> Về trang chủ
                </a>

                <div class="form-header">
                    <h2>Đăng nhập</h2>
                    <p>Chào mừng bạn quay lại!</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-error">
                        <i class="lni lni-warning"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="lni lni-checkmark-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="auth-form">
                    @csrf
                    
                    <div class="form-group">
                        <label for="username">Tên tài khoản</label>
                        <div class="input-wrapper">
                            <i class="lni lni-user"></i>
                            <input type="text" id="username" name="username" placeholder="Nhập tên tài khoản" 
                                   value="{{ old('username') }}" required autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Mật khẩu</label>
                        <div class="input-wrapper">
                            <i class="lni lni-lock"></i>
                            <input type="password" id="password" name="password" placeholder="Nhập mật khẩu" required>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-wrapper">
                            <input type="checkbox" name="remember">
                            <span>Ghi nhớ đăng nhập</span>
                        </label>
                        <a href="#" class="forgot-password">Quên mật khẩu?</a>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>Đăng nhập</span>
                        <i class="lni lni-arrow-right"></i>
                    </button>

                    <div class="form-footer">
                        <p>Chưa có tài khoản? <a href="{{ route('register') }}" class="link-highlight">Đăng ký ngay</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
