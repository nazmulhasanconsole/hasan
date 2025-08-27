<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schemas', function (Blueprint $table) {
            if (!Schema::hasColumn('schemas', 'closed_weekdays')) {
                $table->json('closed_weekdays')->nullable()->after('category');
            }
        });

        Schema::table('investments', function (Blueprint $table) {
            if (!Schema::hasColumn('investments', 'closed_weekdays')) {
                $table->json('closed_weekdays')->nullable()->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('schemas', function (Blueprint $table) {
            if (Schema::hasColumn('schemas', 'closed_weekdays')) {
                $table->dropColumn('closed_weekdays');
            }
        });
        Schema::table('investments', function (Blueprint $table) {
            if (Schema::hasColumn('investments', 'closed_weekdays')) {
                $table->dropColumn('closed_weekdays');
            }
        });
    }
};


