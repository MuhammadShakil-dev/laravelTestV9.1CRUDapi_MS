<?php

namespace App\Http\Controllers\APIinLaravel\TestAPI;  

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\Ajax_sample_4_crud;


class Test_2_Post_APIController extends Controller
{
    
    // Also you can write both Methods(GET/POST) in one contrller
    
     //5- post using for insert data in database
    public function addUserPostAPI(Request $req)
    {
        $user = new Ajax_sample_4_crud;

        $user->name = $req->name;
        $user->emailID = $req->emailID;
        $user->password = $req->password;

        $data = $user->save();
        if ($data){
               return ["Result"=>"Data has been seved"];
              }else{
                  return ["Result"=>"Operation is failed"];
              }
    }


  
    //6- put method is using for updating data 
    public function updateUserPutAPI(Request $req)
    {
         $user = Ajax_sample_4_crud::find($req->id);

        $user->name = $req->name;
        $user->emailID = $req->emailID;
        $user->password = $req->password;

        $data = $user->save();

        if ($data) 
        {
         return ["Result"=>"Data has been updated"];
        }else
        {
        return ["Result"=>"update Operation has been failed"];

        }
         
    }


}
