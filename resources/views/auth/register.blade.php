<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - AgriChain</title>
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
                    <h2>Đăng ký tài khoản</h2>
                    <p>Tạo tài khoản để bắt đầu mua sắm</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-error">
                        <i class="lni lni-warning"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="lni lni-checkmark-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST" class="auth-form">
                    @csrf
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="username">Tên tài khoản *</label>
                            <div class="input-wrapper">
                                <i class="lni lni-user"></i>
                                <input type="text" id="username" name="username" placeholder="Tên đăng nhập" 
                                       value="{{ old('username') }}" required autofocus>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="name">Họ và tên *</label>
                            <div class="input-wrapper">
                                <i class="lni lni-pencil"></i>
                                <input type="text" id="name" name="name" placeholder="Họ và tên đầy đủ" 
                                       value="{{ old('name') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <div class="input-wrapper">
                                <i class="lni lni-envelope"></i>
                                <input type="email" id="email" name="email" placeholder="email@example.com" 
                                       value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone">Số điện thoại *</label>
                            <div class="input-wrapper">
                                <i class="lni lni-phone"></i>
                                <input type="text" id="phone" name="phone" placeholder="0123456789" 
                                       value="{{ old('phone') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Địa chỉ</label>
                        <div class="input-wrapper">
                            <i class="lni lni-map-marker"></i>
                            <input type="text" id="address" name="address" placeholder="Địa chỉ giao hàng" 
                                   value="{{ old('address') }}">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Mật khẩu *</label>
                            <div class="input-wrapper">
                                <i class="lni lni-lock"></i>
                                <input type="password" id="password" name="password" placeholder="Tối thiểu 6 ký tự" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Xác nhận mật khẩu *</label>
                            <div class="input-wrapper">
                                <i class="lni lni-lock"></i>
                                <input type="password" id="password_confirmation" name="password_confirmation" 
                                       placeholder="Nhập lại mật khẩu" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-wrapper">
                            <input type="checkbox" name="terms" required>
                            <span>Tôi đồng ý với <a href="#" class="link-highlight">Điều khoản dịch vụ</a></span>
                        </label>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>Đăng ký</span>
                        <i class="lni lni-arrow-right"></i>
                    </button>

                    <div class="form-footer">
                        <p>Đã có tài khoản? <a href="{{ route('login') }}" class="link-highlight">Đăng nhập ngay</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
