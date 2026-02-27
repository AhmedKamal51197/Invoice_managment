<?php

namespace App\Policies;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class InvoicePolicy
{
    /**
     * Determine whether the user can create invoices.
     * A user can only create invoices for contracts belonging to their tenant.
     */
    public function create(User $user, Contract $contract): bool
    {
        return $user->tenant_id === $contract->tenant_id;
    }

    /**
     * Determine whether the user can view the invoice.
     * A user can only view invoices belonging to their tenant.
     */
    public function view(User $user, Invoice $invoice): bool
    {
        return $user->tenant_id === $invoice->tenant_id;
    }

    /**
     * Determine whether the user can record payments on the invoice.
     * A user can only record payments on invoices belonging to their tenant.
     * Cancelled invoices cannot receive payments.
     */
    public function recordPayment(User $user, Invoice $invoice): Response|bool
    {
        if ($user->tenant_id !== $invoice->tenant_id) {
            return false;
        }

        if ($invoice->status === 'cancelled') {
            return Response::deny('Cancelled invoices cannot receive payments.');
        }

        return true;
    }

    /**
     * Determine whether the user can view contract summary.
     */
    public function viewContractSummary(User $user, Contract $contract): bool
    {
        return $user->tenant_id === $contract->tenant_id;
    }
}
