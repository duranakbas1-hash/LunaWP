<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\WatchProgress;

class WatchController extends Controller
{
    public function show(string $animeSlug, int $episodeNumber)
    {
        $animeModel = Anime::query()
            ->with('episodes')
            ->where('slug', $animeSlug)
            ->firstOrFail();

        $episodeModel = $animeModel->episodes
            ->firstWhere('number', $episodeNumber);

        abort_if(! $episodeModel, 404);

        $progress = null;

        if (auth()->check()) {
            $progress = WatchProgress::query()
                ->where('user_id', auth()->id())
                ->where('episode_id', $episodeModel->id)
                ->first();
        }

        $ogImagePath = $episodeModel->thumbnail_path
            ?: $animeModel->banner_path
            ?: $animeModel->poster_path;

        $anime = [
            'id' => $animeModel->id,
            'title' => $animeModel->title,
            'slug' => $animeModel->slug,
            'episode_id' => $episodeModel->id,
            'episode' => $episodeModel->number,
            'episode_title' => $episodeModel->title,
            'video_url' => $episodeModel->video_url,
            'description' => $episodeModel->description ?: $animeModel->description,
            'studio' => $animeModel->studio ?? 'Unknown Studio',
            'format' => $animeModel->format,
            'season' => trim(($animeModel->season ?? '') . ' ' . ($animeModel->year ?? '')),
            'poster_path' => $animeModel->poster_path,
            'banner_path' => $animeModel->banner_path,
            'thumbnail_path' => $episodeModel->thumbnail_path,
            'seo_title' => $episodeModel->seo_title ?: $animeModel->title . ' Episode ' . $episodeModel->number . ' İzle - LunaWatch',
            'seo_description' => $episodeModel->seo_description ?: $animeModel->title . ' anime bölümünü LunaWatch üzerinden izle.',
            'canonical_url' => route('watch.show', [
                'animeSlug' => $animeModel->slug,
                'episodeNumber' => $episodeModel->number,
            ]),
            'og_image' => $ogImagePath ? asset('storage/' . $ogImagePath) : null,
            'start_second' => $progress?->watched_seconds ?? 0,
        ];

        $episodes = $animeModel->episodes
            ->map(function ($episode) {
                return [
                    'number' => $episode->number,
                    'title' => $episode->title ?? 'Episode ' . $episode->number,
                    'description' => $episode->description ?? 'Bu bölüm için açıklama henüz eklenmedi.',
                    'thumbnail_path' => $episode->thumbnail_path,
                ];
            })
            ->toArray();

        return view('watch.show', compact('anime', 'episodes'));
    }
}