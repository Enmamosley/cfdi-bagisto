<x-shop::layouts.account>
    <x-slot:title>
        @lang('facturapi::app.shop.tax-info.title')
    </x-slot>

    @if ((core()->getConfigData('general.general.breadcrumbs.shop')))
        @section('breadcrumbs')
            <x-shop::breadcrumbs name="tax-info" />
        @endSection
    @endif

    <div class="max-md:hidden">
        <x-shop::layouts.account.navigation />
    </div>

    <div class="flex-auto mx-4 max-md:mx-6 max-sm:mx-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a class="grid md:hidden" href="{{ route('shop.customers.account.index') }}">
                    <span class="text-2xl icon-arrow-left rtl:icon-arrow-right"></span>
                </a>

                <h2 class="text-2xl font-medium max-md:text-xl max-sm:text-base ltr:ml-2.5 md:ltr:ml-0 rtl:mr-2.5 md:rtl:mr-0">
                    @lang('facturapi::app.shop.tax-info.title')
                </h2>
            </div>

            @if(!$taxInfo)
                <a href="{{ route('shop.facturapi.account.tax-info.create') }}"
                   class="primary-button px-5 py-3 font-normal max-md:rounded-lg max-md:py-2 max-sm:py-1.5 max-sm:text-sm">
                    @lang('facturapi::app.shop.tax-info.add')
                </a>
            @else
                <a href="{{ route('shop.facturapi.account.tax-info.edit') }}"
                   class="secondary-button border-zinc-200 px-5 py-3 font-normal max-md:rounded-lg max-md:py-2 max-sm:py-1.5 max-sm:text-sm">
                    @lang('facturapi::app.shop.tax-info.edit')
                </a>
            @endif
        </div>

        @if($taxInfo)
            <div class="grid grid-cols-1 mt-8 gap-y-6 max-md:mt-5 max-sm:gap-y-4">
                <div class="grid w-full grid-cols-[2fr_3fr] border-b border-zinc-200 px-8 py-3 max-md:px-0">
                    <p class="text-sm font-medium">RFC</p>
                    <p class="text-sm font-medium text-zinc-500">{{ $taxInfo->tax_id }}</p>
                </div>

                <div class="grid w-full grid-cols-[2fr_3fr] border-b border-zinc-200 px-8 py-3 max-md:px-0">
                    <p class="text-sm font-medium">@lang('facturapi::app.shop.tax-info.legal-name')</p>
                    <p class="text-sm font-medium text-zinc-500">{{ $taxInfo->legal_name }}</p>
                </div>

                <div class="grid w-full grid-cols-[2fr_3fr] border-b border-zinc-200 px-8 py-3 max-md:px-0">
                    <p class="text-sm font-medium">@lang('facturapi::app.shop.tax-info.tax-system')</p>
                    <p class="text-sm font-medium text-zinc-500">{{ $taxInfo->tax_system?->label() }}</p>
                </div>

                <div class="grid w-full grid-cols-[2fr_3fr] border-b border-zinc-200 px-8 py-3 max-md:px-0">
                    <p class="text-sm font-medium">@lang('facturapi::app.shop.tax-info.cfdi-use')</p>
                    <p class="text-sm font-medium text-zinc-500">{{ $taxInfo->cfdi_use }} - {{ \Webkul\Facturapi\Enums\CfdiUse::tryFrom($taxInfo->cfdi_use)?->label() }}</p>
                </div>

                <div class="grid w-full grid-cols-[2fr_3fr] border-b border-zinc-200 px-8 py-3 max-md:px-0">
                    <p class="text-sm font-medium">@lang('facturapi::app.shop.tax-info.zip')</p>
                    <p class="text-sm font-medium text-zinc-500">{{ $taxInfo->zip }}</p>
                </div>

                @if($taxInfo->is_validated)
                    <div class="grid w-full grid-cols-[2fr_3fr] border-b border-zinc-200 px-8 py-3 max-md:px-0">
                        <p class="text-sm font-medium">@lang('facturapi::app.shop.tax-info.status')</p>
                        <p class="text-sm font-medium text-green-600">
                            <span class="icon-check"></span> @lang('facturapi::app.shop.tax-info.validated')
                        </p>
                    </div>
                @endif
            </div>

            <div class="mt-8">
                <form action="{{ route('shop.facturapi.account.tax-info.destroy') }}" method="POST"
                      onsubmit="return confirm('@lang('facturapi::app.shop.tax-info.delete-confirm')')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                        @lang('facturapi::app.shop.tax-info.delete')
                    </button>
                </form>
            </div>
        @else
            <div class="mt-8 grid place-items-center rounded-lg border border-zinc-200 p-8">
                <div class="flex flex-col items-center gap-4">
                    <span class="text-6xl icon-location"></span>
                    <p class="text-xl font-medium">@lang('facturapi::app.shop.tax-info.empty-title')</p>
                    <p class="text-zinc-500">@lang('facturapi::app.shop.tax-info.empty-description')</p>
                    <a href="{{ route('shop.facturapi.account.tax-info.create') }}"
                       class="primary-button px-5 py-3">
                        @lang('facturapi::app.shop.tax-info.add')
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-shop::layouts.account>
