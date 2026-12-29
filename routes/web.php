<?php

use App\Http\Middleware\DashboardPassword;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('power');
})->middleware(['throttle:60,1', DashboardPassword::class]);
