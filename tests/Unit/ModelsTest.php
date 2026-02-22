<?php

use Webkul\Facturapi\Enums\InvoiceStatus;
use Webkul\Facturapi\Models\CustomerTaxInfo;
use Webkul\Facturapi\Models\FacturapiInvoice;

describe('CustomerTaxInfo Model', function () {
    it('can determine if customer is company', function () {
        $taxInfo = new CustomerTaxInfo([
            'tax_id' => 'ABC123456789', // 12 characters = company
        ]);

        expect($taxInfo->isCompany())->toBeTrue();
        expect($taxInfo->isIndividual())->toBeFalse();
    });

    it('can determine if customer is individual', function () {
        $taxInfo = new CustomerTaxInfo([
            'tax_id' => 'XAXX010101ABC', // 13 characters = individual
        ]);

        expect($taxInfo->isIndividual())->toBeTrue();
        expect($taxInfo->isCompany())->toBeFalse();
    });
});

describe('FacturapiInvoice Model', function () {
    it('can be canceled when status is valid', function () {
        $invoice = new FacturapiInvoice([
            'status' => InvoiceStatus::Valid,
        ]);

        expect($invoice->canBeCanceled())->toBeTrue();
    });

    it('cannot be canceled when already canceled', function () {
        $invoice = new FacturapiInvoice([
            'status' => InvoiceStatus::Canceled,
        ]);

        expect($invoice->canBeCanceled())->toBeFalse();
    });

    it('cannot be canceled when pending', function () {
        $invoice = new FacturapiInvoice([
            'status' => InvoiceStatus::Pending,
        ]);

        expect($invoice->canBeCanceled())->toBeFalse();
    });
});
