@extends('layouts.kho')

@section('title', 'Chi tiết đơn đặt hàng')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-file-text"></i> Chi tiết đơn đặt hàng</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i><a href="{{ route('kho.phieuxuat.index') }}">Phiếu xuất</a></li>
            <li><i class="fa fa-shopping-cart"></i><a href="{{ route('kho.dondathang.index') }}">Đơn đặt hàng</a></li>
            <li><i class="fa fa-file-text"></i>Chi tiết</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                <h4 style="display: inline-block; margin: 0;"><i class="fa fa-info-circle"></i> Thông tin đơn hàng DH{{ str_pad($donHang->id, 5, '0', STR_PAD_LEFT) }}</h4>
                @if($donHang->TrangThai == 'Chờ')
                    <span class="label label-warning pull-right" style="font-size: 14px; margin-top: 3px;">{{ $donHang->TrangThai }}</span>
                @elseif($donHang->TrangThai == 'Đang Giao')
                    <span class="label label-info pull-right" style="font-size: 14px; margin-top: 3px;">{{ $donHang->TrangThai }}</span>
                @elseif($donHang->TrangThai == 'Thành công')
                    <span class="label label-success pull-right" style="font-size: 14px; margin-top: 3px;">{{ $donHang->TrangThai }}</span>
                @else
                    <span class="label label-danger pull-right" style="font-size: 14px; margin-top: 3px;">{{ $donHang->TrangThai }}</span>
                @endif
            </header>
            <div class="panel-body">
                @if($phieuXuat)
                <div class="alert alert-info">
                    <i class="fa fa-check-circle"></i> 
                    <strong>Đơn hàng này đã có phiếu xuất PX{{ str_pad($phieuXuat->id, 5, '0', STR_PAD_LEFT) }}</strong> 
                    (Ngày: {{ \Carbon\Carbon::parse($phieuXuat->Ngay)->format('d/m/Y') }})
                    <a href="{{ route('kho.phieuxuat.show', $phieuXuat->id) }}" class="btn btn-info btn-xs pull-right" style="margin-top: -3px;">
                        <i class="fa fa-eye"></i> Xem phiếu xuất
                    </a>
                    <div class="clearfix"></div>
                </div>
                @endif
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="panel panel-default">
                            <div class="panel-heading" style="background-color: #f5f5f5;">
                                <h5 style="margin: 5px 0;"><i class="fa fa-user"></i> <strong>Thông tin khách hàng</strong></h5>
                            </div>
                            <div class="panel-body">
                                <table class="table table-condensed">
                                    <tr>
                                        <td width="120"><strong>Tên:</strong></td>
                                        <td>{{ $donHang->TenKhachHang }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>{{ $donHang->Email }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>SĐT:</strong></td>
                                        <td>{{ $donHang->SDT }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <div class="panel panel-default">
                            <div class="panel-heading" style="background-color: #f5f5f5;">
                                <h5 style="margin: 5px 0;"><i class="fa fa-truck"></i> <strong>Thông tin giao hàng</strong></h5>
                            </div>
                            <div class="panel-body">
                                <table class="table table-condensed">
                                    <tr>
                                        <td width="120"><strong>Địa chỉ:</strong></td>
                                        <td>{{ $donHang->DiaChi }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tỉnh/TP:</strong></td>
                                        <td>{{ $donHang->TinhThanh }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Ngày giao:</strong></td>
                                        <td>
                                            @if($donHang->NgayGiao)
                                                {{ \Carbon\Carbon::parse($donHang->NgayGiao)->format('d/m/Y') }}
                                            @else
                                                <em class="text-muted">Chưa xác định</em>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="panel panel-default">
                            <div class="panel-heading" style="background-color: #f5f5f5;">
                                <h5 style="margin: 5px 0;"><i class="fa fa-info-circle"></i> <strong>Thông tin đơn hàng</strong></h5>
                            </div>
                            <div class="panel-body">
                                <table class="table table-condensed">
                                    <tr>
                                        <td width="120"><strong>Mã đơn:</strong></td>
                                        <td><strong>DH{{ str_pad($donHang->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Ngày đặt:</strong></td>
                                        <td>{{ \Carbon\Carbon::parse($donHang->NgayDat)->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <div class="panel panel-default">
                            <div class="panel-heading" style="background-color: #f5f5f5;">
                                <h5 style="margin: 5px 0;"><i class="fa fa-money"></i> <strong>Thanh toán</strong></h5>
                            </div>
                            <div class="panel-body">
                                <table class="table table-condensed">
                                    <tr>
                                        <td width="120"><strong>Đặt cọc:</strong></td>
                                        <td class="text-warning"><strong>{{ number_format($donHang->DatCoc, 0, ',', '.') }} VNĐ</strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tổng tiền:</strong></td>
                                        <td class="text-success"><strong style="font-size: 16px;">{{ number_format($donHang->TongTien, 0, ',', '.') }} VNĐ</strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Còn lại:</strong></td>
                                        <td class="text-danger"><strong>{{ number_format($donHang->TongTien - $donHang->DatCoc, 0, ',', '.') }} VNĐ</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Danh sách sản phẩm trong đơn hàng -->
                <div class="panel panel-default" style="margin-top: 20px;">
                    <div class="panel-heading" style="background-color: #f5f5f5;">
                        <h5 style="margin: 5px 0;"><i class="fa fa-shopping-cart"></i> <strong>Sản phẩm trong đơn hàng</strong></h5>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr class="info">
                                        <th width="50" class="text-center">STT</th>
                                        <th>Nông sản</th>
                                        <th class="text-center" width="120">Số lượng</th>
                                        <th class="text-right" width="150">Đơn giá</th>
                                        <th class="text-right" width="150">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $stt = 1; @endphp
                                    @forelse($chiTietDH as $ct)
                                    <tr>
                                        <td class="text-center">{{ $stt++ }}</td>
                                        <td>
                                            <strong>{{ $ct->TenNongSan }}</strong>
                                            <br><small class="text-muted">Định lượng: {{ number_format($ct->DinhLuong, 2) }} kg</small>
                                        </td>
                                        <td class="text-center"><strong>{{ number_format($ct->SoLuong, 0) }}</strong></td>
                                        <td class="text-right">{{ number_format($ct->DonGia, 0, ',', '.') }} VNĐ</td>
                                        <td class="text-right"><strong class="text-success">{{ number_format($ct->SoLuong * $ct->DonGia, 0, ',', '.') }} VNĐ</strong></td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted"><em>Chưa có sản phẩm nào</em></td>
                                    </tr>
                                    @endforelse
                                    @if($chiTietDH->count() > 0)
                                    <tr class="info">
                                        <td colspan="4" class="text-right"><strong>Tổng cộng:</strong></td>
                                        <td class="text-right"><strong class="text-danger" style="font-size: 16px;">{{ number_format($donHang->TongTien, 0, ',', '.') }} VNĐ</strong></td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="form-group" style="margin-top: 20px;">
                    <a href="{{ route('kho.dondathang.index') }}" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Quay lại
                    </a>
                    
                    @if($donHang->TrangThai == 'Chờ' && !$phieuXuat)
                    <a href="{{ route('kho.phieuxuat.create', ['dh_id' => $donHang->id]) }}" class="btn btn-success">
                        <i class="fa fa-plus"></i> Tạo phiếu xuất
                    </a>
                    @endif
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
