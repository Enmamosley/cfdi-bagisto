<?php

namespace Webkul\Facturapi\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Webkul\Facturapi\Models\CustomerTaxInfo;

class CustomerTaxInfoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = CustomerTaxInfo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => 1,
            'tax_id' => 'XAXX010101000',
            'legal_name' => $this->faker->company(),
            'tax_system' => $this->faker->randomElement(['601', '612', '626']),
            'zip' => str_pad($this->faker->numberBetween(1000, 99999), 5, '0', STR_PAD_LEFT),
            'cfdi_use' => $this->faker->randomElement(['G01', 'G03', 'S01']),
        ];
    }

    /**
     * Indicate a corporate entity (persona moral).
     */
    public function corporate(): static
    {
        return $this->state(fn (array $attributes) => [
            'tax_id' => 'EKU9003173C9',
            'tax_system' => '601',
            'legal_name' => 'EMPRESA DE PRUEBA SA DE CV',
        ]);
    }

    /**
     * Indicate an individual (persona física).
     */
    public function individual(): static
    {
        return $this->state(fn (array $attributes) => [
            'tax_id' => 'XAXX010101000',
            'tax_system' => '612',
        ]);
    }
}
