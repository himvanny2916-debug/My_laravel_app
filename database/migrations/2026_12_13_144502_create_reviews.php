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
    $table->foreignId('book_id')->constrained()->cascadeOnDelete()->uniqid;
    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->uniqid;
    $table->unsignedTinyInteger('rating')->comment('Rating from 1 to 5');
    $table->text('comment')->nullable()->comment('Review text');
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
