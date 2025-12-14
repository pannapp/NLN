@extends('layouts.kho')

@section('title', 'Dashboard Kho')

@section('extra-css')
<link href="{{ asset('assets/admin/css/morris.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-dashboard"></i> Dashboard Kho</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-dashboard"></i>Dashboard</li>
        </ol>
    </div>
</div>

<!-- Thống kê tổng quan -->
<div class="market-updates">
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-2">
            <div class="col-md-4 market-update-right">
                <i class="fa fa-download"></i>
            </div>
            <div class="col-md-8 market-update-left">
                <h4>Phiếu nhập</h4>
                <h3>{{ number_format($soLuongPhieuNhap) }}</h3>
                <p>Tổng số phiếu nhập kho</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-1">
            <div class="col-md-4 market-update-right">
                <i class="fa fa-truck"></i>
            </div>
            <div class="col-md-8 market-update-left">
                <h4>Phiếu xuất</h4>
                <h3>{{ number_format($soLuongPhieuXuat) }}</h3>
                <p>Tổng số phiếu xuất kho</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    
    <div class="col-md-3 market-update-gd">
        <div class="market-update-block clr-block-3">
            <div class="col-md-4 market-update-right">
                <i class="fa fa-bell"></i>
            </div>
            <div class="col-md-8 market-update-left">
                <h4>Nhật ký</h4>
                <h3>{{ number_format($soLuongNhatKyCanDuyet) }}</h3>
                <p>Cần duyệt thu hoạch</p>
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
                <h4>Tổng trị giá</h4>
                <h3>{{ number_format($tongTriGia/1000000, 0) }}M</h3>
                <p>Tổng giá trị (VNĐ)</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="clearfix"></div>
</div>

<!-- Biểu đồ thống kê theo tháng -->
<div class="row" style="margin-top: 20px;">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                <i class="fa fa-bar-chart"></i> Thống kê trị giá xuất kho theo tháng
            </header>
            <div class="panel-body">
                <div id="chart-thang" style="height: 300px;"></div>
            </div>
        </section>
    </div>
</div>

<!-- Báo cáo tồn kho sắp hết hạn -->
<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                <i class="fa fa-exclamation-triangle text-danger"></i> Báo cáo tồn kho sắp hết hạn (7 ngày tới)
            </header>
            <div class="panel-body">
                @if($tonKhoSapHetHan->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr class="warning">
                                    <th width="50">STT</th>
                                    <th>ID Lô</th>
                                    <th>Nông sản</th>
                                    <th>Kho</th>
                                    <th class="text-right">Số lượng tồn</th>
                                    <th class="text-right">Định lượng (kg)</th>
                                    <th>Hạn sử dụng</th>
                                    <th class="text-center">Còn lại</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tonKhoSapHetHan as $index => $lh)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td><strong>LH{{ str_pad($lh->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td><span class="label label-info">{{ $lh->TenNongSan }}</span></td>
                                    <td>{{ $lh->TenKho }}</td>
                                    <td class="text-right"><strong>{{ number_format($lh->SoLuongTon, 0, ',', '.') }}</strong></td>
                                    <td class="text-right">{{ number_format($lh->DinhLuong, 2, ',', '.') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($lh->HSD)->format('d/m/Y') }}</td>
                                    <td class="text-center">
                                        @if($lh->SoNgayConLai <= 1)
                                            <span class="label label-danger">{{ $lh->SoNgayConLai }} ngày</span>
                                        @elseif($lh->SoNgayConLai <= 3)
                                            <span class="label label-warning">{{ $lh->SoNgayConLai }} ngày</span>
                                        @else
                                            <span class="label label-info">{{ $lh->SoNgayConLai }} ngày</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-success">
                        <i class="fa fa-check-circle"></i> Không có lô hàng nào sắp hết hạn trong 7 ngày tới.
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection

@section('extra-js')
<script src="{{ asset('assets/admin/js/morris.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/raphael-min.js') }}"></script>
<script>
$(function() {
    // Dữ liệu thống kê theo tháng
    var dataThang = [
        @foreach($thongKeTheoThang as $tk)
        { y: '{{ $tk->thang }}/{{ $tk->nam }}', a: {{ $tk->tong_tri_gia }} },
        @endforeach
    ];
    
    if(dataThang.length > 0) {
        Morris.Line({
            element: 'chart-thang',
            data: dataThang,
            xkey: 'y',
            ykeys: ['a'],
            labels: ['Trị giá (VNĐ)'],
            lineColors: ['#26B99A'],
            resize: true,
            parseTime: false
        });
    } else {
        $('#chart-thang').html('<div class="alert alert-info text-center">Chưa có dữ liệu thống kê</div>');
    }
});
</script>
@endsection
