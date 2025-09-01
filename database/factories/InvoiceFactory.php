<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Invoice;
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
        $invoiceDate = fake()->dateTimeBetween('-6 months', 'now');
        $dueDate = fake()->dateTimeBetween($invoiceDate, $invoiceDate->format('Y-m-d') . ' +30 days');
        
        return [
            'invoice_content' => fake()->sentence(8),
            'invoice_date' => $invoiceDate,
            'invoice_due_date' => $dueDate,
            'invoice_amount' => fake()->numberBetween(1000000, 50000000),
            'ppn' => fake()->boolean(70),
            'pph23' => fake()->boolean(30),
            'invoice_status' => fake()->randomElement(['Draft', 'Sent', 'Paid', 'Overdue', 'Cancelled']),
            'customer_id' => Customer::factory(),
        ];
    }

    /**
     * Indicate that the invoice is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'invoice_status' => 'Draft',
        ]);
    }

    /**
     * Indicate that the invoice has been sent.
     */
    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'invoice_status' => 'Sent',
        ]);
    }

    /**
     * Indicate that the invoice has been paid.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'invoice_status' => 'Paid',
        ]);
    }

    /**
     * Indicate that the invoice is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'invoice_status' => 'Overdue',
            'invoice_due_date' => fake()->dateTimeBetween('-3 months', '-1 day'),
        ]);
    }

    /**
     * Indicate that the invoice is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'invoice_status' => 'Cancelled',
        ]);
    }

    /**
     * Indicate that the invoice includes PPN.
     */
    public function withPpn(): static
    {
        return $this->state(fn (array $attributes) => [
            'ppn' => true,
        ]);
    }

    /**
     * Indicate that the invoice includes PPH23.
     */
    public function withPph23(): static
    {
        return $this->state(fn (array $attributes) => [
            'pph23' => true,
        ]);
    }

    /**
     * Indicate that the invoice includes both PPN and PPH23.
     */
    public function withAllTaxes(): static
    {
        return $this->state(fn (array $attributes) => [
            'ppn' => true,
            'pph23' => true,
        ]);
    }
}