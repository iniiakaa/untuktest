<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/map',      [PageController::class, 'map'])      ->name('map');
Route::get('/event',    [PageController::class, 'event'])    ->name('event');
Route::get('/culinary', [PageController::class, 'culinary']) ->name('culinary');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/login',    [LoginController::class, 'showLogin'])      ->name('login');
Route::post('/login',   [LoginController::class, 'login']);
Route::post('/logout',  [LoginController::class, 'logout'])         ->name('logout');
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register',[RegisterController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected — harus login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',           [DestinationController::class, 'adminIndex'])->name('index');
    Route::get('/create',     [DestinationController::class, 'create'])    ->name('create');
    Route::post('/',          [DestinationController::class, 'store'])     ->name('store');
    Route::get('/{id}/edit',  [DestinationController::class, 'edit'])     ->name('edit');
    Route::put('/{id}',       [DestinationController::class, 'update'])   ->name('update');
    Route::delete('/{id}',    [DestinationController::class, 'destroy'])  ->name('destroy');
});

/*
|--------------------------------------------------------------------------
| Profile Routes (Protected — harus login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/',         [ProfileController::class, 'show'])           ->name('show');
    Route::patch('/',       [ProfileController::class, 'update'])         ->name('update');
    Route::patch('/password',[ProfileController::class, 'updatePassword'])->name('password');
});
