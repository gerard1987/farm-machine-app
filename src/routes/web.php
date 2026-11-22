<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FarmMachineController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/boerderijautomaat', [FarmMachineController::class, 'show'])->name('farm-machine');
Route::get('/boerderijautomaat/bedieningspaneel', [FarmMachineController::class, 'paymentPanel'])->name('farm-machine.payment-panel');
Route::post('/boerderijautomaat/betalen', [FarmMachineController::class, 'pay'])->name('farm-machine.pay');
Route::post('/boerderijautomaat/uitnemen', [FarmMachineController::class, 'takeOut'])->name('farm-machine.take-out');
Route::get('/producten', ProductController::class)->name('products');
Route::get('/over-ons', AboutController::class)->name('about');
Route::get('/contact', ContactController::class)->name('contact');
Route::get('/beheer/inventaris', [InventoryController::class, 'index'])->name('inventory');
Route::post('/beheer/inventaris/vak-vullen', [InventoryController::class, 'fillBox'])->name('inventory.fill-box');
Route::post('/beheer/inventaris/vak-type', [InventoryController::class, 'updateBoxProductType'])->name('inventory.box-product-type');
Route::post('/beheer/inventaris/vak-legen', [InventoryController::class, 'emptyBox'])->name('inventory.empty-box');
