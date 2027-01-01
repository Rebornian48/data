<?php

use App\Http\Controllers\Admin\AlbumController as AdminAlbumController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\CaptainController;
use App\Http\Controllers\Admin\CouplingSongController as AdminCouplingSongController;
use App\Http\Controllers\Admin\DocsController as AdminDocsController;
use App\Http\Controllers\Admin\GenerationController;
use App\Http\Controllers\Admin\MapController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\MvLocationController as AdminMvLocationController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\SetlistController as AdminSetlistController;
use App\Http\Controllers\Admin\SingleController;
use App\Http\Controllers\Admin\SongController as AdminSongController;
use App\Http\Controllers\Admin\SubUnitController as AdminSubUnitController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SorterController;
use App\Http\Controllers\Webhooks\DiscordWebhookController;
use App\Http\Controllers\Webhooks\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ---------- SEO / Agent-readiness ----------
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/about', [SeoController::class, 'about'])->name('about');
Route::get('/changelog', [SeoController::class, 'changelog'])->name('changelog');
Route::get('/privacy', [SeoController::class, 'privacy'])->name('privacy');
Route::get('/license', [SeoController::class, 'license'])->name('license');

// ---------- Public / Dashboard ----------
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/members', [DashboardController::class, 'members'])->name('members.index');
Route::get('/members/{member}', [DashboardController::class, 'member'])->name('members.show');
Route::get('/singles', [DashboardController::class, 'singles'])->name('singles.index');
Route::get('/singles/{single}', [DashboardController::class, 'single'])->name('singles.show');
Route::get('/albums', [DashboardController::class, 'albums'])->name('albums.index');
Route::get('/albums/{album}', [DashboardController::class, 'album'])->name('albums.show');
Route::get('/setlists', [DashboardController::class, 'setlists'])->name('setlists.index');
Route::get('/setlists/{setlist}', [DashboardController::class, 'setlist'])->name('setlists.show');
Route::get('/captains', [DashboardController::class, 'captains'])->name('captains.index');
Route::get('/statistik', [DashboardController::class, 'statistik'])->name('statistik.index');
Route::get('/restrukturisasi', [DashboardController::class, 'restrukturisasi'])->name('restrukturisasi.index');
Route::get('/kalender', [DashboardController::class, 'calendar'])->name('calendar.index');
Route::get('/team-timeline', [DashboardController::class, 'teamTimeline'])->name('team-timeline.index');
Route::get('/on-this-day', [DashboardController::class, 'onThisDay'])->name('on-this-day.index');
Route::get('/birthday-countdown', [DashboardController::class, 'birthdayCountdown'])->name('birthday-countdown.index');
Route::get('/gacha', [DashboardController::class, 'gacha'])->name('gacha.index');
Route::get('/tradelist', [DashboardController::class, 'tradelist'])->name('tradelist.index');
Route::get('/generation-survival', [DashboardController::class, 'generationSurvival'])->name('generation-survival.index');
Route::get('/song-origin', [DashboardController::class, 'songOrigin'])->name('song-origin.index');
Route::get('/discography-timeline', [DashboardController::class, 'discographyTimeline'])->name('discography-timeline.index');
Route::get('/network-graph', [DashboardController::class, 'networkGraph'])->name('network-graph.index');
Route::get('/aplikasi', [DashboardController::class, 'apps'])->name('apps.index');

// ---------- Peta (public map) ----------
Route::get('/peta',            [PetaController::class, 'show'])->name('peta.default');
Route::get('/peta/{slug}',     [PetaController::class, 'show'])->name('peta.show');
Route::get('/api/peta/{slug}', [PetaController::class, 'data'])->name('peta.data');

// ---------- Sorter ----------
Route::get('/sorter', [SorterController::class, 'index'])->name('sorter.index');
Route::get('/sorter/{type}', [SorterController::class, 'show'])->name('sorter.show');

// ---------- Bot webhooks ----------
Route::post('/webhooks/telegram/{secret}', TelegramWebhookController::class)->name('webhooks.telegram');
Route::post('/webhooks/discord', DiscordWebhookController::class)->name('webhooks.discord');

// ---------- Auth ----------
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->middleware(['admin.auth'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.members.index');
    })->name('home');

    Route::resource('members', AdminMemberController::class);
    Route::resource('singles', SingleController::class)->except(['show']);
    Route::resource('generations', GenerationController::class)->except(['show']);
    Route::resource('captains', CaptainController::class)->except(['show']);
    Route::resource('teams', TeamController::class)->except(['show']);
    Route::resource('maps', MapController::class)->except(['show']);
    Route::resource('songs', AdminSongController::class)->except(['show']);
    Route::resource('albums', AdminAlbumController::class)->except(['show']);
    Route::resource('setlists', AdminSetlistController::class)->except(['show']);
    Route::resource('coupling-songs', AdminCouplingSongController::class)
        ->parameters(['coupling-songs' => 'couplingSong'])
        ->except(['show']);
    Route::resource('sub-units', AdminSubUnitController::class)
        ->parameters(['sub-units' => 'subUnit'])
        ->except(['show']);
    Route::resource('mv-locations', AdminMvLocationController::class)
        ->parameters(['mv-locations' => 'mvLocation'])
        ->except(['show']);
    Route::resource('applications', AdminApplicationController::class)->except(['show']);

    Route::prefix('docs')->name('docs.')->group(function () {
        Route::get('/api',      [AdminDocsController::class, 'api'])->name('api');
        Route::get('/telegram', [AdminDocsController::class, 'telegram'])->name('telegram');
        Route::get('/discord',  [AdminDocsController::class, 'discord'])->name('discord');
    });

    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
});
