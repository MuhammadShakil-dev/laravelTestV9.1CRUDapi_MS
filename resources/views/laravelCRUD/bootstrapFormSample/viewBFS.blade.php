@extends('layouts.master')
@section('content')
      
    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
      <div class="container">
        <div class="row">
          <section class="col-md-12">
           <h1 class="text-center text-danger"> CRUD In Laravel 9 Using bootstrap Form </h1>

        <!-- Custom tabs (Charts with tabs)--> 
            <div class="card">
              <div class="card-header">
                <h3> User list 
                  <a class="btn btn-success  float-end btn-sm" href="{{route('users.add')}}"> <i class="fa fa-plus-circle"> Add User</i> </a>
                </h3>
              </div><!-- /.card-header -->
              <div class="card-body">
                 <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>SL.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Gender</th>
                    <th>Image</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                     @foreach($alldata as $key => $user)
                    <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$user->name}}</td>
                    <td> {{$user->email}}</td>
                    <td> {{$user->contact_no}}</td>
                    <td> {{$user->address}}</td>
                    <td> {{$user->gender}}</td>
                    <!-- <td> {{$user->image}}</td> -->
                    <td><img class="profile-user-img img-fluid img-circle"
                       src="{{(!empty($user->image))?url('public/upload/user_images/'.$user->image):url('public/upload/no_image.png')}}"
                       alt="User profile picture" style="width:60px; height:60px; border:1px solid 000;"></td>
                    <td>
                      <a title="Edit" class="btn btn-sm btn-primary" href="{{route('users.edit',$user->id)}}"><i class="fa fa-edit"></i>
                      </a>
                      <a title="Delete" id="delete" class="btn btn-sm btn-danger" href="{{route('users.delete',$user->id)}}"><i class="fa fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
                </table>
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
        </section>
        </div>
      </div>
    </section><!-- End Services Section -->
  </main><!-- End #main -->
@endsection



