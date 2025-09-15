<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MathController;

Route::get('/', function () {
    return response('Laravel root is working', 200);
});

Route::get('/add', [MathController::class, 'add']);
