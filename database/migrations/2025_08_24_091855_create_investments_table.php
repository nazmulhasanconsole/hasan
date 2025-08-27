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
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->string('trx_id')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('schema_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 15, 8);
            $table->decimal('profit_earned', 15, 8)->default(0);
            $table->decimal('total_profit', 15, 8)->default(0);
            $table->enum('status', ['active', 'completed', 'cancelled', 'paused'])->default('active');
            $table->timestamp('started_at');
            $table->timestamp('next_profit_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->boolean('capital_returned')->default(false);
            $table->integer('profit_count')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};
