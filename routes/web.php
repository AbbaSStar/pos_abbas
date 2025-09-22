<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\CategoriesController;
use App\http\Controllers\CustumerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
//Tampilkan Semu Categorie
Route::get('/category', [CategoriesController::class,'index'])->name('category.index');
//Form tambah categorie
Route::get('/category/create',[CategoriesController::class,'create'])->name('category.create');
//Simpan Categorie
Route::post('category', [CategoriesController::class,'store'])->name('category.store');
//Form Edit Categorie
Route::get('category/{id}/edit', [CategoriesController::class,'edit'])->name('category.edit');
//Update Catgeorie
Route::put('category/{id}', [CategoriesController::class,'update'])->name('category.update');
//hapus categorie
Route::delete('category/{id}', [CategoriesController::class,'destroy'])->name('category.destroy');


//Tampilkan Semua Customer
Route::get('/customer', [CustumerController::class,'index'])->name('custumer.index');
//Form tambah Customer
Route::get('/customer/create',[CustumerController::class,'create'])->name('custumer.create');
//Simpan Customer
Route::post('customer', [CustumerController::class,'store'])->name('custumer.store');
//Form Edit Customer
Route::get('customer/{id}/edit', [CustumerController::class,'edit'])->name('custumer.edit');
//Update custumer
Route::put('customer/{id}', [CustumerController::class,'update'])->name('custumer.update');
//hapus Customer
Route::delete('customer/{id}', [CustumerController::class,'destroy'])->name('custumer.destroy');
