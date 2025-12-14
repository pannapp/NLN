@extends('layouts.customer')

@section('title', 'Đơn hàng của tôi - AgriChain')

@section('content')
<section id="orders" class="padding-large" style="padding: 80px 0; min-height: calc(100vh - 400px);">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div class="row">
            <div class="col-md-12">
                <h2 class="section-title">Đơn hàng của tôi</h2>
                
                <div class="orders-list">
                    @forelse($orders as $order)
                    <div class="order-item">
                        <div class="order-header">
                            <h3>Đơn hàng #{{ $order->id }}</h3>
                            <span class="order-status status-{{ $order->TT_id }}">{{ $order->trangThai->Ten ?? '' }}</span>
                        </div>
                        <div class="order-details">
                            <p><strong>Ngày đặt:</strong> {{ $order->NgayDat }}</p>
                            <p><strong>Ngày giao:</strong> {{ $order->NgayGiao ?? 'Chưa xác định' }}</p>
                            <p><strong>Địa chỉ:</strong> {{ $order->DiaChi }}, {{ $order->TinhThanh }}</p>
                            <p><strong>Tổng tiền:</strong> {{ number_format($order->TongTien, 0, ',', '.') }} VNĐ</p>
                        </div>
                        <div class="order-items">
                            <h4>Sản phẩm:</h4>
                            <table class="order-table">
                                <thead>
                                    <tr>
                                        <th>Tên sản phẩm</th>
                                        <th>Số lượng</th>
                                        <th>Đơn giá</th>
                                        <th>Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->chiTietDH as $item)
                                    <tr>
                                        <td>{{ $item->nongSan->Ten ?? '' }}</td>
                                        <td>{{ $item->SoLuong }} {{ $item->donViTinh->Ten ?? '' }}</td>
                                        <td>{{ number_format($item->DonGia, 0, ',', '.') }} VNĐ</td>
                                        <td>{{ number_format($item->SoLuong * $item->DonGia, 0, ',', '.') }} VNĐ</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="order-actions">
                            <a href="{{ route('customer.order.detail', $order->id) }}" class="btn btn-small">Xem chi tiết</a>
                            @if($order->TT_id == 1)
                            <form method="POST" action="{{ route('customer.order.cancel', $order->id) }}" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('Bạn có chắc muốn hủy đơn hàng?')">Hủy đơn</button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="empty-orders">
                        <div class="empty-icon">📦</div>
                        <h3>Chưa có đơn hàng nào</h3>
                        <p>Bạn chưa có đơn hàng nào. Hãy khám phá các sản phẩm nông sản tươi ngon của chúng tôi!</p>
                        <a href="{{ route('customer.products') }}" class="btn btn-large btn-primary">Đặt hàng ngay</a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
