<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    protected $fillable = [
        'obat_id',
        'supplier_id',
        'batch_number',
        'jumlah_masuk',
        'sisa_stok',
        'harga_beli',
        'tanggal_kadaluwarsa',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
