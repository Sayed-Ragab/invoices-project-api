<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function Register(RegisterRequest $request){

    $user = User::create([
            'name'     => $request['name'],
            'email'    => $request['email'],
            'password' => Hash::make($request['password']),
        ]);
        $token = Auth::guard('api')->login($user);
        return $this->respondWithToken($token);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        if(! $token = Auth::guard('api')->attempt($credentials)){

            return response()->json([
                'error' => 'البيانات غير صحيحه يجب الادخال مره اخري'
            ], 401);

        }
        return $this->respondWithToken($token);
    }

    public function logout()
{
    Auth::guard('api')->logout();

    return response()->json([
        'message' => 'تم تسجيل الخروج بنجاح'
    ]);
}

    protected function respondWithToken($token)
    {
        return response()->json([
            'status'       => 'success',
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => Auth::guard('api')->factory()->getTTL() * 60, 
            'user'         => Auth::guard('api')->user()
        ], 200);
    }

}
