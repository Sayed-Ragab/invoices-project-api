<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\InvoicesDetailsServices;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class invoicesDetailsController extends Controller
{
    use ApiTrait;
    public function __construct(protected InvoicesDetailsServices $invoices_details_services)
    {
        $this->invoices_details_services = $invoices_details_services;
    }
       
   public function open_file($invoice_number, $file_name)
{
    $fileData = $this->invoices_details_services->open_file($invoice_number, $file_name);

    if (!$fileData) {
        return $this->apiResponse(null, 'File not found', 404);
    }

    return response($fileData['file'], 200)->header('Content-Type', $fileData['type']);
}

public function download($invoice_number, $file_name)
{
  

      $absolutePath = $this->invoices_details_services->download($invoice_number, $file_name);

      if (!$absolutePath) {
        return $this->apiResponse(null, 'File not Found', 404);
    }


    return response()->download(
       $absolutePath,
        $file_name,
        [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$file_name.'"',
        ]
    );
}
}
