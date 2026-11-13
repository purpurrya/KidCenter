<?php

declare(strict_types=1);

use App\Http\Controllers\ContactRequestController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::controller(SectionController::class)->group(function (): void {
    Route::get('/tickets-and-services', 'tickets')->name('tickets');
    Route::get('/space', 'space')->name('space');
    Route::get('/party-rooms', 'rooms')->name('rooms');
    Route::get('/quests', 'quests')->name('quests');
    Route::get('/party-packages', 'packages')->name('packages');
    Route::get('/animators', 'animators')->name('animators');
    Route::get('/cafe', 'cafe')->name('cafe');
    Route::get('/contacts', 'contacts')->name('contacts');
});

Route::get('/documents', [DocumentController::class, 'index'])->name('documents');
Route::get('/documents/{slug}', [DocumentController::class, 'show'])->name('documents.show');

Route::post('/contact-requests', ContactRequestController::class)
    ->middleware('throttle:contact-requests')
    ->name('contact-requests.store');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/{slug}', PageController::class)
    ->where('slug', '[a-z0-9-]+')
    ->name('page');
