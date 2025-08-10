   <center>
   <!-- Button trigger modal -->
 

<!-- Modal -->
<div class="modal fade" id="addProductModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content"> 
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Add Product ( Using AJAX Sample 2 )</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="post" id="add_product_form" enctype="multipart/form-data">
          @csrf
          <div class="errMsgContainer mb-3">
            
          </div>
          <div class="mb-2">
            <label for="name" class="float-start"><b>Product Name:</b> </label>
            <input type="text" placeholder="Enter Product Name" class="form-control" name="name" id="name">
          </div>
          <div class="mb-2">
            <label for="price" class="float-start"><b>Product Price:</b></label>
            <input type="text" placeholder="Enter Product Price" class="form-control" name="price" id="price">
          </div>
          <button type="submit" class="btn btn-outline-primary fw-bold fs-4 rounded-pill add_product">Save Product</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
</center>