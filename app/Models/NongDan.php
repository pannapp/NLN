<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NongDan extends Model
{
    protected $table = 'nong_dan';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'Ten_TK',
        'Ten',
        'NgaySinh',
        'DiaChi',
        'SDT',
        'Email',
    ];

    public function taiKhoan()
    {
        return $this->belongsTo(TaiKhoan::class, 'Ten_TK', 'Ten');
    }
}
