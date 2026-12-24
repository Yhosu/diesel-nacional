<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MainController;
use App\Http\Controllers\ProcessController;
use Illuminate\Support\Facades\Http;

Route::get('/', function() {
    return redirect('/home');
});

Route::get('/home',                                  [MainController::class, 'showHome'])->name('home');
Route::get('/menu/{code}',                           [MainController::class, 'showMenu'])->name('menu');
Route::get('/classic-express-grill',                 [MainController::class, 'showClassicExpressGrill'])->name('classic-express-grill');
Route::redirect('/express-grill', '/classic-express-grill');
Route::redirect('/about-us', '/home#sec2');
Route::redirect('/contact', '/home#sec6');
Route::redirect('/blog', '/home');
Route::get('/sitemap.xml',                           [MainController::class, 'sitemap'])->name('sitemap');
Route::post('/post-contact-form',                    [ProcessController::class, 'postContactForm'])->name('contact-form');
Route::get('/logout',                                [MainController::class, 'findLogout']);
Route::get('/change-locale/{lang}',                  [MainController::class, 'changeLocale'])->name('language');
Route::get('/dashboard', function() {
    return redirect('/admin/dashboard');
})->middleware('auth');
Route::post('/load-more-products',                   [ProcessController::class, 'findLoadMoreProducts']);


Route::middleware(['auth'])->prefix('admin')->group(function() {
    Route::get('/', function() {
        return redirect('/admin/node-list/about');
    });
    Route::view('dashboard', 'content.admin.dashboard')->name('dashboard');
    Route::view('account', 'content.admin.account')->name('admin-account');

    /* LISTADOS Y CRUDS */
    Route::get('/node-list/{node}/{paginate?}/{excel?}',    [MainController::class,    'getNodeList']);
    Route::get('/node/{node}/{action}',                     [MainController::class,    'getNodeAction'])->where('action', 'create')->name('form-create');
    Route::get('/node/{node}/{action}/{id}',                [MainController::class,    'getNodeAction'])->where('action', 'read|edit|delete')->name('form-crud');
    Route::post('/node/{node}',                             [ProcessController::class, 'postNodeAction'])->name('form');
});

Route::group(['prefix'=>'auth'], function(){
    Route::get('/', function() {
        return redirect('/auth/login');
    });
});

Auth::routes(['register' => false, 'reset' => false, 'verify' => false]);

require __DIR__.'/auth.php';