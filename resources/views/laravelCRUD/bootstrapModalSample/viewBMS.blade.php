@extends('laravelCRUD.bootstrapModalSample.masterBMS')
@section('content')

<center>
  <!-- Button trigger modal -->
   <button type="button" class="btn btn-outline-danger fw-bold fs-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
     Click the Button to Add Records 
  </button> 

 <!-- Modal -->
 <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
   <div class="modal-dialog">
     <div class="modal-content"> 
       <div class="modal-header">
         <h5 class="modal-title" id="staticBackdropLabel">CRUD Modal Sample</h5>
         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
       </div>
       <div class="modal-body">
         <form action="store" method="POST" enctype="multipart/form-data">
           @csrf
           <div class="mb-2">
             <input type="text" placeholder="Enter Pname" class="form-control" name="name" id="">
           </div>
           <div class="mb-2">
            <input type="text" placeholder="Enter Pprice" class="form-control" name="price" id="">
           </div>
           <div class="mb-2">
             <input type="file"  class="form-control" name="image" id="">
           </div>
           <button type="submit" class="btn btn-outline-primary fw-bold fs-4 rounded-pill">Add Product</button>
         </form>
       </div>
       <div class="modal-footer">
         <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
       </div>
     </div>
   </div>
 </div>
</center>
<div class="container">
  <table class="table mt-5">
    <thead class="bg-danger text-white fw-bold">
      <th>Id</th>
      <th>Name</th>
      <th>Price</th>
      <th>Image</th>
      <th>Edit</th>
      <th>Delete</th>
    </thead>
    <tbody class="text-info bg-light fs-4">
       @foreach($data as $cdata)
      <tr>
        <form action="editorDelete" method="get">
        <td class="pt-5"><input type="hidden" name="id" value="{{$cdata['id']}}">{{$cdata['id']}}</td>
        <td class="pt-5"><input type="hidden" name="name" value="{{$cdata['name']}}">{{$cdata['name']}}</td>
        <td class="pt-5"><input type="hidden" name="price" value="{{$cdata['price']}}">{{$cdata['price']}}</td>
        <!-- <td><img src="crudImages/{{$cdata['image']}}" width="100px" height="100px" alt=""> </td> -->
        <td><img src="{{url('public/crudImages/'.$cdata->image)}}" width="120px" height="130px"></td>
        <td class="pt-5"><input type="submit" class="btn btn-outline-success rounded-pill" name="edit" value="Edit"></td>
        <td class="pt-5"><input type="submit" class="btn btn-outline-danger rounded-pill" name="delete" value="Delete"></td>
        </form>
      </tr>
      @endforeach 
    </tbody>
  </table>
</div>
@endsection