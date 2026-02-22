<?php

namespace Webkul\Facturapi\Enums;

/**
 * Motivos de Cancelación según catálogo del SAT.
 */
enum CancellationMotive: string
{
    case ConRelacion = '01';
    case SinRelacion = '02';
    case NoSeLlevoOperacion = '03';
    case OperacionFacturaGlobal = '04';

    /**
     * Get the label for the enum value.
     */
    public function label(): string
    {
        return match ($this) {
            self::ConRelacion => 'Comprobante emitido con errores con relación',
            self::SinRelacion => 'Comprobante emitido con errores sin relación',
            self::NoSeLlevoOperacion => 'No se llevó a cabo la operación',
            self::OperacionFacturaGlobal => 'Operación nominativa relacionada en factura global',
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

    /**
     * Check if this motive requires a related document.
     */
    public function requiresRelatedDocument(): bool
    {
        return $this === self::ConRelacion;
    }
}
