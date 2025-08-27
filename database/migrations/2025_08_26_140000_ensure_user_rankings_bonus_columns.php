<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_rankings', function (Blueprint $table) {
            if (!Schema::hasColumn('user_rankings', 'bonus_mode')) {
                $table->enum('bonus_mode', ['fixed_amount', 'fixed_salary', 'profit_share'])->default('fixed_amount')->after('bonus_type');
            }
            if (!Schema::hasColumn('user_rankings', 'salary_months')) {
                $table->integer('salary_months')->nullable()->after('bonus_mode');
            }
            if (!Schema::hasColumn('user_rankings', 'salary_amount')) {
                $table->decimal('salary_amount', 20, 8)->nullable()->after('salary_months');
            }
            if (!Schema::hasColumn('user_rankings', 'salary_duration_months')) {
                $table->integer('salary_duration_months')->nullable()->after('salary_amount');
            }
            if (!Schema::hasColumn('user_rankings', 'fixed_amount')) {
                $table->decimal('fixed_amount', 20, 8)->nullable()->after('salary_duration_months');
            }
            if (!Schema::hasColumn('user_rankings', 'profit_share_percentage')) {
                $table->decimal('profit_share_percentage', 10, 4)->nullable()->after('fixed_amount');
            }
            if (!Schema::hasColumn('user_rankings', 'left_volume_required')) {
                $table->decimal('left_volume_required', 20, 8)->nullable()->after('min_profit_required');
            }
            if (!Schema::hasColumn('user_rankings', 'right_volume_required')) {
                $table->decimal('right_volume_required', 20, 8)->nullable()->after('left_volume_required');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_rankings', function (Blueprint $table) {
            // No-op: we won't drop columns to avoid data loss
        });
    }
};


