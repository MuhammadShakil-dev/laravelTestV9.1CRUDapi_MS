<?php

namespace App\Http\Controllers\APIinLaravel\TestAPI;  


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\Ajax_sample_4_crud;
use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Http\FormRequest;
// use Illuminate\Support\Facades\Validator;
use Validator;


class Test_5_Validator_APIController extends Controller
{
    
    //  You can Also write in one contrller


    //9- validator API  (post method) 
     public function AvalidatorAPI(Request $req)
    {

        $rules=array(
                    "name"=>"required",
                    // "emailID"=>"required|email",
                    // "password"=>"required",

                "emailID"=>['required', 
                          'string',
                          'regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix',
                          'unique:ajax_sample_4_cruds', // DB tabal name
                          'max:255'
                           ],
                 //-1          
                "password" => [
                'required',
                'string',
                'min:6',        // must be at least 6 characters in length
                'regex:/[a-z]/',  // must contain at least one lowercase letter
                'regex:/[A-Z]/',   // must contain at least one uppercase letter
                'regex:/[0-9]/',      // must contain at least one digit
                'regex:/[@$!%*#?&]/', // must contain a special character
                ],

                //-2
                // 'password' => [
                //                'required',
                //                'string',
                //                 Password::min(8)
                //                 ->mixedCase()
                //                 ->numbers()
                //                 ->symbols()
                //                 ->uncompromised(),
                //                 'confirmed'
                //                  ],
                    );

        $validator = Validator::make($req->all(),$rules);

        if ($validator->fails()) 
        {
            return response()->json($validator->errors(),401);
        }
        else
        {  

             $user = new Ajax_sample_4_crud;

             $user->name=$req->name;
             $user->password=$req->password;
             $user->emailID = $req->emailID;

            $data = $user->save();
          if ($data) 
          {
             return ["Result"=>"Data has been seved"];
            }else
            {
               return ["Result"=>"Operation is failed"];
            }
        }        
    }

}
