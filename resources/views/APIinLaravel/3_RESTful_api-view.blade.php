@extends('layouts.master')
@section('content')
      
    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
      <div class="container">
        <div class="row">
          <section class="col-md-12">
           <h1 class="text-center text-success"> RESTful APIs Using Laravel 9  </h1>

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
                    <!-- ..13.. -->
                    <td>13</td>
                    <td>
                      <a href="{{url('api/country')}}"><span>Click for Browser view RESTful Get API</span> <i class="nav-link scrollto"></i>
                      </a>
                    </td>
                    <td> RESTful Get country API.
                         URL for postman is 
                        [    
                         http://localhost/laravelTest/api/country
                        ]
                    </td>
                     <!-- ../13.. -->
                  </tr>
                  <tr>
                     <!-- ..14.. --> 
                    <td>14</td>
                    <td> 
                      <a href="{{url('api/countryID/163')}}"><span>Click for Browser view RESTful Get API by ID</span> <i class="nav-link scrollto"></i>
                      </a>
                    </td>
                    <td> RESTful Get country by ID API.
                         URL for postman is 
                        [    
                         http://localhost/laravelTest/api/countryID/163
                        ]
                    </td>
                     <!-- ../14.. -->
                     <!-- ..15.. -->
                  <tr>
                    <td>15</td>
                    <td> 
                      <span> # 15: RESTful Post API </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> RESTful Post Add country API.
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/addcountry
                      ] 
                    </td>
                  </tr>
                  <!-- ../15.. -->
                  <!-- ..16.. -->
                  <tr>
                    <td>16</td>
                    <td> 
                      <span> # 16: RESTful put Update API </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> ......16(A)..... <br>
                         RESTful put Update country by ID(country) API. <br>
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/countryupdate/248
                      ] <br>

                       ......16(B)..... <br>
                         RESTful put Update country by ID API. <br>
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/countryupdateId/248
                      ]
                    </td>
                  </tr>
                  <!-- ../16.. -->
                  <!-- ..17.. -->
                  <tr>
                    <td>17</td>
                    <td> 
                      <span> # 17: RESTful Delete API </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> ......17(A)..... <br>
                         RESTful Delete country by ID(country) API. <br>
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/deleteCountry/247
                      ] <br>

                        ......17(B)..... <br>
                         RESTful Delete country by ID API. <br>
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/deleteCountryId/247
                      ]
                    </td>
                  </tr>
                  <!-- ../17.. -->
                   <!-- ..18.. -->
                  <tr>
                    <td>18</td>
                    <td> 
                      <span> # 18: apiResource AND also use of Pagination (RESTful API) </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> above all routes can using in following resource route or can use all CRUD in resource and also no need of function/Method name mention in route.
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/restApiResource
                      ] 
                    </td>
                  </tr>
                  <!-- ../18.. -->
                  <!-- ..19.. -->
                  <tr>
                    <td>19</td>
                    <td> 
                      <span> # 19: File Download (RESTful API) </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> RESTful File download  API.
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/file/download
                      ] 
                    </td>
                  </tr>
                  <!-- ../19.. -->
                  <!-- ..20.. -->
                  <tr>
                    <td>20</td>
                    <td> 
                      <span> # 20: File Upload (RESTful API) </span> <i class="nav-link scrollto"></i>
                    </td>
                    <td> RESTful File Upload API.
                          URL for postman is
                      [    
                       http://localhost/laravelTest/api/file/upload
                      ] 
                    </td>
                  </tr>
                  <!-- ../20.. -->
                  </tr>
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