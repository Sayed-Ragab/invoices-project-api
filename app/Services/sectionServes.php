<?php

namespace App\Services;

use App\Http\Requests\sectionRequest;
use App\Models\sections;
use GuzzleHttp\Psr7\Request;

class SectionServices
{
    public function index(){
         return sections::all();
    }
    public function store(sectionRequest $request){

            $sections =   sections::create([
                'name' => $request->name,
                'note' => $request->note,
               

            ]);
            return $sections;

    }
    public function update(sectionRequest $request,$id){

      $sections = sections::find($id);
      $sections->update([
        'name' => $request->name,
        'note' => $request->note,
      ]);
       return $sections;
    }
    public function destroy($id){
        
        $sections = sections::findOrFail($id);
        $sections->delete();

        return $sections;

    }
}

