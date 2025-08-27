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
        Schema::create('schemas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('min_amount', 15, 8);
            $table->decimal('max_amount', 15, 8);
            $table->decimal('daily_profit_rate', 8, 4); // Daily profit percentage
            $table->integer('duration_days'); // Duration in days
            $table->boolean('capital_return')->default(false); // Whether capital is returned
            $table->boolean('profit_withdrawal')->default(true); // Whether profits can be withdrawn
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
            $table->boolean('featured')->default(false);
            $table->string('image')->nullable();
            $table->text('terms_conditions')->nullable();
            $table->enum('risk_level', ['low', 'medium', 'high'])->default('medium');
            $table->string('category')->default('general');
            
            // Legacy fields for backward compatibility
            $table->enum('return_type', ['percentage', 'fixed'])->nullable();
            $table->decimal('return_amount', 15, 8)->nullable();
            $table->enum('return_interval', ['hourly', 'daily', 'weekly', 'monthly'])->nullable();
            $table->integer('total_return_percentage')->nullable();
            $table->json('schedule')->nullable(); // For hourly schedules
            $table->integer('duration_hours')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schemas');
    }
};
