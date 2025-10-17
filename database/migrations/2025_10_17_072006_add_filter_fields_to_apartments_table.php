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
        Schema::table('apartments', function (Blueprint $table) {
            $table->integer('rooms')->default(1);
            $table->integer('bathrooms')->default(1);
            $table->integer('area')->default(30);
            $table->boolean('has_wifi')->default(false);
            $table->boolean('has_parking')->default(false);
            $table->boolean('has_kitchen')->default(false);
            $table->string('city')->default('Київ');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('apartments', function (Blueprint $table) {
            $table->dropColumn([
                'rooms', 'bathrooms', 'area',
                'has_wifi', 'has_parking', 'has_kitchen', 'city'
            ]);
        });
    }
};
