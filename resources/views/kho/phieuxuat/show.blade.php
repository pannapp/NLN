@extends('layouts.kho')

@section('title', 'Chi tiết phiếu xuất')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-eye"></i> Chi tiết phiếu xuất</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i><a href="{{ route('kho.phieuxuat.index') }}">Phiếu xuất</a></li>
            <li><i class="fa fa-eye"></i>Chi tiết</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Thông tin phiếu xuất PX{{ str_pad($phieuXuat->id, 5, '0', STR_PAD_LEFT) }}
            </header>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Ngày xuất:</strong> {{ \Carbon\Carbon::parse($phieuXuat->Ngay)->format('d/m/Y') }}</p>
                        <p><strong>Kho:</strong> {{ $phieuXuat->TenKho }}</p>
                        <p><strong>Khách hàng:</strong> {{ $phieuXuat->TenKhachHang }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Đơn hàng:</strong> <a href="{{ route('kho.dondathang.show', $phieuXuat->DonHangId) }}">DH{{ str_pad($phieuXuat->DonHangId, 5, '0', STR_PAD_LEFT) }}</a></p>
                        <p><strong>Trị giá:</strong> <span class="text-success"><strong>{{ number_format($phieuXuat->TriGia, 0, ',', '.') }} VNĐ</strong></span></p>
                        <p><strong>Trạng thái:</strong> 
                            @if($phieuXuat->TrangThai == 'Đã xuất')
                                <span class="label label-success">{{ $phieuXuat->TrangThai }}</span>
                            @else
                                <span class="label label-warning">{{ $phieuXuat->TrangThai }}</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                <i class="fa fa-list-alt"></i> Chi tiết đơn hàng cần giao ({{ $chiTietDH->count() }} sản phẩm)
            </header>
            <div class="panel-body">
                @if($chiTietDH->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr class="info">
                                    <th width="50">STT</th>
                                    <th>Nông sản</th>
                                    <th class="text-right">Số lượng cần giao</th>
                                    <th>Đơn vị</th>
                                    <th class="text-right">Đơn giá (VNĐ)</th>
                                    <th class="text-right">Thành tiền (VNĐ)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($chiTietDH as $index => $ct)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td><span class="label label-info">{{ $ct->TenNongSan }}</span></td>
                                    <td class="text-right"><strong>{{ number_format($ct->SoLuong, 0, ',', '.') }}</strong></td>
                                    <td>{{ $ct->DonViTinh }}</td>
                                    <td class="text-right">{{ number_format($ct->DonGia, 0, ',', '.') }}</td>
                                    <td class="text-right text-info"><strong>{{ number_format($ct->ThanhTien, 0, ',', '.') }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="active">
                                    <td colspan="5" class="text-right"><strong>Tổng giá trị đơn hàng:</strong></td>
                                    <td class="text-right text-info"><strong style="font-size: 16px;">{{ number_format($chiTietDH->sum('ThanhTien'), 0, ',', '.') }} VNĐ</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <i class="fa fa-warning"></i> Không có chi tiết đơn hàng.
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                <i class="fa fa-cube"></i> Chi tiết nông sản xuất kho ({{ $chiTietPX->count() }} sản phẩm)
                <a href="{{ route('kho.phieuxuat.chitiet.create', $phieuXuat->id) }}" class="btn btn-primary btn-sm pull-right">
                    <i class="fa fa-plus"></i> Thêm chi tiết xuất kho
                </a>
            </header>
            <div class="panel-body">
                
                @if($chiTietPX->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr class="success">
                                    <th width="50">STT</th>
                                    <th>Nông sản</th>
                                    <th>Mã lô hàng</th>
                                    <th class="text-right">Số lượng xuất</th>
                                    <th>Đơn vị</th>
                                    <th class="text-right">Đơn giá xuất (VNĐ)</th>
                                    <th class="text-right">Thành tiền (VNĐ)</th>
                                    <th class="text-center" width="150">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($chiTietPX as $index => $ct)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td><span class="label label-success">{{ $ct->TenNongSan }}</span></td>
                                    <td><strong>LH{{ str_pad($ct->MaLoHang, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td class="text-right"><strong>{{ number_format($ct->SoLuongXuat, 0, ',', '.') }}</strong></td>
                                    <td>{{ $ct->DonViTinh }}</td>
                                    <td class="text-right">{{ number_format($ct->DonGiaXuat, 0, ',', '.') }}</td>
                                    <td class="text-right text-success"><strong>{{ number_format($ct->ThanhTien, 0, ',', '.') }}</strong></td>
                                    <td class="text-center">
                                        <a href="{{ route('kho.phieuxuat.chitiet.edit', [$phieuXuat->id, $ct->LH_id]) }}" class="btn btn-info btn-xs">
                                            <i class="fa fa-edit"></i> Sửa
                                        </a>
                                        <form action="{{ route('kho.phieuxuat.chitiet.destroy', [$phieuXuat->id, $ct->LH_id]) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Bạn có chắc muốn xóa?')">
                                                <i class="fa fa-trash"></i> Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="active">
                                    <td colspan="6" class="text-right"><strong>Tổng đã xuất:</strong></td>
                                    <td class="text-right text-success" colspan="2"><strong style="font-size: 16px;">{{ number_format($chiTietPX->sum('ThanhTien'), 0, ',', '.') }} VNĐ</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> Chưa có chi tiết xuất kho. 
                        <a href="{{ route('kho.phieuxuat.chitiet.create', $phieuXuat->id) }}" class="btn btn-sm btn-primary">
                            <i class="fa fa-plus"></i> Thêm chi tiết ngay
                        </a>
                    </div>
                @endif
                
                <div style="margin-top: 15px;">
                    <a href="{{ route('kho.phieuxuat.index') }}" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Quay lại danh sách
                    </a>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
