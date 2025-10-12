<?php

use App\Livewire\Admin\Books\AddBook;
use App\Livewire\Admin\Categories\Create;
use App\Livewire\Admin\Categories\Index;
use App\Livewire\Admin\Dashboard;
use Illuminate\Support\Facades\Route;
use PharIo\Manifest\Author;

Route::get('/', function () {
    return view('welcome');
});

// admin routes
Route::prefix('/admin')->group(function(){
    Route::get('/',Dashboard::class)->name('dashboard');
    Route::get('/categories/index',Index::class)->name('categories.index');
    Route::get('/categories/create',Create::class)->name('categories.create');
     Route::get('/author/create', \App\Livewire\Admin\Author\Create::class)->name('authors.create');
     Route::get('/books/create',AddBook::class)->name('books.create');
});
