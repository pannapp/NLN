@extends('layouts.farmer')

@section('title', 'Nhật ký nông sản')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-book"></i> Nhật ký nông sản</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('farmer.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-book"></i>Nhật ký nông sản</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Danh sách nhật ký
                <span class="pull-right">
                    <a href="{{ route('farmer.nhatky.create') }}" class="btn btn-success btn-sm">
                        <i class="fa fa-plus"></i> Thêm nhật ký mới
                    </a>
                </span>
            </header>
            <div class="panel-body">
                @if($nhatKy->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Nông sản</th>
                                    <th>Loại</th>
                                    <th>Ngày bắt đầu</th>
                                    <th>Ngày thu hoạch</th>
                                    <th>Ước lượng (kg)</th>
                                    <th>Thực tế (kg)</th>
                                    <th>Diện tích (ha)</th>
                                    <th>Ghi chú</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($nhatKy as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nongSan->Ten }}</td>
                                    <td>{{ $item->nongSan->loaiNongSan->Ten }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->NgayBatDau)->format('d/m/Y') }}</td>
                                    <td>{{ $item->NgayThuHoach ? \Carbon\Carbon::parse($item->NgayThuHoach)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $item->UocLuongSoLuong ? number_format($item->UocLuongSoLuong, 0, ',', '.') : '-' }}</td>
                                    <td><strong>{{ $item->SoLuongThucTe ? number_format($item->SoLuongThucTe, 0, ',', '.') : '-' }}</strong></td>
                                    <td>{{ $item->DienTichThuHoach ? number_format($item->DienTichThuHoach, 2, ',', '.') : '-' }}</td>
                                    <td>{{ $item->GhiChu ?: '-' }}</td>
                                    <td>
                                        <a href="{{ route('farmer.nhatky.edit', $item->id) }}" class="btn btn-primary btn-xs">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form action="{{ route('farmer.nhatky.destroy', $item->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa nhật ký này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-muted">Chưa có nhật ký nào. <a href="{{ route('farmer.nhatky.create') }}">Thêm nhật ký mới</a></p>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
