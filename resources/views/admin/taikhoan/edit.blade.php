@extends('layouts.admin')

@section('title', 'Sửa tài khoản')

@section('content')
<h3 class="page-title">Sửa tài khoản</h3>

<div class="row">
    <div class="col-lg-8 col-lg-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Thông tin tài khoản</h4>
            </div>
            <div class="panel-body">
                <form action="{{ route('admin.taikhoan.update', $taiKhoan->Ten) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="Ten">Tên tài khoản <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="Ten" name="Ten" 
                               value="{{ old('Ten', $taiKhoan->Ten) }}" readonly>
                        <small class="text-muted">Tên tài khoản không thể thay đổi</small>
                        @error('Ten')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="MatKhau">Mật khẩu mới</label>
                        <input type="password" class="form-control" id="MatKhau" name="MatKhau">
                        <small class="text-muted">Để trống nếu không muốn thay đổi mật khẩu</small>
                        @error('MatKhau')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="MatKhau_confirmation">Xác nhận mật khẩu mới</label>
                        <input type="password" class="form-control" id="MatKhau_confirmation" 
                               name="MatKhau_confirmation">
                    </div>
                    
                    <div class="form-group">
                        <label for="VT_id">Vai trò <span class="text-danger">*</span></label>
                        <select class="form-control" id="VT_id" name="VT_id" required>
                            <option value="">-- Chọn vai trò --</option>
                            @foreach($vaiTros as $vaiTro)
                                <option value="{{ $vaiTro->id }}" 
                                    {{ old('VT_id', $taiKhoan->VT_id) == $vaiTro->id ? 'selected' : '' }}>
                                    {{ $vaiTro->Ten }}
                                </option>
                            @endforeach
                        </select>
                        @error('VT_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="Anh">Ảnh đại diện</label>
                        @if($taiKhoan->Anh)
                            <div style="margin-bottom: 10px;">
                                <img src="{{ asset($taiKhoan->Anh) }}" alt="Avatar hiện tại" width="100" height="100" style="object-fit: cover; border-radius: 4px;">
                                <p class="text-muted" style="margin-top: 5px;">Ảnh hiện tại</p>
                            </div>
                        @endif
                        <input type="file" class="form-control" id="Anh" name="Anh" accept="image/*">
                        <small class="text-muted">Định dạng: JPEG, PNG, JPG, GIF. Tối đa 2MB. Upload ảnh mới sẽ thay thế ảnh cũ.</small>
                        @error('Anh')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.taikhoan.index') }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
