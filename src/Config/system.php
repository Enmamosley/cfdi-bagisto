<?php

return [
    /**
     * Facturapi — sidebar item under Sales.
     */
    [
        'key' => 'sales.facturapi',
        'name' => 'facturapi::app.admin.system.title',
        'info' => 'facturapi::app.admin.system.info',
        'icon' => 'settings/settings.svg',
        'sort' => 5,
    ],

    /**
     * General Settings (level 3 — accordion with fields).
     */
    [
        'key' => 'sales.facturapi.general',
        'name' => 'facturapi::app.admin.system.settings.general.title',
        'info' => 'facturapi::app.admin.system.settings.general.info',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'enabled',
                'title' => 'facturapi::app.admin.system.settings.general.enabled',
                'type' => 'boolean',
                'default' => false,
                'channel_based' => true,
            ],
            [
                'name' => 'environment',
                'title' => 'facturapi::app.admin.system.settings.general.environment',
                'type' => 'select',
                'default' => 'test',
                'options' => [
                    [
                        'title' => 'facturapi::app.admin.system.settings.general.environment-test',
                        'value' => 'test',
                    ],
                    [
                        'title' => 'facturapi::app.admin.system.settings.general.environment-live',
                        'value' => 'live',
                    ],
                ],
                'channel_based' => true,
            ],
            [
                'name' => 'auto_invoice',
                'title' => 'facturapi::app.admin.system.settings.general.auto-invoice',
                'type' => 'select',
                'default' => 'disabled',
                'options' => [
                    [
                        'title' => 'facturapi::app.admin.system.settings.general.auto-invoice-disabled',
                        'value' => 'disabled',
                    ],
                    [
                        'title' => 'facturapi::app.admin.system.settings.general.auto-invoice-on-order',
                        'value' => 'on_order',
                    ],
                    [
                        'title' => 'facturapi::app.admin.system.settings.general.auto-invoice-on-invoice',
                        'value' => 'on_invoice',
                    ],
                    [
                        'title' => 'facturapi::app.admin.system.settings.general.auto-invoice-on-payment',
                        'value' => 'on_payment',
                    ],
                ],
                'channel_based' => true,
            ],
        ],
    ],

    /**
     * API Keys (level 3).
     */
    [
        'key' => 'sales.facturapi.api_keys',
        'name' => 'facturapi::app.admin.system.credentials.api-keys.title',
        'info' => 'facturapi::app.admin.system.credentials.api-keys.info',
        'sort' => 2,
        'fields' => [
            [
                'name' => 'test_api_key',
                'title' => 'facturapi::app.admin.system.credentials.api-keys.test-api-key',
                'type' => 'password',
                'info' => 'facturapi::app.admin.system.credentials.api-keys.test-api-key-info',
                'channel_based' => true,
            ],
            [
                'name' => 'live_api_key',
                'title' => 'facturapi::app.admin.system.credentials.api-keys.live-api-key',
                'type' => 'password',
                'info' => 'facturapi::app.admin.system.credentials.api-keys.live-api-key-info',
                'channel_based' => true,
            ],
        ],
    ],

    /**
     * Product Defaults (level 3).
     */
    [
        'key' => 'sales.facturapi.product_defaults',
        'name' => 'facturapi::app.admin.system.defaults.product.title',
        'info' => 'facturapi::app.admin.system.defaults.product.info',
        'sort' => 3,
        'fields' => [
            [
                'name' => 'default_product_key',
                'title' => 'facturapi::app.admin.system.defaults.product.default-product-key',
                'type' => 'text',
                'default' => '01010101',
                'info' => 'facturapi::app.admin.system.defaults.product.default-product-key-info',
                'channel_based' => true,
            ],
            [
                'name' => 'default_unit_key',
                'title' => 'facturapi::app.admin.system.defaults.product.default-unit-key',
                'type' => 'text',
                'default' => 'H87',
                'info' => 'facturapi::app.admin.system.defaults.product.default-unit-key-info',
                'channel_based' => true,
            ],
            [
                'name' => 'default_unit_name',
                'title' => 'facturapi::app.admin.system.defaults.product.default-unit-name',
                'type' => 'text',
                'default' => 'Pieza',
                'channel_based' => true,
            ],
        ],
    ],

    /**
     * Shop / Checkout Settings (level 3).
     */
    [
        'key' => 'sales.facturapi.checkout',
        'name' => 'facturapi::app.admin.system.shop.checkout.title',
        'info' => 'facturapi::app.admin.system.shop.checkout.info',
        'sort' => 4,
        'fields' => [
            [
                'name' => 'require_tax_info',
                'title' => 'facturapi::app.admin.system.shop.checkout.require-tax-info',
                'type' => 'boolean',
                'default' => false,
                'info' => 'facturapi::app.admin.system.shop.checkout.require-tax-info-info',
                'channel_based' => true,
            ],
            [
                'name' => 'allow_post_purchase_invoice',
                'title' => 'facturapi::app.admin.system.shop.checkout.allow-post-purchase',
                'type' => 'boolean',
                'default' => true,
                'info' => 'facturapi::app.admin.system.shop.checkout.allow-post-purchase-info',
                'channel_based' => true,
            ],
            [
                'name' => 'post_purchase_days_limit',
                'title' => 'facturapi::app.admin.system.shop.checkout.days-limit',
                'type' => 'text',
                'default' => '30',
                'info' => 'facturapi::app.admin.system.shop.checkout.days-limit-info',
                'validation' => 'numeric|min:1|max:365',
                'channel_based' => true,
            ],
        ],
    ],
];
