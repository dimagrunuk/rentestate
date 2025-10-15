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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade'); // зв’язок із бронюванням
            $table->decimal('amount', 8, 2); // сума оплати
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending'); // статус оплати
            $table->string('payment_method')->nullable(); // наприклад: 'card', 'cash', 'transfer'
            $table->timestamp('paid_at')->nullable(); // коли оплата була здійснена
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
