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
