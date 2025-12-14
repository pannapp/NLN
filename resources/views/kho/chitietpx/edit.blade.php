@extends('layouts.kho')

@section('title', 'Sửa chi tiết phiếu xuất')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-edit"></i> Sửa chi tiết phiếu xuất</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i><a href="{{ route('kho.phieuxuat.index') }}">Phiếu xuất</a></li>
            <li><i class="fa fa-list-alt"></i><a href="{{ route('kho.chitietpx.index', ['px_id' => $pxId]) }}">Chi tiết phiếu xuất</a></li>
            <li><i class="fa fa-edit"></i>Chỉnh sửa</li>
        </ol>
    </div>
</div>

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
                        </table>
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
                Form sửa chi tiết phiếu xuất
            </header>
            <div class="panel-body">
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <strong><i class="fa fa-exclamation-triangle"></i> Có lỗi xảy ra:</strong>
                        <ul style="margin-bottom: 0; margin-top: 5px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="form-horizontal" method="POST" 
                      action="{{ route('kho.chitietpx.update', ['pxId' => $pxId, 'lhId' => $lhId]) }}" style="margin-top: 20px;">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="col-sm-3 col-md-2 control-label">Lô hàng</label>
                        <div class="col-sm-9 col-md-6">
                            <div class="panel panel-default" style="margin-bottom: 0;">
                                <div class="panel-body" style="padding: 10px;">
                                    <p style="margin: 0;"><strong><i class="fa fa-cube"></i> LH{{ str_pad($loHang->id, 5, '0', STR_PAD_LEFT) }} - {{ $loHang->TenNongSan }}</strong></p>
                                    <hr style="margin: 8px 0;">
                                    <table class="table table-condensed" style="margin: 0;">
                                        <tr>
                                            <td width="130"><strong>Số lượng:</strong></td>
                                            <td>{{ number_format($loHang->SoLuong, 0, ',', '.') }} {{ $loHang->TenDonVi }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Số lượng tồn:</strong></td>
                                            <td class="text-info"><strong>{{ number_format($loHang->SoLuongTon, 0, ',', '.') }} {{ $loHang->TenDonVi }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Ngày SX:</strong></td>
                                            <td>{{ \Carbon\Carbon::parse($loHang->NgaySX)->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>HSD:</strong></td>
                                            <td>{{ \Carbon\Carbon::parse($loHang->HSD)->format('d/m/Y') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <span class="help-block"><i class="fa fa-lock"></i> Không thể thay đổi lô hàng khi sửa chi tiết</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-3 col-md-2 control-label">Số lượng <span class="text-danger">*</span></label>
                        <div class="col-sm-9 col-md-6">
                            <input type="number" class="form-control" name="SoLuong" id="soLuong" 
                                   value="{{ old('SoLuong', $chiTiet->SoLuong) }}" 
                                   min="1" 
                                   step="0.01"
                                   max="{{ $loHang->SoLuongTon + $chiTiet->SoLuong }}" 
                                   required>
                            <span class="help-block" id="soLuongHelp" style="margin-top: 5px;">
                                <i class="fa fa-info-circle"></i> 
                                Số lượng cũ: <strong>{{ number_format($chiTiet->SoLuong, 0, ',', '.') }}</strong>. 
                                Số lượng tồn: <strong>{{ number_format($loHang->SoLuongTon, 0, ',', '.') }}</strong>. 
                                Tối đa: <strong>{{ number_format($loHang->SoLuongTon + $chiTiet->SoLuong, 0, ',', '.') }}</strong>
                            </span>
                            @error('SoLuong')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-3 col-md-2 control-label">Đơn vị tính <span class="text-danger">*</span></label>
                        <div class="col-sm-9 col-md-6">
                            <input type="text" class="form-control" name="DonViTinh" 
                                   value="{{ old('DonViTinh', $chiTiet->DonViTinh) }}" 
                                   maxlength="50" required>
                            @error('DonViTinh')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-9 col-md-6 col-sm-offset-3 col-md-offset-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Cập nhật chi tiết
                            </button>
                            <a href="{{ route('kho.chitietpx.index', ['px_id' => $pxId]) }}" class="btn btn-default">
                                <i class="fa fa-arrow-left"></i> Quay lại
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>

@section('extra-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const soLuongInput = document.getElementById('soLuong');
    const soLuongHelp = document.getElementById('soLuongHelp');
    const max = parseFloat(soLuongInput.max);
    const oldValue = {{ $chiTiet->SoLuong }};
    const tonKho = {{ $loHang->SoLuongTon }};

    soLuongInput.addEventListener('input', function() {
        const value = parseFloat(this.value);
        
        if (value > max) {
            this.setCustomValidity('Số lượng không được vượt quá số lượng tồn kho');
            soLuongHelp.innerHTML = '<i class="fa fa-exclamation-triangle"></i> <strong>Lỗi:</strong> Số lượng không được vượt quá ' + 
                                   max.toLocaleString('vi-VN');
            soLuongHelp.style.color = '#a94442';
        } else {
            this.setCustomValidity('');
            soLuongHelp.innerHTML = '<i class="fa fa-info-circle"></i> ' + 
                                   'Số lượng cũ: <strong>' + oldValue.toLocaleString('vi-VN') + '</strong>. ' + 
                                   'Số lượng tồn: <strong>' + tonKho.toLocaleString('vi-VN') + '</strong>. ' + 
                                   'Tối đa: <strong>' + max.toLocaleString('vi-VN') + '</strong>';
            soLuongHelp.style.color = '#3a87ad';
        }
    });
});
</script>
@endsection
@endsection
