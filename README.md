# Facturapi - CFDI 4.0 Electronic Invoicing for Bagisto

Mexican electronic invoicing (CFDI 4.0) module for [Bagisto](https://bagisto.com) e-commerce platform, powered by [Facturapi](https://facturapi.io).

## Features

- **CFDI 4.0 compliant** — Generates valid XML invoices stamped by the SAT
- **Admin panel** — Manage invoices, view/download PDF & XML, cancel CFDIs
- **Customer self-service** — Customers can register tax info and request invoices from their account
- **Per-product SAT keys** — Configure `sat_product_key` and `sat_unit_key` per product, with global defaults
- **Automatic invoicing** — Optionally generate CFDIs on order creation, invoice creation, or payment
- **Post-purchase requests** — Allow customers to request invoices within a configurable time window
- **Test & Live environments** — Switch between Facturapi sandbox and production
- **Bilingual** — Full English and Spanish translations

## Requirements

- PHP 8.2+
- Bagisto 2.x
- A [Facturapi](https://facturapi.io) account (free sandbox available)

## Installation

### 1. Install via Composer

```bash
composer require webkul/facturapi
```

### 2. Run migrations

```bash
php artisan migrate
```

This creates:
- `facturapi_invoices` table
- `customer_tax_info` table
- SAT product attributes (`sat_product_key`, `sat_unit_key`) on all product families

### 3. Clear caches

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### 4. Configure API keys

Go to **Admin → Configuration → Sales → Facturapi** and enter your Facturapi API keys.

- **Test Key**: Starts with `sk_test_...` (from Facturapi dashboard)
- **Live Key**: Starts with `sk_live_...` (for production)

## Configuration

All settings are available in the admin panel under **Configuration → Sales → Facturapi**:

| Section | Settings |
|---------|----------|
| **General** | Enable/disable module, environment (test/live), automatic invoicing mode |
| **API Keys** | Test and live Facturapi secret keys |
| **Product Defaults** | Default SAT product key, unit key, unit name, invoice series |
| **Checkout** | Require tax info at checkout, allow post-purchase requests, days limit |

### Per-Product SAT Keys

Each product has a **"Facturación (SAT)"** section in the admin product editor where you can set:

- **Clave de Producto SAT** (`sat_product_key`) — e.g., `43211500` for clothing
- **Clave de Unidad SAT** (`sat_unit_key`) — e.g., `H87` for piece

If not set, the global defaults from Configuration are used.

## Usage

### Admin

- **Sales → CFDI Invoices** — List, view, download (PDF/XML), and cancel invoices
- **Create invoices** from any order detail page
- **Test connection** from the configuration page

### Customer Account

- **My Account → Tax Info** — Customers register their RFC, legal name, tax system, and zip code
- **My Account → CFDI Invoices** — View and download their invoices
- **Order Detail → Request Invoice** — Request a CFDI for a specific order

### Automatic Invoicing

Configure in **Configuration → Facturapi → General → Automatic Invoicing**:

| Mode | Behavior |
|------|----------|
| Disabled | Manual only — admin creates invoices |
| On order creation | CFDI generated when order is placed (requires customer tax info) |
| On invoice creation | CFDI generated when Bagisto internal invoice is created |

## API

The module registers a singleton `FacturapiClient` that can be used directly:

```php
use Webkul\Facturapi\Services\FacturapiClient;

$client = app(FacturapiClient::class);

// Create a customer
$customer = $client->createCustomer([...]);

// Create an invoice
$invoice = $client->createInvoice([...]);

// Search SAT catalog
$products = $client->searchProductKeys('ropa');
$units = $client->searchUnitKeys('pieza');

// Validate RFC
$result = $client->validateRfc('XAXX010101000');
```

## Events

The module listens to:

| Event | Action |
|-------|--------|
| `sales.invoice.save.after` | Auto-generates CFDI if mode is "on invoice creation" |
| `checkout.order.save.after` | Auto-generates CFDI if mode is "on order creation" |

## Uninstallation

```bash
php artisan migrate:rollback --path=packages/Webkul/Facturapi/src/Database/Migrations
composer remove webkul/facturapi
```

## License

[MIT](LICENSE)
