<?php

use Webkul\Facturapi\Services\InvoiceService;

describe('InvoiceService', function () {
    beforeEach(function () {
        $this->invoiceService = app(InvoiceService::class);
    });

    it('can be instantiated', function () {
        expect($this->invoiceService)->toBeInstanceOf(InvoiceService::class);
    });
});
