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
        Schema::table('transactions', function (Blueprint $table) {
            // Add polymorphic relationship columns
            $table->string('reference_type')->nullable()->after('metadata');
            $table->unsignedBigInteger('reference_id')->nullable()->after('reference_type');
            
            // Add wallet tracking columns
            $table->enum('wallet_type', ['main', 'profit', 'referral'])->default('main')->after('reference_id');
            $table->decimal('balance_before', 15, 8)->nullable()->after('wallet_type');
            $table->decimal('balance_after', 15, 8)->nullable()->after('balance_before');
            
            // Add index for polymorphic relationship
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['reference_type', 'reference_id']);
            $table->dropColumn([
                'reference_type',
                'reference_id',
                'wallet_type',
                'balance_before',
                'balance_after'
            ]);
        });
    }
};
