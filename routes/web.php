<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| All routes follow Laravel's RESTful MVC conventions.
| Run: php artisan route:list  — to see all registered routes.
*/

// Redirect root to tasks list
Route::get('/', fn() => redirect()->route('tasks.index'));

// Resource routes: index, create, store, edit, update, destroy
Route::resource('tasks', TaskController::class);

// Custom routes
Route::patch('tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
Route::delete('tasks/clear-completed', [TaskController::class, 'clearCompleted'])->name('tasks.clear-completed');