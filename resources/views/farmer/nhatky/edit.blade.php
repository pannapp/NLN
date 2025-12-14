@extends('layouts.farmer')

@section('title', 'Sửa nhật ký nông sản')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-edit"></i> Sửa nhật ký nông sản</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('farmer.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-book"></i><a href="{{ route('farmer.nhatky.index') }}">Nhật ký nông sản</a></li>
            <li><i class="fa fa-edit"></i>Sửa</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Thông tin nhật ký
            </header>
            <div class="panel-body">
                <form action="{{ route('farmer.nhatky.update', $nhatKy->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group @error('NS_id') has-error @enderror">
                                <label>Nông sản <span class="text-danger">*</span></label>
                                <select name="NS_id" class="form-control" required>
                                    <option value="">-- Chọn nông sản --</option>
                                    @foreach($nongSan as $ns)
                                        <option value="{{ $ns->id }}" {{ (old('NS_id', $nhatKy->NS_id) == $ns->id) ? 'selected' : '' }}>
                                            {{ $ns->Ten }} ({{ $ns->loaiNongSan->Ten }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('NS_id')
                                    <span class="help-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group @error('NgayBatDau') has-error @enderror">
                                <label>Ngày bắt đầu <span class="text-danger">*</span></label>
                                <input type="date" name="NgayBatDau" class="form-control" value="{{ old('NgayBatDau', $nhatKy->NgayBatDau->format('Y-m-d')) }}" required>
                                @error('NgayBatDau')
                                    <span class="help-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group @error('NgayThuHoach') has-error @enderror">
                                <label>Ngày thu hoạch</label>
                                <input type="date" name="NgayThuHoach" class="form-control" value="{{ old('NgayThuHoach', $nhatKy->NgayThuHoach ? $nhatKy->NgayThuHoach->format('Y-m-d') : '') }}">
                                @error('NgayThuHoach')
                                    <span class="help-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group @error('UocLuongSoLuong') has-error @enderror">
                                <label>Ước lượng số lượng (kg)</label>
                                <input type="number" name="UocLuongSoLuong" class="form-control" value="{{ old('UocLuongSoLuong', $nhatKy->UocLuongSoLuong) }}" min="0">
                                @error('UocLuongSoLuong')
                                    <span class="help-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group @error('SoLuongThucTe') has-error @enderror">
                                <label>Số lượng thực tế (kg)</label>
                                <input type="number" name="SoLuongThucTe" class="form-control" value="{{ old('SoLuongThucTe', $nhatKy->SoLuongThucTe) }}" min="0">
                                @error('SoLuongThucTe')
                                    <span class="help-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group @error('DienTichThuHoach') has-error @enderror">
                                <label>Diện tích thu hoạch (ha)</label>
                                <input type="number" name="DienTichThuHoach" class="form-control" value="{{ old('DienTichThuHoach', $nhatKy->DienTichThuHoach) }}" min="0" step="0.01">
                                @error('DienTichThuHoach')
                                    <span class="help-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group @error('GhiChu') has-error @enderror">
                        <label>Ghi chú</label>
                        <textarea name="GhiChu" class="form-control" rows="3" maxlength="255">{{ old('GhiChu', $nhatKy->GhiChu) }}</textarea>
                        @error('GhiChu')
                            <span class="help-block">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-check"></i> Cập nhật
                        </button>
                        <a href="{{ route('farmer.nhatky.index') }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection
