@extends('layouts.master')
@section('content')
      
    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
      <div class="container">
        <div class="row">
          <section class="col-md-12">
           <h1 class="text-center text-success"> APIs Using Laravel 9  </h1>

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
                      <a href="{{url('api/dataUrl')}}"><span>click for Browser view API Using Sample 1</span> <i class="nav-link scrollto"></i>
                      </a>
                    </td>
                    <td> This is first simpal API to show some data. URL for postman is [ http://localhost/laravelTest/api/dataUrl ] 
                    </td>
                     <!-- ../1.. -->
                  </tr>
                  <tr>
                     <!-- ..2.. -->
                    <td>2</td>
                    <td>
                      <a href="{{url('api/dataUrl')}}"><span>click for Browser view API Using Sample 2</span> <i class="nav-link scrollto"></i>
                      </a>
                    </td>
                    <td> This is first simpal API to show some data. URL for postman is [ http://localhost/laravelTest/api/dataUrl ] 
                    </td>
                     <!-- ../2.. -->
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