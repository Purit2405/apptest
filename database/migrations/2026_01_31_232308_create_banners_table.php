<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
       Schema::create('banners', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->string('image')->nullable();

            // 👇 ของใหม่
            $table->enum('link_type', ['none', 'promotion', 'product', 'url'])
                ->default('none');
            $table->unsignedBigInteger('link_id')->nullable();
            $table->string('link_url')->nullable();

            $table->boolean('show_on_home')->default(true);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
