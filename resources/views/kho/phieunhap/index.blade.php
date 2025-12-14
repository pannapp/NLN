@extends('layouts.kho')

@section('title', 'Danh sách phiếu nhập')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-download"></i> Danh sách phiếu nhập</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-download"></i>Phiếu nhập</li>
        </ol>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade in">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
        <strong>Thành công!</strong> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade in">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
        <strong>Lỗi!</strong> {{ session('error') }}
    </div>
@endif

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                <div class="row">
                    <div class="col-md-6">
                        <h4><i class="fa fa-list"></i> Danh sách phiếu nhập</h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <a href="{{ route('kho.phieunhap.create') }}" class="btn btn-success">
                            <i class="fa fa-plus"></i> Thêm phiếu nhập
                        </a>
                    </div>
                </div>
            </header>
            <div class="panel-body">
                <!-- Thanh tìm kiếm -->
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-md-4">
                        <form method="GET" action="{{ route('kho.phieunhap.index') }}">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Tìm kiếm theo ID..." 
                                       value="{{ request('search') }}">
                                <span class="input-group-btn">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fa fa-search"></i> Tìm
                                    </button>
                                </span>
                            </div>
                        </form>
                    </div>
                </div>

                @if($phieuNhap->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr class="info">
                                    <th width="50" class="text-center">STT</th>
                                    <th>ID Phiếu</th>
                                    <th>Ngày nhập</th>
                                    <th>Kho</th>
                                    <th>Nông sản</th>
                                    <th>Nông dân</th>
                                    <th>ID Nhật ký</th>
                                    <th class="text-right">Số lượng</th>
                                    <th class="text-right">Đơn giá</th>
                                    <th class="text-right">Thành tiền</th>
                                    <th class="text-right">Trả về</th>
                                    <th>Trạng thái</th>
                                    <th width="100" class="text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($phieuNhap as $index => $pn)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td><strong>PN{{ str_pad($pn->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td>{{ date('d/m/Y', strtotime($pn->Ngay)) }}</td>
                                    <td>{{ $pn->TenKho }}</td>
                                    <td><span class="label label-info">{{ $pn->TenNongSan }}</span></td>
                                    <td>{{ $pn->TenNongDan }}</td>
                                    <td class="text-center">
                                        <span class="label label-warning">NK{{ str_pad($pn->NhatKyId, 5, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td class="text-right"><strong>{{ number_format($pn->SoLuong, 0, ',', '.') }}</strong></td>
                                    <td class="text-right">{{ number_format($pn->DonGia, 0, ',', '.') }}</td>
                                    <td class="text-right"><strong>{{ number_format($pn->ThanhTien, 0, ',', '.') }}</strong></td>
                                    <td class="text-right">{{ number_format($pn->SoLuongTraVe, 2, ',', '.') }}</td>
                                    <td>
                                        @if($pn->TrangThai == 'Hoàn thành')
                                            <span class="label label-primary">{{ $pn->TrangThai }}</span>
                                        @elseif($pn->TrangThai == 'Đã nhập')
                                            <span class="label label-success">{{ $pn->TrangThai }}</span>
                                        @elseif($pn->TrangThai == 'Chờ nhập')
                                            <span class="label label-warning">{{ $pn->TrangThai }}</span>
                                        @else
                                            <span class="label label-default">{{ $pn->TrangThai }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('kho.phieunhap.edit', $pn->id) }}" 
                                           class="btn btn-primary btn-xs" title="Sửa">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> Không tìm thấy phiếu nhập nào.
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
