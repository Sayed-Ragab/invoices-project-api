<?php

namespace App\Services;

use App\Http\Requests\invoicesRequest;
use App\Models\invoice_attachments;
use App\Models\invoices;
use App\Models\invoices_details;
use App\Repositories\Interfaces\InvoiceRepositoryInterface;
use Illuminate\Http\Request;

class InvoicesServices
{
    public function __construct( protected InvoiceRepositoryInterface $invoiceRepo) {}


    public function index()
    {
        return $this->invoiceRepo->getAll();
    }

    public function storeInvoice(invoicesRequest $request): invoices
    {
        $financials = $this->calculateFinancials(
            $request->Amount_Commission,
            $request->Rate_VAT,
            $request->Discount
        );

        $invoice = $this->invoiceRepo->create([
            'invoice_number'    => $request->invoice_number,
            'invoice_Date'      => $request->invoice_Date,
            'Due_date'          => $request->Due_date,
            'product'           => $request->product,
            'section_id'        => $request->section_id,
            'Amount_collection' => $request->Amount_collection,
            'Amount_Commission' => $request->Amount_Commission,
            'Discount'          => $request->Discount,
            'Value_VAT'         => $financials['value_vat'],
            'Rate_VAT'          => $request->Rate_VAT,
            'Total'             => $financials['total'],
            'Status'            => 'Unpaid',
            'value_status'      => 2,
            'note'              => $request->note,
        ]);

        $this->createInvoiceDetail($invoice, [
            'status'       => 'Unpaid',
            'value_status' => 2,
            'section'      => $request->section,
            'note'         => $request->note,
        ]);

        if ($request->hasFile('pic')) {
            $this->storeAttachment($request, $invoice);
        }

        return $invoice;
    }

    public function showInvoice(int $id): ?array
    {
        $invoice = $this->invoiceRepo->findWithRelations($id);

        if (!$invoice) {
            return null;
        }

        return [
            'id'                => $invoice->id,
            'invoice_number'    => $invoice->invoice_number,
            'invoice_Date'      => $invoice->invoice_Date,
            'Due_date'          => $invoice->Due_date,
            'product'           => $invoice->product,
            'section_id'        => $invoice->section_id,
            'Amount_collection' => $invoice->Amount_collection,
            'Amount_Commission' => $invoice->Amount_Commission,
            'Discount'          => $invoice->Discount,
            'Value_VAT'         => $invoice->Value_VAT,
            'Rate_VAT'          => $invoice->Rate_VAT,
            'Total'             => $invoice->Total,
            'Status'            => $invoice->Status,
            'value_status'      => $invoice->value_status,
            'note'              => $invoice->note,
            'payment_date'      => $invoice->payment_date,
            'created_at'        => $invoice->created_at,

            'invoice_details' => $invoice->invoice_details->map(fn($detail) => [
                'id'      => $detail->id,
                'product' => $detail->product,
            ]),

            'attachments' => $invoice->attachments->map(fn($attachment) => [
                'id'        => $attachment->id,
                'file_name' => $attachment->file_name,
                'file_url'  => asset('Attachments/' . $attachment->invoice_number . '/' . $attachment->file_name),
            ]),
        ];
    }

    public function updateInvoice(Request $request, int $id): invoices
    {
        $invoice = $this->invoiceRepo->findById($id);

        abort_if(!$invoice, 404, 'Invoice not found');

        $financials = $this->calculateFinancials(
            $request->Amount_Commission,
            $request->Rate_VAT,
            $request->Discount
        );

        return $this->invoiceRepo->update($invoice, [
            'invoice_number'    => $request->invoice_number,
            'invoice_Date'      => $request->invoice_Date,
            'Due_date'          => $request->Due_date,
            'product'           => $request->product,
            'section_id'        => $request->section_id,
            'Amount_collection' => $request->Amount_collection,
            'Amount_Commission' => $request->Amount_Commission,
            'Discount'          => $request->Discount,
            'Value_VAT'         => $financials['value_vat'],
            'Rate_VAT'          => $request->Rate_VAT,
            'Total'             => $financials['total'],
            'note'              => $request->note,
        ]);
    }

    public function changeInvoiceStatus(int $id, Request $request): invoices
    {
        $invoice = $this->invoiceRepo->findById($id);

        abort_if(!$invoice, 404, 'Invoice not found');

        if ($request->status === 'paid') {
            $this->invoiceRepo->update($invoice, [
                'value_status' => 1,
                'Status'       => 'paid',
                'payment_date' => $request->payment_date,
            ]);

            $this->createInvoiceDetail($invoice, [
                'status'       => 'paid',
                'value_status' => 1,
                'section'      => $request->section,
                'note'         => $request->note,
                'payment_date' => $request->payment_date,
            ]);
        }

        return $invoice->fresh();
    }

    public function destroyInvoice(int $id): ?invoices
    {
        $invoice = $this->invoiceRepo->findById($id);

        if (!$invoice) {
            return null;
        }

        $this->deleteAttachmentFiles($id);

        $this->invoiceRepo->forceDelete($invoice);

        return $invoice;
    }

    public function archiveInvoice(int $id): ?invoices
    {
        $invoice = $this->invoiceRepo->findById($id);

        if (!$invoice) {
            return null;
        }

        $this->invoiceRepo->softDelete($invoice);

        return $invoice;
    }

    public function printInvoice(int $id): ?invoices
    {
        return $this->invoiceRepo->findById($id);
    }

 

    private function calculateFinancials(
        float $amountCommission,
        float $rateVat,
        float $discount
    ): array {
        $commissionAfterDiscount = $amountCommission - $discount;
        $valueVat = $commissionAfterDiscount * $rateVat / 100;
        $total    = round($valueVat + $commissionAfterDiscount, 2);

        return [
            'value_vat' => $valueVat,
            'total'     => $total,
        ];
    }

    private function createInvoiceDetail(invoices $invoice, array $extra)
    {
        return invoices_details::create(array_merge([
            'invoices_id'    => $invoice->id,
            'invoice_number' => $invoice->invoice_number,
            'product'        => $invoice->product,
        ], $extra));
    }

    private function storeAttachment(Request $request, invoices $invoice): void
    {
        $file     = $request->file('pic');
        $filename = $file->getClientOriginalName();

        $file->move(public_path('Attachments/' . $invoice->invoice_number), $filename);

        invoice_attachments::create([
            'file_name'      => $filename,
            'invoice_number' => $invoice->invoice_number,
            'invoice_id'     => $invoice->id,
        ]);
    }

    private function deleteAttachmentFiles(int $invoiceId): void
    {
        $attachment = invoice_attachments::where('invoice_id', $invoiceId)->first();

        if ($attachment && !empty($attachment->invoice_number)) {
            $directory = public_path('Attachments/' . $attachment->invoice_number);
            if (is_dir($directory)) {
                array_map('unlink', glob("$directory/*.*"));
                rmdir($directory);
            }
        }
    }
}
