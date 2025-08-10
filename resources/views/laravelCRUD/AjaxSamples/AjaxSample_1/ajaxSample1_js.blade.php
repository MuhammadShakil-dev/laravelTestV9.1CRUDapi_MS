
  <script type="text/javascript">
    // AJAX Setup for CSRF Token
    $.ajaxSetup({
       headers: {
       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
      });
    
    // insert AJAX data
    $('#insert').click(function(){
       $.ajax({
        // type: 'post',
        // url: 'members.store',
        type:"POST",
        url:"{{route('members.store')}}",
        data:{
          '_token':$('input[name=_token').val(),
          'name':$('input[name=name').val(),
          'age':$('input[name=age').val(),
          'email':$('input[name=email').val(),
          'address':$('input[name=address').val()
        },
        success:function(date){
          window.location.reload(); 
        },
       });
    });
    // Update AJAX
    $('#update').click(function(){
       $.ajax({
        // type: 'post',
        // url: 'members.update',
        type:"POST",
        url:"{{route('members.update')}}",
        data:{
          '_token':$('input[name=_token').val(),
          'id':$('#upid').val(),
          'name':$('input[name=upname').val(),
          'age':$('input[name=upage').val(),
          'email':$('input[name=upemail').val(),
          'address':$('input[name=upaddress').val()
        },
        success:function(date){
          window.location.reload();
        },
       });
    });
    // Delete AJAX
    $('#delete').click(function(){
       $.ajax({
        // type: 'post',
        // url: 'members.delete',
        type:"POST",
        url:"{{route('members.delete')}}",
        data:{
          '_token':$('input[name=_token').val(),
          'id':$('#delid').val(),
        },
        success:function(date){
          window.location.reload();
        },
       });
    });
  </script>