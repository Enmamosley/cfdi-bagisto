<?php

namespace Webkul\Facturapi\Listeners;

use Illuminate\Support\Facades\Log;
use Webkul\Facturapi\Jobs\CreateCfdiFromOrderJob;
use Webkul\Facturapi\Repositories\CustomerTaxInfoRepository;
use Webkul\Facturapi\Repositories\FacturapiInvoiceRepository;
use Webkul\Sales\Models\Order;

class OrderCreatedListener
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
    public function handle(Order $order): void
    {
        if (! $this->isEnabled()) {
            return;
        }

        $autoInvoiceSetting = core()->getConfigData('sales.facturapi.general.auto_invoice');

        if ($autoInvoiceSetting !== 'on_order') {
            return;
        }

        if (! $order->customer_id) {
            Log::info('Facturapi: Skipping auto-invoice - guest order', [
                'order_id' => $order->id,
            ]);

            return;
        }

        $existingCfdi = $this->facturapiInvoiceRepository->findByOrderId($order->id);

        if ($existingCfdi) {
            Log::info('Facturapi: Skipping auto-invoice - CFDI already exists for order', [
                'order_id' => $order->id,
                'cfdi_id' => $existingCfdi->id,
            ]);

            return;
        }

        $taxInfo = $this->taxInfoRepository->findByCustomerId($order->customer_id);

        if (! $taxInfo) {
            Log::info('Facturapi: Skipping auto-invoice - customer has no tax info', [
                'order_id' => $order->id,
                'customer_id' => $order->customer_id,
            ]);

            return;
        }

        try {
            CreateCfdiFromOrderJob::dispatch($order, $taxInfo);

            Log::info('Facturapi: CFDI creation job dispatched for order', [
                'order_id' => $order->id,
                'customer_id' => $order->customer_id,
            ]);
        } catch (\Exception $e) {
            Log::error('Facturapi: Error dispatching CFDI creation job for order', [
                'order_id' => $order->id,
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
