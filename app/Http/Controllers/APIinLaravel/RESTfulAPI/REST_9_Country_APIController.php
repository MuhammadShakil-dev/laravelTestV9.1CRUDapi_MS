<?php

namespace App\Http\Controllers\APIinLaravel\RESTfulAPI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaravelAPI\Country;
use Validator;




class REST_9_Country_APIController extends Controller
{
    
    //13- RESTful Get country API
    public function getCountry()
    {
        return response()->json(Country::get(),200);
    }


    //14- RESTful Get country by ID API
    public function getCountryByID($id)
    {
        // return response()->json(Country::find($id),200);

         // ......OR....
         // (with handling Error)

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


    //15- RESTful Post Add country API
    public function addCountry(Request $request)
    { 
        
        // $country = Country::create($request->all());
        // return response()->json($country, 201);

         
         // ......OR....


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



    //16(A)- RESTful put Update country API
    // public function countryUpdate(Request $request, Country is Model object  $country)
    public function countryUpdate(Request $request, Country $country)
    {
        $country->update($request->all());
        return response()->json($country,200);
    }

    

    //16(B)- RESTful put Update country by ID API (with handling Error)
    public function countryUpdateID(Request $request, $id)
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


    
    //17(A)- RESTful Delete country API
    public function DeleteCountry(Request $request, Country $country)
    {
        $country->delete();
        return response()->json(null,204); // 204 for content
    }


     //17(B)- RESTful Delete country API (with handling Error)
    public function DeleteCountryID(Request $request,  $id)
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
        // return response()->json(["message"=>"Record Deleted! "],204);
    }



}
