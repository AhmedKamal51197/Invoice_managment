<?php

namespace App\Repositories\Invoices;

use App\Models\Invoice;
use App\Repositories\Invoices\InvoiceRepositoryInterface;

class EloquentInvoiceRepository implements InvoiceRepositoryInterface
{
    public function all()
    {
        return Invoice::all();
    }
    public function findById(int $id)
    {
        return Invoice::find($id);
    }
    public function create(array $data)
    {
        return Invoice::create($data);
    }
    public function update(int $id, array $data)
    {
        $invoice = $this->findById($id);
        if (!$invoice) {
            return false;
        }
        return $invoice->update($data);
    }
    public function delete(int $id)
    {
        $invoice = $this->findById($id);
        if (!$invoice) {
            return false;
        }
        return $invoice->delete();
    }

    public function filter(array $filters, int $perPage = 15)
    {
        $query = Invoice::query()->with(['payments']);


        if (!empty($filters['tenant_ids'])) {
            $query->whereIn('tenant_id', (array) $filters['tenant_ids']);
        }

        if (!empty($filters['contract_id'])) {
            $query->where('contract_id', $filters['contract_id']);
        }
        if (!empty($filters['amount'])) {
            $query->whereHas('payments', function ($q) use ($filters) {
                $q->where('amount', '<=', $filters['amount']);
            });
        }
        if (!empty($filters['status'])) {
            $query->whereIn('status', (array) $filters['status']);
        }

        if (!empty($filters['due_date_from'])) {
            $query->where('due_date', '>=', $filters['due_date_from']);
        }

        if (!empty($filters['due_date_to'])) {
            $query->where('due_date', '<=', $filters['due_date_to']);
        }
        if (!empty($filters['payment_methods'])) {
            // dd($filters['payment_methods']);
            $query->whereHas('payments', function ($q) use ($filters) {
                $q->whereIn('payment_method', (array) $filters['payment_methods']);
            });
        }
        if (!empty($filters['paid_at_from'])) {
            $query->whereHas('payments', function ($q) use ($filters) {
                $q->where('paid_at', '>=', $filters['paid_at_from']);
            });
        }

        if (!empty($filters['paid_at_to'])) {
            $query->whereHas('payments', function ($q) use ($filters) {
                $q->where('paid_at', '<=', $filters['paid_at_to']);
            });
        }

        if (!empty($filters['reference_number'])) {
            $query->whereHas('payments', function ($q) use ($filters) {
                $q->where('reference_number', $filters['reference_number']);
            });
        }
        return $query->paginate($perPage);
    }
}