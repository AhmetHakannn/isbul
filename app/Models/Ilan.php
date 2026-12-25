<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ilan extends Model
{
    protected $fillable = [
        'user_id',
        'baslik',
        'sirket',
        'sehir',
        'calisma_tipi',
        'aciklama',
    ];

    public function basvurular()
    {
        return $this->hasMany(Basvuru::class);
    }
}