<?php

namespace Webkul\Facturapi\Enums;

/**
 * Método de Pago según catálogo del SAT.
 */
enum PaymentMethod: string
{
    case PagoUnaExhibicion = 'PUE';
    case PagoParcialidadesDiferido = 'PPD';

    /**
     * Get the label for the enum value.
     */
    public function label(): string
    {
        return trans('facturapi::app.enums.payment-method.'.$this->value);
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
