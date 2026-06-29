<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\invoicesRequest;
use App\Models\invoice_attachments;
use App\Models\invoices_details;
use App\Models\invoices;
use App\Services\InvoicesServices;
use App\Services\invoicessServices;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class invoicesController extends Controller
{
    use ApiTrait;

public function __construct(protected invoicesServices  $invoiceService) 
    {
        $this->invoiceService = $invoiceService;
    }

    public function index()
    {
         $insret = $this->invoiceService->index();
        return $this->apiResponse($insret,'ok',200);
    }


    public function create()
    {
        //
    }


    public function store(invoicesRequest $request)
    {
        $insret = $this->invoiceService->storeinvoices($request);
     

        return $this->apiResponse($insret, 'added Successfully', 200);
            
    }

   
public function show(int $id)
{
 
    $data = $this->invoiceService->showinvoices($id);

    if (!$data) {
        return $this->apiResponse(
            null,
            'Invoice not found',
            404
        );
    }

    return $this->apiResponse($data, 'added Successfully', 200);
}
   

    public function edit($id)
    {
        //
    }

   
   public function update(Request $request, int $id)
{
    $update = $this->invoiceService->updateinvoices($request, $id);
    
    return $this->apiResponse($update, 'ok', 200);
}

 
public function change_status(int $id, Request $request)
{

     $invoice = $this->invoiceService->changeinvoicesStatus($id, $request);

 
    return $this->apiResponse($invoice, 'ok', 200);
}


    public function destroy(int $id)
    {
      $invoices = $this->invoiceService->destroyinvoices($id);

      if (!$invoices) {
        return $this->apiResponse(null, 'not found', 404);
    }

       return $this->apiResponse($invoices, 'ok', 200);

    }


    public function archive(int $id)
    {
       $invoice = $this->invoiceService->archiveinvoices($id);
       
       if (!$invoice) {
            return $this->apiResponse(null,'data not found ',404);
        }
        return $this->apiResponse($invoice,'ok',200);
    }



    

    public function Print_invoice(int $id)
    {
       $invoices = $this->invoiceService->printinvoices($id);
        if (!$invoices) {
            return $this->apiResponse(null,'data not found',404);
        }

        return $this->apiResponse($invoices,'print successfully',200);
    }
}
