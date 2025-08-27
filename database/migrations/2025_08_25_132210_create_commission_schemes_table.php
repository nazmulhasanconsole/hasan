<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commission_schemes', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['deposit', 'investment']);
            $table->string('name');
            $table->unsignedInteger('level')->default(1);
            $table->enum('mode', ['fixed', 'percentage'])->default('percentage');
            $table->decimal('value', 15, 2)->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_schemes');
    }
};


