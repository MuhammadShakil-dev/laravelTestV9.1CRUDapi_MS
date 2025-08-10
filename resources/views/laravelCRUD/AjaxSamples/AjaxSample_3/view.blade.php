@extends('layouts.master')
@section('content')

<!-- ======= Modals Section ======= -->
<center>
 <!-- Modal -->
 <div class="modal fade" id="addStudentModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
   <div class="modal-dialog">
     <div class="modal-content"> 
       <div class="modal-header">
         <h5 class="modal-title" id="add_Student_Modal_title">
           <!-- Add Student ( Using AJAX Sample 3 ) -->
         </h5>
         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
       </div>
       <div class="modal-body">
         <form id="student_form_id">
           @csrf
             <input type="hidden" name="id" id="id">
           <div class="mb-2">
             <input type="text" name="name" id="student_name" placeholder="Enter Name" class="form-control">
           </div>
           <button type="submit" class="btn btn-outline-primary fw-bold fs-4 rounded-pill">Submit</button>
         </form>
       </div>
       <div class="modal-footer">
         <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
       </div>
     </div>
   </div>
 </div>
</center>
    <!-- ======= /Modals Section ======= -->
      
    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
      <div class="container">
        <div class="row">
          <section class="col-md-12">
           <h1 class="text-center text-primary"> Laravel 9 CRUD Using AJAX (Sample 3) </h1>

        <!-- Custom tabs (Charts with tabs)--> 
            <div class="card">
              <div class="card-header">
                <h3> Students list  
                  <!-- Button trigger modal -->
                   <button type="button" class="btn btn-success  float-end btn-sm" id="add_student_button">
                   <i class="fa fa-plus-circle"> Add Student </i> 
                   </button> 
                </h3>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="table-data">
                 <table id="example1" class="table table-bordered ">
                  <thead>
                  <tr>
                    <th>Sr.no</th>
                    <th>Name</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody id="list_student">
                     @foreach($students as $student)   
                    <tr id="row_student_{{ $student->id }}">
                    <td>{{$student->id}}</td>
                    <td>{{$student->name}}</td>
                    <td>
                      <button type="button"id="edit_student" data-id="{{ $student->id }}" class="btn btn-sm btn-primary ml-1 " >
                       Edit 
                      </button>
                      <button type="button"id="delete_student" data-id="{{ $student->id }}" class="btn btn-sm btn-danger ml-1  " >
                       Delete
                      </button>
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
    @include('laravelCRUD.AjaxSamples.AjaxSample_3.ajaxSample3_js')


@endsection


