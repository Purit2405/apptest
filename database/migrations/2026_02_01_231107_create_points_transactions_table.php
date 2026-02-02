<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('type', ['earn', 'redeem']); // ได้ / ใช้
            $table->integer('points');                // จำนวนแต้ม (+ / -)
            $table->string('source')->nullable();     // หน้าร้าน / โปรโมชั่น
            $table->string('note')->nullable();       // หมายเหตุ

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_transactions');
    }
};
