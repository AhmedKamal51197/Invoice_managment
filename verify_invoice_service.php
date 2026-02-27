<?php

use App\Services\InvoiceService;
use App\DTos\CreateInvoiceDTO;
use App\DTos\RecordPaymentDTO;
use App\Models\Contract;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$invoiceService = $app->make(InvoiceService::class);

echo "Starting Invoice Service Verification..." . PHP_EOL;

// 1. Setup Data
$tenant = Tenant::first();
$user = User::where('tenant_id', $tenant->id)->first();

// Create a contract for testing
$contract = Contract::create([
    'tenant_id' => $tenant->id,
    'unit_name' => 'Test Unit ' . uniqid(),
    'customer_name' => 'Test Customer',
    'rent_amount' => 1000.00,
    'start_date' => now(),
    'end_date' => now()->addYear(),
    'status' => 'active',
]);

echo "Created Contract ID: " . $contract->id . PHP_EOL;

// 2. Test Create Invoice
try {
    $createDto = new CreateInvoiceDTO(
        contract_id: $contract->id,
        due_date: now()->addDays(7)->format('Y-m-d'),
        tenant_id: $tenant->id
    );

    $invoice = $invoiceService->createInvoice($createDto);
    echo "Created Invoice: " . $invoice->invoice_number . " (Total: " . $invoice->total . ")" . PHP_EOL;
} catch (Exception $e) {
    echo "ERROR Creating Invoice: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

// 3. Test Record Partial Payment
try {
    $paymentDto = new RecordPaymentDTO(
        invoice_id: $invoice->id,
        amount: 500.00,
        payment_method: 'bank_transfer',
        reference_number: 'REF-' . uniqid(),
        tenant_id: $tenant->id
    );

    $payment = $invoiceService->recordPayment($paymentDto);
    echo "Recorded Partial Payment: " . $payment->amount . " (Ref: " . $payment->reference_number . ")" . PHP_EOL;

    // Refresh invoice to check status
    $invoice->refresh();
    echo "Invoice Status: " . $invoice->status . " (Expected: partially_paid)" . PHP_EOL;
} catch (Exception $e) {
    echo "ERROR Recording Payment: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

// 4. Test Record Remaining Payment
try {
    $remaining = $invoice->total - 500.00;
    $paymentDto = new RecordPaymentDTO(
        invoice_id: $invoice->id,
        amount: $remaining,
        payment_method: 'cash',
        reference_number: 'REF-' . uniqid(),
        tenant_id: $tenant->id
    );

    $payment = $invoiceService->recordPayment($paymentDto);
    echo "Recorded Remaining Payment: " . $payment->amount . PHP_EOL;

    // Refresh invoice to check status
    $invoice->refresh();
    echo "Invoice Status: " . $invoice->status . " (Expected: paid)" . PHP_EOL;
} catch (Exception $e) {
    echo "ERROR Recording Remaining Payment: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

// 5. Test Contract Summary
try {
    $summary = $invoiceService->getContractSummary($contract->id);
    echo "Contract Summary:" . PHP_EOL;
    echo "  Total Invoiced: " . $summary['total_invoiced'] . PHP_EOL;
    echo "  Total Paid: " . $summary['total_paid'] . PHP_EOL;
    echo "  Outstanding Balance: " . $summary['outstanding_balance'] . PHP_EOL;

    if ($summary['outstanding_balance'] == 0) {
        echo "SUCCESS: Balance is zero as expected." . PHP_EOL;
    } else {
        echo "FAIL: Balance should be zero." . PHP_EOL;
    }
} catch (Exception $e) {
    echo "ERROR Getting Summary: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

// Cleanup (Optional, but good for repeatability)
// $contract->delete(); // Cascading deletes might remove invoice/payments
