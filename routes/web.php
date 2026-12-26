
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MaintenanceRequestController;

/*
|--------------------------------------------------------------------------
| Static Pages
|--------------------------------------------------------------------------
*/

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

/*
|--------------------------------------------------------------------------
| FAQ Page
|--------------------------------------------------------------------------
*/

Route::view('/faq', 'pages.faq')->name('faq');

/*
|--------------------------------------------------------------------------
| Maintenance Requests
|--------------------------------------------------------------------------
*/

Route::resource('requests', MaintenanceRequestController::class)
    ->only(['index', 'show']);

/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
