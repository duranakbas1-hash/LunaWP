<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('anilist_id')->nullable()->unique();

            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description')->nullable();

            $table->string('format', 30)->default('TV'); // TV, OVA, ONA, SPECIAL
            $table->string('status', 30)->default('ongoing'); // ongoing, completed, upcoming

            $table->string('season')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->unsignedSmallInteger('total_episodes')->nullable();
            $table->unsignedSmallInteger('duration')->nullable();

            $table->string('studio')->nullable();

            $table->string('poster_path')->nullable();
            $table->string('banner_path')->nullable();

            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->string('og_image')->nullable();

            $table->timestamps();

            $table->index(['format', 'status']);
            $table->index('year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animes');
    }
};