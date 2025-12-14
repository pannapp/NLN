@extends('layouts.admin')

@section('title', 'Cập nhật đơn giá')

@section('content')
<h3 class="page-title">Cập nhật đơn giá</h3>

<div class="row">
    <div class="col-lg-8">
        <section class="panel">
            <header class="panel-heading">
                Thông tin đơn giá
            </header>
            <div class="panel-body">
                <form action="{{ route('admin.dongia.store') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label>Nông sản <span class="text-danger">*</span></label>
                        <select name="NS_id" class="form-control" required>
                            <option value="">-- Chọn nông sản --</option>
                            @foreach($nongSans as $ns)
                                <option value="{{ $ns->id }}" {{ old('NS_id') == $ns->id ? 'selected' : '' }}>
                                    {{ $ns->Ten }}
                                </option>
                            @endforeach
                        </select>
                        @error('NS_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Giá thu mua (VNĐ/kg) <span class="text-danger">*</span></label>
                        <input type="number" name="DonGiaThuMua" class="form-control" 
                               value="{{ old('DonGiaThuMua') }}" min="0" step="0.01" required>
                        @error('DonGiaThuMua')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Giá bán (VNĐ/kg) <span class="text-danger">*</span></label>
                        <input type="number" name="DonGiaBan" class="form-control" 
                               value="{{ old('DonGiaBan') }}" min="0" step="0.01" required>
                        @error('DonGiaBan')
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
