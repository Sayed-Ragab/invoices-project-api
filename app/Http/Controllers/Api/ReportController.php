<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\invoices;
use App\Services\ReportServices;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    use ApiTrait;
    public function __construct(protected ReportServices $reportservices)
    {
        $this->reportservices = $reportservices;
    }

    public function search(Request $request){
     
        $query =$this->reportservices->search($request);

        
        return $this->apiResponse($query, 'Search results retrieved successfully', 200);
         
   
    }
    
}
