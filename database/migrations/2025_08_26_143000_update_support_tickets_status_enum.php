<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Expand enum to match controller statuses: open, in_progress, waiting_user, resolved, closed
        DB::statement("ALTER TABLE support_tickets MODIFY COLUMN status ENUM('open','in_progress','waiting_user','resolved','closed') NOT NULL DEFAULT 'open'");
    }

    public function down(): void
    {
        // Revert to original minimal enum
        DB::statement("ALTER TABLE support_tickets MODIFY COLUMN status ENUM('open','answered','closed') NOT NULL DEFAULT 'open'");
    }
};


