@extends('layouts.master')
@section('content')
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <!-- /.content-header -->
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <section class="col-md-12">
           <!-- Custom tabs (Charts with tabs)-->
            <div class="card">
              <div class="card-header">
                 <h3>
                  Edit User
                  <a class="btn btn-success float-end btn-sm" href="{{route('users.view')}}"> <i class="fa fa-user">User List</i> </a>
                 </h3>
               </div><!-- /.card-header -->
                <div class="card-body">
                  <form method="Post" action="{{route('users.update',$editData->id)}}"  class="row g-3" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-4">
                     <label for="name" class="form-label">Name</label>
                     <input type="text" name="name" value="{{$editData->name}}" class="form-control" id="validationDefault01" placeholder="Enter Your Full Name" required>
                      <font style="color: red">{{($errors->has('name'))?($errors->first('name')):''}} </font> 
                   </div>
                   <div class="col-md-4">
                     <label for="email" class="form-label">Email</label>
                     <div class="input-group">
                       <span class="input-group-text" id="email">@</span>
                       <input type="text" name="email" value="{{$editData->email}}" placeholder="Enter Your Emial" class="form-control" id="emal"  aria-describedby="inputGroupPrepend2" required>
                       <font style="color: red">{{($errors->has('email'))?($errors->first('email')):''}} </font> 
                     </div>
                   </div>
                   <div class="col-md-4">
                     <label for="validationDefault02" class="form-label">Contact Number</label>
                     <input type="text" name="contact_no" value="{{$editData->contact_no}}" placeholder="Contact Number" class="form-control" id="validationDefault02"  required>
                     <font style="color: red">{{($errors->has('contact_no'))?($errors->first('contact_no')):''}} </font> 
                   </div>
                   <div class="col-md-6">
                     <label for="validationDefault03" class="form-label">Address</label>
                     <input type="text" name="address" value="{{$editData->address}}" placeholder="Your Address" class="form-control" id="validationDefault03" required>
                     <font style="color: red">{{($errors->has('address'))?($errors->first('address')):''}} </font> 
                    </div>
                    <div class="col-md-3">
                     <label for="validationDefault04" class="form-label">Gender</label>
                     <select name="gender" id="" class="form-select" required>
                       <option selected disabled>Select Gender</option>
                       <option value="Male"{{($editData->gender=="Male")?"selected":""}}>Male</option>
                       <option value="Female"{{($editData->gender=="Female")?"selected":""}}>Female</option>
                     </select>
                   </div>
                   <div class="col-md-3">
                     <label for="image" class="form-label">Image</label>
                     <input type="file" name="image" id="image" class="form-control">
                   </div>
                   <div class="col-12">
                     <img id="showImage" src="{{(!empty($editData->image))?url('public/upload/user_images/'.$editData->image):url('public/upload/no_image.png')}}" style="width:150px; height:160px; border:1px solid 000;">  
                   </div>
                   <div class="col-12" align="center">
                    <button class="btn btn-primary" type="submit">Update</button>
                   </div>
                 </form>
               </div><!-- /.card-body -->
             </div>
            <!-- /.card -->
        </section>  
      </div>
      <!-- /.row (main row) -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>


<!-- Page specific script -->
<script>
$(function () {

  // $.validator.setDefaults({
  //   submitHandler: function () {
  //     alert( "Form successful submitted!" );
  //   }
  // });

  $('#addUserForm').validate({
    rules: {

      usertype: {
        required: true,
      },

      name: {
        required: true,
      },

      email: {
        required: true,
        email: true,
      },

      password: {
        required: true,
        minlength: 5
      },

      password2: {
        required: true,
        equalTo: '#password'
      }
    },

    messages: {
      usertype: {
        required: "Please select User Role",
      },

      name: {
        required: "Please enter name",
         
      },

      email: {
        required: "Please enter a email address",
        email: "Please enter a <em>vaild </em> email address",
      },

      password: {
        required: "Please provide a password",
        minlength: "Your password must be at least 5 characters long",
      },
      password2: {
        required: "Please provide a Confirm password",
        equalTo: "Confirm password does not match",
      },
      // terms: "Please accept our terms"
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
});
</script>

@endsection
