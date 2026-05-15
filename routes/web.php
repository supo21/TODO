<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::resource('todos', TodoController::class);
Route::get('/', fn() => redirect()->route('todos.index'));
