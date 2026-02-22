<?php

use Illuminate\Support\Facades\Route;
use Webkul\Facturapi\Http\Controllers\Admin\ConfigurationController;
use Webkul\Facturapi\Http\Controllers\Admin\InvoiceController;

/**
 * Facturapi Admin Routes.
 *
 * Middleware and prefix are applied by FacturapiServiceProvider.
 */
Route::prefix('facturapi')->group(function () {
    /**
     * CFDI Invoices Routes.
     */
    Route::controller(InvoiceController::class)->prefix('invoices')->group(function () {
        Route::get('', 'index')->name('admin.facturapi.invoices.index');
        Route::get('create/{order_id}', 'create')->name('admin.facturapi.invoices.create');
        Route::post('store/{order_id}', 'store')->name('admin.facturapi.invoices.store');
        Route::get('view/{id}', 'view')->name('admin.facturapi.invoices.view');
        Route::post('cancel/{id}', 'cancel')->name('admin.facturapi.invoices.cancel');
        Route::get('download/{id}/{format}', 'download')->name('admin.facturapi.invoices.download');
    });

    /**
     * Configuration Routes.
     */
    Route::controller(ConfigurationController::class)->prefix('configuration')->group(function () {
        Route::get('test-connection', 'testConnection')->name('admin.facturapi.configuration.test-connection');
        Route::get('search-product-keys', 'searchProductKeys')->name('admin.facturapi.configuration.search-product-keys');
        Route::get('search-unit-keys', 'searchUnitKeys')->name('admin.facturapi.configuration.search-unit-keys');
    });
});
