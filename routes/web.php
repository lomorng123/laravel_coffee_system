<?php

use App\Livewire\Menu;
use App\Livewire\Employee;
use App\Livewire\AllReport;
use App\Livewire\Dashboard;
use App\Livewire\AddEmployee;
use App\Livewire\Report\SellReport;
use App\Livewire\Product\AddProduct;
use App\Livewire\Product\ListProduct;
use Illuminate\Support\Facades\Route;
use App\Livewire\Category\AddCategory;
use App\Livewire\Category\ListCategory;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Auth\AuthController;

Route::get('/clear-all', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    return 'All specific caches cleared!';
});



Route::get('/customer', function () {
    return view('components.customer');
});
Route::get('/employee', function () {
    return view('components.employee');
});
Route::get('/report', function () {
    return view('components.report');
});

Route::get('/admin/dashboard', function () {
    return view('admin.master');
});
Route::get('/customer/add', function () {
    return view('components.add-customer');
});

Route::get('/login', function () {
    return view('login.login');
})->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');


    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/employee', Employee::class);
    Route::get('/menu', Menu::class);
    Route::get('/employee/add', AddEmployee::class)->name('add.employee');
    Route::get('/all-report', AllReport::class);

    //Product
    Route::get('/product/add', AddProduct::class);
    Route::get('/product/list', ListProduct::class);

    //Category
    Route::get('/category/add', AddCategory::class);
    Route::get('/category/list', ListCategory::class);

Route::get('/sell-report', SellReport::class)->name('sell.report');});
