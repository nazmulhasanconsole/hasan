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
            // Drop the existing enum constraint
            $table->dropColumn('type');
        });

        Schema::table('transactions', function (Blueprint $table) {
            // Recreate with expanded enum values
            $table->enum('type', [
                'deposit', 
                'withdrawal', 
                'investment', 
                'investment_cancelled',
                'admin_adjustment',
                'profit', 
                'referral', 
                'transfer', 
                'bonus', 
                'refund',
                'fee',
                'wallet_exchange',
                'user_transfer'
            ])->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->enum('type', [
                'deposit', 
                'withdrawal', 
                'investment', 
                'profit', 
                'referral', 
                'transfer', 
                'bonus', 
                'refund'
            ])->after('user_id');
        });
    }
};
