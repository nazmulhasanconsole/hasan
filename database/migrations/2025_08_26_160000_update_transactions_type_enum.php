<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Relax type to VARCHAR temporarily to avoid truncation during enum change
        DB::statement("ALTER TABLE transactions MODIFY COLUMN type VARCHAR(50) NOT NULL");
        // Normalize any unexpected values to 'bonus' to satisfy the upcoming ENUM
        DB::statement("UPDATE transactions SET type = 'bonus' WHERE type NOT IN ('deposit','withdrawal','investment','profit','referral','transfer','bonus','refund','ranking_bonus')");
        DB::statement("ALTER TABLE transactions MODIFY COLUMN type ENUM('deposit','withdrawal','investment','profit','referral','transfer','bonus','refund','ranking_bonus') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE transactions MODIFY COLUMN type VARCHAR(50) NOT NULL");
        DB::statement("UPDATE transactions SET type = 'bonus' WHERE type = 'ranking_bonus'");
        DB::statement("ALTER TABLE transactions MODIFY COLUMN type ENUM('deposit','withdrawal','investment','profit','referral','transfer','bonus','refund') NOT NULL");
    }
};


