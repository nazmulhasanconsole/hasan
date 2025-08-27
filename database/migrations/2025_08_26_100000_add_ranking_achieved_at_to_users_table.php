<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'ranking_achieved_at')) {
                $table->timestamp('ranking_achieved_at')->nullable()->after('ranking_level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'ranking_achieved_at')) {
                $table->dropColumn('ranking_achieved_at');
            }
        });
    }
};


