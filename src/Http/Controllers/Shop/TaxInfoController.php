<?php

namespace Webkul\Facturapi\Http\Controllers\Shop;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Webkul\Facturapi\Http\Requests\StoreTaxInfoRequest;
use Webkul\Facturapi\Repositories\CustomerTaxInfoRepository;
use Webkul\Shop\Http\Controllers\Controller;

class TaxInfoController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected CustomerTaxInfoRepository $customerTaxInfoRepository
    ) {}

    /**
     * Display customer's tax info.
     */
    public function index(): View
    {
        $customer = auth()->guard('customer')->user();
        $taxInfo = $this->customerTaxInfoRepository->findOneByField('customer_id', $customer->id);

        return view('facturapi::shop.tax-info.index', compact('taxInfo'));
    }

    /**
     * Show the form for creating tax info.
     */
    public function create(): View
    {
        return view('facturapi::shop.tax-info.create');
    }

    /**
     * Store newly created tax info.
     */
    public function store(StoreTaxInfoRequest $request): RedirectResponse
    {
        $customer = auth()->guard('customer')->user();

        $this->customerTaxInfoRepository->create([
            'customer_id' => $customer->id,
            'tax_id' => $request->tax_id,
            'legal_name' => $request->legal_name,
            'tax_system' => $request->tax_system,
            'zip' => $request->zip,
            'cfdi_use' => $request->cfdi_use,
        ]);

        session()->flash('success', trans('facturapi::app.shop.account.tax-info.success-create'));

        return redirect()->route('shop.facturapi.account.tax-info.index');
    }

    /**
     * Show the form for editing tax info.
     */
    public function edit(): View|RedirectResponse
    {
        $customer = auth()->guard('customer')->user();
        $taxInfo = $this->customerTaxInfoRepository->findOneByField('customer_id', $customer->id);

        if (! $taxInfo) {
            return redirect()->route('shop.facturapi.account.tax-info.create');
        }

        return view('facturapi::shop.tax-info.edit', compact('taxInfo'));
    }

    /**
     * Update the specified tax info.
     */
    public function update(StoreTaxInfoRequest $request): RedirectResponse
    {
        $customer = auth()->guard('customer')->user();
        $taxInfo = $this->customerTaxInfoRepository->findOneByField('customer_id', $customer->id);

        if ($taxInfo) {
            $this->customerTaxInfoRepository->update([
                'tax_id' => $request->tax_id,
                'legal_name' => $request->legal_name,
                'tax_system' => $request->tax_system,
                'zip' => $request->zip,
                'cfdi_use' => $request->cfdi_use,
            ], $taxInfo->id);
        }

        session()->flash('success', trans('facturapi::app.shop.account.tax-info.success-update'));

        return redirect()->route('shop.facturapi.account.tax-info.index');
    }

    /**
     * Remove the specified tax info.
     */
    public function destroy(): RedirectResponse
    {
        $customer = auth()->guard('customer')->user();
        $taxInfo = $this->customerTaxInfoRepository->findOneByField('customer_id', $customer->id);

        if ($taxInfo) {
            $this->customerTaxInfoRepository->delete($taxInfo->id);
        }

        session()->flash('success', trans('facturapi::app.shop.account.tax-info.success-delete'));

        return redirect()->route('shop.facturapi.account.tax-info.index');
    }
}
