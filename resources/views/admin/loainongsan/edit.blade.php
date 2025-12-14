@extends('layouts.admin')

@section('title', 'Sửa loại nông sản')

@section('content')
<h3 class="page-title">Sửa loại nông sản</h3>

<div class="row">
    <div class="col-lg-8">
        <section class="panel">
            <header class="panel-heading">
                Thông tin loại nông sản
            </header>
            <div class="panel-body">
                <form action="{{ route('admin.loainongsan.update', $loaiNongSan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label>Mã loại</label>
                        <input type="text" class="form-control" value="{{ $loaiNongSan->id }}" disabled>
                    </div>

                    <div class="form-group">
                        <label>Tên loại nông sản <span class="text-danger">*</span></label>
                        <input type="text" name="Ten" class="form-control" value="{{ old('Ten', $loaiNongSan->Ten) }}" required>
                        @error('Ten')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.loainongsan.index') }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection
