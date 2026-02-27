<?php

namespace App\DTos;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Invoice;

class RecordPaymentDTO
{
    public function __construct(
        public readonly int $invoice_id,
        public readonly float $amount,
        public readonly string $payment_method,
        public readonly string $reference_number,
        public readonly int $tenant_id
    ) {}

    public static function fromRequest(StorePaymentRequest $request, Invoice $invoice): self
    {
        return new self(
            invoice_id: $invoice->id,
            amount: (float) $request->validated('amount'),
            payment_method: $request->validated('payment_method'),
            reference_number: $request->validated('reference_number'),
            tenant_id: $request->user()->tenant_id
        );
    }
}
