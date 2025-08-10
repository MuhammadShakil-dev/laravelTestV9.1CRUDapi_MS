<?php

namespace App\Http\Controllers\LaravelCRUD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelCRUD\Ajax_sample_2_crud;

class AjaxSample_2_Controller extends Controller
{
    public function viewProduct()
    {
        $products = Ajax_sample_2_crud::latest()->paginate(5);

        return view('laravelCRUD.AjaxSamples.AjaxSample_2.view',compact('products'));
        // return view('laravelCRUD.AjaxSamples.AjaxSample_2.view');
    }

    public function storeProduct(Request $request) 
    {
       // Laravel validation
        $request->validate(
            [
                'name'=>'required|unique:ajax_sample_2_cruds',
                'price'=>'required',
            ],
            [
                'name.required'=>'Name is Required',
                'name.unique'=>'Product Already Exists',
                'price.required'=>'Price is Required',
            ]
          );

          $product = new Ajax_sample_2_crud();
          $product->name = $request->name;
          $product->price = $request->price;
          $product->save();

         // return response()->json($product);
         return response()->json([
            'status'=>'success',
         ]);

    }

    public function updateProduct(Request $request) 
    {
       // Laravel validation
        $request->validate(
            [
                'up_name'=>'required|unique:ajax_sample_2_cruds,name,'.$request->up_id,
                'up_price'=>'required',
            ],
            [
                'up_name.required'=>'Name is Required',
                'up_name.unique'=>'Product Already Exists',
                'up_price.required'=>'Price is Required',
            ]
          );

           Ajax_sample_2_crud::where('id',$request->up_id)->update([
             'name' => $request->up_name,
             'price' => $request->up_price,
           ]);
          
           return response()->json([
              'status'=>'success',
            ]);

    }


    public function deleteProduct(Request $request)
    {
        Ajax_sample_2_crud::find($request->product_id)->delete();
        return response()->json([
              'status'=>'success',
            ]);
    }
    

    public function pagination()
    {
        $products = Ajax_sample_2_crud::latest()->paginate(5);

        return view('laravelCRUD.AjaxSamples.AjaxSample_2.pagination_product',compact('products'))->render();
    }


    public function search(Request $request)
    {
        $products = Ajax_sample_2_crud::where('name','like','%'.$request->search_string.'%')->orWhere('name','like','%'.$request->search_string.'%')->orderBy('id','desc')->paginate(5);

        if ($products->count()>=1) {
            return view('laravelCRUD.AjaxSamples.AjaxSample_2.pagination_product',compact('products'))->render();
        }else{
            return response()->json([
                'status'=>'nothing_found',
            ]);
        }

        
    }

}
