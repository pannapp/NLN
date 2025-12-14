<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NongSan extends Model
{
    protected $table = 'nong_san';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'LNS_id',
        'Ten',
        'Anh',
        'SoLuongTon',
        'SoLuongUocTinh',
        'DinhLuong',
    ];

    public function loaiNongSan()
    {
        return $this->belongsTo(LoaiNongSan::class, 'LNS_id');
    }

    public function chiTietDH()
    {
        return $this->hasMany(ChiTietDH::class, 'NS_id');
    }
}
