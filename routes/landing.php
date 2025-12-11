<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;

Route::get('/new-landing', [AdminAuthController::class, 'showLandingForm'])->name('new-landing.page');
