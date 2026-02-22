<?php

namespace Webkul\Facturapi\Enums;

/**
 * Formas de Pago según catálogo del SAT.
 */
enum PaymentForm: string
{
    case Efectivo = '01';
    case ChequeNominativo = '02';
    case TransferenciaElectronica = '03';
    case TarjetaCredito = '04';
    case MonederoElectronico = '05';
    case DineroElectronico = '06';
    case ValesDespensa = '08';
    case DacionPago = '12';
    case Subrogacion = '13';
    case Consignacion = '14';
    case Condonacion = '15';
    case Compensacion = '17';
    case Novacion = '23';
    case Confusion = '24';
    case RemisionDeuda = '25';
    case Prescripcion = '26';
    case SatisfaccionAcreedor = '27';
    case TarjetaDebito = '28';
    case TarjetaServicios = '29';
    case AplicacionAnticipos = '30';
    case IntermediarioPagos = '31';
    case PorDefinir = '99';

    /**
     * Get the label for the enum value.
     */
    public function label(): string
    {
        return trans('facturapi::app.enums.payment-form.'.$this->value);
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
     * Map Bagisto payment method to SAT payment form.
     */
    public static function fromBagistoMethod(string $method): self
    {
        return match ($method) {
            'cashondelivery' => self::Efectivo,
            'moneytransfer' => self::TransferenciaElectronica,
            'paypal_standard', 'paypal_smart_button' => self::IntermediarioPagos,
            'stripe' => self::TarjetaCredito,
            'mercadopago' => self::IntermediarioPagos,
            default => self::PorDefinir,
        };
    }
}
