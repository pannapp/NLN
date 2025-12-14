@extends('layouts.kho')

@section('title', 'Thêm chi tiết phiếu xuất')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-plus-circle"></i> Thêm chi tiết phiếu xuất</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i><a href="{{ route('kho.phieuxuat.index') }}">Phiếu xuất</a></li>
            <li><i class="fa fa-list-alt"></i><a href="{{ route('kho.chitietpx.index', ['px_id' => $pxId]) }}">Chi tiết phiếu xuất</a></li>
            <li><i class="fa fa-plus-circle"></i>Thêm mới</li>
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
                            <tr>
                                <td><strong>Trạng thái:</strong></td>
                                <td>
                                    @if($phieuXuat->TrangThai == 'Chờ xuất')
                                        <span class="label label-warning">{{ $phieuXuat->TrangThai }}</span>
                                    @elseif($phieuXuat->TrangThai == 'Đã xuất')
                                        <span class="label label-success">{{ $phieuXuat->TrangThai }}</span>
                                    @else
                                        <span class="label label-info">{{ $phieuXuat->TrangThai }}</span>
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

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Form thêm chi tiết phiếu xuất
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

                <form class="form-horizontal" method="POST" action="{{ route('kho.chitietpx.store') }}" style="margin-top: 20px;">
                    @csrf
                    <input type="hidden" name="PX_id" value="{{ $pxId }}">

                    <div class="form-group">
                        <label class="col-sm-3 col-md-2 control-label">Lô hàng <span class="text-danger">*</span></label>
                        <div class="col-sm-9 col-md-6">
                            <select class="form-control" name="LH_id" id="loHang" required>
                                <option value="">-- Chọn lô hàng --</option>
                                @foreach($loHang as $lh)
                                <option value="{{ $lh->id }}" 
                                        data-soluong="{{ $lh->SoLuongTon }}"
                                        data-donvi="{{ $lh->TenDonVi }}"
                                        {{ old('LH_id') == $lh->id ? 'selected' : '' }}>
                                    LH{{ str_pad($lh->id, 5, '0', STR_PAD_LEFT) }} - {{ $lh->TenNongSan }} 
                                    (Tồn: {{ number_format($lh->SoLuongTon, 0, ',', '.') }} {{ $lh->TenDonVi }}, 
                                    HSD: {{ \Carbon\Carbon::parse($lh->HSD)->format('d/m/Y') }})
                                </option>
                                @endforeach
                            </select>
                            @error('LH_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-3 col-md-2 control-label">Số lượng <span class="text-danger">*</span></label>
                        <div class="col-sm-9 col-md-6">
                            <input type="number" class="form-control" name="SoLuong" id="soLuong" 
                                   value="{{ old('SoLuong') }}" min="1" step="0.01" required>
                            <span class="help-block" id="soLuongHelp" style="margin-top: 5px;"></span>
                            @error('SoLuong')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-3 col-md-2 control-label">Đơn vị tính <span class="text-danger">*</span></label>
                        <div class="col-sm-9 col-md-6">
                            <input type="text" class="form-control" name="DonViTinh" id="donViTinh" 
                                   value="{{ old('DonViTinh') }}" maxlength="50" readonly required>
                            <span class="help-block">Đơn vị tính tự động điền theo lô hàng</span>
                            @error('DonViTinh')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-9 col-md-6 col-sm-offset-3 col-md-offset-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Lưu chi tiết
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
    const loHangSelect = document.getElementById('loHang');
    const soLuongInput = document.getElementById('soLuong');
    const donViTinhInput = document.getElementById('donViTinh');
    const soLuongHelp = document.getElementById('soLuongHelp');

    loHangSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const soLuongTon = selectedOption.getAttribute('data-soluong');
        const donVi = selectedOption.getAttribute('data-donvi');
        
        if (soLuongTon && donVi) {
            soLuongInput.max = soLuongTon;
            donViTinhInput.value = donVi;
            soLuongHelp.innerHTML = '<i class="fa fa-info-circle"></i> Số lượng tồn kho: <strong>' + 
                                    parseFloat(soLuongTon).toLocaleString('vi-VN') + ' ' + donVi + '</strong>';
            soLuongHelp.style.color = '#3a87ad';
            soLuongInput.value = '';
        } else {
            soLuongInput.max = '';
            donViTinhInput.value = '';
            soLuongHelp.textContent = '';
        }
    });

    soLuongInput.addEventListener('input', function() {
        const max = parseFloat(this.max);
        const value = parseFloat(this.value);
        
        if (max && value > max) {
            this.setCustomValidity('Số lượng không được vượt quá số lượng tồn kho');
            soLuongHelp.innerHTML = '<i class="fa fa-exclamation-triangle"></i> <strong>Lỗi:</strong> Số lượng không được vượt quá ' + 
                                   max.toLocaleString('vi-VN');
            soLuongHelp.style.color = '#a94442';
        } else {
            this.setCustomValidity('');
            const selectedOption = loHangSelect.options[loHangSelect.selectedIndex];
            const donVi = selectedOption.getAttribute('data-donvi');
            if (max && donVi) {
                soLuongHelp.innerHTML = '<i class="fa fa-info-circle"></i> Số lượng tồn kho: <strong>' + 
                                       max.toLocaleString('vi-VN') + ' ' + donVi + '</strong>';
                soLuongHelp.style.color = '#3a87ad';
            }
        }
    });
});
</script>
@endsection
@endsection
