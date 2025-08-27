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
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('referred_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'active', 'inactive'])->default('pending');
            $table->decimal('total_earned', 15, 8)->default(0);
            $table->integer('level')->default(1);
            $table->timestamp('activated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('referral_targets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['deposit', 'investment']);
            $table->decimal('target_amount', 15, 8);
            $table->decimal('bonus_percentage', 5, 2);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_targets');
        Schema::dropIfExists('referrals');
    }
};
