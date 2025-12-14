@extends('layouts.customer')

@section('title', 'Giỏ hàng - AgriChain')

@section('content')
<section id="cart" class="padding-large" style="padding: 80px 0;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div class="row">
            <div class="col-md-12">
                <h2 class="section-title">Giỏ hàng của bạn</h2>
                
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(count($cart) > 0)
                    <form method="POST" action="{{ route('customer.checkout') }}">
                        @csrf
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Số lượng</th>
                                    <th>Đơn giá</th>
                                    <th>Thành tiền</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($cart as $id => $item)
                                    @php 
                                        $price = 50000; // Giá mặc định, sau này sẽ lấy từ bảng don_gia
                                        $subtotal = $item['quantity'] * $price;
                                        $total += $subtotal;
                                    @endphp
                                    <tr>
                                        <td>{{ $item['product']->Ten }}</td>
                                        <td>{{ $item['quantity'] }} kg</td>
                                        <td>{{ number_format($price, 0, ',', '.') }} VNĐ</td>
                                        <td>{{ number_format($subtotal, 0, ',', '.') }} VNĐ</td>
                                        <td>
                                            <a href="{{ route('customer.cart.remove', $id) }}" class="btn-remove">Xóa</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3"><strong>Tổng cộng:</strong></td>
                                    <td colspan="2"><strong>{{ number_format($total, 0, ',', '.') }} VNĐ</strong></td>
                                </tr>
                            </tfoot>
                        </table>

                        <div class="checkout-form">
                            <h3>Thông tin giao hàng</h3>
                            <div class="form-group">
                                <label>Địa chỉ giao hàng:</label>
                                <input type="text" name="address" required class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Tỉnh/Thành phố:</label>
                                <input type="text" name="city" required class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Ghi chú:</label>
                                <textarea name="note" class="form-control"></textarea>
                            </div>
                        </div>

                        <div class="cart-actions" style="display: flex !important; justify-content: center; align-items: center; gap: 20px; margin-top: 30px; padding: 30px 20px; border-top: 2px solid #eee; background: #fafafa; min-height: 100px;">
                            <a href="{{ route('customer.products') }}" class="btn btn-medium" style="display: inline-block; padding: 12px 30px; background-color: #6c757d; color: white !important; text-decoration: none; border-radius: 5px; font-size: 16px; line-height: 1.5;">Tiếp tục mua hàng</a>
                            <button type="button" class="btn btn-large btn-accent" onclick="showCheckoutModal()" style="display: inline-block; padding: 14px 40px; background: linear-gradient(135deg, #5a9216 0%, #2d5016 100%); color: white !important; border: none; border-radius: 5px; font-size: 18px; font-weight: 600; cursor: pointer; line-height: 1.5;">Xác nhận đơn hàng</button>
                        </div>
                    </form>
                @else
                    <p>Giỏ hàng của bạn đang trống.</p>
                    <a href="{{ route('customer.products') }}" class="btn btn-medium">Đi mua hàng</a>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Modal Xác nhận thanh toán - Đặt ngoài section để tránh bị ảnh hưởng bởi layout -->
<div id="checkoutModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Xác nhận đơn hàng</h2>
            <span class="modal-close" onclick="closeCheckoutModal()">&times;</span>
        </div>
        <div class="modal-body">
            <div class="order-summary">
                <h3>Thông tin đơn hàng</h3>
                @if(count($cart) > 0)
                <div class="summary-item">
                    <span>Tổng số lượng:</span>
                    <strong>
                        @php 
                            $totalQuantity = 0;
                            foreach($cart as $item) {
                                $totalQuantity += $item['quantity'];
                            }
                        @endphp
                        {{ $totalQuantity }} kg
                    </strong>
                </div>
                <div class="summary-item total">
                    <span>Tổng tiền thanh toán:</span>
                    <strong class="total-price">
                        @php 
                            $total = 0;
                            foreach($cart as $item) {
                                $total += $item['quantity'] * 50000;
                            }
                        @endphp
                        {{ number_format($total, 0, ',', '.') }} VNĐ
                    </strong>
                </div>
                
                <div class="delivery-info">
                    <h4>Thông tin giao hàng</h4>
                    <p><strong>Địa chỉ:</strong> <span id="modal-address"></span></p>
                    <p><strong>Tỉnh/Thành:</strong> <span id="modal-city"></span></p>
                </div>
                
                <div class="payment-note">
                    <i class="fa fa-info-circle"></i>
                    <p>Đơn hàng sẽ được xử lý sau khi bạn xác nhận thanh toán. Vui lòng kiểm tra kỹ thông tin trước khi xác nhận.</p>
                </div>
                @endif
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeCheckoutModal()">Hủy</button>
            <button type="button" class="btn btn-primary" onclick="submitCheckoutForm()">Xác nhận thanh toán</button>
        </div>
    </div>
