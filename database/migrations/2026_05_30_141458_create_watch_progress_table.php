<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('watch_progress', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('anime_id')
                ->constrained('animes')
                ->cascadeOnDelete();

            $table->foreignId('episode_id')
                ->constrained('episodes')
                ->cascadeOnDelete();

            $table->unsignedInteger('watched_seconds')->default(0);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->boolean('completed')->default(false);
            $table->timestamp('last_watched_at')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'episode_id']);
            $table->index('last_watched_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('watch_progress');
    }
};