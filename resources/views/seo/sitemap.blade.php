<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
        <lastmod>{{ now()->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    @foreach ($episodes as $episode)
        @if ($episode->anime)
            <url>
                <loc>{{ route('watch.show', ['animeSlug' => $episode->anime->slug, 'episodeNumber' => $episode->number]) }}</loc>
                <lastmod>{{ $episode->updated_at?->toAtomString() ?? now()->toAtomString() }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.8</priority>
            </url>
        @endif
    @endforeach

    @foreach ($animes as $anime)
        @php
            $firstEpisode = $anime->episodes->first();
        @endphp

        @if ($firstEpisode)
            <url>
                <loc>{{ route('watch.show', ['animeSlug' => $anime->slug, 'episodeNumber' => $firstEpisode->number]) }}</loc>
                <lastmod>{{ $anime->updated_at?->toAtomString() ?? now()->toAtomString() }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.7</priority>
            </url>
        @endif
    @endforeach
</urlset>