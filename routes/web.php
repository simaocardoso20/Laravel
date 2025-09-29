<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BandController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UtilController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\CheckUser;

// Rota pública (landing)
Route::get('/', function () {
    return view('landing');
});

// Rota pública (home)
Route::get('/home', [UtilController::class, 'index'])->name('home_name');

// ROTAS PÚBLICAS – qualquer utilizador pode aceder
Route::get('/bands', [BandController::class, 'index'])->name('bands.index');
Route::get('/albums', [AlbumController::class, 'index'])->name('albums.index');

// ROTAS PROTEGIDAS – só utilizadores autenticados
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rotas de admin – apenas administradores podem criar ou apagar
    Route::middleware([CheckUser::class])->group(function () {
        // CRUD Bands
        Route::get('/bands/create', [BandController::class, 'create'])->name('bands.create');
        Route::post('/bands', [BandController::class, 'store'])->name('bands.store');
        Route::delete('/bands/{id}', [BandController::class, 'destroy'])->name('bands.destroy');

        // CRUD Albums
        Route::get('/albums/create', [AlbumController::class, 'create'])->name('albums.create');
        Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');
        Route::delete('/albums/{id}', [AlbumController::class, 'destroy'])->name('albums.destroy');

        // Rotas de usuários
        Route::get('/add-users', [UserController::class, 'createUser'])->name('users.add');
        Route::post('/store-user', [UserController::class, 'storeUser'])->name('users.store');
    });

    // Rotas de visualização e edição permitidas para todos os usuários autenticados
    // Colocar estas **depois das rotas de criação/admin**
    Route::get('/bands/{id}/edit', [BandController::class, 'edit'])->name('bands.edit');
    Route::put('/bands/{id}', [BandController::class, 'update'])->name('bands.update');
    Route::get('/bands/{id}', [BandController::class, 'show'])->name('bands.show');

    Route::get('/albums/{id}/edit', [AlbumController::class, 'edit'])->name('albums.edit');
    Route::put('/albums/{id}', [AlbumController::class, 'update'])->name('albums.update');
    Route::get('/albums/{id}', [AlbumController::class, 'show'])->name('albums.show');
});
