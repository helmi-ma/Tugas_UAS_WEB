<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PetController;
use App\Http\Controllers\Api\AdoptionController;

// ====================
// PUBLIC API
// ====================

// Autentikasi
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Kategori hewan
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

// Katalog dan detail hewan
Route::get('/pets', [PetController::class, 'index']);
Route::get('/pets/{pet}', [PetController::class, 'show']);

// ====================
// PROTECTED API
// ====================

Route::middleware('auth:sanctum')->group(function () {

    // Autentikasi
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    // ====================
    // ADMIN API
    // ====================

    Route::middleware('role:admin')->group(function () {

        // CRUD kategori hewan
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

        // CRUD data hewan
        Route::post('/pets', [PetController::class, 'store']);
        Route::put('/pets/{pet}', [PetController::class, 'update']);
        Route::delete('/pets/{pet}', [PetController::class, 'destroy']);
    });

    // ====================
    // ADOPTER API
    // ====================

    Route::middleware('role:adopter')->group(function () {

        // Pengajuan adopsi
        Route::post('/adoptions', [
            AdoptionController::class,
            'store'
        ]);

        // Riwayat adopsi
        Route::get('/my-adoptions', [
            AdoptionController::class,
            'myAdoptions'
        ]);

        // Detail pengajuan adopsi
        Route::get('/my-adoptions/{id}', [
            AdoptionController::class,
            'show'
        ])->whereNumber('id');
    });
});

// API pengelolaan adopsi oleh admin
require __DIR__ . '/admin_adoptions.php';
