<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\invoicesRequest;
use App\Models\invoice_attachments;
use App\Models\invoices_details;
use App\Models\invoices;
use App\Services\InvoicesServices;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class invoicesController extends Controller
{
    use ApiTrait;

public function __construct(protected InvoicesServices  $invoiceService) 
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
        $insret = $this->invoiceService->storeInvoice($request);
     

        return $this->apiResponse($insret, 'added Successfully', 200);
            
    }

   
public function show($id)
{
 
    $data = $this->invoiceService->showInvoice($id);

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

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function update(Request $request, $id)
{
    $update = $this->invoiceService->updateInvoice($request, $id);
    
    return $this->apiResponse($update, 'ok', 200);
}

 
public function change_status($id, Request $request)
{

     $invoice = $this->invoiceService->changeInvoiceStatus($id, $request);

 
    return $this->apiResponse($invoice, 'ok', 200);
}


    public function destroy($id)
    {
      $invoices = $this->invoiceService->destroyInvoice($id);

      if (!$invoices) {
        return $this->apiResponse(null, 'not found', 404);
    }

       return $this->apiResponse($invoices, 'ok', 200);

    }


    public function archive($id)
    {
       $invoice = $this->invoiceService->archiveInvoice($id);
       
       if (!$invoice) {
            return $this->apiResponse(null,'data not found ',404);
        }
        return $this->apiResponse($invoice,'ok',200);
    }



    

    public function Print_invoice($id)
    {
       $invoices = $this->invoiceService->printInvoice($id);
        if (!$invoices) {
            return $this->apiResponse(null,'data not found',404);
        }

        return $this->apiResponse($invoices,'print successfully',200);
    }
}
