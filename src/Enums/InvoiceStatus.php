<?php

namespace Webkul\Facturapi\Enums;

/**
 * Estado de la Factura CFDI.
 */
enum InvoiceStatus: string
{
    case Pending = 'pending';
    case Valid = 'valid';
    case Canceled = 'canceled';
    case Draft = 'draft';

    /**
     * Get the label for the enum value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendiente',
            self::Valid => 'Válida',
            self::Canceled => 'Cancelada',
            self::Draft => 'Borrador',
        };
    }

    /**
     * Get CSS class for badge styling.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'badge-warning',
            self::Valid => 'badge-success',
            self::Canceled => 'badge-danger',
            self::Draft => 'badge-secondary',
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
