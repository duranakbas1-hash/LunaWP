<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WatchRoom extends Model
{
    protected $fillable = [
        'code',
        'host_user_id',
        'anime_id',
        'episode_id',
        'max_users',
        'current_second',
        'is_playing',
        'expires_at',
    ];

    protected $casts = [
        'is_playing' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function anime(): BelongsTo
    {
        return $this->belongsTo(Anime::class);
    }

    public function episode(): BelongsTo
    {
        return $this->belongsTo(Episode::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(WatchRoomUser::class);
    }

    public function isFull(): bool
    {
        return $this->users()->count() >= $this->max_users;
    }
}