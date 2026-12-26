php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// تجميع الصفحات الثابتة بـ Route::controller وإعطائها أسماء
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

// الصفحة الرابعة باستخدام Route::view
Route::view('/faq', 'pages.faq')->name('faq');
