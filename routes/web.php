<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VisitorController;

// Halaman awal aplikasi langsung ke search song
Route::get('/', [VisitorController::class, 'searchPage'])->name('visitor.search');

// Hasil pencarian (POST)
Route::post('/search-song', [VisitorController::class, 'searchSong'])->name('visitor.search.post');

// Login
Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// Hanya user login boleh akses
Route::middleware(['authcheck'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    
    // CRUD Lagu
    Route::get('/songs', [PageController::class, 'index']);
    Route::get('/addsong', [PageController::class, 'addForm']);
    Route::post('/song/save', [PageController::class, 'saveSong']);
    Route::get('/song/edit/{id}', [PageController::class, 'editForm']);
    Route::put('/song/update/{id}', [PageController::class, 'updateSong']);
    Route::delete('/song/delete/{id}', [PageController::class, 'deleteSong']);
    
    // CRUD User (hanya untuk user yang sudah login)
    Route::get('/user', [UserController::class, 'index']);
    Route::get('/user/create', [UserController::class, 'create']);
    Route::post('/user', [UserController::class, 'store']);
    Route::get('/user/{id}/edit', [UserController::class, 'edit']);
    Route::put('/user/{id}', [UserController::class, 'update']);
    Route::delete('/user/{id}', [UserController::class, 'destroy']);
});


