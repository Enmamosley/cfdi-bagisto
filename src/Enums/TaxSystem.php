<?php

namespace Webkul\Facturapi\Enums;

/**
 * Regímenes Fiscales del SAT para México.
 */
enum TaxSystem: string
{
    case GeneralLeyPersonasMorales = '601';
    case PersonasMoralesNoLucrativas = '603';
    case SueldosSalarios = '605';
    case Arrendamiento = '606';
    case DemasIngresos = '608';
    case Consolidacion = '609';
    case ResidentesExtranjero = '610';
    case Dividendos = '611';
    case PersonasFisicasActividadesEmpresariales = '612';
    case Intereses = '614';
    case Premios = '615';
    case SinObligacionesFiscales = '616';
    case CooperativasProduccion = '620';
    case IncorporacionFiscal = '621';
    case ActividadesAgricolas = '622';
    case GruposSociedades = '623';
    case Coordinados = '624';
    case PlataformasTecnologicas = '625';
    case RegimenSimplificadoConfianza = '626';
    case Hidrocarburos = '628';
    case EnajenacionAdquisicion = '607';
    case RegimenesPreferentes = '629';
    case EnajenacionAccionesBolsa = '630';

    /**
     * Get the label for the enum value.
     */
    public function label(): string
    {
        return trans('facturapi::app.enums.tax-system.'.$this->value);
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
     * Common tax systems for individuals.
     *
     * @return array<self>
     */
    public static function forIndividuals(): array
    {
        return [
            self::SueldosSalarios,
            self::Arrendamiento,
            self::PersonasFisicasActividadesEmpresariales,
            self::PlataformasTecnologicas,
            self::RegimenSimplificadoConfianza,
        ];
    }

    /**
     * Common tax systems for companies.
     *
     * @return array<self>
     */
    public static function forCompanies(): array
    {
        return [
            self::GeneralLeyPersonasMorales,
            self::PersonasMoralesNoLucrativas,
        ];
    }
}
