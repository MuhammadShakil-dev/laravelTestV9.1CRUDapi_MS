<?php

namespace App\Http\Controllers\APIinLaravel\TestAPI;  


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\LaravelCRUD\BootsformCRUD;

class Test_8_FileUpload_APIController extends Controller
{
    

    public function fileUpload(Request $req)
    {
        // $result = $req->file('file this name when u select file form postman')->store('Folder name');
        // $result = $req->file('file')->store('apiDocs');

        $result = $req->file('file')->store('APIupload/ApiDocs'); // storage path is: laravelTest/storage/app\APIupload/ApiDocs
        return ["result"=> $result];
        // return ["Result"=>"Data has been updated"];

    }

}
