<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'nomor_invoice',
        'nama_pasien',
        'nama_dokter',
        'tipe_pasien',
        'metode_pembayaran',
        'total_harga',
        'nominal_bayar',
        'kembalian',
        'user_id'
    ];

    public function detail_penjualans()
    {
        return $this->hasMany(DetailPenjualan::class, 'penjualan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
