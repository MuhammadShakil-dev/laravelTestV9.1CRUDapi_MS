@extends('layouts.master')
@section('content')
      
    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
      <div class="container">
        <div class="row">
          <section class="col-md-12">
           <h1 class="text-center text-success"> Test APIs Using Laravel 9  </h1>

        <!-- Custom tabs (Charts with tabs)--> 
            <div class="card">
              <div class="card-header">
                <h3> APIs list</h3>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="table-data">
                 <table id="example1" class="table table-bordered ">
                  <thead>
                  <tr>
                    <th>Sr.no</th>
                    <th>Name</th>
                    <th>Descriptions</th>
                  </tr>
                  </thead>
                  <tbody>
                    <tr>
                    <!-- ..1.. -->
                    <td>1</td>
                    <td>
                      <a href="{{url('api/dataUrl1')}}"><span>click for Browser view API Using Sample 1</span> <i class="nav-link scrollto"></i>
                      </a>
                    </td>
                    <td> This is first simpal API to show some data. URL for postman is [ http://localhost/laravelTest/api/dataUrl1 ] 
                    </td>
                     <!-- ../1.. -->
                  </tr>
                  <tr>
                     <!-- ..2.. -->
                    <td>2</td>
                    <td> 
                      <a href="{{url('api/list')}}"><span>click for Browser view API Using Sample 2</span> <i class="nav-link scrollto"></i>
                      </a>
                    </td>
                    <td> GET data form DB Model/table with API. URL for postman is [  http://localhost/laravelTest/api/list ] 
                    </td>
                     <!-- ../2.. -->
                  </tr>
                  <tr>
                     <!-- ..3.. -->
                    <td>3</td>
                    <td> 
                      <a href="{{url('api/list/1')}}"><span>click for Browser view API Using Sample 3</span> <i class="nav-link scrollto"></i>
                      </a>
                    </td>
                    <td> GetAPI to get Specific id data form DB. URL for postman is [  http://localhost/laravelTest/api/list/1 ] 
                    </td>
                     <!-- ../3.. -->
                  </tr>
                  <tr>
                     <!-- ..4.. -->
                    <td>4</td>
                    <td> 
                      <a href="{{url('api/listOpt/1')}}"><span>click for Browser view API Using Sample 4</span> <i class="nav-link scrollto"></i>
                      </a>
                    </td>
                    <td> For id is optional.<br> if id found print id result else print all result.  URL for postman is 
                      [    
                      http://localhost/laravelTest/api/listOpt/1 
                      <br>
                       ...OR...  
                       http://localhost/laravelTest/api/listOpt
                       ] 
                    </td>
                     <!-- ../4.. -->
                  </tr>
                  <!-- ..5.. -->
                  <tr>
                    <td>5</td>
                    <td> 
                      <span> # 5: Post API </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> Post using for insert data in database.
                         URL for postman is 
                      [    
                      http://localhost/laravelTest/api/addUserPost
                       ] 
                    </td>
                  </tr>
                  <!-- ../5.. -->
                  <!-- ..6.. -->
                  <tr>
                    <td>6</td>
                    <td> 
                      <span> # 6: Put API </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> Put using for updating data in database.
                          URL for postman is
                      [    
                      http://localhost/laravelTest/api/updateUserPut
                       ] 
                    </td>
                  </tr>
                  <!-- ../6.. -->
                  <!-- ..7.. -->
                  <tr>
                    <td>7</td>
                    <td> 
                      <span> # 7: Delete API </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> Delete API(delete method) you can also write get|put|post but delete is standard method .
                          URL for postman is
                      [    
                       // http://localhost/laravelTest/api/method name/id number 

                       <br>

                       // http://localhost/laravelTest/api/delete/13
                      ] 
                    </td>
                  </tr>
                  <!-- ../7.. -->
                  <!-- ..8.. -->
                  <tr>
                    <td>8</td>
                    <td> 
                      <span> # 8: Serch API </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> Serch API by string And chareter (get method).
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/serch/m
                      ] 
                    </td>
                  </tr>
                  <!-- ../8.. -->
                  <!-- ..9.. -->
                  <tr>
                    <td>9</td>
                    <td> 
                      <span> # 9: validator API </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> validator API.
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/validator
                      ] 
                    </td>
                  </tr>
                  <!-- ../9.. -->
                  <!-- ..10.. -->
                  <tr>
                    <td>10</td>
                    <td> 
                      <span> # 10: Resource API </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> when Resource method is using then no need for metho/function name in route
                       <br>
                      All CRUD opretion is using in resource
                        <br>
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/validator
                      ] 
                    </td>
                  </tr>
                  <!-- ../10.. -->
                  <!-- ..11.. -->
                  <tr>
                    <td>11</td>
                    <td> 
                      <span> # 11: Sanctum API </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> //..11-a..  <br>
                        sanctum usin Auth/Login 
                              <br>
                        //..11-b..
                           <br>
                        for Secure API we use middleware
                       <br> 

                       //All secure URL's
                       // we can writr all API in here secure middleware 
                       // Note: we must write signin and signOut Route outside form this middleware <br>

                       // in Postman Headers <br>
                       // KEY = Authorization  and  Value = Bearer(your Token)
                        <br>
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/login
                      ] 
                    </td>
                  </tr>
                  <!-- ../11.. -->
                  <!-- ..12.. -->
                  <tr>
                    <td>12</td>
                    <td> 
                      <span> # 12: File Upload API </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> File Upload API.
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/upload
                      ] 
                    </td>
                  </tr>
                  <!-- ../12.. -->
                </tbody>
                </table>
                </div>
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
        </section>
        </div>
      </div>
    </section><!-- End Services Section -->
  </main><!-- End #main -->
@endsection