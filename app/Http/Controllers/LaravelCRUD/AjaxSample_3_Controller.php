<?php

namespace App\Http\Controllers\LaravelCRUD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\Ajax_sample_3_crud;


class AjaxSample_3_Controller extends Controller
{

    public function show()
    {
        $students = Ajax_sample_3_crud::orderBy('id','DESC')->get();

        return view('laravelCRUD.AjaxSamples.AjaxSample_3.view',compact('students'));

        // return view('laravelCRUD.AjaxSamples.AjaxSample_3.view',['students'=>Ajax_sample_3_crud::orderBy('id','DESC')->get()]);
    }

    public function edit($id)
    {
       $editData = Ajax_sample_3_crud::find($id);
        
        return response()->json($editData);
    }

    public function store(Request $request)
    {
        $data = Ajax_sample_3_crud::updateOrCreate(
            ['id'   =>$request->id],
            ['name' =>$request->name]
        );

        return response()->json($data); 
    }


    public function destroy($id)
    {
        $data = Ajax_sample_3_crud::find($id);
        $data->delete();
        return response()->json('success'); 

        
    }

}
