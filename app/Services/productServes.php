<?php


namespace App\Services;

use App\Models\products;
use Illuminate\Support\Facades\DB;

class productServes{

    public function index(){

        return products::all();
    }

    public function store($request){
         $products =  products::create([
            'Product_name' => $request->Product_name,
            'section_id' => $request->section_id,
            'description' => $request->description,
        ]);

        return $products;
    }

    public function update($request, $id)
    {
          $sectionId =  DB::table('sections')->where('id', $request->section_id)->value('id');
          
       $update = DB::table('products')->where('id', $id)->update([
        'product_name' => $request->product_name,
        'description'  => $request->description,
        'section_id'   => $sectionId,
    ]);
        return $update;   
    }


        public function destroy($id)
    {
          $destroy = DB::table('products')->where('id', $id)->delete();
        return $destroy;

    }
}