<?php

namespace App\Http\Controllers\APIinLaravel\RESTfulAPI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelAPI\Country;
use Validator;

class RESTful_10_Resource_APIController extends Controller
{
    
    public function index()
    {
        //1- get all country
        // return response()->json(Country::get(),200);


        //2- pagination
        // $countryList =  Country::paginate();
        $countryList =  Country::paginate(10);
        return response()->json($countryList , 200);
        
    }


    public function create($id)
    {
        // to show create form page
    }


    public function store(Request $request)
    {
        
        $rules= [
                    "iso"=>"required|min:2|max:2",
                    "name"=>"required|min:3|unique:_z_country",
                    "dname"=>"required|regex:/[a-z]/|unique:_z_country",
                    "iso3"=>"required|unique:_z_country",


                ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) 
        {
          return response()->json($validator->errors(), 400);
        }

        $country = Country::create($request->all());
        // return response()->json($country, 201);
           // converting into aray
        return response()->json($country, 201);
    }




    
     // Display the specified resource bi id.
     
    public function show($id)
    {
         $country = Country::find($id);
        if (is_null($country)) 
        {
         // return response()->json('Record not found!',404);
            // converting into aray

         return response()->json(["message"=>"Record not found! "],404);

        }
        // return response()->json($country ,200);
        return response()->json($country, 200);
    }




    public function edit($id)
    {
        // edit form
    }




    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         $country = Country::find($id);
        if (is_null($country)) 
        {
           // return response()->json('Record not found!',404);
              // converting into aray

           return response()->json(["message"=>"Record not found! "],404);

        }
        $country->update($request->all());
        return response()->json($country,200);
    }




    public function destroy($id)
    {
         $country = Country::find($id);
        if (is_null($country)) 
        {
           // return response()->json('Record not found!',404);
              // converting into aray

           return response()->json(["message"=>"Record not found! "],404);

        }

        $country->delete();
        return response()->json(null, 204); // 204 for content
    }
}
