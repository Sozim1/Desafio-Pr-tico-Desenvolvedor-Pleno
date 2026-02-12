<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStore;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, BelongsToStore;

    protected $fillable = [
        'store_id',
        'sku',
        'name',
        'price',
        'stock',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
