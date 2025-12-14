<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhanVien extends Model
{
    protected $table = 'nhan_vien';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'Ten_TK',
        'Ten',
        'CCCD',
        'NgaySinh',
        'SDT',
        'Email',
        'DiaChi',
    ];

    public function taiKhoan()
    {
        return $this->belongsTo(TaiKhoan::class, 'Ten_TK', 'Ten');
    }
}
