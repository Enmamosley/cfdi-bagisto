<?php

namespace Webkul\Facturapi\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Facturapi\Services\FacturapiClient;

class ConfigurationController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected FacturapiClient $facturapiClient
    ) {}

    /**
     * Test connection to Facturapi API.
     */
    public function testConnection(): JsonResponse
    {
        try {
            $result = $this->facturapiClient->testConnection();

            return response()->json([
                'success' => true,
                'message' => 'Conexión exitosa con Facturapi',
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de conexión: '.$e->getMessage(),
            ], 400);
        }
    }

    /**
     * Search SAT product keys.
     */
    public function searchProductKeys(): JsonResponse
    {
        $query = request('q', '');

        if (strlen($query) < 3) {
            return response()->json([]);
        }

        try {
            $results = $this->facturapiClient->searchProductKeys($query);

            return response()->json($results);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Search SAT unit keys.
     */
    public function searchUnitKeys(): JsonResponse
    {
        $query = request('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        try {
            $results = $this->facturapiClient->searchUnitKeys($query);

            return response()->json($results);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }
}
