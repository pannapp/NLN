@extends('layouts.kho')

@section('title', 'Sửa chi tiết phiếu xuất')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-edit"></i> Sửa chi tiết phiếu xuất</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i><a href="{{ route('kho.phieuxuat.index') }}">Phiếu xuất</a></li>
            <li><i class="fa fa-eye"></i><a href="{{ route('kho.phieuxuat.show', $phieuXuat->id) }}">PX{{ str_pad($phieuXuat->id, 5, '0', STR_PAD_LEFT) }}</a></li>
            <li><i class="fa fa-edit"></i>Sửa chi tiết</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Sửa chi tiết phiếu xuất
            </header>
            <div class="panel-body">
                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
                    </div>
                @endif
                
                <form action="{{ route('kho.phieuxuat.chitiet.update', [$phieuXuat->id, $chiTiet->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label>Lô hàng</label>
                        <input type="text" class="form-control" value="{{ $chiTiet->MaLoHang }} - {{ $chiTiet->TenNongSan }}" disabled>
                        <div class="text-info" style="margin-top: 5px;">
                            <strong>Số lượng tồn khả dụng:</strong> {{ number_format($chiTiet->SoLuongTon + $chiTiet->SoLuongXuat, 0) }}
                            <small class="text-muted">(Tồn hiện tại: {{ number_format($chiTiet->SoLuongTon, 0) }} + Đã xuất: {{ number_format($chiTiet->SoLuongXuat, 0) }})</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Số lượng xuất <span class="text-danger">*</span></label>
                        <input type="number" name="SoLuongXuat" class="form-control" 
                               value="{{ old('SoLuongXuat', $chiTiet->SoLuongXuat) }}" 
                               min="1" 
                               max="{{ $chiTiet->SoLuongTon + $chiTiet->SoLuongXuat }}" 
                               step="1" required>
                        @error('SoLuongXuat')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Đơn giá xuất (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" name="DonGiaXuat" class="form-control" 
                               value="{{ old('DonGiaXuat', $chiTiet->DonGiaXuat) }}" 
                               min="0" step="0.01" required>
                        @error('DonGiaXuat')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Cập nhật</button>
                        <a href="{{ route('kho.phieuxuat.show', $phieuXuat->id) }}" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection
