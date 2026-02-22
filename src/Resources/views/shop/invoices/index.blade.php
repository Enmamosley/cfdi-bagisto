<x-shop::layouts.account>
    <x-slot:title>
        @lang('facturapi::app.shop.invoices.title')
    </x-slot>

    @if ((core()->getConfigData('general.general.breadcrumbs.shop')))
        @section('breadcrumbs')
            <x-shop::breadcrumbs name="invoices" />
        @endSection
    @endif

    <div class="max-md:hidden">
        <x-shop::layouts.account.navigation />
    </div>

    <div class="flex-auto mx-4 max-md:mx-6 max-sm:mx-4">
        <div class="flex items-center">
            <a class="grid md:hidden" href="{{ route('shop.customers.account.index') }}">
                <span class="text-2xl icon-arrow-left rtl:icon-arrow-right"></span>
            </a>

            <h2 class="text-2xl font-medium max-md:text-xl max-sm:text-base ltr:ml-2.5 md:ltr:ml-0 rtl:mr-2.5 md:rtl:mr-0">
                @lang('facturapi::app.shop.invoices.title')
            </h2>
        </div>

        @if($invoices->count())
            <div class="mt-8 overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-zinc-200">
                            <th class="py-4 px-2 text-sm font-semibold">@lang('facturapi::app.shop.invoices.folio')</th>
                            <th class="py-4 px-2 text-sm font-semibold">@lang('facturapi::app.shop.invoices.order')</th>
                            <th class="py-4 px-2 text-sm font-semibold">@lang('facturapi::app.shop.invoices.date')</th>
                            <th class="py-4 px-2 text-sm font-semibold text-right">@lang('facturapi::app.shop.invoices.total')</th>
                            <th class="py-4 px-2 text-sm font-semibold">@lang('facturapi::app.shop.invoices.status')</th>
                            <th class="py-4 px-2 text-sm font-semibold text-right">@lang('facturapi::app.shop.invoices.actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                            <tr class="border-b border-zinc-200 hover:bg-zinc-50">
                                <td class="py-4 px-2 text-sm">
                                    {{ $invoice->series ? $invoice->series.'-' : '' }}{{ $invoice->folio_number }}
                                </td>
                                <td class="py-4 px-2 text-sm">
                                    @if($invoice->order)
                                        <a href="{{ route('shop.customers.account.orders.view', $invoice->order_id) }}"
                                           class="text-blue-600 hover:underline">
                                            #{{ $invoice->order->increment_id }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-4 px-2 text-sm text-zinc-500">
                                    {{ $invoice->created_at->format('d/m/Y') }}
                                </td>
                                <td class="py-4 px-2 text-sm text-right font-medium">
                                    {{ core()->formatPrice($invoice->total, 'MXN') }}
                                </td>
                                <td class="py-4 px-2">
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
                                </td>
                                <td class="py-4 px-2 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('shop.facturapi.account.invoices.view', $invoice->id) }}"
                                           class="text-zinc-500 hover:text-zinc-700" title="@lang('facturapi::app.shop.invoices.view')">
                                            <span class="icon-eye text-xl"></span>
                                        </a>
                                        @if($invoice->pdf_url)
                                            <a href="{{ route('shop.facturapi.account.invoices.download', [$invoice->id, 'pdf']) }}"
                                               class="text-zinc-500 hover:text-zinc-700" title="PDF">
                                                <span class="icon-download text-xl"></span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $invoices->links() }}
            </div>
        @else
            <div class="mt-8 grid place-items-center rounded-lg border border-zinc-200 p-8">
                <div class="flex flex-col items-center gap-4">
                    <span class="text-6xl icon-orders"></span>
                    <p class="text-xl font-medium">@lang('facturapi::app.shop.invoices.empty-title')</p>
                    <p class="text-zinc-500">@lang('facturapi::app.shop.invoices.empty-description')</p>
                </div>
            </div>
        @endif
    </div>
</x-shop::layouts.account>
