@extends('layouts.master')
@section('content')
      
    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
      <div class="container">
        <div class="row">
          <section class="col-md-12">
           <h1 class="text-center text-warning"> Laravel 9 CRUD Using AJAX (Sample 4) </h1>

        <!-- Custom tabs (Charts with tabs)--> 
            <div class="card">
              <div class="card-header">
                <h3> Frinds list  
                  <a href="{{url('/create_f')}}" class="btn btn-primary  float-end btn-sm"> <i class="fa fa-plus-circle"> Add Frind</i> </a>
                </h3>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="table-data">
                 <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>SL.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                     @foreach($frinds as $frind)   
                    <tr>
                    <td>{{$frind->id}}</td>
                    <td>{{$frind->name}}</td>
                    <td> {{$frind->emailID}}</td>
                    <td> {{$frind->password}}</td>
                    <td>
                      <a title="Edit" href="{{url('/edit_frinds/'.$frind->id)}}" target="_blank" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i>
                      </a>
                      <a title="Delete" href="{{url('/delete_frinds/'.$frind->id)}}" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                  @endforeach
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

  <!-- AJAX Section -->
@endsection


