<?php

namespace App\Http\Controllers\LaravelCRUD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\Ajax_sample_1_crud;

class AjaxSample_1_Controller extends Controller
{
    public function viewMember()
    {
        
        $member['allmember'] = Ajax_sample_1_crud::all();

        return view('laravelCRUD.AjaxSamples.AjaxSample_1.view',$member);
    }


    public function storeMember(Request $request) 
    {
       // // Laravel validation
       //  $this->validate($request,[
       //  'name'=>'required',
       //  'age'=>'required',
       //  'email'=>'required|unique:users,email',
       //  'address'=>'required',
       // ]);
        $member = new Ajax_sample_1_crud();
        $member->name = $request->name;
        $member->age = $request->age;
        $member->email = $request->email;
        $member->address = $request->address;
        $member->save();

         return response()->json($member);

         // return redirect()->route('member.view')->with('success','Data Insert Successfully');
    }

    public function updateMember(Request $request)
    {
        $member = Ajax_sample_1_crud::find($request->id);
        $member->name = $request->name;
        $member->age = $request->age;
        $member->email = $request->email;
        $member->address = $request->address;
        $member->save();

         return response()->json($member);
    }

    public function deleteMember(Request $request)
    {
        Ajax_sample_1_crud::where('id',$request->id)->delete();
        return response()->json();
    }
}
                                                