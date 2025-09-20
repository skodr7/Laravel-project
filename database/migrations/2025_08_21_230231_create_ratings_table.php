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
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            // الأعمدة العادية
            $table->unsignedBigInteger('user_id'); //FK
            $table->unsignedBigInteger('product_id'); //FK
            $table->tinyInteger('rating_value')->default(1); // من 1 إلى 5 مثلاً
            $table->text('comment')->nullable();
            $table->timestamps();

            // إضافة القيود (Foreign Keys)
            $table->foreign('user_id')->references('id')->on('userrs')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }
    // // // php artisan migrate
    // // // php artisan migrate:refresh

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};



