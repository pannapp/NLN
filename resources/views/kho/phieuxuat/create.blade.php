@extends('layouts.kho')

@section('title', 'Tạo phiếu xuất')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-plus"></i> Tạo phiếu xuất mới</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-truck"></i><a href="{{ route('kho.phieuxuat.index') }}">Phiếu xuất</a></li>
            <li><i class="fa fa-plus"></i>Thêm mới</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Thông tin phiếu xuất
            </header>
            <div class="panel-body">
                <form action="{{ route('kho.phieuxuat.store') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label>Kho <span class="text-danger">*</span></label>
                        <select name="K_id" class="form-control" required>
                            <option value="">-- Chọn kho --</option>
                            @foreach($kho as $k)
                                <option value="{{ $k->id }}">{{ $k->Ten }} - {{ $k->DiaChi }}</option>
                            @endforeach
                        </select>
                        @error('K_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Đơn hàng <span class="text-danger">*</span></label>
                        <select name="DH_id" class="form-control" required>
                            <option value="">-- Chọn đơn hàng (Trạng thái: Chờ) --</option>
                            @foreach($donHang as $dh)
                                <option value="{{ $dh->id }}" {{ isset($selectedDH) && $selectedDH->id == $dh->id ? 'selected' : '' }}>
                                    DH{{ str_pad($dh->id, 5, '0', STR_PAD_LEFT) }} - {{ $dh->TenKhachHang }} - {{ \Carbon\Carbon::parse($dh->NgayDat)->format('d/m/Y') }} - {{ number_format($dh->TongTien, 0, ',', '.') }} VNĐ
                                </option>
                            @endforeach
                        </select>
                        @error('DH_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        @if(isset($selectedDH))
                            <div class="alert alert-info" style="margin-top: 10px;">
                                <strong>Thông tin đơn hàng:</strong><br>
                                - Khách hàng: {{ $selectedDH->TenKhachHang }}<br>
                                - Địa chỉ: {{ $selectedDH->DiaChi }}, {{ $selectedDH->TinhThanh }}<br>
                                - Tổng tiền: {{ number_format($selectedDH->TongTien, 0, ',', '.') }} VNĐ<br>
                                - Đặt cọc: {{ number_format($selectedDH->DatCoc, 0, ',', '.') }} VNĐ
                            </div>
                            
                            <!-- Danh sách sản phẩm trong đơn hàng -->
                            <div class="panel panel-default" style="margin-top: 15px;">
                                <div class="panel-heading" style="background-color: #f9f9f9;">
                                    <strong><i class="fa fa-list"></i> Sản phẩm cần xuất</strong>
                                </div>
                                <div class="panel-body" style="padding: 0;">
                                    <table class="table table-bordered table-striped" style="margin-bottom: 0;">
                                        <thead>
                                            <tr class="info">
                                                <th width="50" class="text-center">STT</th>
                                                <th>Nông sản</th>
                                                <th class="text-center" width="100">Số lượng</th>
                                                <th class="text-right" width="120">Đơn giá</th>
                                                <th class="text-right" width="120">Thành tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $stt = 1; @endphp
                                            @forelse($chiTietDH as $ct)
                                            <tr>
                                                <td class="text-center">{{ $stt++ }}</td>
                                                <td>{{ $ct->TenNongSan }}</td>
                                                <td class="text-center"><strong>{{ number_format($ct->SoLuong, 0) }}</strong></td>
                                                <td class="text-right">{{ number_format($ct->DonGia, 0, ',', '.') }} VNĐ</td>
                                                <td class="text-right"><strong>{{ number_format($ct->SoLuong * $ct->DonGia, 0, ',', '.') }} VNĐ</strong></td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted"><em>Chưa có sản phẩm</em></td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="form-group">
                        <label>Ngày xuất <span class="text-danger">*</span></label>
                        <input type="date" name="Ngay" class="form-control" value="{{ old('Ngay', date('Y-m-d')) }}" required>
                        @error('Ngay')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Trị giá (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" name="TriGia" class="form-control" value="{{ old('TriGia') }}" min="0" step="0.01" required>
                        @error('TriGia')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label>Trạng thái <span class="text-danger">*</span></label>
                        <select name="TrangThai" class="form-control" required>
                            <option value="Chờ xuất">Chờ xuất</option>
                            <option value="Đã xuất">Đã xuất</option>
                            <option value="Hủy">Hủy</option>
                        </select>
                        @error('TrangThai')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Lưu</button>
                        <a href="{{ route('kho.phieuxuat.index') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Quay lại</a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection
