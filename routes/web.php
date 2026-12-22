<?php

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
