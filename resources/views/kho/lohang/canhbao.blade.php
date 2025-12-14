@extends('layouts.kho')

@section('title', 'Cảnh báo tồn kho sắp hết hạn')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header"><i class="fa fa-exclamation-triangle text-danger"></i> Cảnh báo tồn kho sắp hết hạn</h3>
        <ol class="breadcrumb">
            <li><i class="fa fa-home"></i><a href="{{ route('kho.dashboard') }}">Trang chủ</a></li>
            <li><i class="fa fa-cubes"></i><a href="{{ route('kho.lohang.index') }}">Lô hàng</a></li>
            <li><i class="fa fa-exclamation-triangle"></i>Cảnh báo</li>
        </ol>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading panel-heading-danger">
                <i class="fa fa-exclamation-triangle"></i> Lô hàng sắp hết hạn (còn 3 ngày) và số lượng tồn > 0
            </header>
            <div class="panel-body">
                @if($loHangCanhBao->count() > 0)
                    <div class="alert alert-danger">
                        <i class="fa fa-warning"></i> 
                        <strong>Cảnh báo!</strong> Có <strong>{{ $loHangCanhBao->count() }}</strong> lô hàng sắp hết hạn cần xử lý.
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr class="danger">
                                    <th width="50">STT</th>
                                    <th>ID Lô hàng</th>
                                    <th>Nông sản</th>
                                    <th>Kho</th>
                                    <th>Ngày SX</th>
                                    <th class="text-right">Số lượng tồn</th>
                                    <th class="text-right">Định lượng (kg)</th>
                                    <th>Đơn vị tính</th>
                                    <th class="text-right">Tổng KG</th>
                                    <th>Hạn sử dụng</th>
                                    <th class="text-center">Còn lại</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($loHangCanhBao as $index => $lh)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td><strong class="text-danger">LH{{ str_pad($lh->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td><span class="label label-warning">{{ $lh->TenNongSan }}</span></td>
                                    <td>{{ $lh->TenKho }}</td>
                                    <td>{{ \Carbon\Carbon::parse($lh->NgaySX)->format('d/m/Y') }}</td>
                                    <td class="text-right"><strong>{{ number_format($lh->SoLuongTon, 0, ',', '.') }}</strong></td>
                                    <td class="text-right">{{ number_format($lh->DinhLuong, 2, ',', '.') }}</td>
                                    <td>{{ $lh->DonViTinh }}</td>
                                    <td class="text-right text-primary"><strong>{{ number_format($lh->SoLuongTon * $lh->DinhLuong, 2, ',', '.') }} kg</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($lh->HSD)->format('d/m/Y') }}</td>
                                    <td class="text-center">
                                        @if($lh->SoNgayConLai == 0)
                                            <span class="label label-danger"><i class="fa fa-exclamation-circle"></i> Hôm nay</span>
                                        @elseif($lh->SoNgayConLai == 1)
                                            <span class="label label-warning"><i class="fa fa-exclamation-triangle"></i> Ngày mai</span>
                                        @else
                                            <span class="label label-info">{{ $lh->SoNgayConLai }} ngày</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="active">
                                    <td colspan="4" class="text-right"><strong>Tổng cộng:</strong></td>
                                    <td class="text-right"><strong>{{ number_format($loHangCanhBao->sum('SoLuongTon'), 0, ',', '.') }}</strong></td>
                                    <td colspan="2"></td>
                                    <td class="text-right text-primary"><strong>{{ number_format($loHangCanhBao->sum(function($lh) { return $lh->SoLuongTon * $lh->DinhLuong; }), 2, ',', '.') }} kg</strong></td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> 
                        <strong>Lưu ý:</strong> Định lượng là khối lượng mỗi đơn vị (ví dụ: mỗi bao = 4kg). Tổng KG = Số lượng tồn × Định lượng.
                    </div>
                @else
                    <div class="alert alert-success">
                        <i class="fa fa-check-circle"></i> Không có lô hàng nào sắp hết hạn trong 3 ngày tới.
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
