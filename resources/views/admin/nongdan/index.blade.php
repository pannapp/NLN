@extends('layouts.admin')

@section('title', 'Quản lý nông dân')

@section('content')
<h3 class="page-title">Quản lý nông dân</h3>

<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Danh sách nông dân
            <div class="pull-right">
                <a href="{{ route('admin.nongdan.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Thêm nông dân
                </a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tên</th>
                        <th>Ngày sinh</th>
                        <th>Địa chỉ</th>
                        <th>Số điện thoại</th>
                        <th>Email</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nongDans as $nongDan)
                    <tr>
                        <td>{{ $nongDan->Ten }}</td>
                        <td>{{ $nongDan->NgaySinh ? date('d/m/Y', strtotime($nongDan->NgaySinh)) : 'N/A' }}</td>
                        <td>{{ $nongDan->DiaChi ?? 'N/A' }}</td>
                        <td>{{ $nongDan->SDT ?? 'N/A' }}</td>
                        <td>{{ $nongDan->Email ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('admin.nongdan.edit', $nongDan->id) }}" class="btn btn-warning btn-xs">
                                <i class="fa fa-edit"></i> Sửa
                            </a>
                            <form action="{{ route('admin.nongdan.destroy', $nongDan->id) }}" method="POST" style="display: inline-block;" 
                                  onsubmit="return confirm('Bạn có chắc muốn xóa nông dân này?');">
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
                        <td colspan="6" class="text-center">Không có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($nongDans->hasPages())
        <div class="panel-footer">
            <div class="row">
                <div class="col-sm-5">
                    <div class="dataTables_info">
                        Hiển thị {{ $nongDans->firstItem() }} - {{ $nongDans->lastItem() }} / {{ $nongDans->total() }} bản ghi
                    </div>
                </div>
                <div class="col-sm-7 text-right">
                    {{ $nongDans->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
