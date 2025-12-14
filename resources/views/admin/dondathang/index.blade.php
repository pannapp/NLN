@extends('layouts.admin')

@section('title', 'Quản lý đơn đặt hàng')

@section('content')
<h3 class="page-title">Quản lý đơn đặt hàng</h3>

<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Danh sách đơn đặt hàng
            @if(isset($trangThaiTitle))
                - {{ $trangThaiTitle }}
            @endif
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr class="info">
                        <th width="50">STT</th>
                        <th>Mã ĐH</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Ngày giao</th>
                        <th>Địa chỉ giao</th>
                        <th class="text-right">Tổng tiền</th>
                        <th class="text-center">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donHangs as $index => $donHang)
                    <tr>
                        <td class="text-center">{{ $donHangs->firstItem() + $index }}</td>
                        <td><strong>DH{{ str_pad($donHang->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>{{ $donHang->TenKhachHang }}</td>
                        <td>{{ \Carbon\Carbon::parse($donHang->NgayDat)->format('d/m/Y') }}</td>
                        <td>{{ $donHang->NgayGiao ? \Carbon\Carbon::parse($donHang->NgayGiao)->format('d/m/Y') : 'Chưa có' }}</td>
                        <td>{{ $donHang->DiaChi }}, {{ $donHang->TinhThanh }}</td>
                        <td class="text-right text-success"><strong>{{ number_format($donHang->TongTien, 0, ',', '.') }} VNĐ</strong></td>
                        <td>
                            <form action="{{ route('admin.dondathang.updateStatus', $donHang->id) }}" method="POST" class="form-inline" style="margin: 0;">
                                @csrf
                                @method('PUT')
                                <select name="TT_id" class="form-control input-sm" style="width: 130px;" onchange="if(confirm('Cập nhật trạng thái đơn hàng?')) this.form.submit();">
                                    @foreach($trangThaiList as $tt)
                                        <option value="{{ $tt->id }}" {{ $donHang->TT_id == $tt->id ? 'selected' : '' }}>
                                            {{ $tt->Ten }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Không có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($donHangs->hasPages())
        <div class="panel-footer">
            <div class="row">
                <div class="col-sm-5">
                    <div class="dataTables_info">
                        Hiển thị {{ $donHangs->firstItem() }} - {{ $donHangs->lastItem() }} / {{ $donHangs->total() }} bản ghi
                    </div>
                </div>
                <div class="col-sm-7 text-right">
                    {{ $donHangs->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
