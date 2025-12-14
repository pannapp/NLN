<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ngay extends Model
{
    protected $table = 'ngay';
    protected $primaryKey = 'Ngay';
    public $incrementing = false;
    protected $keyType = 'datetime';
    public $timestamps = false;

    protected $fillable = ['Ngay'];
    protected $casts = [
        'Ngay' => 'datetime'
    ];

    public function donGias()
    {
        return $this->hasMany(DonGia::class, 'Ngay', 'Ngay');
    }
}
