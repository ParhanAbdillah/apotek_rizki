<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{

    protected $fillable = [
        'sku_code',
        'name',
        'generic_name',
        'category_id',
        'description',
        'min_stock',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function units()
    {
        return $this->hasMany(MedicineUnit::class);
    }

    public function batches()
    {
        return $this->hasMany(MedicineBatch::class);
    }
}
