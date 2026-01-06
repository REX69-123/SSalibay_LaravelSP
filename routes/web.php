<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::prefix('students')->group(function () {
    Route::get('/', function () { return view('students.index'); })->name('students.index');
    Route::get('/create', function () { return view('students.create'); })->name('students.create');
    Route::get('/show', function () { return view('students.show'); })->name('students.show');
    Route::get('/edit', function () { return view('students.edit'); })->name('students.edit');
});
