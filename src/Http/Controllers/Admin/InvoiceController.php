<?php

namespace Webkul\Facturapi\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Facturapi\Repositories\CustomerTaxInfoRepository;
use Webkul\Facturapi\Repositories\FacturapiInvoiceRepository;
use Webkul\Facturapi\Services\InvoiceService;
use Webkul\Sales\Repositories\OrderRepository;

class InvoiceController extends Controller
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
     * Display a listing of CFDI invoices.
     */
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            return app(\Webkul\Facturapi\DataGrids\FacturapiInvoiceDataGrid::class)->toJson();
        }

        return view('facturapi::admin.invoices.index');
    }

    /**
     * Show the form for creating a new CFDI invoice.
     */
    public function create(int $orderId): View|RedirectResponse
    {
        $order = $this->orderRepository->findOrFail($orderId);

        // Check if already invoiced
        $existingInvoice = $this->facturapiInvoiceRepository->findByOrderId($orderId);
        if ($existingInvoice) {
            session()->flash('warning', trans('facturapi::app.admin.invoices.create.already-exists'));

            return redirect()->route('admin.facturapi.invoices.view', $existingInvoice->id);
        }

        return view('facturapi::admin.invoices.create', compact('order'));
    }

    /**
     * Store a newly created CFDI invoice.
     */
    public function store(int $orderId): RedirectResponse
    {
        $this->validate(request(), [
            'cfdi_use' => 'required|string|max:5',
            'payment_form' => 'required|string|max:2',
            'payment_method' => 'required|string|max:3',
            'tax_id' => 'required_without:use_stored_tax_info|string|max:13',
            'legal_name' => 'required_without:use_stored_tax_info|string|max:255',
            'tax_system' => 'required_without:use_stored_tax_info|string|max:3',
            'zip' => 'required_without:use_stored_tax_info|string|max:5',
        ]);

        $order = $this->orderRepository->findOrFail($orderId);

        // Build tax info array
        if (request('use_stored_tax_info') && $order->customer_id) {
            $storedTaxInfo = $this->customerTaxInfoRepository->findByCustomerId($order->customer_id);
            $taxInfo = $storedTaxInfo ? $storedTaxInfo->toArray() : [];
        } else {
            $taxInfo = [
                'tax_id' => strtoupper(request('tax_id')),
                'legal_name' => request('legal_name'),
                'tax_system' => request('tax_system'),
                'zip' => request('zip'),
            ];
        }

        // Override CFDI options from form
        $taxInfo['cfdi_use'] = request('cfdi_use');
        $taxInfo['payment_form'] = request('payment_form');
        $taxInfo['payment_method'] = request('payment_method');

        try {
            $invoice = $this->invoiceService->createFromOrder($order, $taxInfo);

            session()->flash('success', trans('facturapi::app.admin.invoices.create.success'));

            return redirect()->route('admin.facturapi.invoices.view', $invoice->id);
        } catch (\Exception $e) {
            session()->flash('error', trans('facturapi::app.admin.invoices.create.error').': '.$e->getMessage());

            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified CFDI invoice.
     */
    public function view(int $id): View
    {
        $invoice = $this->facturapiInvoiceRepository->findOrFail($id);

        return view('facturapi::admin.invoices.view', compact('invoice'));
    }

    /**
     * Cancel the specified CFDI invoice.
     */
    public function cancel(int $id): RedirectResponse
    {
        $this->validate(request(), [
            'motive' => 'required|string|in:01,02,03,04',
        ]);

        $invoice = $this->facturapiInvoiceRepository->findOrFail($id);

        try {
            $this->invoiceService->cancel($invoice, request('motive'));

            session()->flash('success', trans('facturapi::app.admin.invoices.cancel.success'));
        } catch (\Exception $e) {
            session()->flash('error', trans('facturapi::app.admin.invoices.cancel.error').': '.$e->getMessage());
        }

        return redirect()->route('admin.facturapi.invoices.view', $id);
    }

    /**
     * Download invoice file (PDF or XML).
     */
    public function download(int $id, string $format): Response
    {
        $invoice = $this->facturapiInvoiceRepository->findOrFail($id);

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
