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
        Schema::create('userrs', function (Blueprint $table) { /////
            $table->id();
            $table->string('name');
            $table->string('email')->unique();  // الإيميل لازم يكون مميز
            $table->string('password');
            $table->string('role')->default('user'); // القيم: user أو admin
            $table->timestamps();
        });
    }
    // // // php artisan migrate
    // // // php artisan migrate:refresh

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('userrs');////
    }
};


