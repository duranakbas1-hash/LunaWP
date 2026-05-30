<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\Episode;
use App\Models\WatchRoom;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $this->authorizeAdmin($request);

        return view('admin.dashboard', [
            'animeCount' => Anime::query()->count(),
            'episodeCount' => Episode::query()->count(),
            'activeRoomCount' => WatchRoom::query()->count(),
            'latestAnimes' => Anime::query()->latest()->take(6)->get(),
            'latestEpisodes' => Episode::query()->with('anime')->latest()->take(6)->get(),
        ]);
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->is_admin, 403);
    }
}