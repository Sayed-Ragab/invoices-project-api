<?php

namespace App\Traits;

trait ApiTrait
{
    public function apiResponse($data = null, $massage = null, $status=null)
    {
       
        $array = [
            'data'=>$data,
            'message'=>$massage,
            'status'=>$status
        ];

        return response($array,$status);
    }
}