<?php

namespace App\Repositories;

use App\Models\invoices;
use App\Repositories\Interfaces\InvoiceRepositoryInterface;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function getAll()
    {
        return invoices::all();
    }

    public function findById(int $id): ?invoices
    {
        return invoices::find($id);
    }

    public function findWithRelations(int $id): ?invoices
    {
        return invoices::with(['invoice_details', 'attachments'])->find($id);
    }

    public function create(array $data): invoices
    {
        return invoices::create($data);
    }

    public function update(invoices $invoice, array $data): invoices
    {
        $invoice->update($data);
        return $invoice;
    }

    public function forceDelete(invoices $invoice): void
    {
        $invoice->forceDelete();
    }

    public function softDelete(invoices $invoice): void
    {
        $invoice->delete();
    }
}
