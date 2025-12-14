<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoHang extends Model
{
    protected $table = 'lo_hang';
    public $timestamps = false;

    protected $fillable = [
        'PN_id',
        'DV_id',
        'NgaySX',
        'HSD',
        'SoLuong',
        'SoLuongTon',
        'DinhLuong',
        'TrangThai',
    ];

    public function phieuNhap()
    {
        return $this->belongsTo(PhieuNhap::class, 'PN_id');
    }

    public function donViTinh()
    {
        return $this->belongsTo(DonViTinh::class, 'DV_id');
    }
}
