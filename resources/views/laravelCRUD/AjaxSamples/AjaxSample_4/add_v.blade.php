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
                 <h3> Add Frinds  
                    <a href="{{route('frinds.show_f')}}" class="btn btn-primary  float-end btn-sm"> <i class="fa fa-user">Frinds List</i> </a>
                 </h3>
               </div><!-- /.card-header -->
               <div class="card-body">
                <center>
                <form action="" id="frind_form_id" enctype="multipart/form-data">
                 @csrf
                 @method('Post')
                 <div class="col-md-6">
                   <label for="name" class="form-label float-start">Name:</label>
                   <input type="text" id="name" name="name" value="" class="form-control"  placeholder="Enter Your Full Name">
                  </div>
                   <div class="col-md-6">
                     <label for="emailID" class="form-label float-start">Email</label>
                     <div class="input-group">
                       <span class="input-group-text" id="emailID">@</span>
                       <input type="email" name="emailID" placeholder="Enter Your Emial" class="form-control" id="emailID" required>
                     </div>
                   </div>
                  <div class="col-md-6">
                   <label for="password" class="form-label float-start">Password:</label>
                   <input type="password" name="password" value="" class="form-control" id="password" placeholder="Enter Your Password">
                  </div>
                 <button type="submit" id="submit_id" class="btn btn-primary fw-bold fs-4 rounded-pill">Submit</button>
                </form>
                </center>

              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
        </section>
        </div>
      </div>
    </section><!-- End Services Section -->
  </main><!-- End #main -->

    <!-- AJAX Section -->
<script type="text/javascript">
  //Save Data
  $("#submit_id").click(function(){
    // alert('testing');
     $.ajax({
        url: "addfrinds",
        data: $("form").serialize(),
        type: "Post",
        success: function(result){
         alert(result);
         $('form')[0].reset();  // for rest form input
        }
     });
  });

  



    //Save Data
  $("form").on('submit',function(e){
    e.preventDefault();
    $.ajax({
       url: "students/store", // using URL 
       data: $("#student_form_id").serialize(),
       type: 'post'
    })
  });

    
  </script>
  
@endsection


