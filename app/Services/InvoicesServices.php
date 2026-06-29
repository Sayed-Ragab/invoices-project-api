<?php

namespace App\Services;

use App\Http\Requests\invoicesRequest;
use App\Models\invoice_attachments;
use App\Models\invoices_details;
use App\Models\invoices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class invoicesServices
{

    public function index()
    {
      $invoices = Cache::remember('all_invoices',3000,function(){
         return DB::table('invoices')->get();
        });

        return $invoices;
    }

    public function storeinvoices(invoicesRequest $request): invoices
    {
        $financials = $this->calculateFinancials(
            $request->Amount_Commission,
            $request->Rate_VAT,
            $request->Discount
        );

        $invoices = invoices::create([
            'invoices_number'    => $request->invoices_number,
            'invoices_Date'      => $request->invoices_Date,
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

        $this->createinvoicesDetail($invoices, [
            'status'       => 'Unpaid',
            'value_status' => 2,
            'section'      => $request->section,
            'note'         => $request->note,
        ]);

        if ($request->hasFile('pic')) {
            $this->storeAttachment($request, $invoices);
        }
        Cache::forget('all_invoices');

        return $invoices;
    }

    public function showinvoices($id): ?array
    {
       $invoices = Cache::remember(
    'invoices'.$id,
    now()->addMinutes(30),
    function () use($id){
        return invoices::with(['invoices_details', 'attachments'])->find($id);
    }
);

        if (!$invoices) {
            return null;
        }

        return [
            'id'                => $invoices->id,
            'invoices_number'    => $invoices->invoices_number,
            'invoices_Date'      => $invoices->invoices_Date,
            'Due_date'          => $invoices->Due_date,
            'product'           => $invoices->product,
            'section_id'        => $invoices->section_id,
            'Amount_collection' => $invoices->Amount_collection,
            'Amount_Commission' => $invoices->Amount_Commission,
            'Discount'          => $invoices->Discount,
            'Value_VAT'         => $invoices->Value_VAT,
            'Rate_VAT'          => $invoices->Rate_VAT,
            'Total'             => $invoices->Total,
            'Status'            => $invoices->Status,
            'value_status'      => $invoices->value_status,
            'note'              => $invoices->note,
            'payment_date'      => $invoices->payment_date,
            'created_at'        => $invoices->created_at,

            'invoices_details' => $invoices->invoices_details->map(fn($detail) => [
                'id'      => $detail->id,
                'product' => $detail->product,
            ]),

            'attachments' => $invoices->attachments->map(fn($attachment) => [
                'id'        => $attachment->id,
                'file_name' => $attachment->file_name,
                'file_url'  => asset('Attachments/' . $attachment->invoices_number . '/' . $attachment->file_name),
            ]),
        ];
    }

    public function updateinvoices(Request $request, int $id): invoices
    {
        $invoices = invoices::findOrFail($id);

        $financials = $this->calculateFinancials(
            $request->Amount_Commission,
            $request->Rate_VAT,
            $request->Discount
        );

        $invoices->update([
            'invoices_number'    => $request->invoices_number,
            'invoices_Date'      => $request->invoices_Date,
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

        return $invoices;
    }

    public function changeinvoicesStatus(int $id, Request $request): invoices
    {
        $invoices = invoices::findOrFail($id);

        if ($request->status === 'paid') {
            $invoices->update([
                'value_status' => 1,
                'Status'       => 'paid',
                'payment_date' => $request->payment_date,
            ]);

            $this->createinvoicesDetail($invoices, [
                'status'       => 'paid',
                'value_status' => 1,
                'section'      => $request->section,
                'note'         => $request->note,
                'payment_date' => $request->payment_date,
            ]);
        }

        return $invoices->fresh();
    }

    public function destroyinvoices(int $id): ?invoices
    {
        $invoices = invoices::find($id);

        if (!$invoices) {
            return null;
        }

        $this->deleteAttachmentFiles($id);
        $invoices->forceDelete();

        return $invoices;
    }

    public function archiveinvoices(int $id): ?invoices
    {
        $invoices = invoices::find($id);

        if (!$invoices) {
            return null;
        }

        $invoices->delete(); // Soft Delete

        return $invoices;
    }

    public function printinvoices(int $id): ?invoices
    {
        return invoices::find($id);
    }



    private function calculateFinancials(float $amountCommission, float $rateVat, float $discount): array
    {
        $commissionAfterDiscount = $amountCommission - $discount;
        $valueVat                = $commissionAfterDiscount * $rateVat / 100;
        $total                   = round($valueVat + $commissionAfterDiscount, 2);

        return [
            'value_vat' => $valueVat,
            'total'     => $total,
        ];
    }

    private function createinvoicesDetail(invoices $invoices, array $extra): invoices_details
    {
        return invoices_details::create(array_merge([
            'invoicess_id'    => $invoices->id,
            'invoices_number' => $invoices->invoices_number,
            'product'        => $invoices->product,
        ], $extra));
    }

    private function storeAttachment(Request $request, invoices $invoices): void
    {
        $file     = $request->file('pic');
        $filename = $file->getClientOriginalName();

        $file->move(public_path('Attachments/' . $invoices->invoices_number), $filename);

        invoices_details::create([
            'file_name'      => $filename,
            'invoices_number' => $invoices->invoices_number,
            'invoices_id'     => $invoices->id,
        ]);
    }

    private function deleteAttachmentFiles(int $invoicesId): void
    {
        $attachment = invoice_attachments::where('invoices_id', $invoicesId)->first();

        if ($attachment && !empty($attachment->invoices_number)) {
            $directory = public_path('Attachments/' . $attachment->invoices_number);
            if (is_dir($directory)) {
                array_map('unlink', glob("$directory/*.*"));
                rmdir($directory);
            }
        }
    }
}
