<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChirpController;

Route::get('/', [ChirpController::class, 'index']);

Route::get('/about', function () {
    return "<h1>This is the about page.</h1>";
});