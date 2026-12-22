<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('portfolio');
});

// Route::get('/love', function () {
//     return view('love');
// });
 
 

Route::post('/apology/respond', [ContactController::class, 'sendLoveResponse'])
    ->name('apology.respond');


Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');
// Route::view('/dashboard', 'dashboard')->name('dashboard');
// Route::resource('leads', LeadController::class);




Route::get('/love', fn () => view('love'))->name('love.show');

Route::post('/love/access', [ContactController::class, 'sendLoveAccessLog'])
    ->name('love.access');

Route::post('/love/event', [ContactController::class, 'logLoveEvent'])
    ->name('love.event');

Route::post('/apology/respond', [ContactController::class, 'sendLoveResponse'])
    ->name('apology.respond');