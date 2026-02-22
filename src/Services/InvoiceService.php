<?php

namespace Webkul\Facturapi\Services;

use Illuminate\Support\Facades\Log;
use Webkul\Facturapi\Enums\InvoiceStatus;
use Webkul\Facturapi\Enums\PaymentForm;
use Webkul\Facturapi\Models\FacturapiInvoice;
use Webkul\Facturapi\Repositories\CustomerTaxInfoRepository;
use Webkul\Facturapi\Repositories\FacturapiInvoiceRepository;
use Webkul\Sales\Models\Invoice;
use Webkul\Sales\Models\Order;

class InvoiceService
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected FacturapiClient $client,
        protected FacturapiInvoiceRepository $invoiceRepository,
        protected CustomerTaxInfoRepository $taxInfoRepository
    ) {}

    /**
     * Create a CFDI from a Bagisto order.
     */
    public function createFromOrder(Order $order, array $taxInfoData): FacturapiInvoice
    {
        $payload = $this->buildInvoicePayload($order, $taxInfoData);

        $response = $this->client->createInvoice($payload);

        return $this->storeInvoice($order, $response, $taxInfoData);
    }

    /**
     * Create a CFDI from a Bagisto internal invoice.
     */
    public function createFromBagistoInvoice(Invoice $invoice): ?FacturapiInvoice
    {
        $order = $invoice->order;
        $customer = $order->customer;

        if (! $customer) {
            Log::info('Facturapi: Skipping CFDI - Guest order', ['order_id' => $order->id]);

            return null;
        }

        $taxInfo = $this->taxInfoRepository->findByCustomerId($customer->id);

        if (! $taxInfo) {
            Log::info('Facturapi: Skipping CFDI - No tax info for customer', [
                'order_id' => $order->id,
                'customer_id' => $customer->id,
            ]);

            return null;
        }

        return $this->createFromOrder($order, $taxInfo->toArray());
    }

    /**
     * Cancel a CFDI.
     */
    public function cancel(FacturapiInvoice $invoice, string $motive): bool
    {
        if (! $invoice->canBeCanceled()) {
            throw new \Exception('Esta factura no puede ser cancelada');
        }

        $response = $this->client->cancelInvoice($invoice->facturapi_id, $motive);

        $this->invoiceRepository->update([
            'status' => InvoiceStatus::Canceled,
            'cancellation_status' => $response['cancellation_status'] ?? 'requested',
            'canceled_at' => now(),
        ], $invoice->id);

        return true;
    }

    /**
     * Download invoice file.
     */
    public function download(FacturapiInvoice $invoice, string $format = 'pdf'): string
    {
        return $this->client->downloadInvoice($invoice->facturapi_id, $format);
    }

    /**
     * Build the invoice payload for Facturapi.
     *
     * @return array<string, mixed>
     */
    protected function buildInvoicePayload(Order $order, array $taxInfo): array
    {
        return [
            'type' => 'I', // Ingreso
            'customer' => [
                'legal_name' => $taxInfo['legal_name'],
                'tax_id' => strtoupper($taxInfo['tax_id']),
                'tax_system' => $taxInfo['tax_system'],
                'email' => $order->customer_email,
                'address' => [
                    'zip' => $taxInfo['zip'],
                ],
            ],
            'items' => $this->buildLineItems($order),
            'payment_form' => $taxInfo['payment_form'] ?? $this->mapPaymentForm($order),
            'payment_method' => $taxInfo['payment_method'] ?? 'PUE',
            'use' => $taxInfo['cfdi_use'] ?? 'G01',
            'series' => $this->getSeries(),
            'external_id' => (string) $order->id,
            'folio_number' => $this->getNextFolioNumber(),
        ];
    }

    /**
     * Build line items from order.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function buildLineItems(Order $order): array
    {
        $items = [];

        foreach ($order->items as $item) {
            $items[] = [
                'quantity' => $item->qty_ordered,
                'product' => [
                    'description' => $item->name,
                    'product_key' => $this->getProductKey($item),
                    'unit_key' => $this->getUnitKey($item),
                    'unit_name' => $this->getUnitName(),
                    'price' => (float) $item->price,
                    'sku' => $item->sku,
                ],
            ];
        }

        // Add shipping as a line item if applicable
        if ($order->shipping_amount > 0) {
            $items[] = [
                'quantity' => 1,
                'product' => [
                    'description' => 'Envío - '.$order->shipping_title,
                    'product_key' => '78102200', // Servicios de envío
                    'unit_key' => 'E48', // Servicio
                    'unit_name' => 'Servicio',
                    'price' => (float) $order->shipping_amount,
                ],
            ];
        }

        return $items;
    }

    /**
     * Map Bagisto payment method to Facturapi payment form.
     */
    protected function mapPaymentForm(Order $order): string
    {
        $method = $order->payment?->method ?? 'unknown';

        return PaymentForm::fromBagistoMethod($method)->value;
    }

    /**
     * Get the SAT product key for an item.
     */
    protected function getProductKey($item): string
    {
        if ($item->product && $item->product->sat_product_key) {
            return $item->product->sat_product_key;
        }

        return core()->getConfigData('sales.facturapi.product_defaults.default_product_key') ?? '01010101';
    }

    /**
     * Get the SAT unit key for an item.
     */
    protected function getUnitKey($item): string
    {
        if ($item->product && $item->product->sat_unit_key) {
            return $item->product->sat_unit_key;
        }

        return core()->getConfigData('sales.facturapi.product_defaults.default_unit_key') ?? 'H87';
    }

    /**
     * Get the unit name.
     */
    protected function getUnitName(): string
    {
        return core()->getConfigData('sales.facturapi.product_defaults.default_unit_name') ?? 'Pieza';
    }

    /**
     * Get invoice series.
     */
    protected function getSeries(): ?string
    {
        return core()->getConfigData('sales.facturapi.product_defaults.default_series') ?? 'WEB';
    }

    /**
     * Get the next folio number for invoices.
     */
    protected function getNextFolioNumber(): int
    {
        $series = $this->getSeries();
        $lastInvoice = $this->invoiceRepository->getLastBySeries($series);

        return $lastInvoice ? ($lastInvoice->folio_number + 1) : 1;
    }

    /**
     * Store the invoice in our database.
     */
    protected function storeInvoice(Order $order, array $response, array $taxInfo): FacturapiInvoice
    {
        return $this->invoiceRepository->create([
            'order_id' => $order->id,
            'invoice_id' => $order->invoices->first()?->id,
            'customer_id' => $order->customer_id,
            'facturapi_id' => $response['id'],
            'uuid' => $response['uuid'] ?? null,
            'series' => $response['series'] ?? null,
            'folio_number' => $response['folio_number'] ?? null,
            'type' => $response['type'] ?? 'I',
            'status' => $response['status'] ?? 'valid',
            'total' => $response['total'] ?? $order->grand_total,
            'cfdi_use' => $taxInfo['cfdi_use'] ?? 'G01',
            'payment_form' => $response['payment_form'] ?? null,
            'payment_method' => $response['payment_method'] ?? 'PUE',
            'raw_response' => $response,
        ]);
    }
}
