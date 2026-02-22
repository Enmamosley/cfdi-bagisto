<?php

namespace Webkul\Facturapi\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'checkout.order.save.after' => [
            \Webkul\Facturapi\Listeners\OrderCreatedListener::class,
        ],

        'sales.invoice.save.after' => [
            \Webkul\Facturapi\Listeners\InvoiceCreatedListener::class,
        ],
    ];
}
