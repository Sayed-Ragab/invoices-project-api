<?php

namespace App\Services;

use App\Models\invoices;

class ArchiveServices
{

    public function index()
    {
        return invoices::onlyTrashed()->get();
    }

    public function restore($id)
    {
        $invoice = invoices::withTrashed()->find($id);
        if (!$invoice) {
            return null;
        }
        return $invoice;
    }
    public function forceDeleteInvoice($id)
    {

        $invoice = invoices::withTrashed()->find($id);
        if (!$invoice) {
            return null;
        }
        $invoice->forceDelete();

        return $invoice;
    }
}
