<?php

namespace App\Http\Controllers\LaravelCRUD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\Ajax_sample_4_crud;
use Illuminate\Support\Facades\DB;


class AjaxSample_4_Controller extends Controller
{
    
    public function create()
    {
        return view('laravelCRUD.AjaxSamples.AjaxSample_4.add_v');

    }

    public function addF(Request $request)
    {
        // echo "<pre>";
        // print_r($request->post());
        // die();


        $name = $request->post('name');
        $emailID = $request->post('emailID');
        $password = $request->post('password'); 


        DB::table('ajax_sample_4_cruds')->insert(array([
                     'name'=>$name,
                     'emailID'=>$emailID,
                     'password'=>$password,
                      ]));

         // return redirect()->route('frinds.create_f')->with('success','Data Insert Successfully');


        $msg ="Data added";
        return $msg;
        // return response()->json($msg); 

         //.........................................

         //  $frind = new Ajax_sample_4_crud();
         //  $frind->name = $request->name;
         //  $frind->emailID = $request->emailID;
         //  $frind->password = $request->password;
         //  $frind->save();

         // // return response()->json($frind);

         //   // return redirect()->back();

         // return response()->json([
         //    'status'=>'success',
         // ]);
    }


    public function show_f() 
    {
        $data['frinds'] = DB::table('ajax_sample_4_cruds')->get();

        // for_print_r($data);

        return view('laravelCRUD.AjaxSamples.AjaxSample_4.view',$data);

        
        // $frind['frinds'] = Ajax_sample_4_crud::all();

        // return view('laravelCRUD.AjaxSamples.AjaxSample_4.view',$frind);
        // return view('laravelCRUD.AjaxSamples.AjaxSample_4.view');
    }

    public function edit($id)
    {
        $data['frinds'] = DB::table('ajax_sample_4_cruds')->where(['id'=>$id])->get();

        // for_print_r($data);

        return view('laravelCRUD.AjaxSamples.AjaxSample_4.edit_v',$data);
        
    }

    public function update(Request $request, $id)
    {
        // for_print_r($request->post());


        $name = $request->post('name');
        $emailID = $request->post('emailID');
        $password = $request->post('password'); 

        $data['frinds'] =DB::table('ajax_sample_4_cruds')->where(['id'=>$id])->update([
                     'name'=>$name,
                     'emailID'=>$emailID,
                     'password'=>$password,
                      ]);

         return redirect()->route('frinds.show')->with('success','Data Update Successfully');


        // $msg ="Data Update";
        // return $msg;

         //.........................................

         // $frind = Ajax_sample_4_crud::find($id);
         //  $frind->name = $request->name;
         //  $frind->emailID = $request->emailID;
         //  $frind->password = $request->password;
         //  $frind->save();

         // return redirect()->route('frinds.show');


         //   // return redirect()->back();

         // // return response()->json([
         // //    'status'=>'success',
         // // ]);


    }


    public function destroy($id)
    {
        DB::table('ajax_sample_4_cruds')->where(['id'=>$id])->delete();

         return redirect()->route('frinds.show')->with('success','Data Deleted Successfully');

    }
}


    function for_print_r($arr)
    {
        echo "<pre>";
        print_r($arr);
        die();
    }
