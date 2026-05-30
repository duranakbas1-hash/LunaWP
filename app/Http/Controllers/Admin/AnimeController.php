<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnimeController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        $search = trim((string) $request->get('search'));

        $animes = Anime::query()
            ->withCount('episodes')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('slug', 'like', '%' . $search . '%')
                    ->orWhere('format', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.animes.index', compact('animes', 'search'));
    }

    public function create(Request $request): View
    {
        $this->authorizeAdmin($request);

        return view('admin.animes.create', [
            'anime' => new Anime(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $this->validatedData($request);

        $posterPath = $this->uploadFile($request, 'poster', 'animes/posters');
        $bannerPath = $this->uploadFile($request, 'banner', 'animes/banners');

        unset($data['poster'], $data['banner']);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);

        if ($posterPath) {
            $data['poster_path'] = $posterPath;
        }

        if ($bannerPath) {
            $data['banner_path'] = $bannerPath;
        }

        Anime::query()->create($data);

        return redirect()
            ->route('admin.animes.index')
            ->with('success', 'Anime başarıyla eklendi.');
    }

    public function edit(Request $request, Anime $anime): View
    {
        $this->authorizeAdmin($request);

        $anime->load('episodes');

        return view('admin.animes.edit', compact('anime'));
    }

    public function update(Request $request, Anime $anime): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $this->validatedData($request, $anime);

        $posterPath = $this->uploadFile($request, 'poster', 'animes/posters');
        $bannerPath = $this->uploadFile($request, 'banner', 'animes/banners');

        unset($data['poster'], $data['banner']);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], $anime->id);

        if ($posterPath) {
            $this->deleteFile($anime->poster_path);
            $data['poster_path'] = $posterPath;
        }

        if ($bannerPath) {
            $this->deleteFile($anime->banner_path);
            $data['banner_path'] = $bannerPath;
        }

        $anime->update($data);

        return redirect()
            ->route('admin.animes.edit', $anime)
            ->with('success', 'Anime başarıyla güncellendi.');
    }

    public function destroy(Request $request, Anime $anime): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $this->deleteFile($anime->poster_path);
        $this->deleteFile($anime->banner_path);

        $anime->delete();

        return redirect()
            ->route('admin.animes.index')
            ->with('success', 'Anime silindi.');
    }

    private function validatedData(Request $request, ?Anime $anime = null): array
    {
        $anilistRule = Rule::unique('animes', 'anilist_id');

        if ($anime) {
            $anilistRule->ignore($anime->id);
        }

        return $request->validate([
            'anilist_id' => ['nullable', 'integer', $anilistRule],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'format' => ['required', 'string', 'in:TV,OVA,ONA,SPECIAL'],
            'status' => ['required', 'string', 'in:ongoing,completed,upcoming'],
            'season' => ['nullable', 'string', 'max:80'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'total_episodes' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'duration' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'studio' => ['nullable', 'string', 'max:255'],
            'poster' => ['nullable', 'image', 'max:4096'],
            'banner' => ['nullable', 'image', 'max:8192'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
        ]);
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value) ?: Str::random(8);
        $slug = $baseSlug;
        $counter = 2;

        while (
            Anime::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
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