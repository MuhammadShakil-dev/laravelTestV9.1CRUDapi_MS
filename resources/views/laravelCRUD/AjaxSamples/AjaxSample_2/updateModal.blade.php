   <center>
   <!-- Button trigger modal -->
 

<!-- Modal -->
<div class="modal fade" id="updateProductModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content"> 
      <div class="modal-header">
        <h5 class="modal-title" id="updateModalLabel">Update Product ( Using AJAX Sample 2 )</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="post" id="update_product_form" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="up_id">

          <div class="errMsgContainer mb-3">
            
          </div>
          <div class="mb-2">
            <label for="name" class="float-start"><b>Product Name:</b> </label>
            <input type="text" placeholder="Enter Product Name" class="form-control" name="up_name" id="up_name">
          </div>
          <div class="mb-2">
            <label for="price" class="float-start"><b>Product Price:</b></label>
            <input type="text" placeholder="Enter Product Price" class="form-control" name="up_price" id="up_price">
          </div>
          <button type="submit" class="btn btn-outline-primary fw-bold fs-4 rounded-pill update_product">Update Product</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
</center>