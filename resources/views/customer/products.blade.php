@extends('layouts.customer')

@section('title', 'Đặt hàng - AgriChain')

@section('content')
<section id="products" class="products-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="section-title text-center">Danh sách sản phẩm</h2>
                <p class="section-subtitle">Chọn những nông sản tươi ngon cho gia đình bạn</p>
                
                <div class="filter-section">
                    <form method="GET" action="{{ route('customer.products') }}" class="filter-form">
                        <div class="search-box">
                            <input type="text" name="search" placeholder="🔍 Tìm kiếm sản phẩm..." value="{{ request('search') }}">
                        </div>
                        <div class="category-filter">
                            <select name="category">
                                <option value="">Tất cả loại</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->Ten }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-medium">Lọc</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('customer.cart.add') }}" id="product-form">
                    @csrf
                    <div class="product-list">
                        @forelse($products as $product)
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
                                    </div>
                                    @if($product->SoLuongTon > 0)
                                    <div class="product-price">
                                        <span class="price-label">Giá:</span>
                                        <span class="price-value">50,000 VNĐ/kg</span>
                                    </div>
                                    <div class="product-quantity">
                                        <label>Số lượng:</label>
                                        <div class="quantity-controls">
                                            <button type="button" class="btn-quantity btn-minus" 
                                                    data-product-id="{{ $product->id }}" 
                                                    data-dinh-luong="{{ $product->DinhLuong ?? 1 }}">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                            <input type="number" 
                                                   name="products[{{ $product->id }}][quantity]" 
                                                   id="quantity-{{ $product->id }}"
                                                   min="0" 
                                                   max="{{ $product->SoLuongTon }}" 
                                                   step="{{ $product->DinhLuong ?? 1 }}"
                                                   value="0" 
                                                   class="quantity-input"
                                                   data-price="50000"
                                                   readonly>
                                            <button type="button" class="btn-quantity btn-plus" 
                                                    data-product-id="{{ $product->id }}" 
                                                    data-max="{{ $product->SoLuongTon }}"
                                                    data-dinh-luong="{{ $product->DinhLuong ?? 1 }}">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                        <span class="quantity-unit">kg</span>
                                    </div>
                                    <div class="product-subtotal">
                                        <span class="subtotal-label">Thành tiền:</span>
                                        <span class="subtotal-value" id="subtotal-{{ $product->id }}">0 VNĐ</span>
                                    </div>
                                    @else
                                    <p class="out-of-stock">Hết hàng</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="no-products">Không có sản phẩm nào.</p>
                        @endforelse
                    </div>
                    
                    <div class="cart-actions">
                        <button type="submit" class="btn btn-large btn-primary">Thêm vào giỏ hàng</button>
                        <a href="{{ route('customer.cart') }}" class="btn btn-large btn-accent">Xem giỏ hàng</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Xử lý nút tăng số lượng
    document.querySelectorAll('.btn-plus').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const max = parseInt(this.dataset.max);
            const dinhLuong = parseInt(this.dataset.dinhLuong);
            const input = document.getElementById('quantity-' + productId);
            const currentValue = parseInt(input.value);
            const newValue = currentValue + dinhLuong;
            
            if (newValue <= max) {
                input.value = newValue;
                updateSubtotal(productId);
            } else {
                alert('Đã đạt tối đa số lượng tồn kho: ' + max + ' kg');
            }
        });
    });
    
    // Xử lý nút giảm số lượng
    document.querySelectorAll('.btn-minus').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const dinhLuong = parseInt(this.dataset.dinhLuong);
            const input = document.getElementById('quantity-' + productId);
            const currentValue = parseInt(input.value);
            const newValue = currentValue - dinhLuong;
            
            if (newValue >= 0) {
                input.value = newValue;
                updateSubtotal(productId);
            }
        });
    });
    
    // Tính toán thành tiền
    function updateSubtotal(productId) {
        const input = document.getElementById('quantity-' + productId);
        const quantity = parseInt(input.value);
        const price = parseInt(input.dataset.price);
        const subtotal = quantity * price;
        const subtotalElement = document.getElementById('subtotal-' + productId);
        
        subtotalElement.textContent = subtotal.toLocaleString('vi-VN') + ' VNĐ';
    }
});
</script>
@endsection
