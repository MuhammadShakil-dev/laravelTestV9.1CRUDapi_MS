<?php

namespace App\Http\Controllers\APIinLaravel\TestAPI;  

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\Ajax_sample_4_crud;

class Test_1_Get_APIController extends Controller
{

    //1- simple API Function to get Dummy data
    public function getAPIData()
    {
        return ["name"=>"Muhammad shakil",
                "email"=>"muhammadshakilokz@gmail.com",
                "addrerss"=>"islamabad"
                ];
    }

    //2- getAPI to get data form DB
    public function datalist()
    {
        // return Country::all();
        return Ajax_sample_4_crud::all();
    }

    //3- getAPI to get Specific id data form DB
    public function dataID($id)
    {
        return Ajax_sample_4_crud::find($id);
    }


    //4- For id is optional
    public function dataIDOptional($id=null)
    {
        // if id found print id result else print all result 
        return $id?Ajax_sample_4_crud::find($id):Ajax_sample_4_crud::all();
    }


}
