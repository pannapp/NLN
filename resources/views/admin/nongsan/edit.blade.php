@extends('layouts.admin')

@section('title', 'Sửa nông sản')

@section('content')
<h3 class="page-title">Sửa nông sản</h3>

<div class="row">
    <div class="col-lg-8 col-lg-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Thông tin nông sản</h4>
            </div>
            <div class="panel-body">
                <form action="{{ route('admin.nongsan.update', $nongSan->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="Ten">Tên nông sản <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="Ten" name="Ten" 
                               value="{{ old('Ten', $nongSan->Ten) }}" required>
                        @error('Ten')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="LNS_id">Loại nông sản <span class="text-danger">*</span></label>
                        <select class="form-control" id="LNS_id" name="LNS_id" required>
                            <option value="">-- Chọn loại nông sản --</option>
                            @foreach($loaiNongSans as $loai)
                                <option value="{{ $loai->id }}" 
                                    {{ old('LNS_id', $nongSan->LNS_id) == $loai->id ? 'selected' : '' }}>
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
                        @if($nongSan->Anh)
                            <div class="mb-2">
                                <img src="{{ asset($nongSan->Anh) }}" alt="{{ $nongSan->Ten }}" style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                        @endif
                        <input type="file" class="form-control" id="Anh" name="Anh" accept="image/*">
                        <small class="text-muted">Chọn ảnh mới để thay thế</small>
                        @error('Anh')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="SoLuongTon">Số lượng tồn (kg)</label>
                        <input type="number" class="form-control" id="SoLuongTon" name="SoLuongTon" 
                               value="{{ old('SoLuongTon', $nongSan->SoLuongTon) }}" min="0">
                        @error('SoLuongTon')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="SoLuongUocTinh">Số lượng ước tính (kg)</label>
                        <input type="number" class="form-control" id="SoLuongUocTinh" name="SoLuongUocTinh" 
                               value="{{ old('SoLuongUocTinh', $nongSan->SoLuongUocTinh) }}" min="0">
                        @error('SoLuongUocTinh')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="DinhLuong">Định lượng (kg theo đơn vị)</label>
                        <input type="number" class="form-control" id="DinhLuong" name="DinhLuong" 
                               value="{{ old('DinhLuong', $nongSan->DinhLuong) }}" min="0">
                        @error('DinhLuong')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Cập nhật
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
