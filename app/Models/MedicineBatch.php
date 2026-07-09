<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineBatch extends Model
{

    protected $fillable = [
        'medicine_id',
        'batch_number',
        'stock_qty',
        'expired_date',
        'purchase_price',
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}
