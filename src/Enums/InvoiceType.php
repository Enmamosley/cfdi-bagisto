<?php

namespace Webkul\Facturapi\Enums;

/**
 * Tipo de Comprobante CFDI.
 */
enum InvoiceType: string
{
    case Ingreso = 'I';
    case Egreso = 'E';
    case Pago = 'P';
    case Traslado = 'T';
    case Nomina = 'N';

    /**
     * Get the label for the enum value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Ingreso => 'Ingreso',
            self::Egreso => 'Egreso (Nota de crédito)',
            self::Pago => 'Comprobante de Pago',
            self::Traslado => 'Traslado',
            self::Nomina => 'Nómina',
        };
    }

    /**
     * Get all options for select fields.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
