<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Tenant;
use App\Services\Tax\TaxService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = $this->faker->randomFloat(2, 100, 1000);

        /** @var TaxService $taxService */
        $taxService = app(TaxService::class);
        $tax_amount = $taxService->calculateTax($subtotal);

        $total = $subtotal + $tax_amount;

        return [
            'tenant_id' => Tenant::factory(),
            'contract_id' => Contract::factory(),
            'invoice_number' => $this->faker->unique()->numerify('INV-#####'),
            'subtotal' => $subtotal,
            'tax_amount' => $tax_amount,
            'total' => $total,
            'status' => $this->faker->randomElement(['pending', 'paid', 'partially_paid', 'overdue', 'cancelled']),
            'due_date' => $this->faker->dateTimeBetween('+1 week', '+1 month'),
            'paid_at' => $this->faker->optional()->dateTimeThisMonth(),
        ];
    }
}