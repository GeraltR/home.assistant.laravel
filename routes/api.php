<?php

use App\Http\Controllers\PowerController;
use App\Http\Middleware\DashboardPassword;
use Illuminate\Support\Facades\Route;

Route::get('/power', PowerController::class)->middleware(['throttle:60,1', DashboardPassword::class]);
