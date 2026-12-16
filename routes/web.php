<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FriendshipController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/cars');

// Каталог автомобилей
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');

// Навигация по пользователям
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/{user}/cars', [UserController::class, 'cars'])->name('users.cars');

// Маршруты, требующие авторизации
Route::middleware('auth')->group(function () {

    Route::get('/cars/create', [CarController::class, 'create'])->name('cars.create');
    Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
    Route::get('/cars/{car}/edit', [CarController::class, 'edit'])->name('cars.edit');
    Route::put('/cars/{car}', [CarController::class, 'update'])->name('cars.update');
    Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');

    // Лента активности друзей
    Route::get('/feed', [CarController::class, 'feed'])->name('feed');

    // Комментарии к автомобилям
    Route::post('/cars/{car}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Дружба с добавлением
    Route::post('/users/{user}/friends', [FriendshipController::class, 'store'])->name('friends.store');
    Route::delete('/users/{user}/friends', [FriendshipController::class, 'destroy'])->name('friends.destroy');

    // Админские действия
    Route::post('/cars/{id}/restore', [CarController::class, 'restore'])->name('cars.restore');
    Route::delete('/cars/{id}/force-delete', [CarController::class, 'forceDelete'])->name('cars.force-delete');
});

// Просмотр одного автомобиля 
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

require __DIR__.'/auth.php';