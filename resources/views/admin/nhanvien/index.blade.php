@extends('layouts.admin')

@section('title', 'Quản lý nhân viên')

@section('content')
<h3 class="page-title">Quản lý nhân viên</h3>

<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Danh sách nhân viên
            <div class="pull-right">
                <a href="{{ route('admin.nhanvien.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Thêm nhân viên
                </a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tên</th>
                        <th>CCCD</th>
                        <th>Ngày sinh</th>
                        <th>Số điện thoại</th>
                        <th>Email</th>
                        <th>Địa chỉ</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nhanViens as $nhanVien)
                    <tr>
                        <td>{{ $nhanVien->Ten }}</td>
                        <td>{{ $nhanVien->CCCD ?? 'N/A' }}</td>
                        <td>{{ $nhanVien->NgaySinh ? date('d/m/Y', strtotime($nhanVien->NgaySinh)) : 'N/A' }}</td>
                        <td>{{ $nhanVien->SDT ?? 'N/A' }}</td>
                        <td>{{ $nhanVien->Email ?? 'N/A' }}</td>
                        <td>{{ $nhanVien->DiaChi ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('admin.nhanvien.edit', $nhanVien->id) }}" class="btn btn-warning btn-xs">
                                <i class="fa fa-edit"></i> Sửa
                            </a>
                            <form action="{{ route('admin.nhanvien.destroy', $nhanVien->id) }}" method="POST" style="display: inline-block;" 
                                  onsubmit="return confirm('Bạn có chắc muốn xóa nhân viên này?');">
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
        @if($nhanViens->hasPages())
        <div class="panel-footer">
            <div class="row">
                <div class="col-sm-5">
                    <div class="dataTables_info">
                        Hiển thị {{ $nhanViens->firstItem() }} - {{ $nhanViens->lastItem() }} / {{ $nhanViens->total() }} bản ghi
                    </div>
                </div>
                <div class="col-sm-7 text-right">
                    {{ $nhanViens->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
