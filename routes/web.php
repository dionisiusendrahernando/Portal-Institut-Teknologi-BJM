<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PublicationController;
use App\Http\Controllers\Admin\ResearcherController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::controller(PublicPageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/visi-misi', 'visionMission')->name('vision-mission');
    Route::get('/program-studi', 'programs')->name('programs.index');
    Route::get('/fasilitas', 'facilities')->name('facilities.index');

    Route::get('/berita', 'newsIndex')->name('news.index');
    Route::get('/berita/{slug}', 'newsShow')->name('news.show');

    Route::get('/publikasi', 'publicationsIndex')->name('publications.index');
    Route::get('/publikasi/{slug}', 'publicationShow')->name('publications.show');

    Route::get('/dosen', 'lecturersIndex')->name('lecturers.index');
    Route::get('/dosen/{slug}', 'lecturerShow')->name('lecturers.show');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('hero-slides', HeroSlideController::class)->except('show');
        Route::resource('pages', PageController::class)->except('show');
        Route::resource('posts', PostController::class)->except('show');
        Route::resource('study-programs', StudyProgramController::class)->except('show');
        Route::resource('facilities', FacilityController::class)->except('show');
        Route::resource('site-links', SiteLinkController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');
        Route::resource('researchers', ResearcherController::class)->except('show');
        Route::resource('publications', PublicationController::class)->except('show');
    });
