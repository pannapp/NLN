@extends('layouts.farmer')

@section('title', 'Dashboard')

@section('extra-css')
<link href="{{ asset('assets/admin/css/morris.css') }}" rel="stylesheet">
<style>
    .market-update-gd {
        display: flex;
    }
    .market-update-block {
        min-height: 130px;
        height: 100%;
        display: flex;
        align-items: center;
        width: 100%;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-dashboard"></i> Dashboard</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('farmer.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-dashboard"></i>Dashboard</li>
        </ol>
    </div>
</div>

<!-- Thống kê tổng quan -->
<div class="market-updates">
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-2">
            <div class="col-md-3 market-update-right">
                <i class="fa fa-book"></i>
            </div>
            <div class="col-md-9 market-update-left">
                <h4>Nhật ký nông sản</h4>
                <h3>{{ $tongNhatKy }}</h3>
                <p>Tổng số nhật ký</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-1">
            <div class="col-md-3 market-update-right">
                <i class="fa fa-balance-scale"></i>
            </div>
            <div class="col-md-9 market-update-left">
                <h4>Tổng KG cung cấp</h4>
                <h3>{{ number_format($tongKgCungCap, 0, ',', '.') }}</h3>
                <p>Kilogram</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-3">
            <div class="col-md-3 market-update-right">
                <i class="fa fa-money"></i>
            </div>
            <div class="col-md-9 market-update-left">
                <h4>Doanh thu</h4>
                <h3>{{ number_format($doanhThu, 0, ',', '.') }}</h3>
                <p>Đồng VNĐ</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-4">
            <div class="col-md-3 market-update-right">
                <i class="fa fa-truck"></i>
            </div>
            <div class="col-md-9 market-update-left">
                <h4>KG trả về (Phiếu nhập)</h4>
                <h3>{{ number_format($tongKgTraVe, 0, ',', '.') }}</h3>
                <p>Kilogram</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="clearfix"></div>
</div>

<!-- 5 mùa vụ gần nhất -->
<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                <i class="fa fa-bar-chart-o"></i> 5 Mùa vụ gần nhất
            </header>
            <div class="panel-body">
                @if($muaVuGanNhat->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Nông sản</th>
                                    <th>Loại</th>
                                    <th>Ngày bắt đầu</th>
                                    <th>Ngày thu hoạch</th>
                                    <th>Diện tích (ha)</th>
                                    <th>Số lượng thu hoạch (kg)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($muaVuGanNhat as $index => $muaVu)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $muaVu->nongSan->Ten }}</td>
                                    <td>{{ $muaVu->nongSan->loaiNongSan->Ten }}</td>
                                    <td>{{ \Carbon\Carbon::parse($muaVu->NgayBatDau)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($muaVu->NgayThuHoach)->format('d/m/Y') }}</td>
                                    <td>{{ $muaVu->DienTichThuHoach ? number_format($muaVu->DienTichThuHoach, 2, ',', '.') : '-' }}</td>
                                    <td><strong>{{ number_format($muaVu->SoLuongThucTe, 0, ',', '.') }} kg</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-muted">Chưa có dữ liệu mùa vụ.</p>
                @endif
            </div>
        </section>
    </div>
</div>

<!-- Bảng giá nông sản -->
<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                <i class="fa fa-tag"></i> Bảng giá nông sản hiện tại
            </header>
            <div class="panel-body">
                @if($bangGia->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Loại nông sản</th>
                                    <th>Tên nông sản</th>
                                    <th>Giá thu mua (VNĐ/kg)</th>
                                    <th>Giá bán (VNĐ/kg)</th>
                                    <th>Cập nhật lúc</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bangGia as $index => $gia)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $gia->LoaiNongSan }}</td>
                                    <td>{{ $gia->TenNongSan }}</td>
                                    <td class="text-success"><strong>{{ number_format($gia->DonGiaThuMua, 0, ',', '.') }} VNĐ</strong></td>
                                    <td class="text-danger">{{ number_format($gia->DonGiaBan, 0, ',', '.') }} VNĐ</td>
                                    <td>{{ \Carbon\Carbon::parse($gia->Ngay)->format('d/m/Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-muted">Chưa có thông tin giá.</p>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
