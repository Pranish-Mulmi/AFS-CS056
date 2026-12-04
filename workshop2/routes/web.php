<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public page
Route::get('/', fn () => view('welcome'))->name('home');

// Only visitors who are NOT logged in
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Only logged-in users
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // These two MUST come before the resource routes, otherwise
    // /courses/search and /students/data are read as /courses/{course} and /students/{student}.
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');

    Route::resource('courses', CourseController::class);
    Route::resource('students', StudentController::class);
});
