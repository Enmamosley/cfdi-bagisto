<?php

namespace Webkul\Facturapi\Tests;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Orchestra\Testbench\TestCase as Orchestra;
use Webkul\Facturapi\Providers\FacturapiServiceProvider;

class TestCase extends Orchestra
{
    use DatabaseTransactions;

    protected function getPackageProviders($app): array
    {
        return [
            FacturapiServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('facturapi.test_mode', true);
        $app['config']->set('facturapi.test_api_key', 'sk_test_fake_key');
    }
}
