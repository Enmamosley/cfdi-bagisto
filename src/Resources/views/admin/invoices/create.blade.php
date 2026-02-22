<x-admin::layouts>
    <x-slot:title>
        @lang('facturapi::app.admin.invoices.create.title')
    </x-slot>

    <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            @lang('facturapi::app.admin.invoices.create.title') - @lang('facturapi::app.admin.invoices.create.order') #{{ $order->increment_id }}
        </p>

        <a href="{{ route('admin.sales.orders.view', $order->id) }}"
            class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800">
            @lang('admin::app.account.edit.back-btn')
        </a>
    </div>

    <form action="{{ route('admin.facturapi.invoices.store', $order->id) }}" method="POST" class="mt-3.5">
        @csrf

        <div class="flex gap-2.5 max-xl:flex-wrap">
            <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
                {{-- Invoice Details --}}
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('facturapi::app.admin.invoices.create.invoice-details')
                    </p>

                    <div class="grid grid-cols-2 gap-4">
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('facturapi::app.admin.invoices.create.cfdi-use')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="cfdi_use"
                                rules="required"
                                :value="old('cfdi_use', 'G03')"
                            >
                                @foreach(\Webkul\Facturapi\Enums\CfdiUse::cases() as $use)
                                    <option value="{{ $use->value }}">{{ $use->value }} - {{ $use->label() }}</option>
                                @endforeach
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="cfdi_use" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('facturapi::app.admin.invoices.create.payment-form')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="payment_form"
                                rules="required"
                                :value="old('payment_form')"
                            >
                                @foreach(\Webkul\Facturapi\Enums\PaymentForm::cases() as $form)
                                    <option value="{{ $form->value }}">{{ $form->value }} - {{ $form->label() }}</option>
                                @endforeach
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="payment_form" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('facturapi::app.admin.invoices.create.payment-method')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="payment_method"
                                rules="required"
                                :value="old('payment_method', 'PUE')"
                            >
                                @foreach(\Webkul\Facturapi\Enums\PaymentMethod::cases() as $method)
                                    <option value="{{ $method->value }}">{{ $method->value }} - {{ $method->label() }}</option>
                                @endforeach
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="payment_method" />
                        </x-admin::form.control-group>
                    </div>
                </div>

                {{-- Customer Tax Info --}}
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('facturapi::app.admin.invoices.create.customer-tax-info')
                    </p>

                    @php
                        $taxInfo = $order->customer?->taxInfo;
                    @endphp

                    @if($taxInfo)
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-300">RFC</p>
                                <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                    {{ $taxInfo->tax_id }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-300">
                                    @lang('facturapi::app.admin.invoices.create.legal-name')
                                </p>
                                <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                    {{ $taxInfo->legal_name }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-300">
                                    @lang('facturapi::app.admin.invoices.create.tax-system')
                                </p>
                                <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                    {{ $taxInfo->tax_system?->label() ?? '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-300">
                                    @lang('facturapi::app.admin.invoices.create.zip')
                                </p>
                                <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                    {{ $taxInfo->zip }}
                                </p>
                            </div>
                        </div>

                        <input type="hidden" name="use_stored_tax_info" value="1">
                    @else
                        <div class="rounded bg-yellow-50 p-4 dark:bg-yellow-900/20">
                            <p class="text-sm text-yellow-800 dark:text-yellow-400">
                                @lang('facturapi::app.admin.invoices.create.no-tax-info')
                            </p>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-4">
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    RFC
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="tax_id"
                                    rules="required|min:12|max:13"
                                    :placeholder="trans('facturapi::app.admin.invoices.create.rfc-placeholder')"
                                />

                                <x-admin::form.control-group.error control-name="tax_id" />
                            </x-admin::form.control-group>

                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('facturapi::app.admin.invoices.create.legal-name')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="legal_name"
                                    rules="required"
                                />

                                <x-admin::form.control-group.error control-name="legal_name" />
                            </x-admin::form.control-group>

                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('facturapi::app.admin.invoices.create.tax-system')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="select"
                                    name="tax_system"
                                    rules="required"
                                >
                                    <option value="">@lang('facturapi::app.admin.invoices.create.select-tax-system')</option>
                                    @foreach(\Webkul\Facturapi\Enums\TaxSystem::cases() as $system)
                                        <option value="{{ $system->value }}">{{ $system->value }} - {{ $system->label() }}</option>
                                    @endforeach
                                </x-admin::form.control-group.control>

                                <x-admin::form.control-group.error control-name="tax_system" />
                            </x-admin::form.control-group>

                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('facturapi::app.admin.invoices.create.zip')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="zip"
                                    rules="required|digits:5"
                                    :placeholder="trans('facturapi::app.admin.invoices.create.zip-placeholder')"
                                />

                                <x-admin::form.control-group.error control-name="zip" />
                            </x-admin::form.control-group>
                        </div>
                    @endif
                </div>

                {{-- Order Items --}}
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('facturapi::app.admin.invoices.create.order-items')
                    </p>

                    <table class="w-full">
                        <thead>
                            <tr class="border-b text-left">
                                <th class="py-2 text-sm font-medium text-gray-600 dark:text-gray-300">
                                    @lang('facturapi::app.admin.invoices.create.product')
                                </th>
                                <th class="py-2 text-sm font-medium text-gray-600 dark:text-gray-300">SKU</th>
                                <th class="py-2 text-right text-sm font-medium text-gray-600 dark:text-gray-300">
                                    @lang('facturapi::app.admin.invoices.create.qty')
                                </th>
                                <th class="py-2 text-right text-sm font-medium text-gray-600 dark:text-gray-300">
                                    @lang('facturapi::app.admin.invoices.create.price')
                                </th>
                                <th class="py-2 text-right text-sm font-medium text-gray-600 dark:text-gray-300">
                                    @lang('facturapi::app.admin.invoices.create.subtotal')
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr class="border-b">
                                    <td class="py-2 text-sm text-gray-800 dark:text-white">{{ $item->name }}</td>
                                    <td class="py-2 text-sm text-gray-600 dark:text-gray-300">{{ $item->sku }}</td>
                                    <td class="py-2 text-right text-sm text-gray-800 dark:text-white">{{ (int) $item->qty_ordered }}</td>
                                    <td class="py-2 text-right text-sm text-gray-800 dark:text-white">
                                        {{ core()->formatPrice($item->price, $order->order_currency_code) }}
                                    </td>
                                    <td class="py-2 text-right text-sm font-semibold text-gray-800 dark:text-white">
                                        {{ core()->formatPrice($item->total, $order->order_currency_code) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="py-2 text-right text-sm font-medium text-gray-600 dark:text-gray-300">
                                    Subtotal:
                                </td>
                                <td class="py-2 text-right text-sm font-semibold text-gray-800 dark:text-white">
                                    {{ core()->formatPrice($order->sub_total, $order->order_currency_code) }}
                                </td>
                            </tr>
                            @if($order->shipping_amount > 0)
                                <tr>
                                    <td colspan="4" class="py-2 text-right text-sm font-medium text-gray-600 dark:text-gray-300">
                                        @lang('facturapi::app.admin.invoices.create.shipping'):
                                    </td>
                                    <td class="py-2 text-right text-sm font-semibold text-gray-800 dark:text-white">
                                        {{ core()->formatPrice($order->shipping_amount, $order->order_currency_code) }}
                                    </td>
                                </tr>
                            @endif
                            @if($order->tax_amount > 0)
                                <tr>
                                    <td colspan="4" class="py-2 text-right text-sm font-medium text-gray-600 dark:text-gray-300">
                                        @lang('facturapi::app.admin.invoices.create.tax'):
                                    </td>
                                    <td class="py-2 text-right text-sm font-semibold text-gray-800 dark:text-white">
                                        {{ core()->formatPrice($order->tax_amount, $order->order_currency_code) }}
                                    </td>
                                </tr>
                            @endif
                            @if($order->discount_amount > 0)
                                <tr>
                                    <td colspan="4" class="py-2 text-right text-sm font-medium text-gray-600 dark:text-gray-300">
                                        @lang('facturapi::app.admin.invoices.create.discount'):
                                    </td>
                                    <td class="py-2 text-right text-sm text-green-600 dark:text-green-400">
                                        -{{ core()->formatPrice($order->discount_amount, $order->order_currency_code) }}
                                    </td>
                                </tr>
                            @endif
                            <tr class="border-t-2">
                                <td colspan="4" class="py-2 text-right text-base font-bold text-gray-800 dark:text-white">
                                    Total:
                                </td>
                                <td class="py-2 text-right text-base font-bold text-gray-800 dark:text-white">
                                    {{ core()->formatPrice($order->grand_total, $order->order_currency_code) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="flex w-[360px] max-w-full flex-col gap-2 max-sm:w-full">
                <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                    <button type="submit" class="primary-button w-full">
                        @lang('facturapi::app.admin.invoices.create.generate-cfdi')
                    </button>
                </div>

                <div class="box-shadow rounded bg-blue-50 p-4 dark:bg-blue-900/20">
                    <p class="text-sm text-blue-800 dark:text-blue-400">
                        <strong>@lang('facturapi::app.admin.invoices.create.note'):</strong>
                        @lang('facturapi::app.admin.invoices.create.note-text')
                    </p>
                </div>
            </div>
        </div>
    </form>
</x-admin::layouts>
