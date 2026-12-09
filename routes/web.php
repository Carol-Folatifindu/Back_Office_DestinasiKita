<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayoutPanelController;

Route::get('/', [LayoutPanelController::class, 'index'])->name('layout');