<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FarmMachineController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductManagementController;
use App\Http\Controllers\ReportController;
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
Route::get('/beheer/producten', [ProductManagementController::class, 'index'])->name('management.products.index');
Route::get('/beheer/producten/nieuw', [ProductManagementController::class, 'create'])->name('management.products.create');
Route::post('/beheer/producten', [ProductManagementController::class, 'store'])->name('management.products.store');
Route::get('/beheer/producten/{product}', [ProductManagementController::class, 'show'])->whereNumber('product')->name('management.products.show');
Route::get('/beheer/producten/{product}/bewerken', [ProductManagementController::class, 'edit'])->whereNumber('product')->name('management.products.edit');
Route::put('/beheer/producten/{product}', [ProductManagementController::class, 'update'])->whereNumber('product')->name('management.products.update');
Route::delete('/beheer/producten/{product}', [ProductManagementController::class, 'destroy'])->whereNumber('product')->name('management.products.destroy');
Route::get('/beheer/rapporten', [ReportController::class, 'index'])->name('reports');
Route::get('/beheer/rapporten/producten', [ReportController::class, 'products'])->name('reports.products');
Route::get('/beheer/rapporten/verkopen', [ReportController::class, 'sales'])->name('reports.sales');
Route::get('/beheer/rapporten/voorraad', [ReportController::class, 'stock'])->name('reports.stock');
Route::get('/beheer/rapporten/vakken', [ReportController::class, 'productBoxes'])->name('reports.product-boxes');
