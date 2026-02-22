<?php

namespace Webkul\Facturapi\Enums;

/**
 * Uso del CFDI según catálogo del SAT.
 */
enum CfdiUse: string
{
    case AdquisicionMercancias = 'G01';
    case DevolucionesDescuentos = 'G02';
    case GastosGeneral = 'G03';
    case Construcciones = 'I01';
    case MobiliarioEquipoOficina = 'I02';
    case EquipoTransporte = 'I03';
    case EquipoComputo = 'I04';
    case TroquelesMatrices = 'I05';
    case ComunicacionesTelefonicas = 'I06';
    case ComunicacionesSatelitales = 'I07';
    case OtraMaquinaria = 'I08';
    case HonorariosMedicos = 'D01';
    case GastosMedicosIncapacidad = 'D02';
    case GastosFunerales = 'D03';
    case Donativos = 'D04';
    case InteresesHipotecarios = 'D05';
    case AportacionesSAR = 'D06';
    case SeguroGastosMedicos = 'D07';
    case TransportacionEscolar = 'D08';
    case CuentasAhorro = 'D09';
    case Colegiaturas = 'D10';
    case SinEfectosFiscales = 'S01';
    case Pagos = 'CP01';
    case Nomina = 'CN01';

    /**
     * Get the label for the enum value.
     */
    public function label(): string
    {
        return trans('facturapi::app.enums.cfdi-use.'.$this->value);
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
     * Common CFDI uses for e-commerce.
     *
     * @return array<self>
     */
    public static function commonForEcommerce(): array
    {
        return [
            self::AdquisicionMercancias,
            self::GastosGeneral,
            self::SinEfectosFiscales,
        ];
    }
}
