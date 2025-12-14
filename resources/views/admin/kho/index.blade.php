@extends('layouts.admin')

@section('title', 'Quản lý kho')

@section('content')
<h3 class="page-title">Quản lý kho</h3>

<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Danh sách kho
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Mã kho</th>
                        <th>Tên kho</th>
                        <th>Địa chỉ</th>
                        <th>Mô tả</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($khos as $kho)
                    <tr>
                        <td>{{ $kho->id }}</td>
                        <td>{{ $kho->Ten }}</td>
                        <td>{{ $kho->DiaChi }}</td>
                        <td>{{ $kho->MoTa ?? 'N/A' }}</td>
                        <td>
                            <span class="badge {{ $kho->TrangThai == 'Hoạt động' ? 'bg-success' : 'bg-danger' }}">
                                {{ $kho->TrangThai }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-warning btn-xs" data-toggle="modal" data-target="#editModal{{ $kho->id }}">
                                <i class="fa fa-edit"></i> Cập nhật
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Modal Edit -->
                    <div class="modal fade" id="editModal{{ $kho->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h4 class="modal-title">Cập nhật thông tin kho</h4>
                                </div>
                                <form action="{{ route('admin.kho.update', $kho->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="Ten">Tên kho: <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="Ten" name="Ten" 
                                                   value="{{ $kho->Ten }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="DiaChi">Địa chỉ: <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="DiaChi" name="DiaChi" 
                                                   value="{{ $kho->DiaChi }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="MoTa">Mô tả:</label>
                                            <textarea class="form-control" id="MoTa" name="MoTa" rows="3">{{ $kho->MoTa }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="TrangThai">Trạng thái: <span class="text-danger">*</span></label>
                                            <select class="form-control" id="TrangThai" name="TrangThai" required>
                                                <option value="Hoạt động" {{ $kho->TrangThai == 'Hoạt động' ? 'selected' : '' }}>Hoạt động</option>
                                                <option value="Tạm dừng" {{ $kho->TrangThai == 'Tạm dừng' ? 'selected' : '' }}>Tạm dừng</option>
                                                <option value="Bảo trì" {{ $kho->TrangThai == 'Bảo trì' ? 'selected' : '' }}>Bảo trì</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
                                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Không có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($khos->hasPages())
        <div class="panel-footer">
            <div class="row">
                <div class="col-sm-5">
                    <div class="dataTables_info">
                        Hiển thị {{ $khos->firstItem() }} - {{ $khos->lastItem() }} / {{ $khos->total() }} bản ghi
                    </div>
                </div>
                <div class="col-sm-7 text-right">
                    {{ $khos->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
