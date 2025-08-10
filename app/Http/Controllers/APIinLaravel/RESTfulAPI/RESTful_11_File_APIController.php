<?php

namespace App\Http\Controllers\APIinLaravel\RESTfulAPI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RESTful_11_File_APIController extends Controller
{
    
    public function fileDownload()
    {
        // return response()->download(public_path('202302211026Mshakil.jpg'));
        return response()->download(public_path('upload/user_images/202302211026Mshakil.jpg'),'User Image');
    }


     public function fileUpload(Request $request)
    {
        // ...1...
        // $fileName = "user_image.jpg";
        // $path = $request->file('photo')->move(public_path("/"),$fileName);
        // $photoURL = url('/'.$fileName);

        // return response()->json(['url'=> $photoURL], 200);


        //...2...
        $path = $request->file('photo');
        $filename = date('YmdHi').$path->getClientOriginalName();
        $path->move(public_path("upload/RESTfulAPI_images"),$filename);
        $photoURL = url('/'.$filename);

        return response()->json(['url'=> $photoURL], 200);
    }



    // /**
    //  * 
    //  * if ($request->file('image')) {
    //         $file = $request->file('image');
    //         $filename = date('YmdHi').$file->getClientOriginalName();
    //         $file->move(public_path('upload/user_images'),$filename);
    //         $data['image']= $filename;
    //     }
    //  * 
    
}
