<?php

use App\Http\Controllers\StudentsController;
use App\Http\Controllers\CityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('students/create', [StudentsController::class, 'create'])->name('students.create');
Route::post('/students', [StudentsController::class, 'store'])->name('students.store');
Route::get('/students', [StudentsController::class, 'index'])->name('students.index');
Route::get('/students/{student}', [StudentsController::class, 'show'])->name('students.show');
Route::get('/students/{student}/edit', [StudentsController::class, 'edit'])->name('students.edit');
Route::put('/students/{student}/update', [StudentsController::class, 'update'])->name('students.update');
Route::delete('/students/{student}', [StudentsController::class, 'destroy'])->name('students.destroy');

Route::get('city/create', [CityController::class, 'create'])->name('city.create');
Route::post('/city', [CityController::class, 'store'])->name('city.store');
Route::get('/city', [CityController::class, 'index'])->name('city.index');
Route::get('/city/{city}', [CityController::class, 'show'])->name('city.show');
Route::get('/city/{city}/edit', [CityController::class, 'edit'])->name('city.edit');
Route::put('/city/{city}/update', [CityController::class, 'update'])->name('city.update');
Route::delete('/city/{city}', [CityController::class, 'destroy'])->name('city.destroy');