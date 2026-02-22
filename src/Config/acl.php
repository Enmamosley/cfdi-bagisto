<?php

return [
    /**
     * Facturapi ACL.
     */
    [
        'key' => 'sales.facturapi',
        'name' => 'facturapi::app.admin.acl.cfdi-invoices',
        'route' => 'admin.facturapi.invoices.index',
        'sort' => 7,
    ],
    [
        'key' => 'sales.facturapi.view',
        'name' => 'facturapi::app.admin.acl.view',
        'route' => 'admin.facturapi.invoices.view',
        'sort' => 1,
    ],
    [
        'key' => 'sales.facturapi.create',
        'name' => 'facturapi::app.admin.acl.create',
        'route' => 'admin.facturapi.invoices.create',
        'sort' => 2,
    ],
    [
        'key' => 'sales.facturapi.cancel',
        'name' => 'facturapi::app.admin.acl.cancel',
        'route' => 'admin.facturapi.invoices.cancel',
        'sort' => 3,
    ],
];
