<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function authenticate(LoginRequest $request){
        $data = $request->validated();

        if(Auth::attempt($data)){
            //sikeres
            $token = $request->user()->createToken('token');

            return response()->json([
                "data" => [
                    "token" => $token->plainTextToken,
                ]
            ],200);
        }else{
            //sikertelen
            return response()->json([
                "data" => [
                    "message" => "Belépés sikertelen.",
                ]
            ],401);
        }
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
    }
}
