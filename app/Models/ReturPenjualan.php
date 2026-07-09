<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturPenjualan extends Model
{
    protected $fillable = ['no_retur', 'penjualan_id', 'tanggal_retur', 'total_pengembalian_dana', 'keterangan'];
    public function penjualan() { return $this->belongsTo(Penjualan::class, 'penjualan_id'); }
    public function detail_returs() { return $this->hasMany(DetailReturPenjualan::class, 'retur_penjualan_id'); }
}
