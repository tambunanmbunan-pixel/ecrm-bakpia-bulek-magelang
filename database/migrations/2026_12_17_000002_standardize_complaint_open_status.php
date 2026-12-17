<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE complaints MODIFY status ENUM('open','pending','diproses','selesai') NOT NULL DEFAULT 'open'");
        DB::table('complaints')->where('status', 'pending')->update(['status' => 'open']);
    }

    public function down(): void
    {
        DB::table('complaints')->where('status', 'open')->update(['status' => 'pending']);
        DB::statement("ALTER TABLE complaints MODIFY status ENUM('pending','diproses','selesai') NOT NULL DEFAULT 'pending'");
    }
};
