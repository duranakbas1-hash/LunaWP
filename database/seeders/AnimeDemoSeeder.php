<?php

namespace Database\Seeders;

use App\Models\Anime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AnimeDemoSeeder extends Seeder
{
    public function run(): void
    {
        $animes = [
            [
                'title' => 'ONE PIECE',
                'format' => 'TV',
                'status' => 'ongoing',
                'season' => 'Fall',
                'year' => 1999,
                'studio' => 'Toei Animation',
                'description' => 'Gold Roger was known as the Pirate King, the strongest and most infamous being to have sailed the Grand Line. His final words revealed the location of the greatest treasure in the world.',
                'episodes' => [
                    ['number' => 1, 'title' => 'Start Watching', 'description' => 'The beginning of a long journey across the Grand Line.'],
                    ['number' => 2, 'title' => 'The Great Adventure', 'description' => 'The crew takes its first steps toward the sea.'],
                    ['number' => 3, 'title' => 'A New Friend', 'description' => 'A new bond forms during the early voyage.'],
                ],
            ],
            [
                'title' => 'CRYCHIC',
                'format' => 'TV',
                'status' => 'ongoing',
                'season' => 'Summer',
                'year' => 2025,
                'studio' => 'SANZIGEN',
                'description' => 'A quiet music drama focused on friendship, distance and the pain of unfinished promises.',
                'episodes' => [
                    ['number' => 1, 'title' => 'Haneoka’s Quirky Girl', 'description' => 'Due to unforeseen circumstances, Anon transfers into a new school.'],
                    ['number' => 2, 'title' => 'I Won’t Invite You Anymore', 'description' => 'Anon asks Tomori to create a band with her, but the latter refuses.'],
                    ['number' => 3, 'title' => 'CRYCHIC', 'description' => 'Tomori feels like she does not belong anywhere.'],
                    ['number' => 4, 'title' => 'For Our Whole Lives?', 'description' => 'Anon learns about the disbandment of CRYCHIC.'],
                    ['number' => 5, 'title' => 'I’m Not Running Away!', 'description' => 'The girls form the band with the promise of not disbanding.'],
                    ['number' => 6, 'title' => 'Why, When It’s Too Late', 'description' => 'Band rehearsals are not going well and tension rises.'],
                    ['number' => 7, 'title' => 'Even After Today’s Concert Ends', 'description' => 'The band rushes around to get ready for their first live performance.'],
                ],
            ],
            [
                'title' => 'Masamune-kun no Revenge R',
                'format' => 'TV',
                'status' => 'ongoing',
                'season' => 'Summer',
                'year' => 2023,
                'studio' => 'SILVER LINK.',
                'description' => 'Masamune continues his complicated revenge story with romance and comedy.',
                'episodes' => [
                    ['number' => 11, 'title' => 'Face Your Feelings', 'description' => 'The characters confront the feelings they have been avoiding.'],
                    ['number' => 12, 'title' => 'Final Choice', 'description' => 'A final choice shapes their relationship.'],
                ],
            ],
            [
                'title' => 'Machikado Mazoku 2-Choume',
                'format' => 'TV',
                'status' => 'completed',
                'season' => 'Spring',
                'year' => 2022,
                'studio' => 'J.C.STAFF',
                'description' => 'A light comedy about a demon girl and magical girl friendship.',
                'episodes' => [
                    ['number' => 6, 'title' => 'Vow Under the Setting Sun', 'description' => 'A promise is made as the day fades.'],
                ],
            ],
            [
                'title' => 'Princess Connect! Re:Dive Season 2',
                'format' => 'TV',
                'status' => 'completed',
                'season' => 'Winter',
                'year' => 2022,
                'studio' => 'CygamesPictures',
                'description' => 'A colorful fantasy adventure with comedy and party bonds.',
                'episodes' => [
                    ['number' => 9, 'title' => 'Converging Hearts', 'description' => 'The party faces an emotional turning point.'],
                ],
            ],
            [
                'title' => 'Horimiya: Piece',
                'format' => 'SPECIAL',
                'status' => 'completed',
                'season' => 'Summer',
                'year' => 2023,
                'studio' => 'CloverWorks',
                'description' => 'Extra stories from the school days of Hori and Miyamura.',
                'episodes' => [
                    ['number' => 11, 'title' => 'Chocolate', 'description' => 'A sweet and quiet school memory.'],
                    ['number' => 12, 'title' => 'Piece', 'description' => 'Another fragment of their daily life.'],
                ],
            ],
            [
                'title' => 'BanG Dream! It’s MyGO!!!!!',
                'format' => 'TV',
                'status' => 'ongoing',
                'season' => 'Summer',
                'year' => 2023,
                'studio' => 'SANZIGEN',
                'description' => 'Girls form a band while carrying different emotional scars.',
                'episodes' => [
                    ['number' => 3, 'title' => 'Haneoka’s Weird Girl', 'description' => 'An unusual girl leaves a strong first impression.'],
                ],
            ],
            [
                'title' => 'Hellsing Ultimate',
                'format' => 'OVA',
                'status' => 'completed',
                'season' => 'Winter',
                'year' => 2006,
                'studio' => 'Madhouse',
                'description' => 'A dark vampire action OVA with intense battles.',
                'episodes' => [
                    ['number' => 1, 'title' => 'Hellsing I', 'description' => 'The war against monsters begins.'],
                ],
            ],
            [
                'title' => 'Cyberpunk: Edgerunners',
                'format' => 'ONA',
                'status' => 'completed',
                'season' => 'Fall',
                'year' => 2022,
                'studio' => 'Trigger',
                'description' => 'A neon cyberpunk story about survival, dreams and loss.',
                'episodes' => [
                    ['number' => 1, 'title' => 'Let You Down', 'description' => 'David enters a dangerous new world.'],
                ],
            ],
            [
                'title' => 'Devilman Crybaby',
                'format' => 'ONA',
                'status' => 'completed',
                'season' => 'Winter',
                'year' => 2018,
                'studio' => 'Science SARU',
                'description' => 'A violent and emotional modern retelling of Devilman.',
                'episodes' => [
                    ['number' => 1, 'title' => 'I Need You', 'description' => 'A dark transformation begins.'],
                ],
            ],
        ];

        foreach ($animes as $animeData) {
            $episodes = $animeData['episodes'];
            unset($animeData['episodes']);

            $slug = Str::slug($animeData['title']);

            $anime = Anime::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    ...$animeData,
                    'slug' => $slug,
                    'seo_title' => $animeData['title'] . ' İzle - LunaWatch',
                    'seo_description' => $animeData['title'] . ' anime bölümlerini LunaWatch üzerinden takip et ve izle.',
                ]
            );

            foreach ($episodes as $episodeData) {
                $anime->episodes()->updateOrCreate(
                    ['number' => $episodeData['number']],
                    [
                        ...$episodeData,
                        'duration' => 24,
                        'published_at' => now()->subDays(random_int(1, 20)),
                        'seo_title' => $anime->title . ' Episode ' . $episodeData['number'] . ' İzle - LunaWatch',
                        'seo_description' => $anime->title . ' Episode ' . $episodeData['number'] . ' LunaWatch üzerinden izlenebilir.',
                    ]
                );
            }

            $anime->update([
                'total_episodes' => $anime->episodes()->count(),
            ]);
        }
    }
}