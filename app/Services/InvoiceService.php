<?php

namespace App\Services;

use App\DTos\CreateInvoiceDTO;
use App\DTos\RecordPaymentDTO;
use App\Models\Invoice;
use App\Models\Payment;
use App\Repositories\Contracts\ContractRepositoryInterface;
use App\Repositories\Invoices\InvoiceRepositoryInterface;
use App\Repositories\Payments\PaymentRepositoryInterface;
use App\Services\Tax\TaxService;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InvoiceService
{
    public function __construct(
        private ContractRepositoryInterface $contractRepo,
        private InvoiceRepositoryInterface $invoiceRepo,
        private PaymentRepositoryInterface $paymentRepo,
        private TaxService $taxService,
    ) {}
    public function getInvoiceById(int $id): Invoice
    {
        $invoice = $this->invoiceRepo->findById($id);
        if (!$invoice) {
            throw new Exception("Invoice not found.");
        }
        return $invoice;
    }
    public function createInvoice(CreateInvoiceDTO $dto): Invoice
    {
        return DB::transaction(function () use ($dto) {
            $contract = $this->contractRepo->findById($dto->contract_id);

            if (!$contract) {
                throw new Exception("Contract not found.");
            }

            if ($contract->status !== 'active') {
                throw new Exception("Cannot create invoice for non-active contract.");
            }

            $subtotal = $contract->rent_amount;
            $taxAmount = $this->taxService->calculateTax($subtotal);
            $total = $subtotal + $taxAmount;

            $invoiceNumber = $this->generateInvoiceNumber($dto->tenant_id);

            $invoiceData = [
                'tenant_id' => $dto->tenant_id,
                'contract_id' => $dto->contract_id,
                'invoice_number' => $invoiceNumber,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'status' => 'pending',
                'due_date' => $dto->due_date,
            ];

            return $this->invoiceRepo->create($invoiceData);
        });
    }

    public function recordPayment(RecordPaymentDTO $dto): Payment
    {
        return DB::transaction(function () use ($dto) {
            $invoice = $this->invoiceRepo->findById($dto->invoice_id);

            if (!$invoice) {
                throw new Exception("Invoice not found.");
            }

            $totalPaid = $invoice->payments()->sum('amount');
            $remainingBalance = $invoice->total - $totalPaid;

            if ($dto->amount > $remainingBalance) {
                throw new Exception("Payment amount exceeds remaining balance.");
            }

            $paymentData = [
                'tenant_id' => $dto->tenant_id,
                'invoice_id' => $dto->invoice_id,
                'amount' => $dto->amount,
                'payment_method' => $dto->payment_method,
                'reference_number' => $dto->reference_number,
                'paid_at' => now(),
            ];

            $payment = $this->paymentRepo->create($paymentData);


            $newTotalPaid = $totalPaid + $dto->amount;
            if (abs($newTotalPaid - $invoice->total) < 0.001) {
                $this->invoiceRepo->update($invoice->id, [
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            } else {
                $this->invoiceRepo->update($invoice->id, ['status' => 'partially_paid']);
            }

            return $payment;
        });
    }

    public function getContractSummary(int $contractId): array
    {
        $contract = $this->contractRepo->findById($contractId);

        if (!$contract) {
            throw new Exception("Contract not found.");
        }

        $invoices = $contract->invoices;
        $totalInvoiced = $invoices->sum('total');

        $totalPaid = 0;
        foreach ($invoices as $invoice) {
            $totalPaid += $invoice->payments()->sum('amount');
        }

        $outstandingBalance = $totalInvoiced - $totalPaid;

        return [
            'contract_id' => $contract->id,
            'total_invoiced' => $totalInvoiced,
            'total_paid' => $totalPaid,
            'outstanding_balance' => $outstandingBalance,
            'invoices_count' => $invoices->count(),
            'latest_invoice_date' => $invoices->max('due_date'),
        ];
    }

    public function getInvoices(array $filters)
    {
        return $this->invoiceRepo->filter($filters);
    }

    private function generateInvoiceNumber(int $tenantId): string
    {
        $prefix = "INV-{$tenantId}-" . date('Ym');

        $lastInvoice = Invoice::where('invoice_number', 'like', "{$prefix}-%")
            ->orderByDesc('id')
            ->first();

        $sequence = $lastInvoice ? ((int) substr($lastInvoice->invoice_number, -4)) + 1 : 1;

        return sprintf("%s-%04d", $prefix, $sequence);
    }
}
