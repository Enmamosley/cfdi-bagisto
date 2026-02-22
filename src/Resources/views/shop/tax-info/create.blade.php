<x-shop::layouts.account>
    <x-slot:title>
        @lang('facturapi::app.shop.tax-info.add')
    </x-slot>

    <div class="max-md:hidden">
        <x-shop::layouts.account.navigation />
    </div>

    <div class="mx-4 flex-auto max-md:mx-6 max-sm:mx-4">
        <div class="mb-8 flex items-center max-md:mb-5">
            <a
                class="grid md:hidden"
                href="{{ route('shop.facturapi.account.tax-info.index') }}"
            >
                <span class="icon-arrow-left rtl:icon-arrow-right text-2xl"></span>
            </a>

            <h2 class="text-2xl font-medium max-md:text-xl max-sm:text-base ltr:ml-2.5 md:ltr:ml-0 rtl:mr-2.5 md:rtl:mr-0">
                @lang('facturapi::app.shop.tax-info.add')
            </h2>
        </div>

        <x-shop::form :action="route('shop.facturapi.account.tax-info.store')">
            <!-- RFC -->
            <x-shop::form.control-group>
                <x-shop::form.control-group.label class="required">
                    RFC
                </x-shop::form.control-group.label>

                <x-shop::form.control-group.control
                    type="text"
                    name="tax_id"
                    rules="required|min:12|max:13"
                    :value="old('tax_id')"
                    :label="'RFC'"
                    :placeholder="trans('facturapi::app.shop.tax-info.rfc-placeholder')"
                />

                <x-shop::form.control-group.error control-name="tax_id" />

                <p class="mt-1 text-xs text-zinc-500">
                    @lang('facturapi::app.shop.tax-info.rfc-help')
                </p>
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
                    :value="old('legal_name')"
                    :label="trans('facturapi::app.shop.tax-info.legal-name')"
                    :placeholder="trans('facturapi::app.shop.tax-info.legal-name-placeholder')"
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
                    :value="old('tax_system')"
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

            <!-- Uso de CFDI -->
            <x-shop::form.control-group>
                <x-shop::form.control-group.label class="required">
                    @lang('facturapi::app.shop.tax-info.cfdi-use')
                </x-shop::form.control-group.label>

                <x-shop::form.control-group.control
                    type="select"
                    name="cfdi_use"
                    rules="required"
                    :value="old('cfdi_use', 'G03')"
                    :label="trans('facturapi::app.shop.tax-info.cfdi-use')"
                >
                    @foreach(\Webkul\Facturapi\Enums\CfdiUse::cases() as $use)
                        <option value="{{ $use->value }}">
                            {{ $use->value }} - {{ $use->label() }}
                        </option>
                    @endforeach
                </x-shop::form.control-group.control>

                <x-shop::form.control-group.error control-name="cfdi_use" />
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
                    :value="old('zip')"
                    :label="trans('facturapi::app.shop.tax-info.zip')"
                    :placeholder="trans('facturapi::app.shop.tax-info.zip-placeholder')"
                />

                <x-shop::form.control-group.error control-name="zip" />

                <p class="mt-1 text-xs text-zinc-500">
                    @lang('facturapi::app.shop.tax-info.zip-help')
                </p>
            </x-shop::form.control-group>

            <div class="mt-8 flex gap-4">
                <button
                    type="submit"
                    class="primary-button px-11 py-3"
                >
                    @lang('facturapi::app.shop.tax-info.save')
                </button>

                <a
                    href="{{ route('shop.facturapi.account.tax-info.index') }}"
                    class="secondary-button border-zinc-200 px-11 py-3"
                >
                    @lang('facturapi::app.shop.tax-info.cancel')
                </a>
            </div>
        </x-shop::form>
    </div>
</x-shop::layouts.account>
