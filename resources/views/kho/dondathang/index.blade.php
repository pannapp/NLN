@extends('layouts.kho')

@section('title', 'Đơn đặt hàng chờ xử lý')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-shopping-cart"></i> Đơn đặt hàng chờ xử lý</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i><a href="{{ route('kho.phieuxuat.index') }}">Phiếu xuất</a></li>
            <li><i class="fa fa-shopping-cart"></i>Đơn đặt hàng</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Danh sách đơn hàng chờ tạo phiếu xuất
            </header>
            <div class="panel-body">
                @if($donDatHang->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr class="info">
                                    <th width="50">STT</th>
                                    <th>Mã đơn</th>
                                    <th>Ngày đặt</th>
                                    <th>Khách hàng</th>
                                    <th>SĐT</th>
                                    <th>Địa chỉ giao</th>
                                    <th class="text-right">Đặt cọc (VNĐ)</th>
                                    <th class="text-right">Tổng tiền (VNĐ)</th>
                                    <th class="text-center">Trạng thái</th>
                                    <th class="text-center" width="180">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($donDatHang as $index => $dh)
                                <tr>
                                    <td class="text-center">{{ $donDatHang->firstItem() + $index }}</td>
                                    <td><strong>DH{{ str_pad($dh->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($dh->NgayDat)->format('d/m/Y') }}</td>
                                    <td>{{ $dh->TenKhachHang }}</td>
                                    <td>{{ $dh->SDT }}</td>
                                    <td>{{ $dh->DiaChi }}, {{ $dh->TinhThanh }}</td>
                                    <td class="text-right">{{ number_format($dh->DatCoc, 0, ',', '.') }}</td>
                                    <td class="text-right text-success"><strong>{{ number_format($dh->TongTien, 0, ',', '.') }}</strong></td>
                                    <td class="text-center">
                                        <span class="label label-warning">{{ $dh->TrangThai }}</span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('kho.dondathang.show', $dh->id) }}" 
                                           class="btn btn-info btn-xs" title="Xem chi tiết">
                                            <i class="fa fa-eye"></i> Chi tiết
                                        </a>
                                        <a href="{{ route('kho.phieuxuat.create', ['dh_id' => $dh->id]) }}" 
                                           class="btn btn-success btn-xs" title="Tạo phiếu xuất">
                                            <i class="fa fa-plus"></i> Tạo PX
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="text-center">
                        {{ $donDatHang->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> Không có đơn hàng nào đang chờ xử lý.
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
