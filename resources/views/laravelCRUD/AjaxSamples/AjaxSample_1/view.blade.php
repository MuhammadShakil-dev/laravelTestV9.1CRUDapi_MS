@extends('layouts.master')
@section('content')
      
  <!-- AJAX Section -->
    @include('laravelCRUD.AjaxSamples.AjaxSample_1.ajaxSimple_css')

    <!-- ======= Services Section ======= -->
    <section >
      <div class="container">
        
          <section class="col-md-12">
           <h1 class="text-center text-info"> Laravel 9 CRUD Using AJAX (Sample 1) </h1>
               <hr>
                <table border="1"  class="col-md-4">
                    <th colspan="5">Members</th>
                  <tr>
                    <td>ID.</td>
                    <td>Name</td>
                    <td>Age</td>
                    <td>Email</td>
                    <td>Address</td>
                  </tr>
                  
                  @foreach($allmember as $member)
                    <tr>
                     <td> {{$member->id}}</td>
                     <td> {{$member->name}}</td>
                     <td> {{$member->age}}</td>
                     <td> {{$member->email}}</td>
                     <td> {{$member->address}}</td>
                    </tr>
                  @endforeach
              
                </table>

                <!-- insert data -->
                <table border="1"  class="col-md-3">
                    <th colspan="2">Insert</th>
                    <!-- For Token Generation -->
                    @csrf
                 <!-- {{csrf_field()}} -->

                  <tr>
                    <td>Name:</td>
                    <td><input type="text" name="name"></td>
                  </tr>
                  <tr>
                    <td>Age:</td>
                    <td><input type="text" name="age"></td>
                  </tr>
                  <tr>
                    <td>Email:</td>
                    <td><input type="text" name="email"></td>
                  </tr>
                  <tr>
                    <td>Address:</td>
                    <td><input type="text" name="address"></td>
                  </tr>
                  <tr>
                    <td colspan="2"><button type="submit" id="insert">Insert </button></td>
                  </tr>
                </table>


                 <!-- Updatin Data     -->
                <table border="1"  class="col-md-2">
                  <th>Update:</th>
                  <tr>
                    <td>Select Id:</td>
                    <td>
                      <select name="upid" id="upid">
                        @foreach($allmember as $member)
                        <option value="{{$member->id}}">{{$member->id}}</option>
                        @endforeach
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td>Name:</td>
                    <td><input type="text" name="upname"></td>
                  </tr>
                  <tr>
                    <td>Age:</td>
                    <td><input type="text" name="upage"></td>
                  </tr>
                  <tr>
                    <td>Email:</td>
                    <td><input type="text" name="upemail"></td>
                  </tr>
                  <tr>
                    <td>Address:</td>
                    <td><input type="text" name="upaddress"></td>
                  </tr>
                  <tr>
                    <td colspan="2"><button type="submit" id="update">Update</button></td>
                  </tr>
                </table>

                <!-- Delete Data     -->
                <table border="1"  class="col-md-2">
                  <th>Delete:</th>
                  <tr>
                    <td>Select Id:</td>
                    <td>
                      <select name="delid" id="delid">
                        @foreach($allmember as $member)
                        <option value="{{$member->id}}">{{$member->id}}</option>
                        @endforeach
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2"><button type="submit" id="delete">Delete</button></td>
                  </tr>
                </table>     
               
        </section>
        
      </div>
    </section><!-- End Services Section -->
  </main><!-- End #main -->


  <!-- AJAX Section -->
    @include('laravelCRUD.AjaxSamples.AjaxSample_1.ajaxSample1_js')
@endsection