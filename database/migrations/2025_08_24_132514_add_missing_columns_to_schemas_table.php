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
        Schema::table('schemas', function (Blueprint $table) {
            // Guard each add with hasColumn to avoid duplicate-column errors when switching DBs
            if (!Schema::hasColumn('schemas', 'daily_profit_rate')) {
                $table->decimal('daily_profit_rate', 8, 4)->nullable()->after('max_amount');
            }
            if (!Schema::hasColumn('schemas', 'duration_days')) {
                $table->integer('duration_days')->nullable()->after('daily_profit_rate');
            }
            if (!Schema::hasColumn('schemas', 'capital_return')) {
                $table->boolean('capital_return')->default(false)->after('duration_days');
            }
            if (!Schema::hasColumn('schemas', 'profit_withdrawal')) {
                $table->boolean('profit_withdrawal')->default(true)->after('capital_return');
            }
            if (!Schema::hasColumn('schemas', 'terms_conditions')) {
                $table->text('terms_conditions')->nullable()->after('image');
            }
            if (!Schema::hasColumn('schemas', 'risk_level')) {
                $table->enum('risk_level', ['low', 'medium', 'high'])->default('medium')->after('terms_conditions');
            }
            if (!Schema::hasColumn('schemas', 'category')) {
                $table->string('category')->default('general')->after('risk_level');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop columns only if they exist
        foreach ([
            'daily_profit_rate',
            'duration_days',
            'capital_return',
            'profit_withdrawal',
            'terms_conditions',
            'risk_level',
            'category',
        ] as $col) {
            if (Schema::hasColumn('schemas', $col)) {
                Schema::table('schemas', function (Blueprint $table) use ($col) {
                    $table->dropColumn($col);
                });
            }
        }
    }
};
