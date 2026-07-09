<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturPembelian extends Model
{
    protected $fillable = ['no_retur', 'supplier_id', 'tanggal_retur', 'keterangan'];

    public function detail_returs()
    {
        return $this->hasMany(DetailReturPembelian::class, 'retur_pembelian_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
