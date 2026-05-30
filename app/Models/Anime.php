<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anime extends Model
{
    protected $fillable = [
        'anilist_id',
        'title',
        'slug',
        'description',
        'format',
        'status',
        'season',
        'year',
        'total_episodes',
        'duration',
        'studio',
        'poster_path',
        'banner_path',
        'seo_title',
        'seo_description',
        'og_image',
    ];

    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class)->orderBy('number');
    }

    public function latestEpisode()
    {
        return $this->hasOne(Episode::class)->latestOfMany('number');
    }
}