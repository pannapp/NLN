<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonDatHang extends Model
{
    protected $table = 'don_dat_hang';
    public $timestamps = false;

    protected $fillable = [
        'KH_id',
        'TT_id',
        'NgayDat',
        'NgayGiao',
        'DatCoc',
        'TongTien',
        'DiaChi',
        'TinhThanh',
        'DatTruoc',
    ];

    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'KH_id');
    }

    public function trangThai()
    {
        return $this->belongsTo(TrangThai::class, 'TT_id');
    }

    public function chiTietDH()
    {
        return $this->hasMany(ChiTietDH::class, 'DH_id');
    }
}
