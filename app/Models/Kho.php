<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kho extends Model
{
    protected $table = 'kho';
    public $timestamps = false;

    protected $fillable = [
        'Ten',
        'DiaChi',
        'MoTa',
        'TrangThai',
    ];

    public function loHangs()
    {
        return $this->hasMany(LoHang::class, 'Kho_id');
    }
}
