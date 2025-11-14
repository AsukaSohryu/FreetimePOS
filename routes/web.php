<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemCategoryController;
use App\Http\Controllers\ItemStocksController;
use App\Http\Controllers\PointOfSalesController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

//pos
Route::prefix('pos')->group(function () {
    
    Route::get('/pos', [PointOfSalesController::class,'index'])->name('pos.index');
    Route::get('', [PointOfSalesController::class, 'getTransaction'])->name('pos.trans.list');

    Route::get('/items-list', [PointOfSalesController::class, 'itemLists'])->name('pos.item.list');

    Route::post('/transaction-posting', [PointOfSalesController::class,'store'])->name('pos.trans.store');
});

//item category
Route::prefix('category')->group(function () { 

    Route::get('/items-category', [ItemCategoryController::class, 'index'])->name('category.index');

    Route::post('/post-Item-category', [ItemCategoryController::class,'newPost'])->name('category.new.post');
});

//item stocks
Route::prefix('stocks')->group(function () { 

    Route::get('/items-stocks', [ItemStocksController::class, 'index'])->name('stocks.index');
    Route::get('/items-categories-list', [ItemStocksController::class, 'categoryList'])->name('stocks.category.list');
    Route::get('/stocks/users', [ItemStocksController::class, 'getUsers'])->name('stocks.user.list');


    Route::post('/stocks/update', [ItemStocksController::class, 'updateItem'])
    ->name('stock.update');


    Route::post('/post-items-stocks', [ItemStocksController::class, 'newItem'])->name('stock.new.post');
});

//users
Route::prefix('user')->group(function () {

    //users config
    Route::get('/configuration', [UsersController::class, 'index'])->name('users.index');
});
