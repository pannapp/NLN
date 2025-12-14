@extends('layouts.admin')

@section('title', 'Quản lý tài khoản')

@section('content')
<h3 class="page-title">Quản lý tài khoản</h3>

<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Danh sách tài khoản
            <div class="pull-right">
                <a href="{{ route('admin.taikhoan.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Thêm tài khoản
                </a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tên tài khoản</th>
                        <th>Ảnh</th>
                        <th>Vai trò</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($taiKhoans as $taiKhoan)
                    <tr>
                        <td>{{ $taiKhoan->Ten }}</td>
                        <td>
                            @if($taiKhoan->Anh)
                                <img src="{{ asset($taiKhoan->Anh) }}" alt="Avatar" width="50" height="50" style="object-fit: cover; border-radius: 4px;">
                            @else
                                <span class="text-muted">Chưa có ảnh</span>
                            @endif
                        </td>
                        <td>
                            <span class="label label-info">{{ $taiKhoan->vaiTro->Ten ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.taikhoan.edit', $taiKhoan->Ten) }}" class="btn btn-warning btn-xs">
                                <i class="fa fa-edit"></i> Sửa
                            </a>
                            <form action="{{ route('admin.taikhoan.destroy', $taiKhoan->Ten) }}" method="POST" style="display: inline-block;" 
                                  onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản này?');">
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
        @if($taiKhoans->hasPages())
        <div class="panel-footer">
            <div class="row">
                <div class="col-sm-5">
                    <div class="dataTables_info">
                        Hiển thị {{ $taiKhoans->firstItem() }} - {{ $taiKhoans->lastItem() }} / {{ $taiKhoans->total() }} bản ghi
                    </div>
                </div>
                <div class="col-sm-7 text-right">
                    {{ $taiKhoans->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
