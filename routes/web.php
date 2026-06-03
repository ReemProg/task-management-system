<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use PHPUnit\Metadata\Group;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::resource('/', TaskController::class, 'home');
    Route::get('/', [HomeController::class, 'index'])->name('home');

   Route::resource('tasks', TaskController::class);