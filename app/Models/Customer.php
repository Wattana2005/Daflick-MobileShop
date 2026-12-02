<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'member_level',
        'points',
    ];

    // ✅ ความสัมพันธ์ย้อนกลับไปยัง Sale
    public function sales()
    {
        return $this->hasMany(\App\Models\Sale::class);
    }
}
