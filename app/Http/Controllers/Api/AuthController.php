<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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
        $key = 'login:'. Str::lower($request->email).'|'.$request->ip();
        if(RateLimiter::tooManyAttempts($key,5)){
                  return response()->json([
            'error' => 'Too many attempts. Try again later.'
        ], 429);
    }
        

        $credentials = $request->validated();
        if(! $token = Auth::guard('api')->attempt($credentials)){
            RateLimiter::hit($key, 60);

            return response()->json([
                'error' => 'البيانات غير صحيحه يجب الادخال مره اخري'
            ], 401);

        }
         RateLimiter::clear($key);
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
