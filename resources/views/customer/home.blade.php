@extends('layouts.customer')

@section('title', 'Trang chủ - AgriChain')

@section('content')
<section id="billboard" class="hero-section" style="background-image: url('{{ asset('assets/customer/images/banner-1.jpg') }}');">
    <div class="hero-overlay"></div>
    <div class="container hero-container">
        <div class="row">
            <div class="col-md-12">
                <div class="main-content hero-content">
                    <h1 class="page-title hero-title">Chào mừng đến với AgriChain</h1>
                    <h2 class="section-title hero-subtitle">Hệ thống quản lý nông sản và chuỗi cung ứng</h2>
                    <p class="hero-description">Kết nối nông dân với người tiêu dùng, mang nông sản sạch đến từng gia đình</p>
                    @guest
                    <div class="btn-wrap hero-buttons">
                        <a href="{{ route('login') }}" class="btn btn-large btn-primary">Đăng nhập ngay</a>
                        <a href="{{ route('register') }}" class="btn btn-large btn-accent">Đăng ký mua hàng</a>
                    </div>
                    @endguest
                    @auth
                    <div class="btn-wrap hero-buttons">
                        <a href="{{ route('customer.products') }}" class="btn btn-large btn-primary">Đặt hàng ngay</a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" class="about-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="section-title">Về chúng tôi</h2>
                <p class="about-text">AgriChain là hệ thống quản lý chuỗi cung ứng nông sản hiện đại, giúp kết nối trực tiếp giữa nông dân và người tiêu dùng. Chúng tôi cam kết mang đến sản phẩm nông sản tươi ngon, sạch và an toàn.</p>
            </div>
            <div class="col-md-6">
                <div class="features-box">
                    <h3 class="features-title">Ưu điểm của chúng tôi:</h3>
                    <ul class="features-list">
                        <li><span class="check-icon">✓</span> Nông sản tươi ngon, trực tiếp từ nông trại</li>
                        <li><span class="check-icon">✓</span> Giá cả hợp lý, minh bạch</li>
                        <li><span class="check-icon">✓</span> Giao hàng nhanh chóng</li>
                        <li><span class="check-icon">✓</span> Hỗ trợ nông dân địa phương</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="featured-products" class="featured-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="section-title text-center">Sản phẩm nổi bật</h2>
                <p class="section-subtitle">Những nông sản tươi ngon được khách hàng yêu thích nhất</p>
                <div class="product-list">
                    @foreach($products as $product)
                    <div class="product-item">
                        <div class="product-card">
                            <div class="product-image-wrapper">
                                <img src="{{ $product->Anh ?? asset('assets/customer/images/default-product.svg') }}" alt="{{ $product->Ten }}" class="product-img">
                                @if($product->SoLuongTon > 0)
                                    <span class="badge badge-success">Còn hàng</span>
                                @else
                                    <span class="badge badge-danger">Hết hàng</span>
                                @endif
                            </div>
                            <div class="product-info">
                                <h3 class="product-title">{{ $product->Ten }}</h3>
                                <p class="product-category">{{ $product->loaiNongSan->Ten ?? '' }}</p>
                                <div class="product-footer">
                                    <span class="product-stock">{{ $product->SoLuongTon }} kg</span>
                                    <a href="{{ route('customer.products') }}" class="btn-view-detail">Xem chi tiết</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
