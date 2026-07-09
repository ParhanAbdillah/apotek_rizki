<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatuanObat extends Model
{
    protected $fillable = [
        'obat_id',
        'nama_satuan',
        'nilai_konversi',
        'harga_jual',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}
