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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->integer('year');
            $table->bigInteger('price');
            $table->string('type');
            $table->string('fuel');
            $table->string('transmission');
            $table->integer('horsepower');
            $table->string('acceleration');
            $table->string('top_speed');
            $table->text('description');
            $table->json('features');
            $table->json('images');
            $table->json('colors');
            $table->json('specifications');
            $table->json('highlights');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
