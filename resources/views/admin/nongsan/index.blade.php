@extends('layouts.admin')

@section('title', 'Quản lý nông sản')

@section('content')
<h3 class="page-title">Quản lý nông sản</h3>

<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Danh sách nông sản
            <div class="pull-right">
                <a href="{{ route('admin.nongsan.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Thêm nông sản
                </a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Ảnh</th>
                        <th>Tên nông sản</th>
                        <th>Loại</th>
                        <th>Số lượng tồn (kg)</th>
                        <th>Số lượng ước tính (kg)</th>
                        <th>Định lượng (kg theo đơn vị)</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nongSans as $nongSan)
                    <tr>
                        <td>
                            @if($nongSan->Anh)
                                <img src="{{ asset($nongSan->Anh) }}" alt="{{ $nongSan->Ten }}" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <span class="text-muted">Chưa có ảnh</span>
                            @endif
                        </td>
                        <td>{{ $nongSan->Ten }}</td>
                        <td>{{ $nongSan->loaiNongSan->Ten ?? 'N/A' }}</td>
                        <td>
                            <span class="badge {{ $nongSan->SoLuongTon < 100 ? 'bg-danger' : 'bg-success' }}">
                                {{ $nongSan->SoLuongTon ?? 0 }}
                            </span>
                        </td>
                        <td>{{ $nongSan->SoLuongUocTinh ?? 0 }}</td>
                        <td>{{ $nongSan->DinhLuong ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('admin.nongsan.edit', $nongSan->id) }}" class="btn btn-warning btn-xs">
                                <i class="fa fa-edit"></i> Sửa
                            </a>
                            <form action="{{ route('admin.nongsan.destroy', $nongSan->id) }}" method="POST" style="display: inline-block;" 
                                  onsubmit="return confirm('Bạn có chắc muốn xóa nông sản này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs">
                                    <i class="fa fa-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Không có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($nongSans->hasPages())
        <div class="panel-footer">
            <div class="row">
                <div class="col-sm-5">
                    <div class="dataTables_info">
                        Hiển thị {{ $nongSans->firstItem() }} - {{ $nongSans->lastItem() }} / {{ $nongSans->total() }} bản ghi
                    </div>
                </div>
                <div class="col-sm-7 text-right">
                    {{ $nongSans->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
