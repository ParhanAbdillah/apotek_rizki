<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    //

    protected $fillable = ['no_opname', 'tanggal', 'keterangan', 'created_by'];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function detail_opnames()
    {
        return $this->hasMany(DetailStockOpname::class);
    }
}
