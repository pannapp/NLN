@extends('layouts.admin')

@section('title', 'Sửa vai trò')

@section('content')
<h3 class="page-title">Sửa vai trò</h3>

<div class="row">
    <div class="col-lg-8 col-lg-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Thông tin vai trò</h4>
            </div>
            <div class="panel-body">
                <form action="{{ route('admin.vaitro.update', $vaiTro->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="Ten">Tên vai trò <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="Ten" name="Ten" 
                               value="{{ old('Ten', $vaiTro->Ten) }}" required placeholder="Nhập tên vai trò">
                        @error('Ten')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Thông tin sử dụng</label>
                        <p class="form-control-static">
                            Vai trò này đang được sử dụng bởi <strong>{{ $vaiTro->taiKhoans()->count() }}</strong> tài khoản
                        </p>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.vaitro.index') }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
