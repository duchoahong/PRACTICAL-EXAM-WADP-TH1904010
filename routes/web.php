<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/products');

Route::get('/products/report', [ProductController::class, 'report'])->name('products.report');

Route::resource('products', ProductController::class)->except(['show', 'destroy']);
