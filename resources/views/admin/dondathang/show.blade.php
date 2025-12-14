@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')
<h3 class="page-title">Chi tiết đơn hàng #{{ $donHang->Ma_DDH }}</h3>

<div class="row">
    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Thông tin khách hàng</h4>
            </div>
            <div class="panel-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Tên khách hàng:</th>
                        <td>{{ $donHang->khachHang->Ten ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Số điện thoại:</th>
                        <td>{{ $donHang->khachHang->SDT ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Địa chỉ:</th>
                        <td>{{ $donHang->khachHang->DiaChi ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Thông tin đơn hàng</h4>
            </div>
            <div class="panel-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Mã đơn hàng:</th>
                        <td>{{ $donHang->Ma_DDH }}</td>
                    </tr>
                    <tr>
                        <th>Ngày đặt:</th>
                        <td>{{ \Carbon\Carbon::parse($donHang->NgayDat)->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Ngày giao dự kiến:</th>
                        <td>{{ $donHang->NgayGiao ? \Carbon\Carbon::parse($donHang->NgayGiao)->format('d/m/Y') : 'Chưa xác định' }}</td>
                    </tr>
                    <tr>
                        <th>Địa chỉ giao hàng:</th>
                        <td>{{ $donHang->DiaChiGiao }}</td>
                    </tr>
                    <tr>
                        <th>Trạng thái:</th>
                        <td>
                            @php
                                $statusClass = 'label-default';
                                switch($donHang->TT_id) {
                                    case 1: $statusClass = 'label-success'; break;
                                    case 2: $statusClass = 'label-warning'; break;
                                    case 3: $statusClass = 'label-info'; break;
                                    case 4: $statusClass = 'label-danger'; break;
                                    case 5: $statusClass = 'label-primary'; break;
                                }
                            @endphp
                            <span class="label {{ $statusClass }}">{{ $donHang->trangThai->Ten ?? 'N/A' }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        <h4>Chi tiết sản phẩm</h4>
    </div>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên nông sản</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @php $tongTien = 0; @endphp
                @forelse($donHang->chiTietDonHangs as $index => $chiTiet)
                @php
                    $thanhTien = $chiTiet->DonGia * $chiTiet->SoLuong;
                    $tongTien += $thanhTien;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $chiTiet->nongSan->Ten ?? 'N/A' }}</td>
                    <td>{{ number_format($chiTiet->DonGia, 0, ',', '.') }} VNĐ</td>
                    <td>{{ $chiTiet->SoLuong }}</td>
                    <td>{{ number_format($thanhTien, 0, ',', '.') }} VNĐ</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Không có sản phẩm nào</td>
                </tr>
                @endforelse
                @if(count($donHang->chiTietDonHangs) > 0)
                <tr>
                    <td colspan="4" class="text-right"><strong>Tổng cộng:</strong></td>
                    <td><strong>{{ number_format($tongTien, 0, ',', '.') }} VNĐ</strong></td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<div class="form-group">
    <a href="{{ route('admin.dondathang.index') }}" class="btn btn-default">
        <i class="fa fa-arrow-left"></i> Quay lại
    </a>
    @if($donHang->TT_id == 2)
        <button class="btn btn-success" onclick="updateStatus({{ $donHang->Ma_DDH }}, 5)">
            <i class="fa fa-check"></i> Chấp nhận đơn hàng
        </button>
    @endif
    @if(in_array($donHang->TT_id, [2, 5]))
        <button class="btn btn-danger" onclick="updateStatus({{ $donHang->Ma_DDH }}, 4)">
            <i class="fa fa-times"></i> Hủy đơn hàng
        </button>
    @endif
</div>

<form id="updateStatusForm" method="POST" style="display: none;">
    @csrf
    @method('PUT')
    <input type="hidden" name="TT_id" id="newStatus">
</form>
@endsection

@section('extra-js')
<script>
function updateStatus(maDDH, newStatus) {
    var message = newStatus == 5 ? 'chấp nhận' : 'hủy';
    if (confirm('Bạn có chắc muốn ' + message + ' đơn hàng này?')) {
        var form = document.getElementById('updateStatusForm');
        form.action = '/admin/dondathang/' + maDDH + '/update-status';
        document.getElementById('newStatus').value = newStatus;
        form.submit();
    }
}
</script>
@endsection
