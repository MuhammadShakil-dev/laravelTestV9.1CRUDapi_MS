<?php

namespace App\Http\Controllers\APIinLaravel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Test_0_ShowBladeAPIController extends Controller
{
    
    // Also you can write code in same contrller but


    //1- Just show blade
    public function introAPIBlade()
    {
        return view('APIinLaravel.1_api-intro');
    }

    //2- Just show blade
    public function showAPIBlade() 
    {
        return view('APIinLaravel.2_test_api-view');
    }

    //3- Just show blade
    public function RESTfulAPIBlade()
    {
        return view('APIinLaravel.3_RESTful_api-view');
    }



}
