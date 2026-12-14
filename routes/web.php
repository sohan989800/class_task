<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WithdrawController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('hospital.home');
});

Route::get('/about', function () {
    return view('hospital.about');
});

// Route::view('/about', 'hospital.about');

Route::get('/services', function () {
    return view('hospital.service');
});

Route::get('/doctors', function () {
    return view('hospital.doctors');
});

Route::get('/contact', function () {
    return view('hospital.contact');
});

Route::get('/appointment', function () {
    return view('hospital.appointment');
});


//Product///
Route::get('/products',[ProductController::class, 'products']);
Route::get('/product/create',[ProductController::class, 'product_create']);


//Categories//
Route::get('/categories', [CategoriesController::class, 'categories']);
Route::get('/categories/create', [CategoriesController::class, 'create']);
Route::get('/categories/edit', [CategoriesController::class, 'edit']);


//Customer Data//
Route::get('/customers', [CustomerController::class, 'index']);
Route::get('/customer/create', [CustomerController::class, 'create']);
Route::post('/customer/save', [CustomerController::class, 'save']);
Route::get('/customer/{id}/delete', [CustomerController::class, 'delete']);
Route::get('/customer/{id}/edit', [CustomerController::class, 'edit']);
Route::put('/customer/{id}/update', [CustomerController::class, 'update']);

//Deposit//
Route::get('/deposit', [DepositController::class, 'index']);
Route::get('/customer/deposit', [DepositController::class, 'deposit']);
Route::post('/customer/deposit/save', [DepositController::class, 'save']);
Route::get('/customer/deposit/{id}/delete', [DepositController::class, 'delete']);
Route::get('/customer/deposit/{id}/edit', [DepositController::class, 'edit']);
Route::put('/customer/deposit/{id}/update', [DepositController::class, 'update']);


//Withdraw//
Route::get('/withdraw', [WithdrawController::class, 'index']);
Route::get('/customer/withdraw', [WithdrawController::class, 'withdraw']);
Route::post('/customer/withdraw/save', [WithdrawController::class, 'save']);
Route::get('/customer/withdraw/{id}/delete', [WithdrawController::class, 'delete']);
Route::get('/customer/withdraw/{id}/edit', [WithdrawController::class, 'edit']);
Route::put('/customer/withdraw/{id}/update', [WithdrawController::class, 'update']);
