<?php

use Webkul\Facturapi\Enums\CancellationMotive;
use Webkul\Facturapi\Enums\CfdiUse;
use Webkul\Facturapi\Enums\InvoiceStatus;
use Webkul\Facturapi\Enums\InvoiceType;
use Webkul\Facturapi\Enums\PaymentForm;
use Webkul\Facturapi\Enums\PaymentMethod;
use Webkul\Facturapi\Enums\TaxSystem;

describe('TaxSystem Enum', function () {
    it('has all required tax systems', function () {
        expect(TaxSystem::cases())->toHaveCount(21);
    });

    it('returns correct label for General de Ley PM', function () {
        expect(TaxSystem::GeneralLeyPM->label())->toBe('General de Ley Personas Morales');
    });

    it('has correct value for RESICO', function () {
        expect(TaxSystem::RESICO->value)->toBe('626');
    });
});

describe('CfdiUse Enum', function () {
    it('has all required CFDI uses', function () {
        expect(CfdiUse::cases())->toHaveCount(24);
    });

    it('returns correct label for G03', function () {
        expect(CfdiUse::GastosEnGeneral->label())->toBe('Gastos en General');
    });
});

describe('PaymentForm Enum', function () {
    it('has all required payment forms', function () {
        expect(PaymentForm::cases())->toHaveCount(22);
    });

    it('returns correct label for Efectivo', function () {
        expect(PaymentForm::Efectivo->label())->toBe('Efectivo');
    });

    it('maps bagisto payment methods correctly', function () {
        expect(PaymentForm::fromBagistoMethod('cashondelivery'))->toBe(PaymentForm::Efectivo);
        expect(PaymentForm::fromBagistoMethod('paypal_standard'))->toBe(PaymentForm::TransferenciaElectronica);
        expect(PaymentForm::fromBagistoMethod('stripe'))->toBe(PaymentForm::TarjetaCredito);
    });

    it('defaults to other for unknown methods', function () {
        expect(PaymentForm::fromBagistoMethod('unknown_method'))->toBe(PaymentForm::PorDefinir);
    });
});

describe('PaymentMethod Enum', function () {
    it('has PUE and PPD', function () {
        expect(PaymentMethod::cases())->toHaveCount(2);
        expect(PaymentMethod::PUE->value)->toBe('PUE');
        expect(PaymentMethod::PPD->value)->toBe('PPD');
    });
});

describe('InvoiceType Enum', function () {
    it('has all invoice types', function () {
        expect(InvoiceType::cases())->toHaveCount(5);
    });

    it('has correct values', function () {
        expect(InvoiceType::Ingreso->value)->toBe('I');
        expect(InvoiceType::Egreso->value)->toBe('E');
        expect(InvoiceType::Pago->value)->toBe('P');
    });
});

describe('InvoiceStatus Enum', function () {
    it('has all statuses', function () {
        expect(InvoiceStatus::cases())->toHaveCount(4);
    });

    it('returns correct badge classes', function () {
        expect(InvoiceStatus::Valid->badgeClass())->toContain('green');
        expect(InvoiceStatus::Canceled->badgeClass())->toContain('red');
        expect(InvoiceStatus::Pending->badgeClass())->toContain('yellow');
    });
});

describe('CancellationMotive Enum', function () {
    it('has all motives', function () {
        expect(CancellationMotive::cases())->toHaveCount(4);
    });

    it('has correct values', function () {
        expect(CancellationMotive::ErroresConRelacion->value)->toBe('01');
        expect(CancellationMotive::ErroresSinRelacion->value)->toBe('02');
        expect(CancellationMotive::NoSeRealizo->value)->toBe('03');
        expect(CancellationMotive::OperacionNominativa->value)->toBe('04');
    });
});
