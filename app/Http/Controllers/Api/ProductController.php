<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\sections;
use App\Models\products;
use App\Services\productServes;
use App\Traits\ApiTrait;

class ProductController extends Controller
{
    use ApiTrait;

    public function __construct(protected productServes $productserves)
    {
        $this->productserves = $productserves;
    }
    
    public function index()
    {
         $sections = $this->productserves->index();
         return $this->apiResponse($sections, "ok" ,200);

    }

 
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
       $products = $this->productserves->store($request);
        return $this->apiResponse($products,'added success fully',200);

    }

  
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
         
    $products = $this->productserves->update($request,$id);
    return $this->apiResponse($products, 'update successfully', 200);


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
          $destroy = $this->productserves->destroy($id);

        return $this->apiResponse($destroy,'Delete successfully' , 200);
    }
}
