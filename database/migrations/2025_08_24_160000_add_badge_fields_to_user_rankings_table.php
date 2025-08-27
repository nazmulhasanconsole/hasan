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
            if (!Schema::hasColumn('user_rankings', 'left_volume_required')) {
                $table->decimal('left_volume_required', 15, 8)->nullable()->after('min_profit_required');
            }
            if (!Schema::hasColumn('user_rankings', 'right_volume_required')) {
                $table->decimal('right_volume_required', 15, 8)->nullable()->after('left_volume_required');
            }
            if (!Schema::hasColumn('user_rankings', 'bonus_mode')) {
                $table->enum('bonus_mode', ['fixed_amount', 'fixed_salary', 'profit_share'])->default('fixed_amount')->after('bonus_type');
            }
            if (!Schema::hasColumn('user_rankings', 'salary_months')) {
                $table->integer('salary_months')->nullable()->after('bonus_mode');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_rankings', function (Blueprint $table) {
            if (Schema::hasColumn('user_rankings', 'salary_months')) {
                $table->dropColumn('salary_months');
            }
            if (Schema::hasColumn('user_rankings', 'bonus_mode')) {
                $table->dropColumn('bonus_mode');
            }
            if (Schema::hasColumn('user_rankings', 'right_volume_required')) {
                $table->dropColumn('right_volume_required');
            }
            if (Schema::hasColumn('user_rankings', 'left_volume_required')) {
                $table->dropColumn('left_volume_required');
            }
        });
    }
};


