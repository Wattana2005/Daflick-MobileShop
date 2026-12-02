<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'category',
        'description',
        'price',
        'stock',
        'reorder_level',
        'image'
    ];
}
