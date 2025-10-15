<?php

use App\Livewire\Admin\Author\Index as AuthorIndex;
use App\Livewire\Admin\Books\AddBook;
use App\Livewire\Admin\Categories\Create;
use App\Livewire\Admin\Categories\Index;
use App\Livewire\Admin\Coupon\ManageCoupon;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Order\ManageOrder;
use App\Livewire\Admin\Payment\ManagePayment;
use App\Livewire\Admin\User\ManageUser;
use Illuminate\Support\Facades\Route;
use \App\Livewire\Admin\Author\Index as Show;
use \App\Livewire\Admin\Author\Create as Add;
use App\Livewire\Admin\Author\Edit;
use App\Livewire\Admin\Author\View;

Route::get('/', function () {
    return view('welcome');
});

// admin routes
Route::prefix('/admin')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/categories/index', Index::class)->name('categories.index');
    Route::get('/categories/create',Create::class)->name('categories.create');
    Route::get('/author/create', Add::class)->name('authors.create');
    Route::get('author/index',Show::class)->name('authors.index');
    Route::get('author/view/{authorId}', View::class)->name('authors.view');
   Route::get('author/edit/{author}', Edit::class)->name('authors.edit');
    Route::get('books/create',AddBook::class)->name('admin.books.add');
    Route::get('manage-users', ManageUser::class)->name('manage-users');
    Route::get('/manage-coupons', ManageCoupon::class)->name('manage-coupons');
    Route::get('/manage-orders',ManageOrder::class)->name('manage-orders');
    Route::get('/manage-payments', ManagePayment::class)->name('manage-payment');
});
