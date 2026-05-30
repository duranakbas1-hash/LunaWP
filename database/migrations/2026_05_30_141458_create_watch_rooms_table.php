<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('watch_rooms', function (Blueprint $table) {
            $table->id();

            $table->string('code', 20)->unique();

            $table->foreignId('host_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('anime_id')
                ->constrained('animes')
                ->cascadeOnDelete();

            $table->foreignId('episode_id')
                ->constrained('episodes')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('max_users')->default(4);
            $table->unsignedInteger('current_second')->default(0);
            $table->boolean('is_playing')->default(false);

            $table->timestamp('expires_at')->nullable();

            $table->timestamps();

            $table->index(['anime_id', 'episode_id']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('watch_rooms');
    }
};