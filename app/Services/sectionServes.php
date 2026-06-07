<?php

namespace App\Services;

use App\Models\sections;

class sectionServes{

public function index(){
      return sections::all();
}
public function storeSection($request){
   
        $sections = sections::create([
            'name'=>$request->name,
            'note'=>$request->note,
        ]);

return $sections;

}

public function updateSection($request,$id){
 $sections = sections::findorfail($id);

          $sections->update([
        'name' => $request->name,
        'note' => $request->note,
    ]);
    return $sections;

}
    public function destroy($id)
    {
           $sections = sections::findOrFail($id);
           $sections->delete(); 

      
    }

}