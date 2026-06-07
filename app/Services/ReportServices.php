<?php


namespace App\Services;

use App\Models\invoices;

class ReportServices{

      public function search($request){
     
        $query = invoices::query();

        if($request->status){
             $query->where('status', $request->status);
        }

        if($request->start_at && $request->end_at){ 
            $query->whereBetween('invoice_Date', [
            $request->start_at,
            $request->end_at
        ]);
        }
return $query->get();
    }

}