<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class TaiKhoan extends Authenticatable
{
    protected $table = 'tai_khoan';
    protected $primaryKey = 'Ten';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Ten',
        'VT_id',
        'MatKhau',
        'Anh',
    ];

    protected $hidden = [
        'MatKhau',
    ];

    public function getAuthPassword()
    {
        return $this->MatKhau;
    }

    public function vaiTro()
    {
        return $this->belongsTo(VaiTro::class, 'VT_id');
    }

    public function khachHang()
    {
        return $this->hasOne(KhachHang::class, 'Ten_TK', 'Ten');
    }

    public function nongDan()
    {
        return $this->hasOne(NongDan::class, 'Ten_TK', 'Ten');
    }

    public function nhanVien()
    {
        return $this->hasOne(NhanVien::class, 'Ten_TK', 'Ten');
    }
}
