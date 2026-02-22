<?php

namespace Webkul\Facturapi\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Webkul\Facturapi\Models\FacturapiInvoice;

class FacturapiInvoiceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = FacturapiInvoice::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => 1,
            'invoice_id' => null,
            'customer_id' => 1,
            'facturapi_id' => $this->faker->uuid(),
            'uuid' => strtoupper($this->faker->uuid()),
            'series' => 'WEB',
            'folio_number' => $this->faker->numberBetween(1, 9999),
            'type' => 'I',
            'status' => 'valid',
            'total' => $this->faker->randomFloat(2, 100, 50000),
            'cfdi_use' => 'G03',
            'payment_form' => '03',
            'payment_method' => 'PUE',
            'raw_response' => [],
        ];
    }

    /**
     * Indicate that the invoice is canceled.
     */
    public function canceled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'canceled',
            'cancellation_status' => 'accepted',
            'canceled_at' => now(),
        ]);
    }

    /**
     * Indicate that the invoice is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'uuid' => null,
        ]);
    }
}
