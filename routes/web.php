<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Dashboard\CategoriesController;
use App\Http\Controllers\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;
// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });


Route::get('/', function () {
    return view(view: 'welcome');
});



Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard.index')
    ->middleware(['auth']);
Route::get('/test', action: [DashboardController::class, 'test']);

// layouts.dashboard.dashboard


Route::get('/dashboard/categories', [CategoriesController::class, 'index'])->name('categories.index');
Route::get('/dashboard/categories/create', [CategoriesController::class, 'create'])->name('categories.create');
Route::post('dashboard/categories/store', [CategoriesController::class, 'store'])->name('categories.store');
Route::get('dashboard/categories/edit/{id}', [CategoriesController::class, 'edit'])->name('categories.edit');
Route::put('dashboard/categories/update/{id}', [CategoriesController::class, 'update'])->name('categories.update');
Route::delete('dashboard/categories/delete/{id}', [CategoriesController::class, 'destroy'])->name('categories.destroy');


// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

require __DIR__ . '/auth.php';