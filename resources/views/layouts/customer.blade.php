<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>@yield('title', 'AgriChain - Hệ thống quản lý nông sản và chuỗi cung ứng')</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/customer/css/normalize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/customer/css/vendor.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/customer/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/customer/css/custom.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @yield('styles')
</head>
<body>
    <header id="header">
        <div id="header-wrap">
            <nav class="navbar">
                <div class="main-logo">
                    <a href="{{ route('customer.home') }}" class="logo-link">
                        <img src="{{ asset('assets/customer/images/logo.svg') }}" alt="AgriChain Logo" class="logo-icon">
                        <h3>AgriChain</h3>
                    </a>
                </div>
                <div class="navbar-menu">
                    <ul class="menu-list">
                        <li class="menu-item">
                            <a href="{{ route('customer.home') }}" class="nav-link">Trang chủ</a>
                        </li>
                        @auth
                            <li class="menu-item">
                                <a href="{{ route('customer.products') }}" class="nav-link">Đặt hàng</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('customer.orders') }}" class="nav-link">Đơn hàng</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('logout') }}" class="nav-link" 
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Đăng xuất
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        @else
                            <li class="menu-item">
                                <a href="{{ route('login') }}" class="nav-link">Đăng nhập</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <main style="flex: 1;">
        @yield('content')
    </main>

    <footer id="footer" class="padding-large">
        <div class="container">
            <div class="row">
                <div class="footer-content">
                    <div class="col-md-3">
                        <div class="footer-menu">
                            <h5>AgriChain</h5>
                            <p>Hệ thống quản lý nông sản và chuỗi cung ứng</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="footer-menu">
                            <h5>Liên hệ</h5>
                            <p>Email: support@agrichain.vn<br>
                            Hotline: 1900 xxxx</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/customer/js/jquery-1.11.0.min.js') }}"></script>
    <script src="{{ asset('assets/customer/js/plugins.js') }}"></script>
    <script src="{{ asset('assets/customer/js/script.js') }}"></script>
    @yield('scripts')
</body>
</html>
