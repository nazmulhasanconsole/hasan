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
        Schema::table('users', function (Blueprint $table) {
            $table->string('left_referral_code')->nullable()->unique()->after('referral_code');
            $table->string('right_referral_code')->nullable()->unique()->after('left_referral_code');
            $table->decimal('left_volume', 15, 8)->default(0)->after('referral_wallet');
            $table->decimal('right_volume', 15, 8)->default(0)->after('left_volume');
        });

        Schema::table('referrals', function (Blueprint $table) {
            $table->enum('side', ['left', 'right'])->nullable()->after('referred_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('referrals', function (Blueprint $table) {
            $table->dropColumn('side');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['left_referral_code', 'right_referral_code', 'left_volume', 'right_volume']);
        });
    }
};


