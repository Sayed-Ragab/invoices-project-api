<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\sectionRequest;
use App\Models\sections;
use App\Services\sectionServes;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;

class sectionController extends Controller
{
   use ApiTrait;

   public function __construct(protected sectionServes $sectionServes)
   {
    $this->sectionServes = $sectionServes;
   }
    public function index()
    {
        $sections = $this->sectionServes->index();
         return $this->apiResponse($sections, "ok" ,200);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        
    }

    
    public function store(sectionRequest $request)
    {
        $sections = $this->sectionServes->storeSection($request);
        return $this->apiResponse($sections,'added success fully',200);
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

            $sections = $this->sectionServes->storeSection($request);

         
          return $this->apiResponse($sections , 'update successfully', 200);
      
    }

   
    public function destroy($id)
    {
            $sections = $this->sectionServes->storeSection($id);

        return $this->apiResponse($sections,'Delete successfully' , 200);
    }
}
