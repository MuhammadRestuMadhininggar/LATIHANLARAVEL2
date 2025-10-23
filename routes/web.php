<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

// Halaman utama - menampilkan daftar ToDo
Route::get('/', [TodoController::class, 'index'])->name('todo.index');

// Halaman untuk membuat ToDo baru
Route::get('/todo/create', [TodoController::class, 'create'])->name('todo.create');

// Proses penyimpanan data ToDo baru
Route::post('/todo/store', [TodoController::class, 'store'])->name('todo.store');

// Menandai ToDo selesai
Route::get('/todo/done/{id}', [TodoController::class, 'done'])->name('todo.done');

// Menghapus ToDo
Route::get('/todo/delete/{id}', [TodoController::class, 'destroy'])->name('todo.delete');
