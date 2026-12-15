<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 100);
            $table->string('last_name', 100)->nullable();
            $table->string('company', 150)->nullable();
            $table->string('email')->nullable()->index();
            $table->string('phone', 25)->index();
            $table->string('city', 100)->default('Magelang');
            $table->text('interest_notes')->nullable();
            $table->enum('status', ['new', 'contacted', 'converted'])->default('new');
            $table->foreignId('converted_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
