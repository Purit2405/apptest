<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'link_type',
        'link_id',
        'link_url',
        'show_on_home',
        'is_active',     // ✅ เพิ่ม
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'show_on_home' => 'boolean',
        'is_active'    => 'boolean',
        'start_date'   => 'date',
        'end_date'     => 'date',
    ];
}
