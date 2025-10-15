<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // сам промокод, наприклад: WELCOME50
            $table->decimal('discount_amount', 8, 2)->nullable(); // або фіксована знижка
            $table->integer('discount_percent')->nullable(); // або у відсотках (наприклад, 20%)
            $table->date('valid_until')->nullable(); // дата завершення дії
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_codes');
    }
};
