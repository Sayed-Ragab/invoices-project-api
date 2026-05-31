<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\invoices;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;

class invoicesArchiveController extends Controller
{
    use ApiTrait;

    public function index()
    {
         $invoices = invoices::onlyTrashed()->get();
         return $this->ApiResponse($invoices,"ok",200);
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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
       $invoice = invoices::withTrashed()->find($id);

    if (!$invoice) {
       return $this->ApiResponse($invoice,"not found",404);
    }

    $invoice->restore();

     return $this->ApiResponse($invoice,"Data updated successfully",200);

    }

    
    public function destroy($id)
    {
         $invoice = invoices::withTrashed()->find($id);

    if (!$invoice) {

         return $this->ApiResponse($invoice,"not found",404);
    }

    $invoice->forceDelete();

      return $this->ApiResponse($invoice,"Delete successfully",200);

    }
}
