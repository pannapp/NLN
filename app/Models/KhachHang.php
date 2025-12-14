<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhachHang extends Model
{
    protected $table = 'khach_hang';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'Ten_TK',
        'Ten',
        'Email',
        'SDT',
        'DiaChi',
    ];

    public function taiKhoan()
    {
        return $this->belongsTo(TaiKhoan::class, 'Ten_TK', 'Ten');
    }

    public function donDatHang()
    {
        return $this->hasMany(DonDatHang::class, 'KH_id');
    }
}
