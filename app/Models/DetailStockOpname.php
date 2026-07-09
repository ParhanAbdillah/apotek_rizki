<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailStockOpname extends Model
{
    use HasFactory;

    protected $fillable = ['stock_opname_id', 'obat_id', 'stok_komputer', 'stok_fisik', 'selisih', 'keterangan'];

    public function stock_opname()
    {
        return $this->belongsTo(StockOpname::class);
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}
