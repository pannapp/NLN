<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhatKyNongSan extends Model
{
    protected $table = 'nhat_ky_nong_san';
    public $timestamps = false;

    protected $fillable = [
        'ND_id',
        'NS_id',
        'NgayBatDau',
        'NgayThuHoach',
        'UocLuongSoLuong',
        'SoLuongThucTe',
        'DienTichThuHoach',
        'GhiChu'
    ];

    protected $casts = [
        'NgayBatDau' => 'date',
        'NgayThuHoach' => 'date',
        'DienTichThuHoach' => 'float'
    ];

    // Quan hệ với nông dân
    public function nongDan()
    {
        return $this->belongsTo(NongDan::class, 'ND_id');
    }

    // Quan hệ với nông sản
    public function nongSan()
    {
        return $this->belongsTo(NongSan::class, 'NS_id');
    }
}
