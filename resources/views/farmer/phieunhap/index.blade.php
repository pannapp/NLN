@extends('layouts.farmer')

@section('title', 'Phiếu nhập nông sản')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-download"></i> Phiếu nhập nông sản</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('farmer.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-download"></i>Phiếu nhập</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Danh sách phiếu nhập nông sản vào kho
            </header>
            <div class="panel-body">
                <!-- Form tìm kiếm và lọc -->
                <form method="GET" action="{{ route('farmer.phieunhap.index') }}" class="form-inline mb-3">
                    <div class="form-group" style="margin-right: 10px;">
                        <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tên nông sản..." 
                               value="{{ request('search') }}" style="width: 300px;">
                    </div>
                    
                    <div class="form-group" style="margin-right: 10px;">
                        <select name="nong_san_id" class="form-control" style="width: 200px;">
                            <option value="">-- Tất cả nông sản --</option>
                            @foreach($danhSachNongSan as $ns)
                                <option value="{{ $ns->id }}" {{ request('nong_san_id') == $ns->id ? 'selected' : '' }}>
                                    {{ $ns->Ten }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-search"></i> Tìm kiếm
                    </button>
                    
                    @if(request('search') || request('nong_san_id'))
                        <a href="{{ route('farmer.phieunhap.index') }}" class="btn btn-default">
                            <i class="fa fa-refresh"></i> Xóa bộ lọc
                        </a>
                    @endif
                </form>
                
                <hr>
                
                @if($phieuNhap->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr class="info">
                                    <th width="50">STT</th>
                                    <th>Mã phiếu</th>
                                    <th>Ngày nhập</th>
                                    <th>Nông sản</th>
                                    <th>Kho</th>
                                    <th class="text-right">Số lượng (kg)</th>
                                    <th class="text-right">SL trả về (kg)</th>
                                    <th class="text-right">Đơn giá (VNĐ)</th>
                                    <th class="text-right">Thành tiền (VNĐ)</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($phieuNhap as $index => $pn)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td><strong>PN{{ str_pad($pn->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($pn->Ngay)->format('d/m/Y') }}</td>
                                    <td><span class="label label-info">{{ $pn->TenNongSan }}</span></td>
                                    <td>{{ $pn->TenKho }}</td>
                                    <td class="text-right"><strong>{{ number_format($pn->SoLuong, 0, ',', '.') }}</strong></td>
                                    <td class="text-right text-danger">
                                        @if($pn->SoLuongTraVe > 0)
                                            <strong>{{ number_format($pn->SoLuongTraVe, 0, ',', '.') }}</strong>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-right">{{ number_format($pn->DonGia, 0, ',', '.') }}</td>
                                    <td class="text-right text-success"><strong>{{ number_format($pn->ThanhTien, 0, ',', '.') }}</strong></td>
                                    <td>
                                        @if($pn->TrangThai == 'Đã nhập')
                                            <span class="label label-success">{{ $pn->TrangThai }}</span>
                                        @elseif($pn->TrangThai == 'Chờ nhập')
                                            <span class="label label-warning">{{ $pn->TrangThai }}</span>
                                        @else
                                            <span class="label label-default">{{ $pn->TrangThai }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="active">
                                    <td colspan="5" class="text-right"><strong>Tổng cộng:</strong></td>
                                    <td class="text-right"><strong>{{ number_format($phieuNhap->sum('SoLuong'), 0, ',', '.') }} kg</strong></td>
                                    <td class="text-right text-danger"><strong>{{ number_format($phieuNhap->sum('SoLuongTraVe'), 0, ',', '.') }} kg</strong></td>
                                    <td colspan="2" class="text-right text-success">
                                        <strong>{{ number_format($phieuNhap->sum('ThanhTien'), 0, ',', '.') }} VNĐ</strong>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> 
                        <strong>Ghi chú:</strong> Tổng số có <strong>{{ $phieuNhap->count() }}</strong> phiếu nhập.
                        Số lượng trả về là phần nông sản không đạt chất lượng hoặc dư thừa được trả lại.
                    </div>
                @else
                    <div class="alert alert-warning">
                        <i class="fa fa-exclamation-triangle"></i> 
                        Chưa có phiếu nhập nào
                        @if(request('search') || request('nong_san_id'))
                            với bộ lọc hiện tại.
                        @else
                            .
                        @endif
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
