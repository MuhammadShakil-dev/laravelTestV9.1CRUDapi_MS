<?php

namespace App\Http\Controllers\LaravelCRUD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\BootsmodalCRUD;


class BootstrapModalSampleController extends Controller
{
    public function view() 
    {
        // return view('laravelCRUD.bootstrapModalSample.viewBMS');

        
        $crudData = BootsmodalCRUD::all();
        return view('laravelCRUD.bootstrapModalSample.viewBMS',['data'=>$crudData]);

    }

    public function store(Request $req) 
    {
        $name  = $req->get('name');
        $price  = $req->get('price');
        $image  = $req->file('image')->getClientOriginalName();
        // move uplodaded file
        $req->image->move(public_path('crudImages'),$image);

        // return $req->input();

         $crud = new BootsmodalCRUD();
         $crud->name = $name;
         $crud->price = $price;
         $crud->image = $image;
         $crud->save();
         return redirect()->back();

    }

    public function editorDelete(Request $req) 
    {
         $id = $req->get('id');
         $name = $req->get('name');
         $price = $req->get('price');
        if ($req->get('edit') == 'Edit') {
            return view('laravelCRUD.bootstrapModalSample.editBMS',['id'=>$id,'name'=>$name,'price'=>$price,]);
        } else{
               $crud = BootsmodalCRUD::find($id);
               $crud->delete();
              }
        return redirect('view');

    }

    public function Update(Request $req) 
    {
         $id = $req->get('id');
         $name = $req->get('name');
         $price = $req->get('price');
         $crud = BootsmodalCRUD::find($id);
         $crud->name = $name;
         $crud->price = $price;
         $crud->save();
         return redirect('view');

    }
}