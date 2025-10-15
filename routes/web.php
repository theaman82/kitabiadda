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

Route::name("seller.")->prefix("seller")->group(function () {
    require __DIR__ . "/seller.php";
});

Route::name('admin')->prefix('admin')->group(function(){
    require __DIR__ . "/admin.php";
});

