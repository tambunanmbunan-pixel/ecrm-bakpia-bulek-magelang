<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('code', 50)->unique();
            $table->enum('type', ['voucher', 'bundling', 'campaign'])->default('voucher');
            $table->string('target_segment', 50)->default('all');
            $table->enum('discount_type', ['nominal', 'percent', 'free_box'])->default('nominal');
            $table->unsignedInteger('discount_value')->default(0);
            $table->unsignedInteger('min_boxes')->default(0);
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedInteger('delivered_count')->default(0);
            $table->unsignedInteger('opened_count')->default(0);
            $table->unsignedInteger('clicked_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promos_campaigns');
    }
};
