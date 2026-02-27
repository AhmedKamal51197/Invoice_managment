<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\DTos\CreateInvoiceDTO;
use App\DTos\RecordPaymentDTO;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\User;
use App\Services\InvoiceService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $invoiceService = app(InvoiceService::class);

        Tenant::factory(5)->create()->each(function ($tenant) use ($invoiceService) {
            // Create Users for Tenant
            User::factory(10)->create(['tenant_id' => $tenant->id]);

            // Create Contracts for Tenant
            $contracts = Contract::factory(10)->create([
                'tenant_id' => $tenant->id,
                'status' => 'active',
            ]);

            foreach ($contracts as $contract) {
                // Create Invoices via Service
                for ($i = 0; $i < 5; $i++) {
                    try {
                        $dto = new CreateInvoiceDTO(
                            contract_id: $contract->id,
                            due_date: now()->addDays(rand(1, 30))->format('Y-m-d'),
                            tenant_id: $tenant->id
                        );
                        $invoice = $invoiceService->createInvoice($dto);

                        // Record Payment via Service (Partial or Full)
                        // Randomly decide to pay or not
                        if (rand(0, 1)) {
                            $paymentAmount = rand(10, (int)$invoice->total);
                            $paymentDto = new RecordPaymentDTO(
                                invoice_id: $invoice->id,
                                amount: (float)$paymentAmount,
                                payment_method: 'bank_transfer',
                                reference_number: 'REF-' . uniqid(),
                                tenant_id: $tenant->id
                            );
                            $invoiceService->recordPayment($paymentDto);
                        }
                    } catch (\Exception $e) {
                        // Log error or continue
                        // echo "Error seeding invoice: " . $e->getMessage() . "\n";
                    }
                }
            }
        });
    }
}
