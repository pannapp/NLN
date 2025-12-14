@extends('layouts.kho')

@section('title', 'Danh sách phiếu xuất')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-truck"></i> Danh sách phiếu xuất</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i>Phiếu xuất</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Danh sách phiếu xuất
                <a href="{{ route('kho.phieuxuat.create') }}" class="btn btn-primary btn-sm pull-right">
                    <i class="fa fa-plus"></i> Tạo phiếu xuất
                </a>
            </header>
            <div class="panel-body">
                @if($phieuXuat->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr class="info">
                                    <th width="50">STT</th>
                                    <th>Mã phiếu</th>
                                    <th>Ngày xuất</th>
                                    <th>Kho</th>
                                    <th>Khách hàng</th>
                                    <th>Đơn hàng</th>
                                    <th class="text-right">Trị giá (VNĐ)</th>
                                    <th>Trạng thái</th>
                                    <th class="text-center" width="150">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($phieuXuat as $index => $px)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td><strong>PX{{ str_pad($px->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($px->Ngay)->format('d/m/Y') }}</td>
                                    <td>{{ $px->TenKho }}</td>
                                    <td>{{ $px->TenKhachHang }}</td>
                                    <td>DH{{ str_pad($px->DonHangId, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td class="text-right text-success"><strong>{{ number_format($px->TriGia, 0, ',', '.') }}</strong></td>
                                    <td>
                                        <form action="{{ route('kho.phieuxuat.update', $px->id) }}" method="POST" class="form-inline">
                                            @csrf
                                            @method('PUT')
                                            <select name="TrangThai" class="form-control input-sm" style="width: 120px;" onchange="this.form.submit()">
                                                <option value="Chờ xuất" {{ $px->TrangThai == 'Chờ xuất' ? 'selected' : '' }}>Chờ xuất</option>
                                                <option value="Đang giao" {{ $px->TrangThai == 'Đang giao' ? 'selected' : '' }}>Đang giao</option>
                                                <option value="Đã xuất" {{ $px->TrangThai == 'Đã xuất' ? 'selected' : '' }}>Đã xuất</option>
                                                <option value="Hủy" {{ $px->TrangThai == 'Hủy' ? 'selected' : '' }}>Hủy</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('kho.phieuxuat.show', $px->id) }}" class="btn btn-success btn-xs">
                                            <i class="fa fa-eye"></i> Chi tiết
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <i class="fa fa-exclamation-triangle"></i> Chưa có phiếu xuất nào.
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
