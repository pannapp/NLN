@extends('layouts.kho')

@section('title', 'Thêm phiếu nhập')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-plus"></i> Thêm phiếu nhập</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-download"></i><a href="{{ route('kho.phieunhap.index') }}">Phiếu nhập</a></li>
            <li><i class="fa fa-plus"></i>Thêm mới</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                <h4><i class="fa fa-edit"></i> Thông tin phiếu nhập</h4>
            </header>
            <div class="panel-body">
                <form action="{{ route('kho.phieunhap.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho <span class="text-danger">*</span></label>
                                <select name="K_id" class="form-control" required>
                                    <option value="">-- Chọn kho --</option>
                                    @foreach($kho as $k)
                                        <option value="{{ $k->id }}" {{ old('K_id') == $k->id ? 'selected' : '' }}>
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
                                <label>Nhật ký nông sản <span class="text-danger">*</span></label>
                                <select name="NKNS_id" class="form-control" required>
                                    <option value="">-- Chọn nhật ký --</option>
                                    @foreach($nhatKy as $nk)
                                        <option value="{{ $nk->id }}" {{ old('NKNS_id') == $nk->id ? 'selected' : '' }}>
                                            NK{{ str_pad($nk->id, 5, '0', STR_PAD_LEFT) }} - {{ $nk->TenNongSan }} 
                                            ({{ $nk->TenNongDan }}) - Thu hoạch: {{ date('d/m/Y', strtotime($nk->NgayThuHoach)) }} 
                                            (còn {{ $nk->SoNgayConLai }} ngày) - Ước lượng: {{ number_format($nk->UocLuongSoLuong, 0) }}
                                        </option>
                                    @endforeach
                                </select>
                                @if($nhatKy->count() == 0)
                                    <small class="text-muted">Không có nhật ký nào sẵn sàng (chưa có phiếu nhập và thu hoạch sau 2 ngày)</small>
                                @endif
                                @error('NKNS_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày nhập <span class="text-danger">*</span></label>
                                <input type="date" name="Ngay" class="form-control" 
                                       value="{{ old('Ngay', date('Y-m-d')) }}" required>
                                @error('Ngay')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Trạng thái <span class="text-danger">*</span></label>
                                <select name="TrangThai" class="form-control" required>
                                    <option value="Chờ nhập" {{ old('TrangThai') == 'Chờ nhập' ? 'selected' : '' }}>Chờ nhập</option>
                                    <option value="Đã nhập" {{ old('TrangThai') == 'Đã nhập' ? 'selected' : '' }}>Đã nhập</option>
                                    <option value="Hoàn thành" {{ old('TrangThai') == 'Hoàn thành' ? 'selected' : '' }}>Hoàn thành</option>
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
                                       value="{{ old('SoLuong') }}" min="1" required>
                                @error('SoLuong')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Đơn giá (VNĐ) <span class="text-danger">*</span></label>
                                <input type="number" name="DonGia" class="form-control" 
                                       value="{{ old('DonGia') }}" min="0" step="0.01" required>
                                @error('DonGia')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Số lượng trả về <span class="text-danger">*</span></label>
                                <input type="number" name="SoLuongTraVe" class="form-control" 
                                       value="{{ old('SoLuongTraVe', 0) }}" min="0" step="0.01" required>
                                @error('SoLuongTraVe')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Lưu phiếu nhập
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
