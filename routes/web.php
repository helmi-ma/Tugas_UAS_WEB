<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/pets', function () {
    return view('pets.index');
});

Route::get('/pets/{id}', function ($id) {
    return view('pets.show', ['petId' => $id]);
})->whereNumber('id');

Route::get('/login', function () {
    return view('auth.login');
});

Route::get('/register', function () {
    return view('auth.register');
});

Route::get('/adopter/dashboard', function () {
    return view('adopter.dashboard');
});

Route::get('/adopter/apply/{petId}', function ($petId) {
    return view('adopter.apply', ['petId' => $petId]);
})->whereNumber('petId');

Route::get('/adopter/history', function () {
    return view('adopter.history');
});

Route::get('/adopter/history/{id}', function ($id) {
    return view('adopter.detail', ['adoptionId' => $id]);
})->whereNumber('id');

Route::get('/adopter/profile', function () {
    return view('adopter.profile');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::prefix('admin/pets')->group(function () {
    Route::get('/', function () {
        return view('admin.pets.index');
    });

    Route::get('/create', function () {
        return view('admin.pets.create');
    });

    Route::get('/{id}/edit', function ($id) {
        return view('admin.pets.edit', ['petId' => $id]);
    })->whereNumber('id');
});

Route::prefix('admin/categories')->group(function () {
    Route::get('/', function () {
        return view('admin.categories.index');
    });

    Route::get('/create', function () {
        return view('admin.categories.create');
    });

    Route::get('/{id}/edit', function ($id) {
        return view('admin.categories.edit', ['categoryId' => $id]);
    })->whereNumber('id');
});

Route::prefix('admin/adoptions')->group(function () {
    Route::get('/', function () {
        return view('admin.adoptions.index');
    });

    Route::get('/{id}', function ($id) {
        return view('admin.adoptions.show', ['adoptionId' => $id]);
    })->whereNumber('id');
});
