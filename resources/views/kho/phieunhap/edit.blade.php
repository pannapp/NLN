@extends('layouts.kho')

@section('title', 'Sửa phiếu nhập')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-edit"></i> Sửa phiếu nhập</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-download"></i><a href="{{ route('kho.phieunhap.index') }}">Phiếu nhập</a></li>
            <li><i class="fa fa-edit"></i>Sửa</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                <h4><i class="fa fa-edit"></i> Cập nhật thông tin phiếu nhập #PN{{ str_pad($phieuNhap->id, 5, '0', STR_PAD_LEFT) }}</h4>
            </header>
            <div class="panel-body">
                <form action="{{ route('kho.phieunhap.update', $phieuNhap->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho <span class="text-danger">*</span></label>
                                <select name="K_id" class="form-control" required>
                                    <option value="">-- Chọn kho --</option>
                                    @foreach($kho as $k)
                                        <option value="{{ $k->id }}" 
                                            {{ (old('K_id', $phieuNhap->K_id) == $k->id) ? 'selected' : '' }}>
                                            {{ $k->Ten }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('K_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nhật ký nông sản</label>
                                <div class="form-control" style="background-color: #f5f5f5; height: auto; padding: 10px;">
                                    <strong>NK{{ str_pad($nhatKy->id, 5, '0', STR_PAD_LEFT) }}</strong> - 
                                    {{ $nhatKy->TenNongSan }} ({{ $nhatKy->TenNongDan }})<br>
                                    <small class="text-muted">
                                        Thu hoạch: {{ date('d/m/Y', strtotime($nhatKy->NgayThuHoach)) }} - 
                                        Ước lượng: {{ number_format($nhatKy->UocLuongSoLuong, 0) }}
                                    </small>
                                </div>
                                <input type="hidden" name="NKNS_id" value="{{ $phieuNhap->NKNS_id }}">
                                <small class="text-info"><i class="fa fa-info-circle"></i> Không thể thay đổi nhật ký nông sản</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày nhập <span class="text-danger">*</span></label>
                                <input type="date" name="Ngay" class="form-control" 
                                       value="{{ old('Ngay', $phieuNhap->Ngay) }}" required>
                                @error('Ngay')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Trạng thái <span class="text-danger">*</span></label>
                                <select name="TrangThai" class="form-control" required>
                                    <option value="Chờ nhập" {{ old('TrangThai', $phieuNhap->TrangThai) == 'Chờ nhập' ? 'selected' : '' }}>Chờ nhập</option>
                                    <option value="Đã nhập" {{ old('TrangThai', $phieuNhap->TrangThai) == 'Đã nhập' ? 'selected' : '' }}>Đã nhập</option>
                                    <option value="Hoàn thành" {{ old('TrangThai', $phieuNhap->TrangThai) == 'Hoàn thành' ? 'selected' : '' }}>Hoàn thành</option>
                                </select>
                                @error('TrangThai')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Số lượng <span class="text-danger">*</span></label>
                                <input type="number" name="SoLuong" class="form-control" 
                                       value="{{ old('SoLuong', $phieuNhap->SoLuong) }}" min="1" required>
                                @error('SoLuong')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Đơn giá (VNĐ) <span class="text-danger">*</span></label>
                                <input type="number" name="DonGia" class="form-control" 
                                       value="{{ old('DonGia', $phieuNhap->DonGia) }}" min="0" step="0.01" required>
                                @error('DonGia')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Số lượng trả về <span class="text-danger">*</span></label>
                                <input type="number" name="SoLuongTraVe" class="form-control" 
                                       value="{{ old('SoLuongTraVe', $phieuNhap->SoLuongTraVe) }}" min="0" step="0.01" required>
                                @error('SoLuongTraVe')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Cập nhật
                        </button>
                        <a href="{{ route('kho.phieunhap.index') }}" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection
