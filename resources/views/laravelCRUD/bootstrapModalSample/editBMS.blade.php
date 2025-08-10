@extends('laravelCRUD.bootstrapModalSample.masterBMS')
@section('content')
<div class="col-md-4 m-auto border mt-3 p-2 border-info">
	<h2 class="text-center text-danger">Edit view</h2>
	<form action="update" method="get">
		<div class="mb-2">
			<label for="">Name</label>
			<input type="text" name="name" value="{{$name}}" class="form-control" id="">
		</div>
		<div class="mb-2">
			<label for="">Price</label>
			<input type="text" name="price" value="{{$price}}" class="form-control" id="">
		</div>
		<br>
		<input type="hidden" name="id" value="{{$id}}">
		<button type="submit" class="btn btn-outline-success rounded-pill">Update</button>
	</form>
</div>
@endsection