<?php

use App\Http\Controllers\XingheController;
use Illuminate\Support\Facades\Route;

Route::redirect('/admin-login', '/admin/login')
    ->name('login');

// 星河 ERP 主界面：复用后台登录态，接口字段对齐原 Java 后端 DTO
Route::middleware('auth')->prefix('xinghe')->group(function () {
    Route::get('/', [XingheController::class, 'index'])->name('xinghe.index');

    Route::prefix('api/v1')->group(function () {
        Route::get('inventory/products', [XingheController::class, 'products']);
        Route::get('inventory/locations', [XingheController::class, 'locations']);
        Route::post('inventory/receipts/preview', [XingheController::class, 'previewReceipt']);
        Route::post('inventory/receipts', [XingheController::class, 'createReceipt']);
        Route::get('inventory/pallets/{code}/label', [XingheController::class, 'palletLabel']);
        Route::get('inventory/batches/{productCode}/{batchNumber}', [XingheController::class, 'batchLookup']);
        Route::get('inventory/pallets/{code}/location-movements', [XingheController::class, 'locationMovements']);
        Route::post('inventory/pallets/{code}/location-movements', [XingheController::class, 'movePallet']);
        Route::get('inventory/pallets/{code}/count-context', [XingheController::class, 'countContext']);
        Route::get('inventory/pallets/{code}/stock-counts', [XingheController::class, 'stockCounts']);
        Route::post('inventory/pallets/{code}/stock-counts', [XingheController::class, 'createStockCount']);
        Route::post('inventory/transfers', [XingheController::class, 'createTransfer']);
        Route::get('inventory/transfers/in-transit', [XingheController::class, 'inTransitTransfers']);
        Route::post('inventory/transfers/{transferNumber}/pallets/{code}/receive', [XingheController::class, 'receiveTransferPallet']);
        Route::get('quality/inspections/pending', [XingheController::class, 'pendingInspections']);
        Route::get('quality/inspections', [XingheController::class, 'inspections']);
        Route::post('quality/pallets/{code}/inspection', [XingheController::class, 'inspectPallet']);
    });
});
