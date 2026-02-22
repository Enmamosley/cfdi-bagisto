# Plan de Implementación: Módulo Facturapi para Bagisto

## Resumen Ejecutivo

Desarrollo de un módulo de facturación electrónica mexicana (CFDI 4.0) para Bagisto, integrando la API de Facturapi para emitir, cancelar y gestionar comprobantes fiscales digitales.

---

## Fase 0: Preparación y Análisis (1-2 días)

### 0.1 Requisitos Previos
- [ ] Crear cuenta en Facturapi (https://www.facturapi.io)
- [ ] Obtener API Keys de prueba (Test) y producción (Live)
- [ ] Recopilar datos fiscales del emisor:
  - RFC
  - Razón Social
  - Régimen Fiscal
  - Domicilio Fiscal (código postal)
  - Certificado de Sello Digital (.cer y .key)
  - Contraseña del certificado

### 0.2 Análisis de Integración con Bagisto
- [ ] Revisar el flujo de órdenes en `Webkul\Sales`
- [ ] Identificar eventos para disparar facturación:
  - `sales.order.place.after`
  - `sales.invoice.save.after`
  - `checkout.order.save.after`
- [ ] Mapear productos de Bagisto → productos Facturapi (claves SAT)

---

## Fase 1: Estructura del Módulo (1 día)

### 1.1 Crear Estructura Base del Paquete

```
packages/Webkul/Facturapi/
├── src/
│   ├── Config/
│   │   ├── acl.php
│   │   ├── menu.php
│   │   └── system.php
│   ├── Console/
│   │   └── Commands/
│   │       └── SyncProductKeysCommand.php
│   ├── Database/
│   │   └── Migrations/
│   │       ├── 2026_02_20_000001_create_facturapi_invoices_table.php
│   │       ├── 2026_02_20_000002_create_customer_tax_info_table.php
│   │       └── 2026_02_20_000003_add_product_key_to_products_table.php
│   ├── Enums/
│   │   ├── PaymentForm.php
│   │   ├── PaymentMethod.php
│   │   ├── TaxSystem.php
│   │   └── CfdiUse.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── ConfigurationController.php
│   │   │   │   ├── InvoiceController.php
│   │   │   │   └── ProductKeyController.php
│   │   │   └── Shop/
│   │   │       ├── InvoiceRequestController.php
│   │   │       └── TaxInfoController.php
│   │   ├── Middleware/
│   │   │   └── FacturapiEnabled.php
│   │   └── Requests/
│   │       ├── TaxInfoRequest.php
│   │       └── InvoiceCreateRequest.php
│   ├── Listeners/
│   │   ├── OrderPlacedListener.php
│   │   └── InvoiceCreatedListener.php
│   ├── Models/
│   │   ├── FacturapiInvoice.php
│   │   └── CustomerTaxInfo.php
│   ├── Providers/
│   │   ├── EventServiceProvider.php
│   │   ├── FacturapiServiceProvider.php
│   │   └── ModuleServiceProvider.php
│   ├── Repositories/
│   │   ├── FacturapiInvoiceRepository.php
│   │   └── CustomerTaxInfoRepository.php
│   ├── Resources/
│   │   ├── lang/
│   │   │   ├── en/
│   │   │   │   └── app.php
│   │   │   └── es/
│   │   │       └── app.php
│   │   └── views/
│   │       ├── admin/
│   │       │   ├── invoices/
│   │       │   └── products/
│   │       └── shop/
│   │           ├── checkout/
│   │           └── customers/
│   ├── Routes/
│   │   ├── admin-routes.php
│   │   └── shop-routes.php
│   └── Services/
│       ├── FacturapiClient.php
│       ├── InvoiceService.php
│       └── CustomerService.php
├── composer.json
└── README.md
```

### 1.2 Archivos de Configuración Inicial

**composer.json**
```json
{
    "name": "webkul/facturapi",
    "description": "Módulo de Facturación Electrónica Mexicana (CFDI 4.0) para Bagisto",
    "type": "library",
    "license": "MIT",
    "require": {
        "php": "^8.2",
        "guzzlehttp/guzzle": "^7.0"
    },
    "autoload": {
        "psr-4": {
            "Webkul\\Facturapi\\": "src/"
        }
    },
    "extra": {
        "laravel": {
            "providers": [
                "Webkul\\Facturapi\\Providers\\FacturapiServiceProvider"
            ]
        }
    }
}
```

---

## Fase 2: Base de Datos y Modelos (1-2 días)

### 2.1 Migraciones

**facturapi_invoices**
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | bigint | PK |
| order_id | bigint | FK → sales_orders |
| invoice_id | bigint | FK → sales_invoices (nullable) |
| customer_id | bigint | FK → customers |
| facturapi_id | string | ID de Facturapi |
| uuid | string | Folio fiscal (UUID del SAT) |
| series | string | Serie |
| folio_number | int | Folio |
| type | enum | I, E, P, T |
| status | enum | pending, valid, canceled |
| total | decimal | Monto total |
| cfdi_use | string | Uso CFDI |
| payment_form | string | Forma de pago |
| payment_method | string | Método de pago |
| pdf_url | string | URL PDF |
| xml_url | string | URL XML |
| cancellation_status | string | nullable |
| canceled_at | timestamp | nullable |
| raw_response | json | Respuesta completa de Facturapi |
| created_at | timestamp | |
| updated_at | timestamp | |

**customer_tax_info**
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | bigint | PK |
| customer_id | bigint | FK → customers |
| tax_id | string | RFC |
| legal_name | string | Razón Social |
| tax_system | string | Régimen Fiscal |
| cfdi_use | string | Uso CFDI default |
| zip | string | Código Postal |
| facturapi_customer_id | string | ID cliente en Facturapi |
| is_validated | boolean | Validado por SAT |
| validated_at | timestamp | nullable |
| created_at | timestamp | |
| updated_at | timestamp | |

**Agregar a product_flat**
| Campo | Tipo | Descripción |
|-------|------|-------------|
| sat_product_key | string | Clave SAT producto (nullable) |
| sat_unit_key | string | Clave SAT unidad (default: H87) |

### 2.2 Modelos Eloquent

- `FacturapiInvoice` con relaciones a Order, Invoice, Customer
- `CustomerTaxInfo` con relación a Customer (one-to-one)
- Extend `Product` vía Observer para incluir claves SAT

---

## Fase 3: Servicio Cliente HTTP (2-3 días)

### 3.1 FacturapiClient

```php
namespace Webkul\Facturapi\Services;

class FacturapiClient
{
    private string $baseUrl = 'https://www.facturapi.io/v2';
    private string $apiKey;
    private bool $isTest;

    // Métodos principales
    public function createCustomer(array $data): array;
    public function getCustomer(string $id): array;
    public function updateCustomer(string $id, array $data): array;
    
    public function createInvoice(array $data): array;
    public function getInvoice(string $id): array;
    public function cancelInvoice(string $id, string $motive): array;
    public function downloadInvoice(string $id, string $format): string;
    
    public function searchProductKeys(string $query): array;
    public function searchUnitKeys(string $query): array;
    
    // Webhooks
    public function validateWebhookSignature(array $event): bool;
}
```

### 3.2 InvoiceService

```php
namespace Webkul\Facturapi\Services;

class InvoiceService
{
    // Conversión de datos Bagisto → Facturapi
    public function createFromOrder(Order $order, array $taxInfo): FacturapiInvoice;
    public function createFromInvoice(Invoice $invoice, array $taxInfo): FacturapiInvoice;
    public function createGlobalInvoice(array $orders): FacturapiInvoice;
    public function cancel(FacturapiInvoice $invoice, string $motive): bool;
    
    // Mapeo de métodos de pago Bagisto → Facturapi
    protected function mapPaymentMethod(string $bagistoMethod): string;
    
    // Construcción del payload
    protected function buildInvoicePayload(Order $order, CustomerTaxInfo $taxInfo): array;
    protected function buildLineItems(Order $order): array;
}
```

---

## Fase 4: Configuración Admin (2 días)

### 4.1 System Configuration

```php
// Config/system.php
return [
    [
        'key' => 'sales.facturapi',
        'name' => 'facturapi::app.admin.system.facturapi',
        'sort' => 5,
        'fields' => [
            [
                'name' => 'enabled',
                'title' => 'Habilitar Facturación',
                'type' => 'boolean',
                'default' => false,
            ],
            [
                'name' => 'environment',
                'title' => 'Ambiente',
                'type' => 'select',
                'options' => [
                    ['title' => 'Pruebas (Test)', 'value' => 'test'],
                    ['title' => 'Producción (Live)', 'value' => 'live'],
                ],
            ],
            [
                'name' => 'test_api_key',
                'title' => 'API Key (Test)',
                'type' => 'password',
            ],
            [
                'name' => 'live_api_key',
                'title' => 'API Key (Live)',
                'type' => 'password',
            ],
            [
                'name' => 'auto_invoice',
                'title' => 'Facturación Automática',
                'type' => 'select',
                'options' => [
                    ['title' => 'Deshabilitada', 'value' => 'disabled'],
                    ['title' => 'Al crear orden', 'value' => 'on_order'],
                    ['title' => 'Al crear factura interna', 'value' => 'on_invoice'],
                    ['title' => 'Al completar pago', 'value' => 'on_payment'],
                ],
            ],
            [
                'name' => 'default_product_key',
                'title' => 'Clave SAT por defecto',
                'type' => 'text',
                'default' => '01010101',
            ],
            [
                'name' => 'require_tax_info_checkout',
                'title' => 'Solicitar RFC en checkout',
                'type' => 'boolean',
                'default' => false,
            ],
        ],
    ],
];
```

### 4.2 Menú Admin

```php
// Config/menu.php
return [
    [
        'key' => 'sales.facturapi',
        'name' => 'facturapi::app.admin.menu.invoices',
        'route' => 'admin.facturapi.invoices.index',
        'sort' => 4,
        'icon' => 'icon-invoice',
    ],
];
```

### 4.3 DataGrid de Facturas CFDI

Columnas:
- Folio (Serie + Número)
- UUID
- Orden #
- Cliente
- RFC
- Total
- Tipo
- Status
- Fecha
- Acciones (Ver, Descargar PDF, Descargar XML, Cancelar)

---

## Fase 5: Flujos de Shop (Frontend) (3-4 días)

### 5.1 Captura de Datos Fiscales en Checkout

**Opción A: Step adicional en checkout**
- Agregar blade component al checkout de Bagisto
- Campos: RFC, Razón Social, Régimen Fiscal, Código Postal, Uso CFDI
- Validación contra SAT vía Facturapi
- Guardar en `customer_tax_info`

**Opción B: Modal post-compra**
- Botón "Solicitar Factura" en confirmación de orden
- Modal con formulario de datos fiscales
- Tiempo límite configurable (ej: 72 horas)

### 5.2 Portal de Autofacturación (Cuenta del Cliente)

Rutas:
```
GET  /customer/account/invoices           → Lista de facturas CFDI
GET  /customer/account/invoices/{id}      → Detalle de factura
GET  /customer/account/invoices/{id}/pdf  → Descargar PDF
GET  /customer/account/invoices/{id}/xml  → Descargar XML
GET  /customer/account/tax-info           → Datos fiscales guardados
POST /customer/account/tax-info           → Guardar/actualizar datos fiscales
POST /customer/account/orders/{id}/invoice → Solicitar factura para orden
```

### 5.3 Componentes Blade/Vue

```
views/shop/
├── checkout/
│   └── tax-info-form.blade.php      # Formulario de datos fiscales
├── customers/
│   └── account/
│       ├── invoices/
│       │   ├── index.blade.php      # Lista de facturas
│       │   └── show.blade.php       # Detalle de factura
│       └── tax-info/
│           └── index.blade.php      # Gestión de datos fiscales
└── orders/
    └── invoice-request.blade.php    # Botón solicitar factura
```

---

## Fase 6: Listeners y Automatización (2 días)

### 6.1 Event Listeners

```php
// Providers/EventServiceProvider.php
protected $listen = [
    'checkout.order.save.after' => [
        OrderPlacedListener::class,  // Si auto_invoice = on_order
    ],
    'sales.invoice.save.after' => [
        InvoiceCreatedListener::class,  // Si auto_invoice = on_invoice
    ],
];
```

### 6.2 Jobs para Procesamiento Asíncrono

```php
// Jobs/CreateCfdiJob.php
class CreateCfdiJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    public function __construct(
        public Order $order,
        public CustomerTaxInfo $taxInfo
    ) {}
    
    public function handle(InvoiceService $invoiceService): void
    {
        $invoiceService->createFromOrder($this->order, $this->taxInfo);
    }
}
```

### 6.3 Mapeo de Formas de Pago

| Método Bagisto | payment_form Facturapi |
|----------------|------------------------|
| cashondelivery | 01 (Efectivo) |
| moneytransfer | 03 (Transferencia) |
| paypal_standard | 31 (Intermediario) |
| mercadopago | 31 (Intermediario) |
| stripe | 04 (Tarjeta crédito) |

---

## Fase 7: Administración Avanzada (2-3 días)

### 7.1 Gestión de Claves SAT en Productos

- Buscador de claves SAT integrado (via Facturapi API)
- Asignación masiva de claves a productos
- Import/Export de claves SAT

### 7.2 Factura Global (Público General)

- Endpoint para generar factura global de ventas sin RFC
- Configurable por periodicidad: diario, semanal, quincenal, mensual
- Comando artisan: `php artisan facturapi:global-invoice`

### 7.3 Cancelación de Facturas

- Motivos de cancelación:
  - `01`: Comprobante emitido con errores con relación
  - `02`: Comprobante emitido con errores sin relación
  - `03`: No se llevó a cabo la operación
  - `04`: Operación nominativa relacionada en factura global

### 7.4 Reportes

- Total facturado por periodo
- Facturas pendientes de timbrar
- Facturas canceladas
- Exportación a Excel

---

## Fase 8: Testing (3-4 días)

### 8.1 Tests Unitarios

```php
// tests/Unit/Services/FacturapiClientTest.php
it('creates customer in facturapi', function () {
    // Mock HTTP response
    // Assert customer created
});

it('creates invoice from order', function () {
    // Create order with factory
    // Create tax info
    // Assert CFDI created with correct data
});

it('maps payment methods correctly', function () {
    // Test all payment method mappings
});
```

### 8.2 Tests de Integración

```php
// tests/Feature/InvoiceCreationTest.php
it('creates cfdi when order is placed and auto_invoice is enabled', function () {
    // Configure auto_invoice
    // Place order
    // Assert facturapi_invoices record created
    // Assert Facturapi API called
});

it('allows customer to request invoice from account', function () {
    // Login as customer
    // Create order without tax info
    // Submit tax info form
    // Assert invoice created
});
```

### 8.3 Tests E2E

- Checkout completo con datos fiscales
- Solicitud de factura post-compra
- Descarga de PDF/XML
- Cancelación desde admin

---

## Fase 9: Documentación (1-2 días)

### 9.1 README.md del Módulo

- Instalación
- Configuración
- Uso básico
- Troubleshooting

### 9.2 Documentación para Usuarios

- Guía de configuración inicial
- Cómo emitir facturas
- Cómo cancelar facturas
- Preguntas frecuentes

### 9.3 Documentación Técnica

- Arquitectura del módulo
- Hooks y eventos disponibles
- Extensibilidad

---

## Fase 10: Despliegue a Producción (1-2 días)

### 10.1 Checklist Pre-Producción

- [ ] Cambiar environment a `live` 
- [ ] Configurar API Key de producción
- [ ] Subir certificados CSD a Facturapi
- [ ] Verificar datos del emisor en Facturapi Dashboard
- [ ] Probar emisión de factura real en producción
- [ ] Configurar webhook de producción (si aplica)

### 10.2 Migraciones en Producción

```bash
php artisan migrate
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 10.3 Monitoreo

- Logs de errores de Facturapi
- Alertas para facturas fallidas
- Dashboard de métricas

---

## Cronograma Estimado

| Fase | Duración | Dependencias |
|------|----------|--------------|
| 0. Preparación | 1-2 días | Ninguna |
| 1. Estructura | 1 día | Fase 0 |
| 2. Base de Datos | 1-2 días | Fase 1 |
| 3. Cliente HTTP | 2-3 días | Fase 2 |
| 4. Config Admin | 2 días | Fase 3 |
| 5. Flujos Shop | 3-4 días | Fase 4 |
| 6. Automatización | 2 días | Fase 5 |
| 7. Admin Avanzado | 2-3 días | Fase 6 |
| 8. Testing | 3-4 días | Fase 7 |
| 9. Documentación | 1-2 días | Fase 8 |
| 10. Producción | 1-2 días | Fase 9 |

**Total estimado: 19-27 días hábiles (4-6 semanas)**

---

## Tecnologías y Dependencias

- **PHP 8.2+**
- **Laravel 11**
- **Guzzle HTTP** (ya incluido en Bagisto)
- **Facturapi API v2**
- **Pest** para testing

---

## Riesgos y Mitigaciones

| Riesgo | Probabilidad | Impacto | Mitigación |
|--------|--------------|---------|------------|
| Cambios en la API de Facturapi | Baja | Alto | Wrapper abstracto, versionado |
| Certificados CSD vencidos | Media | Alto | Alertas de expiración |
| Límites de rate limiting | Baja | Medio | Queue jobs, retry logic |
| Datos fiscales inválidos | Alta | Medio | Validación previa con SAT |

---

## Próximos Pasos

1. **Crear estructura base** del paquete
2. **Implementar FacturapiClient** con tests
3. **Crear migraciones** y modelos
4. **Configurar admin** con system config
5. **Desarrollar flujos de shop** incrementalmente

¿Comenzamos con la Fase 1?
