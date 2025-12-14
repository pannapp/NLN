@extends('layouts.kho')

@section('title', 'Sửa lô hàng')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-edit"></i> Sửa thông tin lô hàng</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-cubes"></i><a href="{{ route('kho.lohang.index') }}">Lô hàng</a></li>
            <li><i class="fa fa-edit"></i>Sửa</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Thông tin lô hàng
            </header>
            <div class="panel-body">
                <form action="{{ route('kho.lohang.update', $loHang->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label>Phiếu nhập <span class="text-danger">*</span></label>
                        <select name="PN_id" class="form-control" required>
                            @foreach($phieuNhap as $pn)
                                <option value="{{ $pn->id }}" {{ $loHang->PN_id == $pn->id ? 'selected' : '' }}>
                                    PN{{ str_pad($pn->id, 5, '0', STR_PAD_LEFT) }} - {{ $pn->TenNongSan }} - {{ \Carbon\Carbon::parse($pn->Ngay)->format('d/m/Y') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Đơn vị tính <span class="text-danger">*</span></label>
                        <select name="DV_id" class="form-control" required>
                            @foreach($donViTinh as $dv)
                                <option value="{{ $dv->id }}" {{ $loHang->DV_id == $dv->id ? 'selected' : '' }}>{{ $dv->Ten }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Ngày sản xuất <span class="text-danger">*</span></label>
                        <input type="date" name="NgaySX" class="form-control" value="{{ $loHang->NgaySX }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Hạn sử dụng <span class="text-danger">*</span></label>
                        <input type="date" name="HSD" class="form-control" value="{{ $loHang->HSD }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Số lượng <span class="text-danger">*</span></label>
                        <input type="number" name="SoLuong" id="soLuong" class="form-control" value="{{ $loHang->SoLuong }}" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Số lượng tồn <span class="text-danger">*</span></label>
                        <input type="number" name="SoLuongTon" id="soLuongTon" class="form-control" value="{{ $loHang->SoLuongTon }}" min="0" required>
                        <small class="text-muted">Số lượng tồn phải nhỏ hưn hoặc bằng số lượng</small>
                        @error('SoLuongTon')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Định lượng (kg) <span class="text-danger">*</span></label>
                        <input type="number" name="DinhLuong" class="form-control" value="{{ $loHang->DinhLuong }}" min="0" step="0.01" required>
                        <small class="text-muted">Khối lượng mỗi đơn vị</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Trạng thái <span class="text-danger">*</span></label>
                        <select name="TrangThai" class="form-control" required>
                            <option value="Còn hàng" {{ $loHang->TrangThai == 'Còn hàng' ? 'selected' : '' }}>Còn hàng</option>
                            <option value="Hết hàng" {{ $loHang->TrangThai == 'Hết hàng' ? 'selected' : '' }}>Hết hàng</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Cập nhật</button>
                        <a href="{{ route('kho.lohang.index') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Quay lại</a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection

@section('extra-js')
<script>
$(document).ready(function() {
    $('#soLuong, #soLuongTon').on('input', function() {
        var soLuong = parseInt($('#soLuong').val()) || 0;
        var soLuongTon = parseInt($('#soLuongTon').val()) || 0;
        
        if (soLuongTon > soLuong) {
            $('#soLuongTon').get(0).setCustomValidity('Số lượng tồn phải nhỏ hưn hoặc bằng số lượng');
        } else {
            $('#soLuongTon').get(0).setCustomValidity('');
        }
    });
});
</script>
@endsection
