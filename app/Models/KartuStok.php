<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartuStok extends Model
{
    //

    protected $fillable = [
        'obat_id', 'tanggal', 'jenis_transaksi', 'referensi', 
        'jumlah_masuk', 'jumlah_keluar', 'sisa_stok', 'keterangan'
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}
