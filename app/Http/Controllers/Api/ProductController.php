<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\sections;
use App\Models\products;
use App\Services\productServices;
use App\Traits\ApiTrait;

class ProductController extends Controller
{
    use ApiTrait;

    public function __construct(protected productServices $productservices)
    {
        $this->productservices = $productservices;
    }
    
    public function index()
    {
         $sections = $this->productservices->index();
         return $this->apiResponse($sections, "ok" ,200);

    }

 
    public function create()
    {
        //
    }

    
    public function store(ProductRequest $request)
    {
       $products = $this->productservices->store($request->validated());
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

   
    public function update(ProductRequest $request, $id)
    {
         
    $products = $this->productservices->update($request->validated(),$id);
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
          $destroy = $this->productservices->destroy($id);

        return $this->apiResponse($destroy,'Delete successfully' , 200);
    }
}
