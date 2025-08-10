<?php

namespace App\Http\Controllers\APIinLaravel\TestAPI;  


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\Ajax_sample_4_crud;


class Test_3_Delete_APIController extends Controller
{
    
    //  You can Also write in one contrller
    

    //7- Delete API(delete method) you can also write get|put|post but delete is standard method 

    public function deleteAPI($id)
    {
        $user= Ajax_sample_4_crud::find($id);
        $result= $user->delete();

        // return ["Result"=>"Data has been Deleted". " ".$id];
        
        if ($result) 
        {
          return ["Result"=>"Data has been Deleted"];
        }
        else
        {
        return ["Result"=>"Delete opreation has been failed"];

        }
    }


}
