<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class InvoicesDetailsServices{
 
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