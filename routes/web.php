<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\AdController as AdminAdController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/search', [AdController::class, 'search'])
->name('search');

Route::get('/search/results', [AdController::class, 'searchResults'])
->name('search.results');

Route::get('/category/{category}/search', [CategoryController::class, 'search'])
->name('category.search');

// Homepage – svi oglasi
Route::get('/', [AdController::class, 'index'])
    ->name('home');

// Prikaz pojedinačne kategorije
Route::get('/category/{category}', [CategoryController::class, 'show'])
    ->name('category.show');

// Public ad view
Route::get('/ads/{ad}', [AdController::class, 'show'])
    ->name('ads.show');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Profil korisnika (tvoji oglasi)
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    // CRUD OGLASA (korisnik)
    Route::get('/ads/create', [AdController::class, 'create'])->name('ads.create');
    Route::post('/ads', [AdController::class, 'store'])->name('ads.store');
    Route::get('/ads/{ad}/edit', [AdController::class, 'edit'])->name('ads.edit');
    Route::put('/ads/{ad}', [AdController::class, 'update'])->name('ads.update');
    Route::delete('/ads/{ad}', [AdController::class, 'destroy'])->name('ads.destroy');

    // Breeze profile update/delete
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin dashboard
        Route::get('/', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // ADMIN – CRUD KATEGORIJA
        Route::prefix('categories')
            ->name('categories.')
            ->group(function () {

                Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
                Route::get('/create', [AdminCategoryController::class, 'create'])->name('create');
                Route::post('/', [AdminCategoryController::class, 'store'])->name('store');

                Route::get('/{category}/edit', [AdminCategoryController::class, 'edit'])->name('edit');
                Route::put('/{category}', [AdminCategoryController::class, 'update'])->name('update');

                Route::delete('/{category}', [AdminCategoryController::class, 'destroy'])->name('destroy');
            });

        // Ove rute ostavljamo ako imaš dodatne admin sekcije
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/ads', [AdminController::class, 'ads'])->name('ads');
    });

    // ---------------- ADMIN KORISNICI ----------------
Route::middleware(['auth', 'admin'])
    ->prefix('admin/users')
    ->name('admin.users.')
    ->group(function () {

        Route::get('/', [AdminUserController::class, 'index'])
            ->name('index');

        Route::get('/create', [AdminUserController::class, 'create'])
            ->name('create');

        Route::post('/', [AdminUserController::class, 'store'])
            ->name('store');

        Route::get('/{user}', [AdminUserController::class, 'show'])
            ->name('show');

        Route::get('/{user}/edit', [AdminUserController::class, 'edit'])
            ->name('edit');

        Route::put('/{user}', [AdminUserController::class, 'update'])
            ->name('update');

        Route::delete('/{user}', [AdminUserController::class, 'destroy'])
            ->name('destroy');
    });

// ---------------- ADMIN OGLASI ----------------
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::prefix('ads')->name('ads.')->group(function () {

            Route::get('/create', [AdminAdController::class, 'create'])
                ->name('create');

            Route::post('/', [AdminAdController::class, 'store'])
                ->name('store');

            Route::get('/', [AdminAdController::class, 'index'])
                ->name('index');

            Route::get('/{ad}', [AdminAdController::class, 'show'])
                ->name('show');

            Route::get('/{ad}/edit', [AdminAdController::class, 'edit'])
                ->name('edit');

            Route::put('/{ad}', [AdminAdController::class, 'update'])
                ->name('update');

            Route::delete('/{ad}', [AdminAdController::class, 'destroy'])
                ->name('destroy');
        });

});



// Breeze auth routes
require __DIR__.'/auth.php';