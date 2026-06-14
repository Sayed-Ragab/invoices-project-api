<?php

namespace App\Repositories\Interfaces;

use App\Models\invoices;

interface InvoiceRepositoryInterface
{
    public function getAll();
    public function findById(int $id): ? invoices;
    public function findWithRelations(int $id): ? invoices;
    public function create(array $data): invoices;
    public function update(invoices $invoice, array $data): invoices;
    public function forceDelete(invoices $invoice): void;
    public function softDelete(invoices $invoice): void;
}
