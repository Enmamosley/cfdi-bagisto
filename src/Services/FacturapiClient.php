<?php

namespace Webkul\Facturapi\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class FacturapiClient
{
    /**
     * Base URL for Facturapi API.
     */
    protected string $baseUrl = 'https://www.facturapi.io/v2/';

    /**
     * HTTP client instance.
     */
    protected Client $client;

    /**
     * Create a new FacturapiClient instance.
     */
    public function __construct(
        protected string $apiKey = '',
        protected bool $isTest = true
    ) {
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'auth' => [$this->apiKey, ''],
            'timeout' => 30,
        ]);
    }

    /**
     * Test connection to Facturapi.
     *
     * @return array<string, mixed>
     *
     * @throws \Exception
     */
    public function testConnection(): array
    {
        // Use catalog search as a lightweight ping — organizations/mine requires a User Secret Key.
        return $this->request('GET', 'catalogs/units?q=pieza');
    }

    /**
     * Get current organization info.
     *
     * @return array<string, mixed>
     */
    public function getOrganization(): array
    {
        return $this->request('GET', 'organizations/mine');
    }

    // =========================================================================
    // CUSTOMERS
    // =========================================================================

    /**
     * Create a new customer.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function createCustomer(array $data): array
    {
        return $this->request('POST', 'customers', $data);
    }

    /**
     * Get a customer by ID.
     *
     * @return array<string, mixed>
     */
    public function getCustomer(string $id): array
    {
        return $this->request('GET', 'customers/'.$id);
    }

    /**
     * Update a customer.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function updateCustomer(string $id, array $data): array
    {
        return $this->request('PUT', 'customers/'.$id, $data);
    }

    /**
     * Delete a customer.
     *
     * @return array<string, mixed>
     */
    public function deleteCustomer(string $id): array
    {
        return $this->request('DELETE', 'customers/'.$id);
    }

    // =========================================================================
    // INVOICES
    // =========================================================================

    /**
     * Create a new invoice.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function createInvoice(array $data): array
    {
        return $this->request('POST', 'invoices', $data);
    }

    /**
     * Get an invoice by ID.
     *
     * @return array<string, mixed>
     */
    public function getInvoice(string $id): array
    {
        return $this->request('GET', 'invoices/'.$id);
    }

    /**
     * Cancel an invoice.
     *
     * @return array<string, mixed>
     */
    public function cancelInvoice(string $id, string $motive): array
    {
        return $this->request('DELETE', 'invoices/'.$id.'?motive='.$motive);
    }

    /**
     * Download invoice file (PDF or XML).
     */
    public function downloadInvoice(string $id, string $format = 'pdf'): string
    {
        $response = $this->client->request('GET', 'invoices/'.$id.'/'.$format);

        return $response->getBody()->getContents();
    }

    /**
     * Send invoice by email.
     *
     * @return array<string, mixed>
     */
    public function sendInvoiceEmail(string $id, ?string $email = null): array
    {
        $data = $email ? ['email' => $email] : [];

        return $this->request('POST', 'invoices/'.$id.'/email', $data);
    }

    // =========================================================================
    // PRODUCTS
    // =========================================================================

    /**
     * Create a product in Facturapi.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function createProduct(array $data): array
    {
        return $this->request('POST', 'products', $data);
    }

    /**
     * Get a product by ID.
     *
     * @return array<string, mixed>
     */
    public function getProduct(string $id): array
    {
        return $this->request('GET', 'products/'.$id);
    }

    // =========================================================================
    // CATALOGS
    // =========================================================================

    /**
     * Search SAT product keys.
     *
     * @return array<string, mixed>
     */
    public function searchProductKeys(string $query): array
    {
        return $this->request('GET', 'catalogs/products?q='.urlencode($query));
    }

    /**
     * Search SAT unit keys.
     *
     * @return array<string, mixed>
     */
    public function searchUnitKeys(string $query): array
    {
        return $this->request('GET', 'catalogs/units?q='.urlencode($query));
    }

    // =========================================================================
    // TOOLS
    // =========================================================================

    /**
     * Validate RFC with SAT.
     *
     * @return array<string, mixed>
     */
    public function validateRfc(string $taxId): array
    {
        return $this->request('GET', 'tools/tax_id_validation?tax_id='.urlencode($taxId));
    }

    // =========================================================================
    // HTTP REQUEST HELPER
    // =========================================================================

    /**
     * Make an HTTP request to Facturapi.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     *
     * @throws \Exception
     */
    protected function request(string $method, string $endpoint, array $data = []): array
    {
        try {
            $options = [];

            if (! empty($data)) {
                $options['json'] = $data;
            }

            $response = $this->client->request($method, $endpoint, $options);
            $body = $response->getBody()->getContents();

            return json_decode($body, true) ?? [];
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $body = $response ? $response->getBody()->getContents() : '';
            $errorData = json_decode($body, true) ?? [];

            Log::error('Facturapi API Error', [
                'status' => $response?->getStatusCode(),
                'endpoint' => $endpoint,
                'error' => $errorData,
            ]);

            throw new \Exception(
                $errorData['message'] ?? 'Error en la comunicación con Facturapi',
                $response?->getStatusCode() ?? 500
            );
        } catch (GuzzleException $e) {
            Log::error('Facturapi Connection Error', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
            ]);

            throw new \Exception('Error de conexión con Facturapi: '.$e->getMessage());
        }
    }
}
