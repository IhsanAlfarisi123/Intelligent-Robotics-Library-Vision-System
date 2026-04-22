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
    Schema::create('external_books', function (Blueprint $table) {
        $table->id();
        $table->string('isbn')->unique();
        $table->string('title')->nullable();
        $table->string('authors')->nullable();
        $table->string('publisher')->nullable();
        $table->string('published_year')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('external_books');
    }
};
