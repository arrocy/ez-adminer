<?php

use Arrocy\Adminer\Http\Controllers\AdminerController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'verified', 'roles:admin'])->prefix('adminer')->name('adminer.')->group(function (): void {
    Route::match(['get', 'post'], '/', [AdminerController::class, 'index'])
        ->name('index')
        ->withoutMiddleware(PreventRequestForgery::class);
});
