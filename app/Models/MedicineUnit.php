<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineUnit extends Model
{

    protected $fillable = [
        'medicine_id',
        'unit_name',
        'conversion_factor',
        'price_general',
        'price_medical',
        'is_base_unit',
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}
