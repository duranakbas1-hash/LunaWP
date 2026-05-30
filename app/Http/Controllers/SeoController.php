<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Episode;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $episodes = Episode::query()
            ->with('anime')
            ->latest('updated_at')
            ->get();

        $animes = Anime::query()
            ->with('episodes')
            ->latest('updated_at')
            ->get();

        return response()
            ->view('seo.sitemap', [
                'episodes' => $episodes,
                'animes' => $animes,
            ])
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /register',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
            '',
        ]);

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
    }
}