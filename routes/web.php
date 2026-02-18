<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

// Accept POST to root and forward to API PostController@store to avoid
// MethodNotAllowedHttpException when clients POST to '/'.
// Exempt this route from CSRF so external clients (Postman/mobile/etc.)
// can POST without a CSRF token and avoid a 419 "Page Expired" error.
Route::post('/', [PostController::class, 'store'])
    ->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
