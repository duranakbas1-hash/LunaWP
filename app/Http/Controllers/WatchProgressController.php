<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\WatchProgress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WatchProgressController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'episode_id' => ['required', 'integer', 'exists:episodes,id'],
            'watched_seconds' => ['required', 'integer', 'min:0'],
            'duration_seconds' => ['required', 'integer', 'min:0'],
        ]);

        $episode = Episode::query()
            ->with('anime')
            ->findOrFail($data['episode_id']);

        $duration = max($data['duration_seconds'], 1);
        $completed = ($data['watched_seconds'] / $duration) >= 0.90;

        WatchProgress::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'episode_id' => $episode->id,
            ],
            [
                'anime_id' => $episode->anime_id,
                'watched_seconds' => $data['watched_seconds'],
                'duration_seconds' => $data['duration_seconds'],
                'completed' => $completed,
                'last_watched_at' => now(),
            ]
        );

        return response()->json([
            'saved' => true,
            'completed' => $completed,
        ]);
    }
}