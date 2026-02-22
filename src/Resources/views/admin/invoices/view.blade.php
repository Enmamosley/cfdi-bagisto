<x-admin::layouts>
    <x-slot:title>
        @lang('facturapi::app.admin.invoices.view.title')
    </x-slot>

    <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            @lang('facturapi::app.admin.invoices.view.title') - {{ $invoice->series ? $invoice->series.'-' : '' }}{{ $invoice->folio_number }}
        </p>

        <div class="flex items-center gap-x-2.5">
            <a href="{{ route('admin.facturapi.invoices.index') }}"
                class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800">
                @lang('admin::app.account.edit.back-btn')
            </a>

            @if($invoice->pdf_url)
                <a href="{{ route('admin.facturapi.invoices.download', [$invoice->id, 'pdf']) }}"
                    class="primary-button">
                    @lang('facturapi::app.admin.invoices.view.download-pdf')
                </a>
            @endif

            @if($invoice->xml_url)
                <a href="{{ route('admin.facturapi.invoices.download', [$invoice->id, 'xml']) }}"
                    class="secondary-button">
                    @lang('facturapi::app.admin.invoices.view.download-xml')
                </a>
            @endif
        </div>
    </div>

    <div class="mt-3.5 flex gap-2.5 max-xl:flex-wrap">
        <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
            {{-- Invoice Info Card --}}
            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                    @lang('facturapi::app.admin.invoices.view.invoice-info')
                </p>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-300">UUID</p>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">
                            {{ $invoice->uuid ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Folio</p>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">
                            {{ $invoice->series ? $invoice->series.'-' : '' }}{{ $invoice->folio_number }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            @lang('facturapi::app.admin.invoices.view.type')
                        </p>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">
                            {{ $invoice->type->label() }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            @lang('facturapi::app.admin.invoices.view.status')
                        </p>
                        <span class="label-style {{ $invoice->status->badgeClass() }}">
                            {{ $invoice->status->label() }}
                        </span>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            @lang('facturapi::app.admin.invoices.view.cfdi-use')
                        </p>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">
                            {{ $invoice->cfdi_use?->label() ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            @lang('facturapi::app.admin.invoices.view.payment-form')
                        </p>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">
                            {{ $invoice->payment_form?->label() ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            @lang('facturapi::app.admin.invoices.view.total')
                        </p>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">
                            {{ core()->formatPrice($invoice->total, 'MXN') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            @lang('facturapi::app.admin.invoices.view.created-at')
                        </p>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">
                            {{ $invoice->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Order Info Card --}}
            @if($invoice->order)
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('facturapi::app.admin.invoices.view.order-info')
                    </p>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-300">
                                @lang('facturapi::app.admin.invoices.view.order-id')
                            </p>
                            <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                <a href="{{ route('admin.sales.orders.view', $invoice->order_id) }}" class="text-blue-600 hover:underline">
                                    #{{ $invoice->order->increment_id }}
                                </a>
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-300">
                                @lang('facturapi::app.admin.invoices.view.order-total')
                            </p>
                            <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                {{ core()->formatPrice($invoice->order->grand_total, $invoice->order->order_currency_code) }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Customer Tax Info Card --}}
            @if($invoice->customer?->taxInfo)
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('facturapi::app.admin.invoices.view.customer-info')
                    </p>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-300">RFC</p>
                            <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                {{ $invoice->customer->taxInfo->tax_id }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-300">
                                @lang('facturapi::app.admin.invoices.view.legal-name')
                            </p>
                            <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                {{ $invoice->customer->taxInfo->legal_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-300">
                                @lang('facturapi::app.admin.invoices.view.tax-system')
                            </p>
                            <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                {{ $invoice->customer->taxInfo->tax_system?->label() ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-300">
                                @lang('facturapi::app.admin.invoices.view.zip')
                            </p>
                            <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                {{ $invoice->customer->taxInfo->zip }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar Actions --}}
        <div class="flex w-[360px] max-w-full flex-col gap-2 max-sm:w-full">
            @if($invoice->canBeCanceled())
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('facturapi::app.admin.invoices.view.actions')
                    </p>

                    <form action="{{ route('admin.facturapi.invoices.cancel', $invoice->id) }}" method="POST"
                          onsubmit="return confirm('@lang('facturapi::app.admin.invoices.cancel.confirm')')">
                        @csrf
                        
                        <div class="mb-4">
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('facturapi::app.admin.invoices.cancel.motive')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="select"
                                    name="motive"
                                    rules="required"
                                >
                                    <option value="">@lang('facturapi::app.admin.invoices.cancel.select-motive')</option>
                                    @foreach(\Webkul\Facturapi\Enums\CancellationMotive::cases() as $motive)
                                        <option value="{{ $motive->value }}">{{ $motive->label() }}</option>
                                    @endforeach
                                </x-admin::form.control-group.control>
                            </x-admin::form.control-group>
                        </div>

                        <button type="submit" class="danger-button w-full">
                            @lang('facturapi::app.admin.invoices.cancel.btn')
                        </button>
                    </form>
                </div>
            @endif

            @if($invoice->status->value === 'canceled')
                <div class="box-shadow rounded bg-red-50 p-4 dark:bg-red-900/20">
                    <p class="mb-2 text-base font-semibold text-red-800 dark:text-red-400">
                        @lang('facturapi::app.admin.invoices.view.canceled-info')
                    </p>
                    <p class="text-sm text-red-600 dark:text-red-300">
                        @lang('facturapi::app.admin.invoices.view.canceled-at'): {{ $invoice->canceled_at?->format('d/m/Y H:i') }}
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-admin::layouts>
