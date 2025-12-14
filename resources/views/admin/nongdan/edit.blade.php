@extends('layouts.admin')

@section('title', 'Sửa nông dân')

@section('content')
<h3 class="page-title">Sửa nông dân</h3>

<div class="row">
    <div class="col-lg-8">
        <section class="panel">
            <header class="panel-heading">
                Thông tin nông dân
            </header>
            <div class="panel-body">
                <form action="{{ route('admin.nongdan.update', $nongDan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label>Tên nông dân <span class="text-danger">*</span></label>
                        <input type="text" name="Ten" class="form-control" value="{{ old('Ten', $nongDan->Ten) }}" required>
                        @error('Ten')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Ngày sinh <span class="text-danger">*</span></label>
                        <input type="date" name="NgaySinh" class="form-control" value="{{ old('NgaySinh', $nongDan->NgaySinh) }}" required>
                        @error('NgaySinh')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Địa chỉ <span class="text-danger">*</span></label>
                        <textarea name="DiaChi" class="form-control" rows="3" required>{{ old('DiaChi', $nongDan->DiaChi) }}</textarea>
                        @error('DiaChi')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text" name="SDT" class="form-control" value="{{ old('SDT', $nongDan->SDT) }}" required maxlength="10" pattern="[0-9]{10}">
                        <small class="text-muted">Nhập 10 chữ số</small>
                        @error('SDT')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Email <span class="text-danger">*</span></label>
                        <input type="email" name="Email" class="form-control" value="{{ old('Email', $nongDan->Email) }}" required>
                        @error('Email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Tài khoản <span class="text-danger">*</span></label>
                        <select name="Ten_TK" class="form-control" required>
                            <option value="">-- Chọn tài khoản --</option>
                            @foreach($taiKhoans as $tk)
                                <option value="{{ $tk->Ten }}" {{ old('Ten_TK', $nongDan->Ten_TK) == $tk->Ten ? 'selected' : '' }}>
                                    {{ $tk->Ten }}
                                </option>
                            @endforeach
                        </select>
                        @error('Ten_TK')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.nongdan.index') }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection
