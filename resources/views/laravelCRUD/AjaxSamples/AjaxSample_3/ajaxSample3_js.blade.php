  <!-- AJAX Section -->
<script type="text/javascript">

 // AJAX Setup for CSRF Token
 $(document).ready(function(){
  $.ajaxSetup({
       headers: {
       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
      });
 });
    

  $('#add_student_button').on('click',function(){
    $("#student_form_id").trigger('reset');
    $("#add_Student_Modal_title").html('Add Student ( Using AJAX Sample 3 )');
    $("#addStudentModal").modal('show');
  });


  $("body").on('click','#edit_student',function(){
     var id = $(this).data('id');
     //ajax
     $.get('students/'+id+'/edit',function(res){ // using URL  
      $("#add_Student_Modal_title").html('Edit Student ( Using AJAX Sample 3 )');
      $("#id").val(res.id);
      $("#student_name").val(res.name);
      $("#addStudentModal").modal('show');
      
     });
  });


  //Delete Data
  $("body").on('click','#delete_student',function(){
     var id = $(this).data('id');
     confirm('Are You Sure to Delete this Record');
     $.ajax({
       type: 'DELETE',
       url: "students/delete/"+ id // using URL 
    }).done(function(res){
        $("#row_student_"+id).remove();
    });
  });

  //Save Data
  $("form").on('submit',function(e){
    e.preventDefault();
    $.ajax({
       url: "students/store", // using URL 
       data: $("#student_form_id").serialize(),
       type: 'post'
    }).done(function(res){
      var row = '<tr id="row_student_'+res.id+'">';
      row += '<td>'+ res.id + '</td>';
      row += '<td>'+ res.name + '</td>';
      row += '<td>'+ '<button type="button" id="edit_student" data-id="'+res.id+'"class="btn btn-primary btn-sm ml-2">Edit</button>'+'<button type="button" id="delete_student" data-id="'+res.id+'"class="btn btn-danger btn-sm">Delete</button>'+'</td>';

      if($("#id").val()) {
        $("#row_student_"+res.id).replaceWith(row);
      }else{
        $("#list_student").prepend(row);
      }


     $("#student_form_id").trigger('reset');
     $("#addStudentModal").modal('hide');


    });
  });



  </script>