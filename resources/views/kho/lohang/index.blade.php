@extends('layouts.kho')

@section('title', 'Danh sách lô hàng')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-cubes"></i> Danh sách lô hàng</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-cubes"></i>Lô hàng</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Danh sách lô hàng
                <a href="{{ route('kho.lohang.create') }}" class="btn btn-primary btn-sm pull-right">
                    <i class="fa fa-plus"></i> Thêm lô hàng
                </a>
            </header>
            <div class="panel-body">
                @if($loHang->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr class="info">
                                    <th width="50">STT</th>
                                    <th>ID Lô hàng</th>
                                    <th>Nông sản</th>
                                    <th>Kho</th>
                                    <th>Ngày SX</th>
                                    <th class="text-right">Số lượng tồn</th>
                                    <th class="text-right">Định lượng (kg)</th>
                                    <th>Hạn sử dụng</th>
                                    <th>Phiếu nhập</th>
                                    <th class="text-center" width="120">Mã QR</th>
                                    <th class="text-center" width="150">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($loHang as $index => $lh)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td><strong>LH{{ str_pad($lh->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td><span class="label label-success">{{ $lh->TenNongSan }}</span></td>
                                    <td>{{ $lh->TenKho }}</td>
                                    <td>{{ \Carbon\Carbon::parse($lh->NgaySX)->format('d/m/Y') }}</td>
                                    <td class="text-right"><strong>{{ number_format($lh->SoLuongTon, 0, ',', '.') }}</strong></td>
                                    <td class="text-right">{{ number_format($lh->DinhLuong, 2, ',', '.') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($lh->HSD)->format('d/m/Y') }}</td>
                                    <td>PN{{ str_pad($lh->PhieuNhapId, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td class="text-center">
                                        @if($lh->QR)
                                            <a href="javascript:void(0);" onclick="showQRModal('{{ asset($lh->QR) }}', 'LH{{ str_pad($lh->id, 5, '0', STR_PAD_LEFT) }}')" class="btn btn-success btn-xs" title="Xem mã QR">
                                                <i class="fa fa-qrcode"></i> Xem
                                            </a>
                                            <a href="{{ asset($lh->QR) }}" download="QR_LH{{ str_pad($lh->id, 5, '0', STR_PAD_LEFT) }}.svg" class="btn btn-primary btn-xs" title="Tải xuống">
                                                <i class="fa fa-download"></i>
                                            </a>
                                        @else
                                            <span class="text-muted"><em>Chưa có</em></span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('kho.lohang.edit', $lh->id) }}" class="btn btn-info btn-xs">
                                            <i class="fa fa-edit"></i> Sửa
                                        </a>
                                        <form action="{{ route('kho.lohang.destroy', $lh->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Bạn có chắc muốn xóa?')">
                                                <i class="fa fa-trash"></i> Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <i class="fa fa-exclamation-triangle"></i> Chưa có lô hàng nào.
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
<!-- Modal hiển thị QR Code -->
<div class="modal fade" id="qrModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-qrcode"></i> Mã QR - <span id="qrTitle"></span></h4>
            </div>
            <div class="modal-body text-center">
                <img id="qrImage" src="" alt="QR Code" style="max-width: 100%; height: auto; border: 2px solid #ddd; padding: 10px; background: white;">
                <p class="text-muted" style="margin-top: 15px;">
                    <i class="fa fa-info-circle"></i> Quét mã QR để xem thông tin nông dân và lô hàng
                </p>
            </div>
            <div class="modal-footer">
                <a id="qrDownload" href="" download class="btn btn-primary">
                    <i class="fa fa-download"></i> Tải xuống
                </a>
                <button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
function showQRModal(qrUrl, title) {
    document.getElementById('qrImage').src = qrUrl;
    document.getElementById('qrTitle').textContent = title;
    document.getElementById('qrDownload').href = qrUrl;
    document.getElementById('qrDownload').download = 'QR_' + title + '.svg';
    $('#qrModal').modal('show');
}
</script>

@endsection
