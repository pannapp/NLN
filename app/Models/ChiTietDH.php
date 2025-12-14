<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiTietDH extends Model
{
    protected $table = 'chi_tiet_dh';
    public $timestamps = false;
    protected $primaryKey = null;
    public $incrementing = false;

    protected $fillable = [
        'DH_id',
        'NS_id',
        'DV_id',
        'SoLuong',
        'DonGia',
    ];

    public function donDatHang()
    {
        return $this->belongsTo(DonDatHang::class, 'DH_id');
    }

    public function nongSan()
    {
        return $this->belongsTo(NongSan::class, 'NS_id');
    }

    public function donViTinh()
    {
        return $this->belongsTo(DonViTinh::class, 'DV_id');
    }
}
