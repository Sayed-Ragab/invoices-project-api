<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\invoices;
use Illuminate\Http\Request;

class ReportController extends Controller
{

    public function search(Request $request){
     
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

         return response()->json([
        'success' => true,
        'count' => $query->count(),
        'data' => $query->get()
    ]);
    }
}
