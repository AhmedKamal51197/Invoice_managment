<?php

namespace App\Http\Controllers;

use App\DTos\CreateInvoiceDTO;
use App\DTos\RecordPaymentDTO;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Resources\ContractSummaryResource;
use App\Http\Resources\InvoiceResource;
use App\Http\Resources\PaymentResource;
use App\Models\Contract;
use App\Models\Invoice;
use App\Services\InvoiceService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class InvoiceController extends Controller
{
    public function __construct(
        private InvoiceService $invoiceService
    ) {}


    public function store(StoreInvoiceRequest $request, Contract $contract): JsonResponse
    {
        try {
            $this->authorize('create', [Invoice::class, $contract]);

            $dto = CreateInvoiceDTO::fromRequest($request, $contract);
            $invoice = $this->invoiceService->createInvoice($dto);

            return ApiResponse::success(
                InvoiceResource::make($invoice)
            );
        } catch (\Exception $e) {
            return ApiResponse::error(
                $e->getMessage(),
                422
            );
        }
    }

    /**
     * List invoices for a contract.
     * GET /api/contracts/{contract}/invoices
     */
    public function index(Request $request, Contract $contract): JsonResponse
    {
        $this->authorize('viewContractSummary', [Invoice::class, $contract]);

        $filters = $this->parseFilters($request);
        $filters['contract_id'] = $contract->id;

        $invoices = $this->invoiceService->getInvoices($filters);

        return InvoiceResource::collection($invoices)->response();
    }

    /**
     * Get invoice details with payments.
     * GET /api/invoices/{invoice}
     */
    public function show(Invoice $invoice): JsonResponse
    {
        $this->authorize('view', $invoice);
        try {
            $invoice->load(['payments', 'contract']);
            return InvoiceResource::make($invoice)->response();
        } catch (\Exception $e) {
            return ApiResponse::error(
                $e->getMessage(),
                422
            );
        }
    }

    /**
     * Record a payment.
     * POST /api/invoices/{invoice}/payments
     */
    public function recordPayment(StorePaymentRequest $request, Invoice $invoice): JsonResponse
    {
        $this->authorize('recordPayment', [Invoice::class, $invoice]);

        $dto = RecordPaymentDTO::fromRequest($request, $invoice);
        $payment = $this->invoiceService->recordPayment($dto);

        return ApiResponse::success(
            PaymentResource::make($payment),
            201
        );
    }

    /**
     * Financial summary for a contract.
     * GET /api/contracts/{contract}/summary
     */
    public function summary(Contract $contract): JsonResponse
    {
        $this->authorize('viewContractSummary', [Invoice::class, $contract]);

        $summaryData = $this->invoiceService->getContractSummary($contract->id);


        return ApiResponse::success(
            ContractSummaryResource::make($summaryData)
        );
    }

    private function parseFilters(Request $request): array
    {
        $filters = $request->only(['status', 'due_date_from', 'due_date_to', 'tenant_ids', 'paid_at_from', 'paid_at_to', 'reference_number', 'payment_methods', 'contract_id']);

        foreach ($filters as $key => $value) {
            if (is_string($value) && str_contains($value, ',')) {
                $filters[$key] = explode(',', $value);
            }
        }

        return $filters;
    }
}
