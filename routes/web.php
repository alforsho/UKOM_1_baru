<?php

use App\Http\Controllers\ListController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Routes untuk List (Kategori)
Route::get('/', [ListController::class, 'index'])->name('lists.index');
Route::post('/lists', [ListController::class, 'store'])->name('lists.store');
Route::delete('/lists/{id}', [ListController::class, 'destroy'])->name('lists.destroy');
// Tambahkan route untuk Edit/Update List (walaupun fungsi controllernya belum dibuat, kita siapkan namenya)
Route::put('/lists/{id}', [ListController::class, 'update'])->name('lists.update'); 
Route::get('/lists/edit/{id}', [ListController::class, 'edit'])->name('lists.edit'); 


// Routes untuk Task
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::post('/tasks/toggle/{id}', [TaskController::class, 'toggle'])->name('tasks.toggle');
Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
