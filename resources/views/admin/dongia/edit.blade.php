@extends('layouts.admin')

@section('title', 'Sửa đơn giá')

@section('content')
<h3 class="page-title">Sửa đơn giá</h3>

<div class="row">
    <div class="col-lg-8">
        <section class="panel">
            <header class="panel-heading">
                Thông tin đơn giá
            </header>
            <div class="panel-body">
                <form action="{{ route('admin.dongia.update', $donGia->Ma_DG) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label>Mã đơn giá</label>
                        <input type="text" class="form-control" value="{{ $donGia->Ma_DG }}" disabled>
                    </div>

                    <div class="form-group">
                        <label>Nông sản <span class="text-danger">*</span></label>
                        <select name="Ma_NS" class="form-control" required>
                            <option value="">-- Chọn nông sản --</option>
                            @foreach($nongSans as $ns)
                                <option value="{{ $ns->Ma_NS }}" {{ old('Ma_NS', $donGia->Ma_NS) == $ns->Ma_NS ? 'selected' : '' }}>
                                    {{ $ns->Ten }}
                                </option>
                            @endforeach
                        </select>
                        @error('Ma_NS')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Giá (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" step="1000" name="Gia" class="form-control" value="{{ old('Gia', $donGia->Gia) }}" required>
                        @error('Gia')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Ngày áp dụng <span class="text-danger">*</span></label>
                        <input type="date" name="NgayApDung" class="form-control" value="{{ old('NgayApDung', $donGia->NgayApDung) }}" required>
                        @error('NgayApDung')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.dongia.index') }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection
