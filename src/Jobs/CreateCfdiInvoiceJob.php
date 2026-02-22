<?php

namespace Webkul\Facturapi\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Webkul\Facturapi\Models\CustomerTaxInfo;
use Webkul\Facturapi\Services\InvoiceService;
use Webkul\Sales\Models\Invoice;

class CreateCfdiInvoiceJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The number of seconds to wait before retrying.
     *
     * @var int
     */
    public $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Invoice $invoice,
        public CustomerTaxInfo $taxInfo
    ) {
        $this->onQueue('facturapi');
    }

    /**
     * Execute the job.
     */
    public function handle(InvoiceService $invoiceService): void
    {
        try {
            $taxInfoData = [
                'tax_id' => $this->taxInfo->tax_id,
                'legal_name' => $this->taxInfo->legal_name,
                'tax_system' => $this->taxInfo->tax_system,
                'cfdi_use' => $this->taxInfo->cfdi_use,
                'zip' => $this->taxInfo->zip,
                'facturapi_customer_id' => $this->taxInfo->facturapi_customer_id,
            ];

            $invoiceService->createFromBagistoInvoice($this->invoice, $taxInfoData);

            Log::info('CFDI created automatically', [
                'invoice_id' => $this->invoice->id,
                'order_id' => $this->invoice->order_id,
                'customer_id' => $this->invoice->order->customer_id ?? null,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create CFDI automatically', [
                'invoice_id' => $this->invoice->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('CFDI creation job failed permanently', [
            'invoice_id' => $this->invoice->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
