<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaiTro extends Model
{
    protected $table = 'vai_tro';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['Ten'];

    public function taiKhoans()
    {
        return $this->hasMany(TaiKhoan::class, 'VT_id', 'id');
    }
}
