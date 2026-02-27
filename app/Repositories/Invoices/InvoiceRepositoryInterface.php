<?php

namespace App\Repositories\Invoices;

use App\DTos\CreateInvoiceDTO;

interface InvoiceRepositoryInterface
{
    public function all();
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function filter(array $filters, int $perPage = 15);
}
