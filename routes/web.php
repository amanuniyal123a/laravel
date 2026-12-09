<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
Route::get('/', function () {
    return view('portfolio');
});

// Route::view('/dashboard', 'dashboard')->name('dashboard');
// Route::resource('leads', LeadController::class);