<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_replies', function (Blueprint $table) {
            if (!Schema::hasColumn('ticket_replies', 'staff_id')) {
                $table->foreignId('staff_id')->nullable()->constrained('users')->nullOnDelete()->after('user_id');
            }
            if (!Schema::hasColumn('ticket_replies', 'internal')) {
                $table->boolean('internal')->default(false)->after('message');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ticket_replies', function (Blueprint $table) {
            if (Schema::hasColumn('ticket_replies', 'staff_id')) {
                $table->dropConstrainedForeignId('staff_id');
            }
            if (Schema::hasColumn('ticket_replies', 'internal')) {
                $table->dropColumn('internal');
            }
        });
    }
};


