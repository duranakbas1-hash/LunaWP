<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\Episode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EpisodeController extends Controller
{
    public function create(Request $request, Anime $anime): View
    {
        $this->authorizeAdmin($request);

        return view('admin.episodes.create', [
            'anime' => $anime,
            'episode' => new Episode(),
        ]);
    }

    public function store(Request $request, Anime $anime): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $this->validatedData($request, $anime);

        $data['thumbnail_path'] = $this->uploadFile($request, 'thumbnail', 'episodes/thumbnails');

        $anime->episodes()->create($data);

        $anime->update([
            'total_episodes' => $anime->episodes()->count(),
        ]);

        return redirect()
            ->route('admin.animes.edit', $anime)
            ->with('success', 'Bölüm başarıyla eklendi.');
    }

    public function edit(Request $request, Episode $episode): View
    {
        $this->authorizeAdmin($request);

        $episode->load('anime');

        return view('admin.episodes.edit', [
            'anime' => $episode->anime,
            'episode' => $episode,
        ]);
    }

    public function update(Request $request, Episode $episode): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $episode->load('anime');

        $data = $this->validatedData($request, $episode->anime, $episode);

        $thumbnailPath = $this->uploadFile($request, 'thumbnail', 'episodes/thumbnails');

        if ($thumbnailPath) {
            $this->deleteFile($episode->thumbnail_path);
            $data['thumbnail_path'] = $thumbnailPath;
        }

        $episode->update($data);

        return redirect()
            ->route('admin.animes.edit', $episode->anime)
            ->with('success', 'Bölüm başarıyla güncellendi.');
    }

    public function destroy(Request $request, Episode $episode): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $anime = $episode->anime;

        $this->deleteFile($episode->thumbnail_path);

        $episode->delete();

        $anime->update([
            'total_episodes' => $anime->episodes()->count(),
        ]);

        return redirect()
            ->route('admin.animes.edit', $anime)
            ->with('success', 'Bölüm silindi.');
    }

    private function validatedData(Request $request, Anime $anime, ?Episode $episode = null): array
    {
        $ignoreId = $episode?->id;

        return $request->validate([
            'number' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
                function (string $attribute, mixed $value, \Closure $fail) use ($anime, $ignoreId) {
                    $exists = Episode::query()
                        ->where('anime_id', $anime->id)
                        ->where('number', $value)
                        ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                        ->exists();

                    if ($exists) {
                        $fail('Bu bölüm numarası zaten var.');
                    }
                },
            ],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video_url' => ['nullable', 'string', 'max:2000'],
            'thumbnail' => ['nullable', 'image', 'max:4096'],
            'duration' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'published_at' => ['nullable', 'date'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
        ]);
    }

    private function uploadFile(Request $request, string $field, string $directory): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        return $request->file($field)->store($directory, 'public');
    }

    private function deleteFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->is_admin, 403);
    }
}