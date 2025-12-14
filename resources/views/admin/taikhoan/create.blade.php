@extends('layouts.admin')

@section('title', 'Thêm tài khoản mới')

@section('content')
<h3 class="page-title">Thêm tài khoản mới</h3>

<div class="row">
    <div class="col-lg-8 col-lg-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Thông tin tài khoản</h4>
            </div>
            <div class="panel-body">
                <form action="{{ route('admin.taikhoan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label for="Ten">Tên tài khoản <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="Ten" name="Ten" 
                               value="{{ old('Ten') }}" required>
                        @error('Ten')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="MatKhau">Mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="MatKhau" name="MatKhau" required>
                        @error('MatKhau')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="MatKhau_confirmation">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="MatKhau_confirmation" 
                               name="MatKhau_confirmation" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="VT_id">Vai trò <span class="text-danger">*</span></label>
                        <select class="form-control" id="VT_id" name="VT_id" required>
                            <option value="">-- Chọn vai trò --</option>
                            @foreach($vaiTros as $vaiTro)
                                <option value="{{ $vaiTro->id }}" {{ old('VT_id') == $vaiTro->id ? 'selected' : '' }}>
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
                        <input type="file" class="form-control" id="Anh" name="Anh" accept="image/*">
                        <small class="text-muted">Định dạng: JPEG, PNG, JPG, GIF. Tối đa 2MB</small>
                        @error('Anh')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Lưu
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
