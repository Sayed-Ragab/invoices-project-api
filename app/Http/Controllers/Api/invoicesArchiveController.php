<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\invoices;
use App\Services\ArchiveServices;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;

class invoicesArchiveController extends Controller
{
    use ApiTrait;

    public function __construct(protected ArchiveServices $archive_services)
    {
        $this->archive_services = $archive_services;
    }
    public function index()
    {
          $invoices = $this->archive_services->index();
         return $this->ApiResponse($invoices,"ok",200);
        
    }


    public function create()
    {
        //
    }

 
    public function store(Request $request)
    {
        
    }

 
    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        //
    }


    public function update(Request $request, $id)
    {
      

    $invoice = $this->archive_services->restore($id);

    if (!$invoice) {
        return $this->apiResponse(null, "Invoice not found", 404);
    }

    return $this->apiResponse($invoice, "Data restored successfully", 200);

    }

    
    public function destroy($id)
    {
       $invoice = $this->archive_services->forceDeleteInvoice($id);
    if (!$invoice) {

       return $this->apiResponse(null, "Invoice not found", 404);
    }
      return $this->ApiResponse($invoice,"Delete successfully",200);

    }
}
