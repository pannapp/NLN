@extends('layouts.admin')

@section('title', 'Quản lý khách hàng')

@section('content')
<h3 class="page-title">Quản lý khách hàng</h3>

<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Danh sách khách hàng
            <div class="pull-right">
                <a href="{{ route('admin.khachhang.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Thêm khách hàng
                </a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tên khách hàng</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Tài khoản</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($khachHangs as $khachHang)
                    <tr>
                        <td>{{ $khachHang->Ten }}</td>
                        <td>{{ $khachHang->Email ?? 'N/A' }}</td>
                        <td>{{ $khachHang->SDT ?? 'N/A' }}</td>
                        <td>{{ $khachHang->taiKhoan->Ten ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('admin.khachhang.edit', $khachHang->id) }}" class="btn btn-warning btn-xs">
                                <i class="fa fa-edit"></i> Sửa
                            </a>
                            <form action="{{ route('admin.khachhang.destroy', $khachHang->id) }}" method="POST" style="display: inline-block;" 
                                  onsubmit="return confirm('Bạn có chắc muốn xóa khách hàng này?');">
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
        @if($khachHangs->hasPages())
        <div class="panel-footer">
            <div class="row">
                <div class="col-sm-5">
                    <div class="dataTables_info">
                        Hiển thị {{ $khachHangs->firstItem() }} - {{ $khachHangs->lastItem() }} / {{ $khachHangs->total() }} bản ghi
                    </div>
                </div>
                <div class="col-sm-7 text-right">
                    {{ $khachHangs->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
