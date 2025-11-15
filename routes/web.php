<?php

use App\Livewire\Admin\Author\AddAuthor;
use App\Livewire\Admin\Author\Index as AuthorIndex;
use App\Livewire\Admin\Books\AddBook;
use App\Livewire\Admin\Books\ManageAllBooks;
use App\Livewire\Admin\Categories\Create;
use App\Livewire\Admin\Categories\Index;
use App\Livewire\Admin\Coupon\ManageCoupon;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\ManageRoles;
use App\Livewire\Admin\Order\ManageOrder;
use App\Livewire\Admin\Order\ViewOrder;
use App\Livewire\Admin\Payment\ManagePayment;
use App\Livewire\Admin\Payment\ViewPayment;
use App\Livewire\Admin\SellBook\EditSellerBook;
use App\Livewire\Admin\SellBook\ManageSellerBook;
use App\Livewire\Admin\SellBook\ViewSellerBook;
use App\Livewire\Admin\User\ManageUser;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use Illuminate\Support\Facades\Route;
use \App\Livewire\Admin\Author\Index as Show;
use \App\Livewire\Admin\Author\Create as Add;
use App\Livewire\Admin\Author\Edit;
use App\Livewire\Admin\Author\View;
use App\Livewire\Admin\Invoice\OrderInvoice;
use App\Livewire\Admin\Publisher\ManagePublisher;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::middleware(['auth', 'admin',])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/', Dashboard::class)->name('dashboard');
        Route::get('/categories/index', Index::class)->name('categories.index');
        Route::get('/author/add', AddAuthor::class)->name('authors.add');
        Route::get('/author/add/{id}', AddAuthor::class)->name('authors.edit');
        Route::get('author/index', Show::class)->name('authors.index');
        Route::get('author/view/{authorId}', View::class)->name('authors.view');
        Route::get('manage-users', ManageUser::class)->name('manage-users');
        Route::get('/manage-coupons', ManageCoupon::class)->name('manage-coupons');
        Route::get('/manage-orders', ManageOrder::class)->name('manage-orders');
        Route::get('/view-order/{id}', ViewOrder::class)->name('view-order');
        Route::get('/manage-payments', ManagePayment::class)->name('manage-payment');
        Route::get('/view-payments/{id}', ViewPayment::class)->name('view-payments');
        Route::get('/manage-seller-books', ManageSellerBook::class)->name('manage-seller-books');
        Route::get('/manage-roles', ManageRoles::class)->name('manage-roles');
        Route::get('/view-seller/{id}', ViewSellerBook::class)->name('view-seller');
        Route::get('/edit-book/{slug}', EditSellerBook::class)->name('edit-book');
        Route::get('/manage-all-books', ManageAllBooks::class)->name('manage-all-books');
        Route::get('view-order/invoice/{id}', OrderInvoice::class)->name('order-invoice');
        Route::get('/manage-publishers', ManagePublisher::class)->name('manage-publishers');
        
    });
 });

Route::middleware(['auth', 'seller'])->group(function () {
    Route::name("seller.")->prefix("seller")->group(function () {
        require __DIR__ . "/seller.php";
    
    });
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
