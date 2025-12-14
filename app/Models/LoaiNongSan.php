<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoaiNongSan extends Model
{
    protected $table = 'loai_nong_san';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['Ten'];

    public function nongSan()
    {
        return $this->hasMany(NongSan::class, 'LNS_id');
    }
}
