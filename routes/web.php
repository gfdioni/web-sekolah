<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::prefix('profile')->name('profile.')->group(function () {
    Route::get('/vision-mission', [PageController::class, 'visionMission'])->name('vision-mission');
    Route::get('/extracurricular', [PageController::class, 'extracurricular'])->name('extracurricular');
    Route::get('/boarding-house', [PageController::class, 'boardingHouse'])->name('boarding-house');
    Route::get('/university-partners', [PageController::class, 'universityPartners'])->name('university-partners');
});

Route::get('/news', [PageController::class, 'news'])->name('news');
Route::get('/news/{slug}', [PageController::class, 'newsDetail'])->name('news.detail');

Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
