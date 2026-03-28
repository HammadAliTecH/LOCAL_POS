<!-- ADD PRODUCT Modal -->
<x-model-component id='add_product' title='Add Product' >
    <label for="">CATEGORY</label>
    <select name="" id="" class="form-control">
    <option value="">DAIRAY ITEMS</option>
    <option value="">FAST FOOD</option>
    <option value="">BEVERAGE ITEMS</option>
    <option value="">BAKERY ITEMS</option>
    </select>
    <label for="" class="mt-2" >NAME</label>
    <input type="text" class="form-control"  name="" id="">
    <label for="" class="mt-2" >PRICE</label>
    <input type="text" class="form-control"  name="" id="">
    <label for="" class="mt-2" >QUANTITY</label>
    <input type="text" class="form-control"  name="" id="">
    <label for="" class="mt-2" >IMAGE</label>
    <input type="file"  class="form-control" name="" id="">
<x-slot name='footer'>
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
  <button type="button" class="btn btn-primary">Save</button>
</x-slot>
</x-model-component>
<!-- --------------- -->
 <!-- SHOW PRODUCT Modal -->
<x-model-component id='show_product' title='Product Details' >
<div id="single_prod" ></div>
<x-slot name='footer'>
<button type="button" class="btn btn-secondary form-control" data-bs-dismiss="modal">Close</button>
</x-slot>
</x-model-component>

<!-- --------------- -->
 <!-- UPDATE PRODUCT Modal -->
<x-model-component id='update_product' title='Update Product' >
    <label for="">CATEGORY</label>
    <select name="" id="" class="form-control">
    <option value="">DAIRAY ITEMS</option>
    <option value="">FAST FOOD</option>
    <option value="">BEVERAGE ITEMS</option>
    <option value="">BAKERY ITEMS</option>
    </select>
    <label for="" class="mt-2" >NAME</label>
    <input type="text" class="form-control"  name="" id="">
    <label for="" class="mt-2" >PRICE</label>
    <input type="text" class="form-control"  name="" id="">
    <label for="" class="mt-2" >QUANTITY</label>
    <input type="text" class="form-control"  name="" id="">
    <label for="" class="mt-2" >IMAGE</label>
    <input type="file"  class="form-control" name="" id="">
<x-slot name='footer'>
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
  <button type="button" class="btn btn-primary">Update</button>
</x-slot>
</x-model-component>
<!-- --------------------------- -->
<!-- DELETE PRODUCT Modal -->
<x-model-component id='delete_product' title='Delete Product' >
<p>DO YOU CONFIRM WANT TO DELETE THE PRODUCT?</p>
<x-slot name='footer'>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="button" class="btn btn-danger">Yes</button>
</x-slot>
</x-model-component>