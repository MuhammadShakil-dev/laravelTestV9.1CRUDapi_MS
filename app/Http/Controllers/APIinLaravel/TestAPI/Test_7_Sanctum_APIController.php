<?php

namespace App\Http\Controllers\APIinLaravel\TestAPI;  


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class Test_7_Sanctum_APIController extends Controller
{
    
    
    function sanctumLogin(Request $request)
      {
          $user= User::where('email', $request->email)->first();
          // print_r($user);
            if (!$user || !Hash::check($request->password, $user->password)) {
                return response([
                    'message' => ['These credentials do not match our records.']
                ], 404);
            }
        
             $token = $user->createToken('my-app-token')->plainTextToken;
        
            $response = [
                'user' => $user,
                'token' => $token
            ];
        
             return response($response, 201);
      }

}
