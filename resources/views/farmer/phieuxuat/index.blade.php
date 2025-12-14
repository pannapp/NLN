@extends('layouts.farmer')

@section('title', 'Phiếu xuất nông sản')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-truck"></i> Phiếu xuất nông sản</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('farmer.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i>Phiếu xuất</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Danh sách phiếu xuất
            </header>
            <div class="panel-body">
                @if($phieuXuat->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã phiếu xuất</th>
                                    <th>Ngày xuất</th>
                                    <th>Nông sản</th>
                                    <th>Số lượng xuất (kg)</th>
                                    <th>Trị giá (VNĐ)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($phieuXuat as $index => $px)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>PX{{ str_pad($px->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($px->Ngay)->format('d/m/Y') }}</td>
                                    <td>{{ $px->TenNongSan }}</td>
                                    <td><strong>{{ number_format($px->TongSoLuong, 0, ',', '.') }} kg</strong></td>
                                    <td class="text-success"><strong>{{ number_format($px->TriGia, 0, ',', '.') }} VNĐ</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-right"><strong>Tổng cộng:</strong></td>
                                    <td><strong>{{ number_format($phieuXuat->sum('TongSoLuong'), 0, ',', '.') }} kg</strong></td>
                                    <td class="text-success"><strong>{{ number_format($phieuXuat->sum('TriGia'), 0, ',', '.') }} VNĐ</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <p class="text-center text-muted">Chưa có phiếu xuất nào.</p>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
