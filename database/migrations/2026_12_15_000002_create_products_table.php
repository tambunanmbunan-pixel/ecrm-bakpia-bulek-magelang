<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('variant', ['kacang_hijau', 'ubi_ungu', 'bundling'])->default('kacang_hijau');
            $table->text('description')->nullable();
            $table->text('composition')->nullable();
            $table->unsignedInteger('pieces_per_box')->default(20);
            $table->string('shelf_life', 120)->default('4 hari suhu ruang · 7 hari kulkas');
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('stock_daily')->default(0);
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
