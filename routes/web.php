<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Models\ForumTopic;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('home')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendLink'])->name('password.email');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/login', [LoginController::class, 'showAdminForm'])->name('login');
        Route::post('/login', [LoginController::class, 'adminLogin'])->name('login.submit');
    });
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/new-cars', [HomeController::class, 'catalog'])->name('cars.catalog');
    Route::get('/brands/{brand:slug}', [HomeController::class, 'brand'])->name('brands.show');
    Route::get('/cars/{car:slug}', [HomeController::class, 'car'])->name('cars.show');
    Route::get('/occasions', [HomeController::class, 'occasions'])->name('occasions.index');
    Route::post('/occasions', [HomeController::class, 'storeListing'])->name('occasions.store');
    Route::get('/forum', [HomeController::class, 'forum'])->name('forum.index');
    Route::get('/forum/topics/{topic}', [HomeController::class, 'forum'])
        ->whereNumber('topic')
        ->name('forum.show');
    Route::post('/forum/topics', [HomeController::class, 'storeTopic'])->name('forum.topics.store');
    Route::post('/forum/topics/{topic}/comments', [HomeController::class, 'storeComment'])
        ->whereNumber('topic')
        ->name('forum.comments.store');
    Route::get('/compare', [HomeController::class, 'compare'])->name('compare');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/brands', [AdminController::class, 'brands'])->name('brands.index');
        Route::get('/brands/create', [AdminController::class, 'createBrand'])->name('brands.create');
        Route::post('/brands', [AdminController::class, 'storeBrand'])->name('brands.store');
        Route::get('/brands/{brand}/edit', [AdminController::class, 'editBrand'])->name('brands.edit');
        Route::put('/brands/{brand}', [AdminController::class, 'updateBrand'])->name('brands.update');
        Route::delete('/brands/{brand}', [AdminController::class, 'destroyBrand'])->name('brands.destroy');

        Route::get('/cars', [AdminController::class, 'cars'])->name('cars.index');
        Route::get('/cars/create', [AdminController::class, 'createCar'])->name('cars.create');
        Route::post('/cars', [AdminController::class, 'storeCar'])->name('cars.store');
        Route::get('/cars/{car}/edit', [AdminController::class, 'editCar'])->name('cars.edit');
        Route::put('/cars/{car}', [AdminController::class, 'updateCar'])->name('cars.update');
        Route::delete('/cars/{car}', [AdminController::class, 'destroyCar'])->name('cars.destroy');

        Route::get('/clients', [AdminController::class, 'clients'])->name('clients.index');
        Route::get('/clients/create', [AdminController::class, 'createClient'])->name('clients.create');
        Route::post('/clients', [AdminController::class, 'storeClient'])->name('clients.store');
        Route::get('/clients/{client}/edit', [AdminController::class, 'editClient'])->name('clients.edit');
        Route::put('/clients/{client}', [AdminController::class, 'updateClient'])->name('clients.update');
        Route::delete('/clients/{client}', [AdminController::class, 'destroyClient'])->name('clients.destroy');
    });
