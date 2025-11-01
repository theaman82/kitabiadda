<?php

use App\Livewire\Admin\Books\BookList;
use App\Livewire\Seller\AddBook;
use App\Livewire\Seller\Dashboard;
use App\Livewire\Seller\Edit;
use App\Livewire\Seller\SalesList;
use App\Livewire\Seller\ViewBook;
use Illuminate\Support\Facades\Route;

Route::get('/', Dashboard::class)->name('dashboard');
// Route::get('books/create', AddBook::class)->name('books.add');
 Route::get('books/create',AddBook::class)->name('books.add');
 Route::get('books/list',BookList::class)->name('books.list');
 Route::get('books/view/{slug}',ViewBook::class)->name('books.view');
 Route::get('books/edit/{slug}',Edit::class)->name('books.edit');
 Route::get('books/delete/{slug}',BookList::class)->name('books.delete');

Route::get('sales',SalesList::class)->name('sales.list');
