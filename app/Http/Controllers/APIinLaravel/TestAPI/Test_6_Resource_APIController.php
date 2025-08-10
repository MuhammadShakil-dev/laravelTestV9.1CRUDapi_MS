<?php

namespace App\Http\Controllers\APIinLaravel\TestAPI;  


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\Ajax_sample_4_crud;

class Test_6_Resource_APIController extends Controller
{
    
    public function index()
    {
        // return ["Result"=>"just static message for index "];
        return Ajax_sample_4_crud::all();
    }

   // please check controller (RESTful_10_Resource_APIController) for complete resource

}
