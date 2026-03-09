<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::get('/customers/edit/{id}', [CustomerController::class, 'edit'])->name('customers.edit');
Route::put('/customers/update/{id}', [CustomerController::class, 'update'])->name('customers.update');
Route::delete('/customers/destroy/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');
