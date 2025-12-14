@extends('layouts.admin')

@section('title', 'Quản lý vai trò')

@section('content')
<h3 class="page-title">Quản lý vai trò</h3>

<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Danh sách vai trò
            <div class="pull-right">
                <a href="{{ route('admin.vaitro.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Thêm vai trò
                </a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên vai trò</th>
                        <th>Số tài khoản</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vaiTros as $vaiTro)
                    <tr>
                        <td>{{ $vaiTro->id }}</td>
                        <td>{{ $vaiTro->Ten }}</td>
                        <td>
                            <span class="label label-info">{{ $vaiTro->taiKhoans()->count() }} tài khoản</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.vaitro.edit', $vaiTro->id) }}" class="btn btn-warning btn-xs">
                                <i class="fa fa-edit"></i> Sửa
                            </a>
                            <form action="{{ route('admin.vaitro.destroy', $vaiTro->id) }}" method="POST" style="display: inline-block;" 
                                  onsubmit="return confirm('Bạn có chắc muốn xóa vai trò này?');">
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
                        <td colspan="4" class="text-center">Không có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($vaiTros->hasPages())
        <div class="panel-footer">
            <div class="row">
                <div class="col-sm-5">
                    <div class="dataTables_info">
                        Hiển thị {{ $vaiTros->firstItem() }} - {{ $vaiTros->lastItem() }} / {{ $vaiTros->total() }} bản ghi
                    </div>
                </div>
                <div class="col-sm-7 text-right">
                    {{ $vaiTros->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
