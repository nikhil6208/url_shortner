<?php

use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ShortUrlController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

// Public short-URL resolver.
Route::get('/s/{code}', [ShortUrlController::class, 'resolve'])
    ->name('short-urls.resolve')
    ->where('code', '[A-Za-z0-9]+');

// Public invitation acceptance.
Route::get('/invitations/{token}', [InvitationController::class, 'show'])
    ->name('invitations.show');
Route::post('/invitations/{token}/accept', [InvitationController::class, 'accept'])
    ->name('invitations.accept');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});
