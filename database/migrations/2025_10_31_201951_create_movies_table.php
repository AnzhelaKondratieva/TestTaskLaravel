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
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->enum('status', ['show', 'hide'])->default('show');
            $table->string('title_ua');
            $table->string('title_en');
            $table->text('description_ua')->nullable();
            $table->text('description_en')->nullable();
            $table->string('poster')->nullable();
            $table->json('screenshots')->nullable();
            $table->string('youtube_trailer_id')->nullable();
            $table->year('release_year')->nullable();
            $table->dateTime('watch_start')->nullable();
            $table->dateTime('watch_end')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
