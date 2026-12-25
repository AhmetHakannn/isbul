<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Basvuru extends Model
{
    protected $fillable = [
        'ilan_id',
        'user_id',
        'ad_soyad',
        'eposta',
        'telefon',
        'on_yazi',
        'cv_yolu',
        'durum',
    ];

    public function ilan()
    {
        return $this->belongsTo(Ilan::class);
    }
}