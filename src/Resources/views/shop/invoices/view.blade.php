<x-shop::layouts.account>
    <x-slot:title>
        @lang('facturapi::app.shop.invoices.view-title') {{ $invoice->series ? $invoice->series.'-' : '' }}{{ $invoice->folio_number }}
    </x-slot>

    <div class="max-md:hidden">
        <x-shop::layouts.account.navigation />
    </div>

    <div class="flex-auto mx-4 max-md:mx-6 max-sm:mx-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a class="grid" href="{{ route('shop.facturapi.account.invoices.index') }}">
                    <span class="text-2xl icon-arrow-left rtl:icon-arrow-right"></span>
                </a>

                <h2 class="text-2xl font-medium max-md:text-xl max-sm:text-base ltr:ml-2.5 rtl:mr-2.5">
                    @lang('facturapi::app.shop.invoices.view-title') {{ $invoice->series ? $invoice->series.'-' : '' }}{{ $invoice->folio_number }}
                </h2>
            </div>

            <div class="flex gap-2">
                @if($invoice->pdf_url)
                    <a href="{{ route('shop.facturapi.account.invoices.download', [$invoice->id, 'pdf']) }}"
                       class="primary-button px-5 py-3 font-normal max-md:py-2 max-sm:py-1.5 max-sm:text-sm">
                        <span class="icon-download"></span>
                        PDF
                    </a>
                @endif
                @if($invoice->xml_url)
                    <a href="{{ route('shop.facturapi.account.invoices.download', [$invoice->id, 'xml']) }}"
                       class="secondary-button border-zinc-200 px-5 py-3 font-normal max-md:py-2 max-sm:py-1.5 max-sm:text-sm">
                        <span class="icon-download"></span>
                        XML
                    </a>
                @endif
            </div>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2">
            {{-- Invoice Info --}}
            <div class="rounded-lg border border-zinc-200 p-6">
                <h3 class="text-lg font-semibold mb-4">@lang('facturapi::app.shop.invoices.invoice-info')</h3>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-zinc-500">UUID:</span>
                        <span class="font-mono text-sm">{{ $invoice->uuid ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">@lang('facturapi::app.shop.invoices.folio'):</span>
                        <span>{{ $invoice->series ? $invoice->series.'-' : '' }}{{ $invoice->folio_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">@lang('facturapi::app.shop.invoices.date'):</span>
                        <span>{{ $invoice->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">@lang('facturapi::app.shop.invoices.type'):</span>
                        <span>{{ $invoice->type->label() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-zinc-500">@lang('facturapi::app.shop.invoices.status'):</span>
                        @php
                            $statusClasses = [
                                'valid' => 'bg-green-100 text-green-700',
                                'canceled' => 'bg-red-100 text-red-700',
                                'pending' => 'bg-yellow-100 text-yellow-700',
                            ];
                            $class = $statusClasses[$invoice->status->value] ?? 'bg-zinc-100 text-zinc-700';
                        @endphp
                        <span class="px-2 py-1 rounded text-xs font-medium {{ $class }}">
                            {{ $invoice->status->label() }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Fiscal Info --}}
            <div class="rounded-lg border border-zinc-200 p-6">
                <h3 class="text-lg font-semibold mb-4">@lang('facturapi::app.shop.invoices.fiscal-info')</h3>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-zinc-500">@lang('facturapi::app.shop.invoices.cfdi-use'):</span>
                        <span>{{ $invoice->cfdi_use }} - {{ \Webkul\Facturapi\Enums\CfdiUse::tryFrom($invoice->cfdi_use)?->label() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">@lang('facturapi::app.shop.invoices.payment-form'):</span>
                        <span>{{ $invoice->payment_form }} - {{ \Webkul\Facturapi\Enums\PaymentForm::tryFrom($invoice->payment_form)?->label() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">@lang('facturapi::app.shop.invoices.payment-method'):</span>
                        <span>{{ $invoice->payment_method }} - {{ \Webkul\Facturapi\Enums\PaymentMethod::tryFrom($invoice->payment_method)?->label() }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Order Reference --}}
        @if($invoice->order)
            <div class="mt-6 rounded-lg border border-zinc-200 p-6">
                <h3 class="text-lg font-semibold mb-4">@lang('facturapi::app.shop.invoices.order-info')</h3>
                
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-zinc-500">@lang('facturapi::app.shop.invoices.order')</p>
                        <p class="text-lg font-medium">#{{ $invoice->order->increment_id }}</p>
                    </div>
                    <a href="{{ route('shop.customers.account.orders.view', $invoice->order_id) }}"
                       class="secondary-button border-zinc-200 px-5 py-2.5">
                        @lang('facturapi::app.shop.invoices.view-order')
                    </a>
                </div>
            </div>
        @endif

        {{-- Total --}}
        <div class="mt-6 rounded-lg bg-zinc-100 p-6">
            <div class="flex items-center justify-between">
                <span class="text-lg font-semibold">@lang('facturapi::app.shop.invoices.total')</span>
                <span class="text-2xl font-bold">{{ core()->formatPrice($invoice->total, 'MXN') }}</span>
            </div>
        </div>

        @if($invoice->status->value === 'canceled')
            <div class="mt-6 rounded-lg bg-red-50 border border-red-200 p-4">
                <p class="text-red-700 font-medium">@lang('facturapi::app.shop.invoices.canceled-notice')</p>
                @if($invoice->canceled_at)
                    <p class="text-red-600 text-sm mt-1">
                        @lang('facturapi::app.shop.invoices.canceled-at'): {{ $invoice->canceled_at->format('d/m/Y H:i') }}
                    </p>
                @endif
            </div>
        @endif
    </div>
</x-shop::layouts.account>
