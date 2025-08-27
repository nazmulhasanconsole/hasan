<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Increase precision to store large volumes and amounts safely.
        Schema::table('user_rankings', function (Blueprint $table) {
            if (Schema::hasColumn('user_rankings', 'min_profit_required')) {
                $table->decimal('min_profit_required', 20, 8)->default(0)->change();
            }
            if (Schema::hasColumn('user_rankings', 'left_volume_required')) {
                $table->decimal('left_volume_required', 20, 8)->nullable()->change();
            }
            if (Schema::hasColumn('user_rankings', 'right_volume_required')) {
                $table->decimal('right_volume_required', 20, 8)->nullable()->change();
            }
            if (Schema::hasColumn('user_rankings', 'bonus_amount')) {
                $table->decimal('bonus_amount', 20, 8)->default(0)->change();
            }
            if (Schema::hasColumn('user_rankings', 'salary_amount')) {
                $table->decimal('salary_amount', 20, 8)->nullable()->change();
            }
            if (Schema::hasColumn('user_rankings', 'fixed_amount')) {
                $table->decimal('fixed_amount', 20, 8)->nullable()->change();
            }
            if (Schema::hasColumn('user_rankings', 'profit_share_percentage')) {
                // percentage doesn't need huge precision, but keep consistent
                $table->decimal('profit_share_percentage', 10, 4)->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_rankings', function (Blueprint $table) {
            if (Schema::hasColumn('user_rankings', 'min_profit_required')) {
                $table->decimal('min_profit_required', 15, 8)->default(0)->change();
            }
            if (Schema::hasColumn('user_rankings', 'left_volume_required')) {
                $table->decimal('left_volume_required', 15, 8)->nullable()->change();
            }
            if (Schema::hasColumn('user_rankings', 'right_volume_required')) {
                $table->decimal('right_volume_required', 15, 8)->nullable()->change();
            }
            if (Schema::hasColumn('user_rankings', 'bonus_amount')) {
                $table->decimal('bonus_amount', 15, 8)->default(0)->change();
            }
            if (Schema::hasColumn('user_rankings', 'salary_amount')) {
                $table->decimal('salary_amount', 15, 8)->nullable()->change();
            }
            if (Schema::hasColumn('user_rankings', 'fixed_amount')) {
                $table->decimal('fixed_amount', 15, 8)->nullable()->change();
            }
            if (Schema::hasColumn('user_rankings', 'profit_share_percentage')) {
                $table->decimal('profit_share_percentage', 8, 4)->nullable()->change();
            }
        });
    }
};


