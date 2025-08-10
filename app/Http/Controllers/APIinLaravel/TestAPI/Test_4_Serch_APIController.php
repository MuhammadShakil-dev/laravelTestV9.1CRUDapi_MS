<?php

namespace App\Http\Controllers\APIinLaravel\TestAPI;  


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\Ajax_sample_4_crud;


class Test_4_Serch_APIController extends Controller
{
   
       //  You can Also write in one contrller
    

    //8- serch by string And chareter (get method) 
    public function serchAPI($name)
    {
        //serch by string
        // url for string : http://localhost/laravelTest/api/serch/khan   or your serch name or email(mshakil@gmail.com)
        // return Ajax_sample_4_crud::where("name",$name)->get();
        // return Ajax_sample_4_crud::where("emailID",$name)->get();
        
        //OR any other DB field name Like following
        // return User::where("userName",$name)->get();

        
        //serch by chareter
        // url for streng : http://localhost/laravelTest/api/serch/m   or your serch charecter 
        return Ajax_sample_4_crud::where("name","like","%".$name."%")->get();
        // return Ajax_sample_4_crud::where("emailID","like","%".$name."%")->get();

        //OR any other DB field name Like following 
        // return User::where("userName","like","%".$name."%")->get();
    }


}
