<x-admin::layouts>
    <x-slot:title>
        @lang('facturapi::app.admin.invoices.index.title')
    </x-slot>

    <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            @lang('facturapi::app.admin.invoices.index.title')
        </p>
    </div>

    <x-admin::datagrid :src="route('admin.facturapi.invoices.index')" />
</x-admin::layouts>
