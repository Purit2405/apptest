<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',
        'price',
        'redeem_points',
        'is_redeemable',
        'is_active',
    ];

    // ความสัมพันธ์
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
