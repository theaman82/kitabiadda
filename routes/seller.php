<?php

use App\Livewire\Admin\Books\BookList;
use App\Livewire\Seller\AddBook;
use App\Livewire\Seller\Dashboard;
use App\Livewire\Seller\Edit;
use App\Livewire\Seller\ManageMyBook;
use App\Livewire\Seller\Order\ManageOrder;
use App\Livewire\Seller\Order\OrderManage;
use App\Livewire\Seller\Order\OrderReciept;
use App\Livewire\Seller\Order\ViewOrderDeatils;
use App\Livewire\Seller\Payment\ManagePayment;
use App\Livewire\Seller\Payment\ViewPaymentDeatils;
use App\Livewire\Seller\ProfilePage;
use App\Livewire\Seller\SalesList;
use App\Livewire\Seller\ViewBook;
use Illuminate\Support\Facades\Route;

Route::get('/', Dashboard::class)->name('dashboard');
// Route::get('books/create', AddBook::class)->name('books.add');
 Route::get('books/create',AddBook::class)->name('books.add');
 Route::get('books/list',ManageMyBook::class)->name('books.list');
 Route::get('books/view/{slug}',ViewBook::class)->name('books.view');
 Route::get('books/edit/{slug}',Edit::class)->name('books.edit');
 Route::get('books/delete/{slug}',BookList::class)->name('books.delete');
 Route::get('/order-manage',OrderManage::class)->name('order.manage');
 Route::get('/order-manage/view{id}',ViewOrderDeatils::class)->name('view.order');
 Route::get('/order/reciept/{orderId}',OrderReciept::class)->name('order.reciept');
 Route::get('manage-payment',ManagePayment::class)->name('manage.payment');
 Route::get('manage-payment/view/{id}',ViewPaymentDeatils::class)->name('view.payment');
 Route::get('/profile-page',ProfilePage::class)->name('profile');

