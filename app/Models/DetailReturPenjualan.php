<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailReturPenjualan extends Model
{
    protected $fillable = ['retur_penjualan_id', 'detail_penjualan_id', 'jumlah_retur', 'status_barang', 'alasan_retur'];
    public function retur_penjualan() { return $this->belongsTo(ReturPenjualan::class, 'retur_penjualan_id'); }
    public function detail_penjualan() { return $this->belongsTo(DetailPenjualan::class, 'detail_penjualan_id'); }
}
