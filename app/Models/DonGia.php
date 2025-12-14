<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonGia extends Model
{
    protected $table = 'don_gia';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'Ngay',
        'NS_id',
        'DonGiaThuMua',
        'DonGiaBan'
    ];

    protected $casts = [
        'Ngay' => 'datetime',
        'DonGiaThuMua' => 'decimal:2',
        'DonGiaBan' => 'decimal:2',
    ];

    public function ngay()
    {
        return $this->belongsTo(Ngay::class, 'Ngay', 'Ngay');
    }

    public function nongSan()
    {
        return $this->belongsTo(NongSan::class, 'NS_id', 'id');
    }
}
