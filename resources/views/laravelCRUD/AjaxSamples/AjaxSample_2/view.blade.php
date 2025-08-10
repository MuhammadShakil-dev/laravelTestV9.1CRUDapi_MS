@extends('layouts.master')
@section('content')
      
    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
      <div class="container">
        <div class="row">
          <section class="col-md-12">
           <h1 class="text-center text-success"> Laravel 9 CRUD Using AJAX (Sample 2), Pagination and Live Search </h1>

        <!-- Custom tabs (Charts with tabs)--> 
            <div class="card">
              <div class="card-header">
                <h3> Product list  
                  <a href="{{route('users.add')}}" class="btn btn-danger  float-end btn-sm" data-bs-toggle="modal" data-bs-target="#addProductModal"> <i class="fa fa-plus-circle"> Add Product</i> </a>
                </h3>
              </div><!-- /.card-header -->
              <div class="card-body">
                <input type="text" name="search" id="search" class="mb-3 form-control" placeholder="Search Here...">
                <div class="table-data">
                 <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>SL.</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                     @foreach($products as $key => $product)   
                    <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$product->name}}</td>
                    <td> {{$product->price}}</td>
                    <td>
                      <a title="Edit" href=""
                        class="btn btn-sm btn-primary update_product_form"
                        data-bs-toggle="modal" 
                        data-bs-target="#updateProductModal"
                        data-id="{{ $product->id }}"
                        data-name="{{ $product->name }}"
                        data-price="{{ $product->price }}"
                        >
                        <i class="fa fa-edit"></i>
                      </a>
                      <!-- <a title="Delete" id="delete" class="btn btn-sm btn-danger" href="{{route('products.delete',$product->id)}}"><i class="fa fa-trash"></i></a> -->
                      <a title="Delete" href="" 
                         class="btn btn-sm btn-danger delete_product"
                         data-id="{{ $product->id }}"
                        >
                        <i class="fa fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
                </table>
                </div>
                {!! $products->links() !!}
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
        </section>
        </div>
      </div>
    </section><!-- End Services Section -->
  </main><!-- End #main -->

  
    @include('laravelCRUD.AjaxSamples.AjaxSample_2.addModal')
    @include('laravelCRUD.AjaxSamples.AjaxSample_2.updateModal')

  <!-- AJAX Section -->
    @include('laravelCRUD.AjaxSamples.AjaxSample_2.ajaxSample2_js')

      {!! Toastr::message() !!}

@endsection


