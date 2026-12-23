<?php

use App\Http\Controllers\Api\AdminAdoptionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/adoptions', [AdminAdoptionController::class, 'index']);
    Route::get('/adoptions/{id}', [AdminAdoptionController::class, 'show'])->whereNumber('id');
    Route::patch('/adoptions/{id}/approve', [AdminAdoptionController::class, 'approve'])->whereNumber('id');
    Route::patch('/adoptions/{id}/reject', [AdminAdoptionController::class, 'reject'])->whereNumber('id');
});
