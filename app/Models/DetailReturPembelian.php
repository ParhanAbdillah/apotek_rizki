<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailReturPembelian extends Model
{
    protected $fillable = ['retur_pembelian_id', 'stok_masuk_id', 'jumlah_retur', 'alasan_retur'];

    public function stok_masuk()
    {
        return $this->belongsTo(StokMasuk::class, 'stok_masuk_id');
    }
}
