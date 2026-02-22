<?php

namespace Webkul\Facturapi\Providers;

use Webkul\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Webkul\Facturapi\Models\FacturapiInvoice::class,
        \Webkul\Facturapi\Models\CustomerTaxInfo::class,
    ];
}
