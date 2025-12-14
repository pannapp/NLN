@extends('layouts.admin')

@section('title', 'Thêm nông sản')

@section('content')
<h3 class="page-title">Thêm nông sản mới</h3>

<div class="row">
    <div class="col-lg-8 col-lg-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Thông tin nông sản</h4>
            </div>
            <div class="panel-body">
                <form action="{{ route('admin.nongsan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label for="Ten">Tên nông sản <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="Ten" name="Ten" 
                               value="{{ old('Ten') }}" required>
                        @error('Ten')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="LNS_id">Loại nông sản <span class="text-danger">*</span></label>
                        <select class="form-control" id="LNS_id" name="LNS_id" required>
                            <option value="">-- Chọn loại nông sản --</option>
                            @foreach($loaiNongSans as $loai)
                                <option value="{{ $loai->id }}" {{ old('LNS_id') == $loai->id ? 'selected' : '' }}>
                                    {{ $loai->Ten }}
                                </option>
                            @endforeach
                        </select>
                        @error('LNS_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="Anh">Ảnh nông sản</label>
                        <input type="file" class="form-control" id="Anh" name="Anh" accept="image/*">
                        @error('Anh')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="SoLuongTon">Số lượng tồn (kg)</label>
                        <input type="number" class="form-control" id="SoLuongTon" name="SoLuongTon" 
                               value="{{ old('SoLuongTon', 0) }}" min="0">
                        @error('SoLuongTon')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="SoLuongUocTinh">Số lượng ước tính (kg)</label>
                        <input type="number" class="form-control" id="SoLuongUocTinh" name="SoLuongUocTinh" 
                               value="{{ old('SoLuongUocTinh', 0) }}" min="0">
                        @error('SoLuongUocTinh')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="DinhLuong">Định lượng (kg theo đơn vị)</label>
                        <input type="number" class="form-control" id="DinhLuong" name="DinhLuong" 
                               value="{{ old('DinhLuong') }}" min="0">
                        @error('DinhLuong')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Lưu
                        </button>
                        <a href="{{ route('admin.nongsan.index') }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
