@extends('layouts.kho')

@section('title', 'Chi tiết phiếu xuất')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-list-alt"></i> Chi tiết phiếu xuất</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i><a href="{{ route('kho.phieuxuat.index') }}">Phiếu xuất</a></li>
            <li><i class="fa fa-list-alt"></i>Chi tiết phiếu xuất</li>
        </ol>
    </div>
</div>

@if ($phieuXuat)
<div class="row">
    <div class="col-lg-12">
        <section class="panel panel-info">
            <header class="panel-heading">
                <h4 style="display: inline-block; margin: 0;"><i class="fa fa-info-circle"></i> Thông tin phiếu xuất PX{{ str_pad($phieuXuat->id, 5, '0', STR_PAD_LEFT) }}</h4>
            </header>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-condensed">
                            <tr>
                                <td width="140"><strong>Mã phiếu xuất:</strong></td>
                                <td><strong>PX{{ str_pad($phieuXuat->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Khách hàng:</strong></td>
                                <td>{{ $phieuXuat->TenKhachHang }}</td>
                            </tr>
                            <tr>
                                <td><strong>Ngày đặt:</strong></td>
                                <td>{{ \Carbon\Carbon::parse($phieuXuat->NgayDat)->format('d/m/Y') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-condensed">
                            <tr>
                                <td width="140"><strong>Ngày xuất:</strong></td>
                                <td>{{ \Carbon\Carbon::parse($phieuXuat->Ngay)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Trị giá:</strong></td>
                                <td class="text-success"><strong>{{ number_format($phieuXuat->TriGia, 0, ',', '.') }} VNĐ</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Trạng thái:</strong></td>
                                <td>
                                    @if($phieuXuat->TrangThai == 'Chờ xuất')
                                        <span class="label label-warning">{{ $phieuXuat->TrangThai }}</span>
                                    @elseif($phieuXuat->TrangThai == 'Đã xuất')
                                        <span class="label label-success">{{ $phieuXuat->TrangThai }}</span>
                                    @elseif($phieuXuat->TrangThai == 'Đang giao')
                                        <span class="label label-info">{{ $phieuXuat->TrangThai }}</span>
                                    @else
                                        <span class="label label-default">{{ $phieuXuat->TrangThai }}</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endif

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Danh sách chi tiết phiếu xuất
                <div class="pull-right">
                    @if($pxId)
                    <a href="{{ route('kho.chitietpx.create', ['px_id' => $pxId]) }}" class="btn btn-primary btn-sm" style="margin-top: -5px;">
                        <i class="fa fa-plus"></i> Thêm chi tiết
                    </a>
                    @endif
                    <a href="{{ route('kho.phieuxuat.index') }}" class="btn btn-default btn-sm" style="margin-top: -5px;">
                        <i class="fa fa-arrow-left"></i> Quay lại
                    </a>
                </div>
            </header>
            <div class="panel-body">
                @if($chiTietPX->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr class="info">
                                    <th width="50">STT</th>
                                    <th>Phiếu xuất</th>
                                    <th>Lô hàng</th>
                                    <th>Nông sản</th>
                                    <th class="text-right">Số lượng xuất</th>
                                    <th class="text-center">Đơn vị</th>
                                    <th class="text-right">SL tồn (LH)</th>
                                    <th class="text-center">Ngày SX</th>
                                    <th class="text-center">HSD</th>
                                    <th class="text-center" width="120">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($chiTietPX as $index => $ct)
                                <tr>
                                    <td class="text-center">{{ $chiTietPX->firstItem() + $index }}</td>
                                    <td><strong>PX{{ str_pad($ct->PX_id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td><strong>LH{{ str_pad($ct->LH_id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td>{{ $ct->TenNongSan }}</td>
                                    <td class="text-right"><strong>{{ number_format($ct->SoLuong, 0, ',', '.') }}</strong></td>
                                    <td class="text-center">{{ $ct->DonViTinh }}</td>
                                    <td class="text-right">
                                        @if($ct->LH_SoLuongTon == 0)
                                            <span class="text-danger">{{ number_format($ct->LH_SoLuongTon, 0, ',', '.') }}</span>
                                        @else
                                            {{ number_format($ct->LH_SoLuongTon, 0, ',', '.') }}
                                        @endif
                                    </td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($ct->NgaySX)->format('d/m/Y') }}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($ct->HSD)->format('d/m/Y') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('kho.chitietpx.edit', ['pxId' => $ct->PX_id, 'lhId' => $ct->LH_id]) }}" 
                                           class="btn btn-info btn-xs" title="Sửa">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('kho.chitietpx.destroy', ['pxId' => $ct->PX_id, 'lhId' => $ct->LH_id]) }}" 
                                              method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs" 
                                                    onclick="return confirm('Bạn có chắc chắn muốn xóa?')" title="Xóa">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="text-center">
                        {{ $chiTietPX->appends(['px_id' => $pxId])->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i>
                        @if($pxId)
                            Chưa có chi tiết phiếu xuất nào. <a href="{{ route('kho.chitietpx.create', ['px_id' => $pxId]) }}">Thêm mới</a>
                        @else
                            Vui lòng chọn phiếu xuất từ <a href="{{ route('kho.phieuxuat.index') }}">danh sách phiếu xuất</a>
                        @endif
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
