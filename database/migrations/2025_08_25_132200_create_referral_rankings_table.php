<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_rankings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('level');
            $table->unsignedInteger('required_active_referrals')->default(0);
            $table->decimal('required_volume', 15, 8)->default(0);
            $table->enum('bonus_type', ['fixed', 'percentage'])->default('fixed');
            $table->decimal('bonus_value', 15, 2)->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_rankings');
    }
};