</div>

<style>
.modal {
    display: none;
    position: fixed !important;
    z-index: 99999 !important;
    left: 0 !important;
    top: 0 !important;
    width: 100% !important;
    height: 100% !important;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.6) !important;
    animation: fadeIn 0.3s ease;
}

.modal-content {
    background-color: #fff;
    position: fixed !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    padding: 0;
    border-radius: 15px;
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 10px 50px rgba(0, 0, 0, 0.5);
    animation: slideDown 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideDown {
    from { transform: translateY(-50px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.modal-header {
    padding: 25px 30px;
    background: linear-gradient(135deg, #5a9216 0%, #2d5016 100%);
    color: white;
    border-radius: 15px 15px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h2 {
    margin: 0;
    font-size: 24px;
}

.modal-close {
    font-size: 32px;
    font-weight: 300;
    cursor: pointer;
    color: white;
    transition: transform 0.2s;
}

.modal-close:hover {
    transform: rotate(90deg);
}

.modal-body {
    padding: 30px;
}

.order-summary h3 {
    color: #2d5016;
    margin-bottom: 20px;
    font-size: 20px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

.summary-item.total {
    border-top: 2px solid #2d5016;
    border-bottom: none;
    padding: 20px 0;
    font-size: 18px;
}

.total-price {
    color: #5a9216;
    font-size: 24px;
}

.delivery-info {
    margin: 25px 0;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 10px;
}

.delivery-info h4 {
    color: #2d5016;
    margin-bottom: 15px;
}

.delivery-info p {
    margin: 8px 0;
    color: #555;
}

.payment-note {
    display: flex;
    gap: 15px;
    padding: 15px;
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    border-radius: 5px;
    margin-top: 20px;
}

.payment-note i {
    color: #ff9800;
    font-size: 20px;
}

.payment-note p {
    margin: 0;
    color: #856404;
    font-size: 14px;
}

.modal-footer {
    padding: 20px 30px;
    background: #f5f5f5;
    border-radius: 0 0 15px 15px;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
}

.btn-secondary {
    background: #6c757d;
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.3s;
}

.btn-secondary:hover {
    background: #5a6268;
}

.btn-primary {
    background: linear-gradient(135deg, #5a9216 0%, #2d5016 100%);
    color: white;
    padding: 12px 40px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(90, 146, 22, 0.3);
}
</style>

<script>
function showCheckoutModal() {
    // Validate thông tin giao hàng
    const address = document.querySelector('input[name="address"]').value;
    const city = document.querySelector('input[name="city"]').value;
    
    if (!address || !city) {
        alert('Vui lòng nhập đầy đủ thông tin giao hàng!');
        return;
    }
    
    // Hiển thị thông tin trong modal
    document.getElementById('modal-address').textContent = address;
    document.getElementById('modal-city').textContent = city;
    
    // Hiển thị modal
    document.getElementById('checkoutModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeCheckoutModal() {
    document.getElementById('checkoutModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function submitCheckoutForm() {
    // Tìm form và submit
    const form = document.querySelector('form[action="{{ route('customer.checkout') }}"]');
    if (form) {
        form.submit();
    }
}

// Đóng modal khi click bên ngoài
window.onclick = function(event) {
    const modal = document.getElementById('checkoutModal');
    if (event.target == modal) {
        closeCheckoutModal();
    }
}

// Đóng modal khi nhấn ESC
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeCheckoutModal();
    }
});
</script>
@endsection
