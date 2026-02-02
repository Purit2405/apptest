<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointTransaction extends Model
{
    use HasFactory;

    // 🔥 สำคัญมาก: ระบุชื่อตารางให้ตรงกับ DB
    protected $table = 'points_transactions';

    protected $fillable = [
        'user_id',
        'admin_id',
        'type',
        'points',
        'source',
        'note',
        'reference_id', // เผื่อใช้กับ promo / product
    ];

    // ผู้ใช้ที่ได้/ใช้แต้ม
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // แอดมินที่เป็นคนให้แต้ม (nullable)
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
