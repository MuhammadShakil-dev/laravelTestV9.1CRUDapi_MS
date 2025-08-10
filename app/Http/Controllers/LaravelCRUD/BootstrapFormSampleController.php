<?php

namespace App\Http\Controllers\LaravelCRUD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\BootsformCRUD;

class BootstrapFormSampleController extends Controller
{

    public function viewUser() 
    {
        $data['alldata'] = BootsformCRUD::all(); 

        return view('laravelCRUD.bootstrapFormSample.viewBFS',$data);

    }

    public function addUser()
    {
        return view('laravelCRUD.bootstrapFormSample.addBFS');
    }

    public function storeUser(Request $request) 
    {
       // Laravel validation
        $this->validate($request,[
        'name'=>'required',
        'email'=>'required|unique:users,email',
       ]);
       $data = new BootsformCRUD();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->contact_no = $request->contact_no; 
        $data->address = $request->address;
         $data->gender = $request->gender;
        if ($request->file('image')) {
        	$file = $request->file('image');
        	$filename = date('YmdHi').$file->getClientOriginalName();
        	$file->move(public_path('upload/user_images'),$filename);
        	$data['image']= $filename;
        }
        $data->save();

         // return redirect()->route('users.view');
         return redirect()->route('users.view')->with('success','Data Insert Successfully');
    } 

    public function editUser($id)
    {
        
       $editData = BootsformCRUD::find($id);
        return view('laravelCRUD.bootstrapFormSample.editBFS',compact('editData'));
    }

    
    public function updateUser(Request $request, $id)
    {
        $data = BootsformCRUD::find($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->contact_no = $request->contact_no; 
        $data->address = $request->address;
        $data->gender = $request->gender;
        if ($request->file('image')) {
        	$file = $request->file('image');
        	@unlink(public_path('upload/user_images/'.$data->image));
        	$filename = date('YmdHi').$file->getClientOriginalName();
        	$file->move(public_path('upload/user_images'),$filename);
        	$data['image']= $filename;
        }

        $data->save();

         return redirect()->route('users.view');
    }


    public function deleteUser($id)
    {
        $user = BootsformCRUD::find($id);
        if (file_exists('public/upload/user_images/' . $user->image) AND ! empty($user->image)) {
       	  unlink('public/upload/user_images/' . $user->image);
        }
        $user->delete();
          return redirect()->route('users.view')->with('success','Data Delete Successfully');
    }
}
