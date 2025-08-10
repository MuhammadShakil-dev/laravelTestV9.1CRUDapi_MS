<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {   
//     return view('welcome');
// });

 // dashboard Laravel Test
 Route::get('/', 'App\Http\Controllers\DashboardLaravelTestController@index');

 // Laravel CRUD using Bootstrap Modal
    Route::get('/view',[App\Http\Controllers\LaravelCRUD\BootstrapModalSampleController::class,'view']);
    Route::post('store',[App\Http\Controllers\LaravelCRUD\BootstrapModalSampleController::class,'store']);
    Route::view('edit','laravelCRUD.bootstrapModalSample.editBMS');
    Route::get('editorDelete',[App\Http\Controllers\LaravelCRUD\BootstrapModalSampleController::class,'editorDelete']);
    Route::get('update',[App\Http\Controllers\LaravelCRUD\BootstrapModalSampleController::class,'Update']);


    // Laravel CRUD using Bootstrap Form in Page
    Route::prefix('users')->group(function(){
      Route::get('/view', 'App\Http\Controllers\LaravelCRUD\BootstrapFormSampleController@viewUser')->name('users.view');
      Route::get('/add', 'App\Http\Controllers\LaravelCRUD\BootstrapFormSampleController@addUser')->name('users.add');
      Route::post('/store', 'App\Http\Controllers\LaravelCRUD\BootstrapFormSampleController@storeUser')->name('users.store');
      Route::get('/edit/{id}', 'App\Http\Controllers\LaravelCRUD\BootstrapFormSampleController@editUser')->name('users.edit');
      Route::post('/update/{id}', 'App\Http\Controllers\LaravelCRUD\BootstrapFormSampleController@updateUser')->name('users.update');
      Route::get('/delete/{id}', 'App\Http\Controllers\LaravelCRUD\BootstrapFormSampleController@deleteUser')->name('users.delete');
    });

//-------------- Laravel CRUD Using AJAX Samples ---------------
     //............Laravel CRUD Using AJAX Sample 1.............
    Route::prefix('members')->group(function(){
      Route::get('/view', 'App\Http\Controllers\LaravelCRUD\AjaxSample_1_Controller@viewMember')->name('members.view');
      Route::post('store', 'App\Http\Controllers\LaravelCRUD\AjaxSample_1_Controller@storeMember')->name('members.store');
      Route::post('/update', 'App\Http\Controllers\LaravelCRUD\AjaxSample_1_Controller@updateMember')->name('members.update');
      Route::post('/delete', 'App\Http\Controllers\LaravelCRUD\AjaxSample_1_Controller@deleteMember')->name('members.delete');
    });

     //............Laravel CRUD Using AJAX Sample 2.............
    Route::prefix('products')->group(function(){
      Route::get('/view', 'App\Http\Controllers\LaravelCRUD\AjaxSample_2_Controller@viewProduct')->name('products.view');
      Route::post('store', 'App\Http\Controllers\LaravelCRUD\AjaxSample_2_Controller@storeProduct')->name('products.store');
      Route::post('/update', 'App\Http\Controllers\LaravelCRUD\AjaxSample_2_Controller@updateProduct')->name('products.update');
      Route::post('/delete', 'App\Http\Controllers\LaravelCRUD\AjaxSample_2_Controller@deleteProduct')->name('products.delete');
    });

    //Pagination
     Route::get('/pagination/paginate-data', 'App\Http\Controllers\LaravelCRUD\AjaxSample_2_Controller@pagination');

    //search
     Route::get('/search-product', 'App\Http\Controllers\LaravelCRUD\AjaxSample_2_Controller@search')->name('search.product');

     //............Laravel CRUD Using AJAX Sample 3.............
      Route::get('/show_students', 'App\Http\Controllers\LaravelCRUD\AjaxSample_3_Controller@show');
      Route::get('students/{id}/edit', 'App\Http\Controllers\LaravelCRUD\AjaxSample_3_Controller@edit');
      Route::post('students/store', 'App\Http\Controllers\LaravelCRUD\AjaxSample_3_Controller@store');
      Route::delete('students/delete/{id}', 'App\Http\Controllers\LaravelCRUD\AjaxSample_3_Controller@destroy');


     //............Laravel CRUD Using AJAX Sample 4.............
      Route::get('/create_f', 'App\Http\Controllers\LaravelCRUD\AjaxSample_4_Controller@create')->name('frinds.create_f');
      Route::post('/addfrinds', 'App\Http\Controllers\LaravelCRUD\AjaxSample_4_Controller@addF');
      // Route::post('/addfrinds', 'App\Http\Controllers\LaravelCRUD\AjaxSample_4_Controller@addF')->name('frinds.addfrinds');
      Route::get('/show_f', 'App\Http\Controllers\LaravelCRUD\AjaxSample_4_Controller@show_f')->name('frinds.show_f');
      Route::get('/edit_frinds/{id}', 'App\Http\Controllers\LaravelCRUD\AjaxSample_4_Controller@edit');
      Route::post('/update_frinds/{id}', 'App\Http\Controllers\LaravelCRUD\AjaxSample_4_Controller@update');
      Route::get('/delete_frinds/{id}', 'App\Http\Controllers\LaravelCRUD\AjaxSample_4_Controller@destroy');

//-------------- /Laravel CRUD Using AJAX Samples ---------------

//-------------- Laravel APIs ---------------
Route::get('/intro_API', 'App\Http\Controllers\APIinLaravel\Test_0_ShowBladeAPIController@introAPIBlade')->name('intro.APIs');
Route::get('/show_API', 'App\Http\Controllers\APIinLaravel\Test_0_ShowBladeAPIController@showAPIBlade')->name('show.APIs');
Route::get('/RESTful_API', 'App\Http\Controllers\APIinLaravel\Test_0_ShowBladeAPIController@RESTfulAPIBlade')->name('RESTful.APIs');

