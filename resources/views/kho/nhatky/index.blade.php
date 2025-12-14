@extends('layouts.kho')

@section('title', 'Nhật ký nông sản cần duyệt')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-book"></i> Nhật ký nông sản cần duyệt</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-book"></i>Nhật ký nông sản</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Danh sách nhật ký cần duyệt (Thu hoạch trong 2 ngày tới)
            </header>
            <div class="panel-body">
                <form method="GET" action="{{ route('kho.nhatky.index') }}" class="form-inline mb-3">
                    <div class="form-group" style="margin-right: 10px;">
                        <input type="text" name="search" class="form-control" placeholder="Tìm theo ID..." 
                               value="{{ request('search') }}" style="width: 300px;">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-search"></i> Tìm kiếm
                    </button>
                    @if(request('search'))
                        <a href="{{ route('kho.nhatky.index') }}" class="btn btn-default">
                            <i class="fa fa-refresh"></i> Xóa bộ lọc
                        </a>
                    @endif
                </form>
                <hr>
                
                @if($nhatKy->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr class="info">
                                    <th width="50">STT</th>
                                    <th>ID</th>
                                    <th>Nông dân</th>
                                    <th>Nông sản</th>
                                    <th>Ngày bắt đầu</th>
                                    <th>Ngày thu hoạch</th>
                                    <th class="text-right">Ước lượng (kg)</th>
                                    <th class="text-right">Thực tế (kg)</th>
                                    <th class="text-right">Diện tích (ha)</th>
                                    <th class="text-center">Còn lại</th>
                                    <th>Ghi chú</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($nhatKy as $index => $nk)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td><strong>#{{ $nk->id }}</strong></td>
                                    <td>{{ $nk->TenNongDan }}</td>
                                    <td><span class="label label-success">{{ $nk->TenNongSan }}</span></td>
                                    <td>{{ \Carbon\Carbon::parse($nk->NgayBatDau)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($nk->NgayThuHoach)->format('d/m/Y') }}</td>
                                    <td class="text-right">{{ number_format($nk->UocLuongSoLuong, 0, ',', '.') }}</td>
                                    <td class="text-right"><strong>{{ number_format($nk->SoLuongThucTe ?? 0, 0, ',', '.') }}</strong></td>
                                    <td class="text-right">{{ number_format($nk->DienTichThuHoach, 2, ',', '.') }}</td>
                                    <td class="text-center">
                                        @if($nk->SoNgayConLai == 0)
                                            <span class="label label-danger">Hôm nay</span>
                                        @elseif($nk->SoNgayConLai == 1)
                                            <span class="label label-warning">Ngày mai</span>
                                        @else
                                            <span class="label label-info">{{ $nk->SoNgayConLai }} ngày</span>
                                        @endif
                                    </td>
                                    <td>{{ $nk->GhiChu ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <i class="fa fa-exclamation-triangle"></i> Không có nhật ký nào cần duyệt trong 2 ngày tới.
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
