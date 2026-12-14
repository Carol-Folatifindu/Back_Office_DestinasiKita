<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayoutPanelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;

Route::get('/', [LayoutPanelController::class, 'index'])->name('layout');

//Bagian Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//Bagian Customer
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');