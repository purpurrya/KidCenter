<?php

declare(strict_types=1);

use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Account\ChildController;
use App\Http\Controllers\Account\LoginController;
use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\BookingRequestController;
use App\Http\Controllers\ContactRequestController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TicketOrderController;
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

Route::post('/booking-requests', BookingRequestController::class)
    ->middleware('throttle:contact-requests')
    ->name('booking-requests.store');

Route::post('/ticket-orders', [TicketOrderController::class, 'store'])
    ->middleware('throttle:contact-requests')
    ->name('ticket-orders.store');
Route::get('/ticket-orders/{publicId}', [TicketOrderController::class, 'show'])
    ->whereUuid('publicId')
    ->name('ticket-orders.show');
Route::post('/ticket-orders/{publicId}/pay', [TicketOrderController::class, 'pay'])
    ->whereUuid('publicId')
    ->middleware('throttle:contact-requests')
    ->name('ticket-orders.pay');

Route::middleware('throttle:login-codes')->group(function (): void {
    Route::post('/account/code', [LoginController::class, 'code'])->name('account.code');
    Route::post('/account/login', [LoginController::class, 'login'])->name('account.login');
});

Route::middleware('auth:customer')->prefix('account')->group(function (): void {
    Route::get('/', [AccountController::class, 'visits'])->name('account');
    Route::get('/children', [AccountController::class, 'children'])->name('account.children');
    Route::get('/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::put('/profile', ProfileController::class)->name('account.profile.update');
    Route::post('/children', [ChildController::class, 'store'])->name('account.children.store');
    Route::put('/children/{child}', [ChildController::class, 'update'])->whereNumber('child')->name('account.children.update');
    Route::delete('/children/{child}', [ChildController::class, 'destroy'])->whereNumber('child')->name('account.children.destroy');
    Route::post('/logout', [LoginController::class, 'logout'])->name('account.logout');
});

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news/{slug}', [NewsController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('news.show');

Route::get('/{slug}', PageController::class)
    ->where('slug', '[a-z0-9-]+')
    ->name('page');
