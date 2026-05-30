<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AniListController extends Controller
{
    public function fetch(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'anilist_id' => ['required', 'integer', 'min:1'],
        ]);

        $query = <<<'GRAPHQL'
query ($id: Int) {
    Media(id: $id, type: ANIME) {
        id
        title {
            romaji
            english
            native
        }
        description(asHtml: false)
        format
        status
        season
        episodes
        duration
        startDate {
            year
        }
        studios {
            nodes {
                name
                isAnimationStudio
            }
        }
    }
}
GRAPHQL;

        try {
            $response = Http::timeout(15)
                ->asJson()
                ->post('https://graphql.anilist.co', [
                    'query' => $query,
                    'variables' => [
                        'id' => (int) $data['anilist_id'],
                    ],
                ]);
        } catch (ConnectionException) {
            return response()->json([
                'ok' => false,
                'message' => 'AniList bağlantısı kurulamadı. Biraz sonra tekrar dene.',
            ], 503);
        }

        if (! $response->successful()) {
            return response()->json([
                'ok' => false,
                'message' => 'AniList isteği başarısız oldu.',
            ], $response->status());
        }

        $payload = $response->json();

        if (! empty($payload['errors'])) {
            return response()->json([
                'ok' => false,
                'message' => $payload['errors'][0]['message'] ?? 'AniList verisi alınamadı.',
            ], 422);
        }

        $media = $payload['data']['Media'] ?? null;

        if (! $media) {
            return response()->json([
                'ok' => false,
                'message' => 'Bu AniList ID ile anime bulunamadı.',
            ], 404);
        }

        $title = $media['title']['english']
            ?: $media['title']['romaji']
            ?: $media['title']['native']
            ?: 'Untitled Anime';

        $description = $this->cleanDescription($media['description'] ?? null);
        $studio = $this->resolveStudio($media['studios']['nodes'] ?? []);

        return response()->json([
            'ok' => true,
            'message' => 'AniList verisi çekildi. Görseller bilinçli olarak alınmadı.',
            'anime' => [
                'anilist_id' => $media['id'],
                'title' => $title,
                'description' => $description,
                'format' => $this->mapFormat($media['format'] ?? null),
                'status' => $this->mapStatus($media['status'] ?? null),
                'season' => $this->mapSeason($media['season'] ?? null),
                'year' => $media['startDate']['year'] ?? null,
                'total_episodes' => $media['episodes'] ?? null,
                'duration' => $media['duration'] ?? null,
                'studio' => $studio,
                'seo_title' => $title . ' İzle - LunaWatch',
                'seo_description' => $title . ' anime bölümlerini LunaWatch üzerinden takip et ve izle.',
            ],
        ]);
    }

    private function cleanDescription(?string $description): ?string
    {
        if (! $description) {
            return null;
        }

        $description = html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $description = preg_replace('/<br\s*\/?>/i', "\n", $description);
        $description = strip_tags($description);
        $description = preg_replace("/\n{3,}/", "\n\n", $description);
        $description = trim($description);

        return $description !== '' ? $description : null;
    }

    private function resolveStudio(array $nodes): ?string
    {
        if ($nodes === []) {
            return null;
        }

        foreach ($nodes as $node) {
            if (($node['isAnimationStudio'] ?? false) === true) {
                return $node['name'] ?? null;
            }
        }

        return $nodes[0]['name'] ?? null;
    }

    private function mapFormat(?string $format): string
    {
        return match ($format) {
            'TV', 'TV_SHORT' => 'TV',
            'OVA' => 'OVA',
            'ONA' => 'ONA',
            'SPECIAL', 'MOVIE', 'MUSIC' => 'SPECIAL',
            default => 'TV',
        };
    }

    private function mapStatus(?string $status): string
    {
        return match ($status) {
            'FINISHED' => 'completed',
            'RELEASING' => 'ongoing',
            'NOT_YET_RELEASED' => 'upcoming',
            default => 'ongoing',
        };
    }

    private function mapSeason(?string $season): ?string
    {
        return match ($season) {
            'WINTER' => 'Winter',
            'SPRING' => 'Spring',
            'SUMMER' => 'Summer',
            'FALL' => 'Fall',
            default => null,
        };
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->is_admin, 403);
    }
}