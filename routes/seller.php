<?php

use App\Livewire\Admin\Books\AddBook;
use App\Livewire\Seller\Dashboard;
use App\Livewire\Seller\SalesList;
use Illuminate\Support\Facades\Route;

Route::get('/', Dashboard::class)->name('dashboard');
Route::get('books/create', AddBook::class)->name('books.add');
Route::get('sales',SalesList::class)->name('sales.list');
