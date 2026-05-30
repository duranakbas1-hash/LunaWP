<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('episodes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('anime_id')
                ->constrained('animes')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('number');
            $table->string('title')->nullable();
            $table->longText('description')->nullable();

            $table->string('video_url')->nullable();
            $table->string('thumbnail_path')->nullable();

            $table->unsignedSmallInteger('duration')->nullable();
            $table->timestamp('published_at')->nullable();

            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();

            $table->timestamps();

            $table->unique(['anime_id', 'number']);
            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('episodes');
    }
};