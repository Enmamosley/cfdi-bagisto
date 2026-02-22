<?php

namespace Webkul\Facturapi\Http\Controllers\Shop;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Webkul\Facturapi\Http\Requests\SubmitInvoiceRequest;
use Webkul\Facturapi\Repositories\CustomerTaxInfoRepository;
use Webkul\Facturapi\Repositories\FacturapiInvoiceRepository;
use Webkul\Facturapi\Services\InvoiceService;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Shop\Http\Controllers\Controller;

class InvoiceRequestController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected FacturapiInvoiceRepository $facturapiInvoiceRepository,
        protected CustomerTaxInfoRepository $customerTaxInfoRepository,
        protected OrderRepository $orderRepository,
        protected InvoiceService $invoiceService
    ) {}

    /**
     * Display a listing of customer's CFDI invoices.
     */
    public function index(): View
    {
        $customer = auth()->guard('customer')->user();
        $invoices = $this->facturapiInvoiceRepository
            ->where('customer_id', $customer->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('facturapi::shop.invoices.index', compact('invoices'));
    }

    /**
     * Display the specified invoice.
     */
    public function view(int $id): View
    {
        $customer = auth()->guard('customer')->user();
        $invoice = $this->facturapiInvoiceRepository->findOneWhere([
            'id' => $id,
            'customer_id' => $customer->id,
        ]);

        if (! $invoice) {
            abort(404);
        }

        return view('facturapi::shop.invoices.view', compact('invoice'));
    }

    /**
     * Show the invoice request form.
     */
    public function showRequestForm(int $orderId): View|RedirectResponse
    {
        $customer = auth()->guard('customer')->user();
        $order = $this->orderRepository->findOneWhere([
            'id' => $orderId,
            'customer_id' => $customer->id,
        ]);

        if (! $order) {
            abort(404);
        }

        // Check if invoice already exists - pass to view to show info
        $existingInvoice = $this->facturapiInvoiceRepository->findOneByField('order_id', $orderId);

        // Check if within time limit (only if no existing invoice)
        if (! $existingInvoice) {
            $daysLimit = (int) core()->getConfigData('sales.facturapi.checkout.post_purchase_days_limit') ?: 30;
            $orderDate = $order->created_at->copy();
            $limitDate = $orderDate->addDays($daysLimit);

            if (now()->greaterThan($limitDate)) {
                session()->flash('error', trans('facturapi::app.shop.invoice-request.expired'));

                return redirect()->route('shop.customers.account.orders.view', $orderId);
            }
        }

        $taxInfo = $this->customerTaxInfoRepository->findOneByField('customer_id', $customer->id);

        return view('facturapi::shop.invoices.request', compact('order', 'taxInfo', 'existingInvoice'));
    }

    /**
     * Submit the invoice request.
     */
    public function submitRequest(SubmitInvoiceRequest $request, int $orderId): RedirectResponse
    {
        $customer = auth()->guard('customer')->user();

        $order = $this->orderRepository->findOneWhere([
            'id' => $orderId,
            'customer_id' => $customer->id,
        ]);

        if (! $order) {
            abort(404);
        }

        // Check if already invoiced
        $existingInvoice = $this->facturapiInvoiceRepository->findByOrderId($orderId);
        if ($existingInvoice) {
            session()->flash('warning', trans('facturapi::app.shop.invoice-request.already-invoiced'));

            return redirect()->route('shop.facturapi.account.invoices.view', $existingInvoice->id);
        }

        // Build tax info array
        if (request('use_stored_tax_info')) {
            $storedTaxInfo = $this->customerTaxInfoRepository->findOneByField('customer_id', $customer->id);
            $taxInfo = $storedTaxInfo ? $storedTaxInfo->toArray() : [];
        } else {
            $taxInfo = [
                'tax_id' => strtoupper(request('tax_id')),
                'legal_name' => request('legal_name'),
                'tax_system' => request('tax_system'),
                'zip' => request('zip'),
            ];

            // Optionally save tax info for future use
            if (request('save_tax_info')) {
                $this->customerTaxInfoRepository->updateOrCreate(
                    ['customer_id' => $customer->id],
                    array_merge($taxInfo, ['cfdi_use' => request('cfdi_use')])
                );
            }
        }

        // Override CFDI options from form
        $taxInfo['cfdi_use'] = request('cfdi_use');
        $taxInfo['payment_form'] = request('payment_form');
        $taxInfo['payment_method'] = 'PUE';

        try {
            $invoice = $this->invoiceService->createFromOrder($order, $taxInfo);

            session()->flash('success', trans('facturapi::app.shop.invoice-request.success'));

            return redirect()->route('shop.facturapi.account.invoices.view', $invoice->id);
        } catch (\Exception $e) {
            session()->flash('error', trans('facturapi::app.shop.invoice-request.error').': '.$e->getMessage());

            return redirect()->back()->withInput();
        }
    }

    /**
     * Download invoice file.
     */
    public function download(int $id, string $format): Response
    {
        $customer = auth()->guard('customer')->user();
        $invoice = $this->facturapiInvoiceRepository->findOneWhere([
            'id' => $id,
            'customer_id' => $customer->id,
        ]);

        if (! $invoice) {
            abort(404);
        }

        if (! in_array($format, ['pdf', 'xml'])) {
            abort(400, 'Invalid format');
        }

        try {
            $content = $this->invoiceService->download($invoice, $format);

            $filename = sprintf(
                'CFDI_%s_%s.%s',
                $invoice->series ?? 'WEB',
                $invoice->folio_number ?? $invoice->id,
                $format
            );

            $contentType = $format === 'pdf' ? 'application/pdf' : 'application/xml';

            return response($content)
                ->header('Content-Type', $contentType)
                ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
        } catch (\Exception $e) {
            abort(404, 'File not found');
        }
    }
}
