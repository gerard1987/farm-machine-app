<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FarmMachineController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/boerderijautomaat', FarmMachineController::class)->name('farm-machine');
Route::get('/producten', ProductController::class)->name('products');
Route::get('/over-ons', AboutController::class)->name('about');
Route::get('/contact', ContactController::class)->name('contact');
Route::get('/beheer/inventaris', InventoryController::class)->name('inventory');
