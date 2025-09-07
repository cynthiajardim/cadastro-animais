<?php

use App\Http\Controllers\AnimalController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('animais', [AnimalController::class, 'index'])->name('animals.index');
Route::get('animais/create', [AnimalController::class, 'create'])->name('animals.create');
Route::get('animais/{id}/edit', [AnimalController::class, 'edit'])->name('animals.edit');
Route::post('animais/store', [AnimalController::class, 'store'])->name('animals.store');
Route::delete('animais/{id}', [AnimalController::class, 'delete'])->name('animals.delete');
Route::put('animais/{id}', [AnimalController::class, 'update'])->name('animals.update');