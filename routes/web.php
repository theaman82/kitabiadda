<?php

use App\Livewire\Admin\Categories\Create;
use App\Livewire\Admin\Categories\Index;
use App\Livewire\Admin\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// admin routes
Route::prefix('/admin')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/categories/index', Index::class)->name('categories.index');
    Route::get('/categories/create',Create::class)->name('categories.create');
});
