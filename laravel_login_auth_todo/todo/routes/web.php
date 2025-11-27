<?php
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('todo/index', [TodoController::class, 'index'])->name('todos.index');
Route::get('todo/creat', [TodoController::class, 'creat'])->name('todo.creat');
Route::post('todo/store', [TodoController::class, 'store'])->name('todo.store');
