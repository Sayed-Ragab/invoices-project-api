<?php

namespace App\Services;

use App\Models\invoice_attachments;
use Illuminate\Support\Facades\Storage;
use Spatie\QueryBuilder\QueryBuilder;

class InvoicesDetailsServices{
 public function index(){
    $invoices = QueryBuilder::for(invoice_attachments::class)
    ->allowedFilters('status', 'values_status')
    ->get();
    return $invoices;
 }
  public function open_file($invoice_number, $file_name)
    {
    $filePath = $invoice_number . '/' . $file_name;

    if (!Storage::disk('Attachments')->exists($filePath)) {
        return response()->json(['message' => 'File not found'], 404);
    }

    $file = Storage::disk('Attachments')->get($filePath);
    $type = Storage::disk('Attachments')->mimeType($filePath);
    return [
            'file' => $file,
            'type' => $type
        ];
   
}

public function download($invoice_number, $file_name){
      $filePath = $invoice_number . '/' . $file_name;

    $disk = Storage::disk('Attachments');

    if (!$disk->exists($filePath)) {
        return null;
    }

    return $disk->path($filePath);

}

}