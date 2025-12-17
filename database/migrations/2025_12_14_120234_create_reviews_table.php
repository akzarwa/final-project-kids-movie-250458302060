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
        Schema::create('reviews', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->enum('type', ['movie', 'series']);
    $table->string('title', 500);
    $table->string('slug')->unique();
    $table->string('description', 500)->nullable();
    $table->text('review_text')->nullable();
    $table->integer('rating')->nullable();
    $table->integer('release_year')->nullable();
    $table->string('image_url', 500);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
