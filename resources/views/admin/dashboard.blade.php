@extends('layouts.admin')

@section('title', 'Dashboard')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('assets/admin/css/morris.css') }}" type="text/css"/>
@endsection

@section('content')
<!-- Market updates -->
<div class="market-updates">
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-2">
            <div class="col-md-4 market-update-right">
                <i class="fa fa-shopping-cart"></i>
            </div>
            <div class="col-md-8 market-update-left">
                <h4>Đơn hàng</h4>
                <h3>{{ $tongDonHang ?? 0 }}</h3>
                <p>Tổng đơn đặt hàng</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-1">
            <div class="col-md-4 market-update-right">
                <i class="fa fa-users"></i>
            </div>
            <div class="col-md-8 market-update-left">
                <h4>Khách hàng</h4>
                <h3>{{ $tongKhachHang ?? 0 }}</h3>
                <p>Tổng khách hàng</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-3">
            <div class="col-md-4 market-update-right">
                <i class="fa fa-leaf"></i>
            </div>
            <div class="col-md-8 market-update-left">
                <h4>Lô hàng</h4>
                <h3>{{ $tongLoHang ?? 0 }}</h3>
                <p>Tổng lô hàng</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-4">
            <div class="col-md-4 market-update-right">
                <i class="fa fa-money"></i>
            </div>
            <div class="col-md-8 market-update-left">
                <h4>Doanh thu</h4>
                <h3>{{ number_format($tongDoanhThu ?? 0, 0, ',', '.') }}</h3>
                <p>VNĐ (đơn thành công)</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="clearfix"></div>
</div>
<!-- //market updates -->

<!-- Recent Orders and Expiring Products -->
<div class="row">
    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="fa fa-shopping-cart"></i> Đơn hàng gần đây
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr class="info">
                            <th>Mã ĐH</th>
                            <th>Khách hàng</th>
                            <th>Ngày đặt</th>
                            <th>Trạng thái</th>
                            <th class="text-right">Tổng tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donHangGanDay ?? [] as $donHang)
                        <tr>
                            <td><strong>DH{{ str_pad($donHang->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $donHang->TenKhachHang }}</td>
                            <td>{{ \Carbon\Carbon::parse($donHang->NgayDat)->format('d/m/Y') }}</td>
                            <td>
                                @if($donHang->TrangThai == 'Chờ')
                                    <span class="label label-warning">{{ $donHang->TrangThai }}</span>
                                @elseif($donHang->TrangThai == 'Đang Giao')
                                    <span class="label label-info">{{ $donHang->TrangThai }}</span>
                                @elseif($donHang->TrangThai == 'Thành công')
                                    <span class="label label-success">{{ $donHang->TrangThai }}</span>
                                @else
                                    <span class="label label-danger">{{ $donHang->TrangThai }}</span>
                                @endif
                            </td>
                            <td class="text-right"><strong>{{ number_format($donHang->TongTien, 0, ',', '.') }}</strong></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Chưa có đơn hàng nào</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="panel-footer">
                <a href="{{ route('admin.dondathang.index') }}" class="btn btn-sm btn-primary">
                    <i class="fa fa-list"></i> Xem tất cả đơn hàng
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="panel panel-warning">
            <div class="panel-heading">
                <i class="fa fa-warning"></i> Hàng gần hết hạn sử dụng
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr class="warning">
                            <th>Mã LH</th>
                            <th>Nông sản</th>
                            <th class="text-right">SL tồn</th>
                            <th class="text-center">Ngày SX</th>
                            <th class="text-center">HSD</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hangGanHetHan ?? [] as $loHang)
                        <tr>
                            <td><strong>LH{{ str_pad($loHang->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $loHang->TenNongSan }}</td>
                            <td class="text-right">
                                @if($loHang->SoLuongTon == 0)
                                    <span class="label label-danger">{{ number_format($loHang->SoLuongTon, 0, ',', '.') }}</span>
                                @else
                                    <strong>{{ number_format($loHang->SoLuongTon, 0, ',', '.') }}</strong>
                                @endif
                                {{ $loHang->DonViTinh }}
                            </td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($loHang->NgaySX)->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <span class="text-danger"><strong>{{ \Carbon\Carbon::parse($loHang->HSD)->format('d/m/Y') }}</strong></span>
                                <br>
                                <small class="text-muted">
                                    @php
                                        $ngayConLai = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($loHang->HSD), false);
                                    @endphp
                                    @if($ngayConLai < 0)
                                        <span class="text-danger">Đã hết hạn {{ abs($ngayConLai) }} ngày</span>
                                    @else
                                        Còn {{ $ngayConLai }} ngày
                                    @endif
                                </small>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Không có hàng gần hết hạn</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="panel-footer">
                <span class="text-muted"><i class="fa fa-info-circle"></i> Theo dõi định kỳ để tránh lãng phí hàng hóa</span>
            </div>
        </div>
    </div>
</div>
@endsection
