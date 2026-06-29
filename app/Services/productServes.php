<?php


namespace App\Services;

use App\Models\products;
use App\Models\sections;
use Illuminate\Support\Facades\DB;

class productServices{
     
public function index(){

 return products::with('section')->get();
}

public function store($request){
 $products = products::create([
            'product_name' => $request->product_name,
            'section_id' => $request->section_id,
            'description' => $request->description,
        ]);
        return $products;
}

public function update($request){
$id = sections::where('name', $request->name)->first()->id;

       $products = products::findOrFail($request->id);

       $products->update([
       'Product_name' => $request->Product_name,
       'description' => $request->description,
       'section_id' => $id,
       ]);

       return $products;

}
public function destroy($request){
 
  $products = products::findOrFail($request->id);
    $products->delete();

    return $products;
}



    




}