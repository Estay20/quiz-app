<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Маршрут для теста
Route::get('/quiz', function () {
    return view('quiz.index');
})->name('quiz.index');
Route::get('/', function () {
    return view('welcome');
});
