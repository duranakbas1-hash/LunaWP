<?php

use App\Http\Controllers\Admin\AnimeController as AdminAnimeController;
use App\Http\Controllers\Admin\AniListController as AdminAniListController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EpisodeController as AdminEpisodeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\WatchController;
use App\Http\Controllers\WatchProgressController;
use App\Http\Controllers\WatchRoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');

Route::get('/watch/{animeSlug}/{episodeNumber}', [WatchController::class, 'show'])
    ->whereNumber('episodeNumber')
    ->name('watch.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', LogoutController::class)
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/watch-progress', [WatchProgressController::class, 'store'])
        ->name('watch-progress.store');

    Route::post('/watch-rooms', [WatchRoomController::class, 'store'])
        ->name('watch-rooms.store');

    Route::post('/watch-rooms/join', [WatchRoomController::class, 'join'])
        ->name('watch-rooms.join');

    Route::post('/watch-rooms/leave', [WatchRoomController::class, 'leave'])
        ->name('watch-rooms.leave');

    Route::post('/watch-rooms/sync', [WatchRoomController::class, 'sync'])
        ->name('watch-rooms.sync');

    Route::post('/watch-rooms/status', [WatchRoomController::class, 'status'])
        ->name('watch-rooms.status');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::post('/anilist/fetch', [AdminAniListController::class, 'fetch'])
            ->name('anilist.fetch');

        Route::resource('animes', AdminAnimeController::class)
            ->except(['show']);

        Route::get('/animes/{anime}/episodes/create', [AdminEpisodeController::class, 'create'])
            ->name('animes.episodes.create');

        Route::post('/animes/{anime}/episodes', [AdminEpisodeController::class, 'store'])
            ->name('animes.episodes.store');

        Route::get('/episodes/{episode}/edit', [AdminEpisodeController::class, 'edit'])
            ->name('episodes.edit');

        Route::put('/episodes/{episode}', [AdminEpisodeController::class, 'update'])
            ->name('episodes.update');

        Route::delete('/episodes/{episode}', [AdminEpisodeController::class, 'destroy'])
            ->name('episodes.destroy');
    });
});