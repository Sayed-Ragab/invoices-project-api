<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\sectionRequest;
use App\Models\sections;
use App\Services\SectionServices;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;

class sectionController extends Controller
{
   use ApiTrait;

   public function __construct(protected SectionServices $sectionServes)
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
        $section = $this->sectionServes->store($request->validated());
        return $this->apiResponse($section, 'Added successfully', 201);
    }

   
    public function show($id)
    {
        //
    }

  
    public function edit($id)
    {
        //
    }

 
    public function update(sectionRequest $request, $id)
    {

            $sections = $this->sectionServes->update($id, $request->validated());

         
          return $this->apiResponse($sections , 'update successfully', 200);
      
    }

   
    public function destroy(int $id)
    {
            $sections = $this->sectionServes->destroy($id);

        return $this->apiResponse($sections,'Delete successfully' , 200);
    }
}
