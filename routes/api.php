<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\APIinLaravel\TestAPI\Test_1_Get_APIController;//controller name
use App\Http\Controllers\APIinLaravel\TestAPI\Test_2_Post_APIController;
use App\Http\Controllers\APIinLaravel\TestAPI\Test_3_Delete_APIController;
use App\Http\Controllers\APIinLaravel\TestAPI\Test_4_Serch_APIController;
use App\Http\Controllers\APIinLaravel\TestAPI\Test_5_Validator_APIController;
use App\Http\Controllers\APIinLaravel\TestAPI\Test_6_Resource_APIController;
use App\Http\Controllers\APIinLaravel\TestAPI\Test_7_Sanctum_APIController;
use App\Http\Controllers\APIinLaravel\TestAPI\Test_8_FileUpload_APIController;

//::::::::::::::::::::::: RESTful_APIs :::::::::::::::::::::::::::



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
}); 


// ..................APIs.............
//......1.....
// Route::get("url OR Route",[controller::class,'functionName']);
Route::get("dataUrl1",[Test_1_Get_APIController::class,'getAPIData']);
// postman url for above  Route
// http://localhost/laravelTest/api/dataUrl
//
Route::get('/dataUrl', function () {
    return UserResource::collection(User::all()->keyBy->id);
});
//.....................

//......2.....
Route::get("list",[Test_1_Get_APIController::class,'datalist']);
// postman url for above  Route
//  http://localhost/laravelTest/api/list

//......3.....
Route::get("list/{id}",[Test_1_Get_APIController::class,'dataID']);
// postman url for above  Route
//  http://localhost/laravelTest/api/list/1

//......4.....
// use of id is optional
Route::get("listOpt/{id?}",[Test_1_Get_APIController::class,'dataIDOptional']);
// postman url for above  Route
//  http://localhost/laravelTest/api/listOpt/1
//Or
//  http://localhost/laravelTest/api/listOpt

//......5.....
//post using for insert data in database
Route::post("addUserPost",[Test_2_Post_APIController::class,'addUserPostAPI']);

// postman url for above  Route
// http://localhost/laravelTest/api/addUserPost


//......6.....
// put using for updating data
Route::put("updateUserPut",[Test_2_Post_APIController::class,'updateUserPutAPI']);

// postman url for above  Route
// http://localhost/laravelTest/api/updateUserPut


//......7.....
// Delete API(delete method) you can also write get|put|post but delete is standard method 
Route::delete("delete/{id}",[Test_3_Delete_APIController::class,'deleteAPI']);
// postman url for above  Route
// http://localhost/laravelTest/api/method name/id number
// http://localhost/laravelTest/api/delete/13

//......8.....
// serch API by string And chareter (get method) 
Route::get("serch/{name}",[Test_4_Serch_APIController::class,'serchAPI']);
// postman url for above  Route
// http://localhost/laravelTest/api/serch/m

//......9.....
// validator API
Route::post("validator",[Test_5_Validator_APIController::class,'AvalidatorAPI']);
// postman urls for above  Route
// http://localhost/laravelTest/api/validator

//......10.....
// Resource API
// when Resource method is using then no need for metho/function name in route
// All CRUD opretion is using in resource
Route::apiResource("resourceAPIurl",Test_6_Resource_APIController::class);
// postman url for above  Route
// http://localhost/laravelTest/api/resourceAPIurl


//......11.....
//.................................sanctum.....................................

//..11-a..
// Route::post("login",[Test_7_Sanctum_APIController::class,'sanctumLogin']);


//..11-b..
// for Secure API we use middleware 
Route::group(['middleware' => 'auth:sanctum'], function(){
    //All secure URL's
    Route::post("login",[Test_7_Sanctum_APIController::class,'sanctumLogin']);
    // we can writr all API in here secure middleware 
    // Note: we must write signin and signOut Route outside form this middleware

     // in Postman Headers
     // KEY = Authorization  and  Value = Bearer(your Token)

    });

// postman url for above  Route
// http://localhost/laravelTest/api/login
//...................................sanctum....................................


//......12.....
// File Upload API
Route::post("upload",[Test_8_FileUpload_APIController::class,'fileUpload']);

// postman urls for above  Route
// http://localhost/laravelTest/api/upload


//::::::::::::::::::::::: RESTful_APIs :::::::::::::::::::::::::::

//Route::get('url OR Route','App\Http\Controllers\FolderName\FolderName\ControllerName@functionName');

//......13.....
// RESTful Get country API
Route::get('country','App\Http\Controllers\APIinLaravel\RESTfulAPI\REST_9_Country_APIController@getCountry');
// postman url for above  Route
// http://localhost/laravelTest/api/country

//......14.....
// RESTful Get country by ID API
Route::get('countryID/{id}','App\Http\Controllers\APIinLaravel\RESTfulAPI\REST_9_Country_APIController@getCountryByID');
// postman url for above  Route
// http://localhost/laravelTest/api/countryID/163

//......15.....
// RESTful Post Add country API
Route::post('addcountry','App\Http\Controllers\APIinLaravel\RESTfulAPI\REST_9_Country_APIController@addCountry');
// postman url for above  Route
// http://localhost/laravelTest/api/addcountry

//......16(A).....
// RESTful put Update country by ID(country) API
Route::put('countryupdate/{country}','App\Http\Controllers\APIinLaravel\RESTfulAPI\REST_9_Country_APIController@countryUpdate');
// postman url for above  Route
// http://localhost/laravelTest/api/countryupdate/248

//......16(B).....
// RESTful put Update country by ID API
Route::put('countryupdateId/{id}','App\Http\Controllers\APIinLaravel\RESTfulAPI\REST_9_Country_APIController@countryUpdateID');
// postman url for above  Route
// http://localhost/laravelTest/api/countryupdateId/248


//......17(A).....
// RESTful Delete country by ID(country) API
Route::delete('deleteCountry/{country}','App\Http\Controllers\APIinLaravel\RESTfulAPI\REST_9_Country_APIController@DeleteCountry');
// postman url for above  Route
// http://localhost/laravelTest/api/deleteCountry/247

//......17(B).....
// RESTful Delete country by ID API
Route::delete('deleteCountryId/{id}','App\Http\Controllers\APIinLaravel\RESTfulAPI\REST_9_Country_APIController@DeleteCountryID');
// postman url for above  Route
// http://localhost/laravelTest/api/deleteCountryId/247


//...............apiResource.............
//......18.....
// RESTful API
//above all routes can using in following resource route or can use all CRUD in resource and also no need of function/Method name mention in route

Route::apiResource('restApiResource','App\Http\Controllers\APIinLaravel\RESTfulAPI\RESTful_10_Resource_APIController');
// postman url for above  Route
// http://localhost/laravelTest/api/restApiResource


//......19.....
// RESTful File download  API
Route::get('file/download','App\Http\Controllers\APIinLaravel\RESTfulAPI\RESTful_11_File_APIController@fileDownload');
// postman url for above  Route
// http://localhost/laravelTest/api/file/download


//......20.....
// RESTful File Upload API
Route::post('file/upload','App\Http\Controllers\APIinLaravel\RESTfulAPI\RESTful_11_File_APIController@fileUpload');
// postman url for above  Route
// http://localhost/laravelTest/api/file/upload




