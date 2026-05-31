<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\sectionRequest;
use App\Models\sections;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;

class sectionController extends Controller
{
   use ApiTrait;
    public function index()
    {
        $sections = sections::all();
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(sectionRequest $request)
    {
        $sections = sections::create([
            'name'=>$request->name,
            'note'=>$request->note,
        ]);
        return $this->apiResponse($sections,'added success fully',200);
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

  
    public function edit($id)
    {
        //
    }

 
    public function update(Request $request, $id)
    {
          $sections = sections::findorfail($id);

        return $this->apiResponse(
           $sections,
           'update successfully',
         200);
      
    }

   
    public function destroy($id)
    {
         $section = sections::findOrFail($id);
        $section->delete(); 

        return $this->apiResponse(
           $section,
           'Delete successfully',
         200);
    }
}
