<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\WatchProgress;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $userName = auth()->user()?->name ?? 'Guest';

        $heroAnime = Anime::query()
            ->with('episodes')
            ->whereHas('episodes')
            ->where('title', 'ONE PIECE')
            ->first();

        if (! $heroAnime) {
            $heroAnime = Anime::query()
                ->with('episodes')
                ->whereHas('episodes')
                ->latest()
                ->first();
        }

        $heroEpisode = $heroAnime?->episodes->first();

        $hero = [
            'title' => $heroAnime?->title ?? 'LunaWatch',
            'description' => $heroAnime?->description ?? 'Anime izleme deneyimini sade, modern ve hızlı bir arayüzle yaşa.',
            'button_text' => 'START WATCHING',
            'slug' => $heroAnime?->slug ?? 'one-piece',
            'episode' => $heroEpisode?->number ?? 1,
            'poster_path' => $heroAnime?->poster_path,
            'banner_path' => $heroAnime?->banner_path,
        ];

        $recentlyWatched = $this->recentlyWatched();

        $latestEpisodes = Episode::query()
            ->with('anime')
            ->latest('published_at')
            ->take(10)
            ->get()
            ->map(fn (Episode $episode) => $this->episodeCard($episode))
            ->toArray();

        $ongoing = Anime::query()
            ->with('episodes')
            ->whereHas('episodes')
            ->where('status', 'ongoing')
            ->latest()
            ->take(10)
            ->get()
            ->map(function (Anime $anime, int $index) {
                $episode = $anime->episodes->last();
                $times = ['6d 4h', '4d 7h', '1d 7h', '6h 50m', '2d 3h', '9h 20m'];

                return [
                    'title' => $anime->title,
                    'episode' => $episode?->number ?? 1,
                    'airing_in' => $times[$index % count($times)],
                    'slug' => $anime->slug,
                    'poster_path' => $anime->poster_path,
                    'banner_path' => $anime->banner_path,
                ];
            })
            ->toArray();

        $watchList = Anime::query()
            ->with('episodes')
            ->whereHas('episodes')
            ->orderByDesc('year')
            ->take(10)
            ->get()
            ->map(fn (Anime $anime) => $this->animePosterCard($anime))
            ->toArray();

        $formatSections = [
            'TV Animeleri' => $this->formatItems('TV'),
            'OVA' => $this->formatItems('OVA'),
            'ONA' => $this->formatItems('ONA'),
            'SPECIAL' => $this->formatItems('SPECIAL'),
        ];

        return view('home', compact(
            'userName',
            'hero',
            'recentlyWatched',
            'latestEpisodes',
            'ongoing',
            'watchList',
            'formatSections'
        ));
    }

    private function recentlyWatched(): array
    {
        if (auth()->check()) {
            $items = WatchProgress::query()
                ->with(['anime', 'episode'])
                ->where('user_id', auth()->id())
                ->latest('last_watched_at')
                ->take(8)
                ->get();

            if ($items->isNotEmpty()) {
                return $items->map(function (WatchProgress $progress) {
                    $percent = $progress->duration_seconds > 0
                        ? min(100, (int) round(($progress->watched_seconds / $progress->duration_seconds) * 100))
                        : 0;

                    return [
                        'title' => $progress->episode->title ?? 'Episode ' . $progress->episode->number,
                        'anime' => $progress->anime->title,
                        'episode' => $progress->episode->number,
                        'progress' => $percent,
                        'slug' => $progress->anime->slug,
                        'poster_path' => $progress->anime->poster_path,
                        'banner_path' => $progress->anime->banner_path,
                        'thumbnail_path' => $progress->episode->thumbnail_path,
                    ];
                })->toArray();
            }
        }

        return Episode::query()
            ->with('anime')
            ->latest('published_at')
            ->take(8)
            ->get()
            ->map(function (Episode $episode, int $index) {
                return [
                    'title' => $episode->title ?? 'Episode ' . $episode->number,
                    'anime' => $episode->anime->title,
                    'episode' => $episode->number,
                    'progress' => [42, 71, 29, 55, 86, 33, 62, 18][$index] ?? 35,
                    'slug' => $episode->anime->slug,
                    'poster_path' => $episode->anime->poster_path,
                    'banner_path' => $episode->anime->banner_path,
                    'thumbnail_path' => $episode->thumbnail_path,
                ];
            })
            ->toArray();
    }

    private function episodeCard(Episode $episode): array
    {
        return [
            'title' => $episode->title ?? 'Episode ' . $episode->number,
            'anime' => $episode->anime->title,
            'episode' => $episode->number,
            'slug' => $episode->anime->slug,
            'poster_path' => $episode->anime->poster_path,
            'banner_path' => $episode->anime->banner_path,
            'thumbnail_path' => $episode->thumbnail_path,
            'published_at' => $episode->published_at,
        ];
    }

    private function animePosterCard(Anime $anime): array
    {
        return [
            'title' => $anime->title,
            'slug' => $anime->slug,
            'episode' => $anime->episodes->first()?->number ?? 1,
            'poster_path' => $anime->poster_path,
            'banner_path' => $anime->banner_path,
            'status' => $anime->status,
            'year' => $anime->year,
            'format' => $anime->format,
        ];
    }

    private function formatItems(string $format): array
    {
        return Anime::query()
            ->with('episodes')
            ->whereHas('episodes')
            ->where('format', $format)
            ->latest()
            ->take(10)
            ->get()
            ->map(fn (Anime $anime) => $this->animePosterCard($anime))
            ->toArray();
    }
}