<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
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
Route::middleware(['auth', 'can:access-management'])->prefix('beheer')->group(function () {
    Route::get('/inventaris', [InventoryController::class, 'index'])->name('inventory');
    Route::post('/inventaris/vak-vullen', [InventoryController::class, 'fillBox'])->name('inventory.fill-box');
    Route::post('/inventaris/vak-type', [InventoryController::class, 'updateBoxProductType'])->name('inventory.box-product-type');
    Route::post('/inventaris/vak-legen', [InventoryController::class, 'emptyBox'])->name('inventory.empty-box');

    Route::middleware('can:access-admin')->group(function () {
        Route::get('/producten', [ProductManagementController::class, 'index'])->name('management.products.index');
        Route::get('/producten/nieuw', [ProductManagementController::class, 'create'])->name('management.products.create');
        Route::post('/producten', [ProductManagementController::class, 'store'])->name('management.products.store');
        Route::get('/producten/{product}', [ProductManagementController::class, 'show'])->whereNumber('product')->name('management.products.show');
        Route::get('/producten/{product}/bewerken', [ProductManagementController::class, 'edit'])->whereNumber('product')->name('management.products.edit');
        Route::put('/producten/{product}', [ProductManagementController::class, 'update'])->whereNumber('product')->name('management.products.update');
        Route::delete('/producten/{product}', [ProductManagementController::class, 'destroy'])->whereNumber('product')->name('management.products.destroy');
        Route::get('/rapporten', [ReportController::class, 'index'])->name('reports');
        Route::get('/rapporten/producten', [ReportController::class, 'products'])->name('reports.products');
        Route::get('/rapporten/verkopen', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/rapporten/voorraad', [ReportController::class, 'stock'])->name('reports.stock');
        Route::get('/rapporten/vakken', [ReportController::class, 'productBoxes'])->name('reports.product-boxes');
    });
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');
