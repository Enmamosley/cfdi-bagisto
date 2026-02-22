<?php

namespace Webkul\Facturapi\Listeners;

use Illuminate\Support\Facades\Log;
use Webkul\Facturapi\Jobs\CreateCfdiInvoiceJob;
use Webkul\Facturapi\Repositories\CustomerTaxInfoRepository;
use Webkul\Facturapi\Repositories\FacturapiInvoiceRepository;
use Webkul\Sales\Models\Invoice;

class InvoiceCreatedListener
{
    /**
     * Create a new listener instance.
     */
    public function __construct(
        protected FacturapiInvoiceRepository $facturapiInvoiceRepository,
        protected CustomerTaxInfoRepository $taxInfoRepository
    ) {}

    /**
     * Handle the event.
     */
    public function handle(Invoice $invoice): void
    {
        if (! $this->isEnabled()) {
            return;
        }

        $autoInvoiceSetting = core()->getConfigData('sales.facturapi.general.auto_invoice');

        if ($autoInvoiceSetting !== 'on_invoice') {
            return;
        }

        $order = $invoice->order;

        if (! $order || ! $order->customer_id) {
            Log::info('Facturapi: Skipping auto-invoice - guest order or no customer', [
                'invoice_id' => $invoice->id,
            ]);

            return;
        }

        $existingCfdi = $this->facturapiInvoiceRepository->findByInvoiceId($invoice->id);

        if ($existingCfdi) {
            Log::info('Facturapi: Skipping auto-invoice - CFDI already exists', [
                'invoice_id' => $invoice->id,
                'cfdi_id' => $existingCfdi->id,
            ]);

            return;
        }

        $taxInfo = $this->taxInfoRepository->findByCustomerId($order->customer_id);

        if (! $taxInfo) {
            Log::info('Facturapi: Skipping auto-invoice - customer has no tax info', [
                'invoice_id' => $invoice->id,
                'customer_id' => $order->customer_id,
            ]);

            return;
        }

        try {
            CreateCfdiInvoiceJob::dispatch($invoice, $taxInfo);

            Log::info('Facturapi: CFDI creation job dispatched', [
                'invoice_id' => $invoice->id,
                'customer_id' => $order->customer_id,
            ]);
        } catch (\Exception $e) {
            Log::error('Facturapi: Error dispatching CFDI creation job', [
                'invoice_id' => $invoice->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Check if Facturapi module is enabled.
     */
    protected function isEnabled(): bool
    {
        return (bool) core()->getConfigData('sales.facturapi.general.enabled');
    }
}
