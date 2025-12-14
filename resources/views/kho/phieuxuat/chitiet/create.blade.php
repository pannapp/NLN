@extends('layouts.kho')

@section('title', 'Thêm chi tiết phiếu xuất')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-plus"></i> Thêm chi tiết phiếu xuất</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i><a href="{{ route('kho.phieuxuat.index') }}">Phiếu xuất</a></li>
            <li><i class="fa fa-eye"></i><a href="{{ route('kho.phieuxuat.show', $phieuXuat->id) }}">PX{{ str_pad($phieuXuat->id, 5, '0', STR_PAD_LEFT) }}</a></li>
            <li><i class="fa fa-plus"></i>Thêm chi tiết</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Thêm chi tiết cho phiếu xuất PX{{ str_pad($phieuXuat->id, 5, '0', STR_PAD_LEFT) }}
            </header>
            <div class="panel-body">
                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
                    </div>
                @endif
                
                <form action="{{ route('kho.phieuxuat.chitiet.store', $phieuXuat->id) }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label>Lô hàng <span class="text-danger">*</span></label>
                        <select name="LH_id" id="loHangSelect" class="form-control" required>
                            <option value="">-- Chọn lô hàng --</option>
                            @foreach($loHang as $lh)
                                <option value="{{ $lh->id }}" 
                                        data-ton="{{ $lh->SoLuongTon }}"
                                        data-donvi="{{ $lh->DonViTinh }}"
                                        data-dongia="{{ $lh->DonGiaBan ?? 0 }}"
                                        {{ old('LH_id') == $lh->id ? 'selected' : '' }}>
                                    LH{{ str_pad($lh->MaLoHang, 5, '0', STR_PAD_LEFT) }} - {{ $lh->TenNongSan }} 
                                    (Tồn: {{ number_format($lh->SoLuongTon, 0) }} {{ $lh->DonViTinh }}) - Giá: {{ number_format($lh->DonGiaBan ?? 0, 0) }} VNĐ
                                </option>
                            @endforeach
                        </select>
                        @error('LH_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <div id="tonKho" class="text-info" style="margin-top: 5px; display: none;">
                            <strong>Số lượng tồn kho:</strong> <span id="soLuongTon"></span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Số lượng xuất <span class="text-danger">*</span></label>
                        <input type="number" name="SoLuongXuat" id="soLuongXuat" class="form-control" 
                               value="{{ old('SoLuongXuat') }}" min="1" step="1" required>
                        @error('SoLuongXuat')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Đơn vị tính <span class="text-danger">*</span></label>
                        <input type="text" name="DonViTinh" id="donViTinh" class="form-control" 
                               value="{{ old('DonViTinh') }}" readonly required>
                        @error('DonViTinh')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Đơn giá xuất (VNĐ)</label>
                        <input type="text" id="donGiaDisplay" class="form-control" readonly>
                        <small class="text-muted">Đơn giá tự động lấy từ bảng giá mới nhất</small>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Lưu</button>
                        <a href="{{ route('kho.phieuxuat.show', $phieuXuat->id) }}" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>

<script>
document.getElementById('loHangSelect').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const tonKho = selected.dataset.ton;
    const donVi = selected.dataset.donvi;
    const donGia = selected.dataset.dongia;
    const soLuongInput = document.getElementById('soLuongXuat');
    const donViInput = document.getElementById('donViTinh');
    const donGiaDisplay = document.getElementById('donGiaDisplay');
    
    if (tonKho) {
        document.getElementById('soLuongTon').textContent = new Intl.NumberFormat('vi-VN').format(tonKho) + ' ' + donVi;
        document.getElementById('tonKho').style.display = 'block';
        soLuongInput.max = tonKho;
        donViInput.value = donVi;
        donGiaDisplay.value = new Intl.NumberFormat('vi-VN').format(donGia) + ' VNĐ';
    } else {
        document.getElementById('tonKho').style.display = 'none';
        soLuongInput.removeAttribute('max');
        donViInput.value = '';
        donGiaDisplay.value = '';
    }
});
</script>
@endsection
