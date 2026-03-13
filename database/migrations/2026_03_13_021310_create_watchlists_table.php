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
        Schema::create('watchlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('movie_id');
            $table->string('title');
            $table->string('poster_path')->nullable();
            $table->string('release_date')->nullable();
            $table->decimal('vote_average', 4, 2)->nullable();
            $table->boolean('watched')->default(false);
            $table->timestamps();

            $table->unique(['user_id', 'movie_id']); // Prevent duplicate entries for the same movie and user
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watchlists');
    }
};
