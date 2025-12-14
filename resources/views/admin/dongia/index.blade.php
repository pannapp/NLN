@extends('layouts.admin')

@section('title', 'Quản lý đơn giá')

@section('content')
<h3 class="page-title">Quản lý đơn giá</h3>

<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Danh sách nông sản và giá hiện tại
            <div class="pull-right">
                <a href="{{ route('admin.dongia.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Cập nhật đơn giá
                </a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tên nông sản</th>
                        <th>Giá thu mua (VNĐ/kg)</th>
                        <th>Giá bán (VNĐ/kg)</th>
                        <th>Thời gian cập nhật</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donGias as $donGia)
                    <tr>
                        <td>{{ $donGia->nongSan->Ten ?? 'N/A' }}</td>
                        <td>{{ number_format($donGia->DonGiaThuMua, 0, ',', '.') }} VNĐ</td>
                        <td>{{ number_format($donGia->DonGiaBan, 0, ',', '.') }} VNĐ</td>
                        <td>{{ $donGia->Ngay ? \Carbon\Carbon::parse($donGia->Ngay)->format('d/m/Y H:i') : 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Chưa có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($donGias->hasPages())
        <div class="panel-footer">
            <div class="row">
                <div class="col-sm-5">
                    <div class="dataTables_info">
                        Hiển thị {{ $donGias->firstItem() }} - {{ $donGias->lastItem() }} / {{ $donGias->total() }} bản ghi
                    </div>
                </div>
                <div class="col-sm-7 text-right">
                    {{ $donGias->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
