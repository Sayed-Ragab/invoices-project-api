<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\sections;
use App\Models\products;

class ProductController extends Controller
{
    
    public function index()
    {
       
        $products = products::all();

        return response()->json([
        
            'products'=>$products

        ],200);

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
       $products =  Products::create([
            'Product_name' => $request->Product_name,
            'section_id' => $request->section_id,
            'description' => $request->description,
        ]);

        return response()->json([
            'message'=>'product created successfully',
            'data'=>$products
        ],201);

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
          $sectionId =  DB::table('sections')->where('id', $request->section_id)->value('id');
            if (!$sectionId) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid section_id'
        ], 422);
    }
          
       $update = DB::table('products')->where('id', $id)->update([
        'product_name' => $request->product_name,
        'description'  => $request->description,
        'section_id'   => $sectionId,
    ]);
         return response()->json(['success' => true, 'message' => 'update successfully']);


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
          DB::table('products')->where('id', $id)->delete();
   
    return response()->json([
        'success' => true,
        'message' => 'delete successfully'
    ], 200);
    }
}
