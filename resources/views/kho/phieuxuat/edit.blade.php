@extends('layouts.kho')

@section('title', 'Sửa phiếu xuất')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-edit"></i> Sửa thông tin phiếu xuất</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i><a href="{{ route('kho.phieuxuat.index') }}">Phiếu xuất</a></li>
            <li><i class="fa fa-edit"></i>Sửa</li>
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
                <form action="{{ route('kho.phieuxuat.update', $phieuXuat->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label>Kho <span class="text-danger">*</span></label>
                        <select name="K_id" class="form-control" required>
                            @foreach($kho as $k)
                                <option value="{{ $k->id }}" {{ $phieuXuat->K_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->Ten }} - {{ $k->DiaChi }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Đơn hàng <span class="text-danger">*</span></label>
                        <select name="DH_id" class="form-control" required>
                            @foreach($donHang as $dh)
                                <option value="{{ $dh->id }}" {{ $phieuXuat->DH_id == $dh->id ? 'selected' : '' }}>
                                    DH{{ str_pad($dh->id, 5, '0', STR_PAD_LEFT) }} - {{ $dh->TenKhachHang }} - {{ \Carbon\Carbon::parse($dh->NgayDat)->format('d/m/Y') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Ngày xuất <span class="text-danger">*</span></label>
                        <input type="date" name="Ngay" class="form-control" value="{{ $phieuXuat->Ngay }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Trị giá (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" name="TriGia" class="form-control" value="{{ $phieuXuat->TriGia }}" min="0" step="0.01" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Trạng thái <span class="text-danger">*</span></label>
                        <select name="TrangThai" class="form-control" required>
                            <option value="Chờ xuất" {{ $phieuXuat->TrangThai == 'Chờ xuất' ? 'selected' : '' }}>Chờ xuất</option>
                            <option value="Đã xuất" {{ $phieuXuat->TrangThai == 'Đã xuất' ? 'selected' : '' }}>Đã xuất</option>
                            <option value="Hủy" {{ $phieuXuat->TrangThai == 'Hủy' ? 'selected' : '' }}>Hủy</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Cập nhật</button>
                        <a href="{{ route('kho.phieuxuat.index') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Quay lại</a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection
