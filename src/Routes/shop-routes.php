<?php

use Illuminate\Support\Facades\Route;
use Webkul\Facturapi\Http\Controllers\Shop\InvoiceRequestController;
use Webkul\Facturapi\Http\Controllers\Shop\TaxInfoController;

/**
 * Facturapi Shop Routes.
 */
Route::group(['middleware' => ['web', 'theme', 'locale', 'currency']], function () {
    Route::prefix('facturapi')->group(function () {
        /**
         * Customer Account - Tax Info Routes.
         */
        Route::group(['middleware' => ['customer']], function () {
            Route::controller(TaxInfoController::class)->prefix('account/tax-info')->group(function () {
                Route::get('', 'index')->name('shop.facturapi.account.tax-info.index');
                Route::get('create', 'create')->name('shop.facturapi.account.tax-info.create');
                Route::post('', 'store')->name('shop.facturapi.account.tax-info.store');
                Route::get('edit', 'edit')->name('shop.facturapi.account.tax-info.edit');
                Route::put('', 'update')->name('shop.facturapi.account.tax-info.update');
                Route::delete('', 'destroy')->name('shop.facturapi.account.tax-info.destroy');
            });

            /**
             * Customer Account - CFDI Invoices Routes.
             */
            Route::controller(InvoiceRequestController::class)->prefix('account/invoices')->group(function () {
                Route::get('', 'index')->name('shop.facturapi.account.invoices.index');
                Route::get('{id}', 'view')->name('shop.facturapi.account.invoices.view');
                Route::get('{id}/download/{format}', 'download')->name('shop.facturapi.account.invoices.download');
            });

            /**
             * Invoice Request Routes.
             */
            Route::controller(InvoiceRequestController::class)->prefix('orders/{order_id}/invoice-request')->group(function () {
                Route::get('', 'showRequestForm')->name('shop.facturapi.invoice-request.show');
                Route::post('', 'submitRequest')->name('shop.facturapi.invoice-request.submit');
            });
        });
    });
});
