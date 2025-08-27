<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_rankings', function (Blueprint $table) {
            if (!Schema::hasColumn('user_rankings', 'salary_amount')) {
                $table->decimal('salary_amount', 15, 8)->nullable()->after('salary_months');
            }
            if (!Schema::hasColumn('user_rankings', 'salary_duration_months')) {
                $table->integer('salary_duration_months')->nullable()->after('salary_amount');
            }
            if (!Schema::hasColumn('user_rankings', 'fixed_amount')) {
                $table->decimal('fixed_amount', 15, 8)->nullable()->after('salary_duration_months');
            }
            if (!Schema::hasColumn('user_rankings', 'profit_share_percentage')) {
                $table->decimal('profit_share_percentage', 8, 4)->nullable()->after('fixed_amount');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_rankings', function (Blueprint $table) {
            if (Schema::hasColumn('user_rankings', 'profit_share_percentage')) {
                $table->dropColumn('profit_share_percentage');
            }
            if (Schema::hasColumn('user_rankings', 'fixed_amount')) {
                $table->dropColumn('fixed_amount');
            }
            if (Schema::hasColumn('user_rankings', 'salary_duration_months')) {
                $table->dropColumn('salary_duration_months');
            }
            if (Schema::hasColumn('user_rankings', 'salary_amount')) {
                $table->dropColumn('salary_amount');
            }
        });
    }
};


