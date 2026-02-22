<x-shop::layouts.account>
    <x-slot:title>
        @lang('facturapi::app.shop.invoices.request-title')
    </x-slot>

    <div class="max-md:hidden">
        <x-shop::layouts.account.navigation />
    </div>

    <div class="mx-4 flex-auto max-md:mx-6 max-sm:mx-4">
        <div class="mb-8 flex items-center max-md:mb-5">
            <a
                class="grid md:hidden"
                href="{{ route('shop.customers.account.orders.view', $order->id) }}"
            >
                <span class="icon-arrow-left rtl:icon-arrow-right text-2xl"></span>
            </a>

            <h2 class="text-2xl font-medium max-md:text-xl max-sm:text-base ltr:ml-2.5 md:ltr:ml-0 rtl:mr-2.5 md:rtl:mr-0">
                @lang('facturapi::app.shop.invoices.request-title') - @lang('facturapi::app.shop.invoices.order') #{{ $order->increment_id }}
            </h2>
        </div>

        @if($existingInvoice)
            <div class="rounded-lg bg-green-50 border border-green-200 p-6">
                <p class="font-medium text-green-700">
                    @lang('facturapi::app.shop.invoices.already-invoiced')
                </p>
                <p class="mt-2 text-sm text-green-600">
                    @lang('facturapi::app.shop.invoices.folio'): {{ $existingInvoice->series ? $existingInvoice->series.'-' : '' }}{{ $existingInvoice->folio_number }}
                </p>
                <div class="mt-4">
                    <a
                        href="{{ route('shop.facturapi.account.invoices.view', $existingInvoice->id) }}"
                        class="primary-button px-5 py-2.5"
                    >
                        @lang('facturapi::app.shop.invoices.view')
                    </a>
                </div>
            </div>
        @else
            <x-shop::form :action="route('shop.facturapi.invoice-request.store', $order->id)">
                {{-- Tax Info Section --}}
                <div class="mb-6 rounded-lg border border-zinc-200 p-6">
                    <h3 class="mb-4 text-lg font-semibold">
                        @lang('facturapi::app.shop.invoices.tax-info')
                    </h3>

                    @if($taxInfo)
                        <div class="mb-4 grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-zinc-500">RFC</p>
                                <p class="font-medium">{{ $taxInfo->tax_id }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-zinc-500">@lang('facturapi::app.shop.tax-info.legal-name')</p>
                                <p class="font-medium">{{ $taxInfo->legal_name }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-zinc-500">@lang('facturapi::app.shop.tax-info.tax-system')</p>
                                <p class="font-medium">{{ $taxInfo->tax_system }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-zinc-500">@lang('facturapi::app.shop.tax-info.zip')</p>
                                <p class="font-medium">{{ $taxInfo->zip }}</p>
                            </div>
                        </div>

                        <a
                            href="{{ route('shop.facturapi.account.tax-info.edit') }}"
                            class="text-sm text-blue-600 hover:underline"
                        >
                            @lang('facturapi::app.shop.invoices.edit-tax-info')
                        </a>

                        <input type="hidden" name="use_stored_tax_info" value="1">
                    @else
                        <div class="mb-4 rounded-lg border border-yellow-200 bg-yellow-50 p-4">
                            <p class="text-yellow-700">
                                @lang('facturapi::app.shop.invoices.no-tax-info')
                            </p>
                        </div>

                        <!-- RFC -->
                        <x-shop::form.control-group>
                            <x-shop::form.control-group.label class="required">
                                RFC
                            </x-shop::form.control-group.label>

                            <x-shop::form.control-group.control
                                type="text"
                                name="tax_id"
                                rules="required|min:12|max:13"
                                :label="'RFC'"
                            />

                            <x-shop::form.control-group.error control-name="tax_id" />
                        </x-shop::form.control-group>

                        <!-- Razón Social -->
                        <x-shop::form.control-group>
                            <x-shop::form.control-group.label class="required">
                                @lang('facturapi::app.shop.tax-info.legal-name')
                            </x-shop::form.control-group.label>

                            <x-shop::form.control-group.control
                                type="text"
                                name="legal_name"
                                rules="required"
                                :label="trans('facturapi::app.shop.tax-info.legal-name')"
                            />

                            <x-shop::form.control-group.error control-name="legal_name" />
                        </x-shop::form.control-group>

                        <!-- Régimen Fiscal -->
                        <x-shop::form.control-group>
                            <x-shop::form.control-group.label class="required">
                                @lang('facturapi::app.shop.tax-info.tax-system')
                            </x-shop::form.control-group.label>

                            <x-shop::form.control-group.control
                                type="select"
                                name="tax_system"
                                rules="required"
                                :label="trans('facturapi::app.shop.tax-info.tax-system')"
                            >
                                <option value="">
                                    @lang('facturapi::app.shop.tax-info.select-tax-system')
                                </option>

                                @foreach(\Webkul\Facturapi\Enums\TaxSystem::cases() as $system)
                                    <option value="{{ $system->value }}">
                                        {{ $system->value }} - {{ $system->label() }}
                                    </option>
                                @endforeach
                            </x-shop::form.control-group.control>

                            <x-shop::form.control-group.error control-name="tax_system" />
                        </x-shop::form.control-group>

                        <!-- Código Postal -->
                        <x-shop::form.control-group>
                            <x-shop::form.control-group.label class="required">
                                @lang('facturapi::app.shop.tax-info.zip')
                            </x-shop::form.control-group.label>

                            <x-shop::form.control-group.control
                                type="text"
                                name="zip"
                                rules="required|digits:5"
                                :label="trans('facturapi::app.shop.tax-info.zip')"
                            />

                            <x-shop::form.control-group.error control-name="zip" />
                        </x-shop::form.control-group>

                        <label class="mt-4 flex items-center">
                            <input type="checkbox" name="save_tax_info" value="1" class="rounded border-zinc-300">
                            <span class="ml-2 text-sm text-zinc-600">
                                @lang('facturapi::app.shop.invoices.save-tax-info')
                            </span>
                        </label>
                    @endif
                </div>

                {{-- CFDI Options --}}
                <div class="mb-6 rounded-lg border border-zinc-200 p-6">
                    <h3 class="mb-4 text-lg font-semibold">
                        @lang('facturapi::app.shop.invoices.cfdi-options')
                    </h3>

                    <!-- Uso de CFDI -->
                    <x-shop::form.control-group>
                        <x-shop::form.control-group.label class="required">
                            @lang('facturapi::app.shop.invoices.cfdi-use')
                        </x-shop::form.control-group.label>

                        <x-shop::form.control-group.control
                            type="select"
                            name="cfdi_use"
                            rules="required"
                            :value="$taxInfo?->cfdi_use ?? 'G03'"
                            :label="trans('facturapi::app.shop.invoices.cfdi-use')"
                        >
                            @foreach(\Webkul\Facturapi\Enums\CfdiUse::cases() as $use)
                                <option value="{{ $use->value }}">
                                    {{ $use->value }} - {{ $use->label() }}
                                </option>
                            @endforeach
                        </x-shop::form.control-group.control>

                        <x-shop::form.control-group.error control-name="cfdi_use" />
                    </x-shop::form.control-group>

                    <!-- Forma de Pago -->
                    <x-shop::form.control-group>
                        <x-shop::form.control-group.label class="required">
                            @lang('facturapi::app.shop.invoices.payment-form')
                        </x-shop::form.control-group.label>

                        <x-shop::form.control-group.control
                            type="select"
                            name="payment_form"
                            rules="required"
                            :label="trans('facturapi::app.shop.invoices.payment-form')"
                        >
                            @foreach(\Webkul\Facturapi\Enums\PaymentForm::cases() as $form)
                                <option value="{{ $form->value }}">
                                    {{ $form->value }} - {{ $form->label() }}
                                </option>
                            @endforeach
                        </x-shop::form.control-group.control>

                        <x-shop::form.control-group.error control-name="payment_form" />
                    </x-shop::form.control-group>
                </div>

                {{-- Order Summary --}}
                <div class="mb-6 rounded-lg border border-zinc-200 p-6">
                    <h3 class="mb-4 text-lg font-semibold">
                        @lang('facturapi::app.shop.invoices.order-summary')
                    </h3>

                    <div class="space-y-2">
                        @foreach($order->items as $item)
                            <div class="flex justify-between border-b border-zinc-100 py-2">
                                <span>{{ $item->name }} x {{ (int) $item->qty_ordered }}</span>
                                <span class="font-medium">{{ core()->formatPrice($item->total, $order->order_currency_code) }}</span>
                            </div>
                        @endforeach

                        @if($order->shipping_amount > 0)
                            <div class="flex justify-between py-2">
                                <span class="text-zinc-500">@lang('facturapi::app.shop.invoices.shipping')</span>
                                <span>{{ core()->formatPrice($order->shipping_amount, $order->order_currency_code) }}</span>
                            </div>
                        @endif

                        @if($order->tax_amount > 0)
                            <div class="flex justify-between py-2">
                                <span class="text-zinc-500">IVA</span>
                                <span>{{ core()->formatPrice($order->tax_amount, $order->order_currency_code) }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between border-t-2 border-zinc-200 py-3 text-lg font-semibold">
                            <span>Total</span>
                            <span>{{ core()->formatPrice($order->grand_total, $order->order_currency_code) }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-4">
                    <button
                        type="submit"
                        class="primary-button px-11 py-3"
                    >
                        @lang('facturapi::app.shop.invoices.generate')
                    </button>

                    <a
                        href="{{ route('shop.customers.account.orders.view', $order->id) }}"
                        class="secondary-button border-zinc-200 px-11 py-3"
                    >
                        @lang('facturapi::app.shop.invoices.cancel')
                    </a>
                </div>
            </x-shop::form>
        @endif
    </div>
</x-shop::layouts.account>
