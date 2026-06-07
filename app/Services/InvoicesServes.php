<?php

namespace App\Services;
use App\Models\invoice_attachments;
use App\Models\invoices_details;
use App\Models\invoices;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InvoicesServes{

public function index(){

    return invoices::all();
}

public function storeInvoices($request){

    $Amount_collection = $request->Amount_collection;
        $Amount_Commission = $request->Amount_Commission;
        $Rate_VAT = $request->Rate_VAT;
        $Discount = $request->Discount;
        $Amount_Commission2 = $Amount_Commission - $Discount;
        $value_vat = $Amount_Commission2 * $Rate_VAT / 100;
        $total = round($value_vat + $Amount_Commission2, 2);

        $insret = DB::table('invoices')->insert([
            'invoice_number' => $request->invoice_number,
            'invoice_Date' => $request->invoice_Date,
            'Due_date' => $request->Due_date,
            'product' => $request->product,
            'section_id' => $request->section_id,
            'Amount_collection' => $request->Amount_collection,
            'Amount_Commission' => $request->Amount_Commission,
            'Discount' => $request->Discount,
            'Value_VAT' => $value_vat,
            'Rate_VAT' => $request->Rate_VAT,
            'Total' => $total,
            'Status' => 'Unpaid',
            'value_status' => 2,
            'note' => $request->note,
        ]);

        $invoices_id = invoices::latest()->first()->id;
        invoices_details::create([
            'invoices_id' => $invoices_id,
            'invoice_number' => $request->invoice_number,
            'product' => $request->product,
            'section' => $request->section,
            'status' => 'Unpaid',
            'value_status' => 2,
            'note' => $request->note,
        ]);

        if ($request->hasFile('pic')) {
            $invoices_id = invoices::latest()->first()->id;
            $image = $request->file('pic');
            $filename = $image->getClientOriginalName();
            $invoice_number = $request->invoice_number;

            $attachments = new invoice_attachments();
            $attachments->file_name = $filename;
            $attachments->invoice_number = $invoice_number;
            $attachments->invoice_id = $invoices_id;
            $attachments->save();

            $imageName = $request->pic->getClientOriginalName();
            $request->pic->move(public_path('Attachments/' . $invoice_number), $imageName);
        }




}

public function showInvoice($id)
{
    
    $invoice = invoices::with([
        'invoice_details',
        'attachments'
    ])->find($id);

    
    if (!$invoice) {
        return null;
    }

        $data = [
         'id' => $invoice->id,
         'invoice_number' => $invoice->invoice_number,
         'invoice_Date' => $invoice->invoice_Date,
         'Due_date' => $invoice->Due_date,
         'product' => $invoice->product,
         'section_id' => $invoice->section_id,
         'Amount_collection' => $invoice->Amount_collection,
         'Amount_Commission' => $invoice->Amount_Commission,
         'Discount' => $invoice->Discount,
         'Value_VAT' => $invoice->Value_VAT,
         'Rate_VAT' => $invoice->Rate_VAT,
         'Total' => $invoice->Total,
         'Status' => $invoice->Status,  
         'Value_Status' => $invoice->Value_Status,
         'note' => $invoice->note,
         'payment_date' => $invoice->payment_date,
         'created_at' => $invoice->created_at,
 
        'invoice_details' => $invoice->invoice_details->map(function ($detail) {
            return [
                'id' => $detail->id,
                'product'=>$detail->product
            ];
        }),

        'attachments' => $invoice->attachments->map(function ($attachment) {
            return [
                'id' => $attachment->id,
                'file_name' => $attachment->file_name,
                'file_url' => asset('Attachments/' . $attachment->file_name),
            ];
        }),
    ];

    return $data;
}

public function updateInvoice($request, $id)
{
    
    $update = DB::table('invoices')
        ->where('id', $id)
        ->update([
            'invoice_number' => $request->invoice_number,
            'invoice_Date' => $request->invoice_Date,
            'Due_date' => $request->Due_date,
            'product' => $request->product,
            'section_id' => $request->section_id,
            'Amount_collection' => $request->Amount_collection,
            'Amount_Commission' => $request->Amount_Commission,
            'Discount' => $request->Discount,
            'Value_VAT' => $request->Value_VAT,
            'Rate_VAT' => $request->Rate_VAT,
            'Total' => $request->Total,
            'note' => $request->note,
        ]);

    return $update;
}

public function changeInvoiceStatus($id, $request)
{
       $invoice = invoices::findOrFail($id);

       if ($request->status === 'paid') {

        $invoice->update([
            'value_status' => 1,
            'status' => 'paid',
            'payment_date' => $request->payment_date,
        ]);

        invoices_details::create([
            'invoices_id' => $invoice->id,
            'invoice_number' => $invoice->invoice_number,
            'product' => $request->product,
            'section' => $request->section,
            'status' => 'paid',
            'value_status' => 1,
            'note' => $request->note,
            'payment_date' => $request->payment_date,
        ]);
    }

   
    return $invoice;
}
public function destroyInvoice($id)
{
    $invoices = invoices::where('id', $id)->first();
    
    if (!$invoices) {
        return null;
    }

    $Details = invoice_attachments::where('invoice_id', $id)->first();
    if (!empty($Details->invoice_number)) {
        Storage::disk('Attachments')->deleteDirectory($Details->invoice_number);
    }

    $invoices->forceDelete();

    return $invoices;
}
public function archiveInvoice($id){
$invoice = invoices::find($id);
    if (!$invoice) {
        return null;
    }
    $invoice->delete();

    return $invoice;

}
public function printInvoice($id)
{
     $invoices = invoices::where('id', $id)->first();
    
      if (!$invoices) {
        return null;
    }

   
    return $invoices;
}
}
