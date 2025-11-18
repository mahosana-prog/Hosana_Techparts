<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index'])->name('home');


Route::get('/products', [ProductController::class, 'manage_product'])->name('product.list');


Route::get('/product/view', [ProductController::class, 'manage_product'])->name('product.view');


Route::get('/product/create', [ProductController::class, 'product_create'])->name('product.create');
Route::post('/product/store', [ProductController::class, 'product_store'])->name('product.store');


Route::get('/product/{product_id}/edit', [ProductController::class, 'product_edit'])->name('product.edit');
Route::put('/product/update/{product_id}', [ProductController::class, 'product_update'])->name('product.update');


Route::delete('/product/{product_id}/delete', [ProductController::class, 'product_delete'])->name('product.delete');


Route::get('/products/pdf', [ProductController::class, 'downloadPDF'])->name('products.pdf');
