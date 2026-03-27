<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $guarded = [];

    public function penjualan_details()
    {
        return $this->hasMany(PenjualanDetail::class);
    }

    public function permintaans()
    {
        return $this->hasMany(Permintaan::class);
    }

    public function prediksis()
    {
        return $this->hasMany(Prediksi::class);
    }

    public function evaluasis()
    {
        return $this->hasMany(Evaluasi::class);
    }
}
