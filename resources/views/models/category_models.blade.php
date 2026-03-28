<!-- ADD CATEGORY Modal -->
<x-model-component id='add_category' title='Add Category' >
<label for="" class="mt-2" >NAME</label>

<input type="text" class="form-control"  name="cat_name" id="">
<x-alert-component id='cat_name_add_feedback' ></x-alert-component>

<x-slot name='footer'>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
<button type="button" class="btn btn-primary">Save</button>
</x-slot>
</x-model-component>
<!-- --------------- -->
<!-- DELETE CATEGORY Modal -->
<x-model-component id='delete_category' title='Delete Category' >
<p>DO YOU CONFIRM WANT TO DELETE THE CATEGORY?</p>
<x-slot name='footer'>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="button" class="btn btn-danger">Yes</button>
</x-slot>
</x-model-component>