document.addEventListener("DOMContentLoaded", function() {

    //MODEL CONFIG
    var add_cat_modal = new bootstrap.Modal(document.getElementById('add_cat_model'));
    //FORM CONFIG
    var add_cat_form = document.getElementById('add_cat_form');
    //GET LINKS
    var add_cat_url = document.querySelector('meta[name="store_cat_link"]').getAttribute('content');
    console.log(add_cat_url);
    //--------------------------------------------------------------------------
     // SERVER SIDE VALIDATION ERRORS HANDLER 
     function error_handler(modal , result , suffix )
     {
        modal.show();
        if(result.errors)
        {
            for( let field in result.errors)
            {
                let feedId = (suffix === 'update') ? field + '_update_feedback' : field + '_add_feedback' ;
                let feed = document.getElementById(feedId);
                if(feed)
                {
                    field.classList.add('is-invalid');
                    feed.innerText =  result.errors[field][0];
                    feed.classList.add('text-danger');
                }
            }
        }
        else{
            Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message || 'Something went wrong'
            });
        }
        return;
     }
    
    //--------------------------------------------------------------------------
    // FETCH HELPER  
    async function  fetch_helper(Url , upcoming_method , body_data = null )
    {
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;
     //MANUFACTUR OPTIONS
       let options = {
         method : upcoming_method , 
         headers : {
            'X-CSRF-TOKEN' : csrfToken , 
            'Accept' : 'application/json'
         } 
       }; 
       //JUDGE DATA IS JSON OR FORM_DATA
       if(body_data instanceof FormData)
       {
         options.body = body_data;
       }else
       {
        options.headers['Content-Type'] = 'application/json'; 
        options.body = JSON.stringify(body_data);
       }
      try{
       //Run FETCH FUN
       const response = await fetch(Url, options );
      let content_Type = response.headers.get('content-type');
      //HANDLE THE RESPONSE
      if(content_Type && content_Type.includes('application/json'))
       {
            const result = await response.json();
            return { ok : response.ok , data : result};
       }
       //IF RESPONSE IS NOT IN JSON FORM 
       const text = await response.text();
        console.error("Non-JSON Response:", text);
        Swal.fire({
            icon: 'error',
            title: 'Server Error',
            text: 'Unexpected server response'
        });
        return { ok: false };
        }
        catch(error)
        {
        //write error
        console.error(error);
        //show sweat alert
        Swal.fire({
                icon: 'error',
                title: 'Network Error',
                text: 'Check your connection or server'
        });
        return { ok : false};
        }
    }
    //--------------------------------------------------------------------------
    //ADD
   add_cat_form.addEventListener('submit' , async (e) => {
    e.preventDefault();
    let form = e.target;
    let formData = new FormData(form);
    console.log(formData);
    let response = await fetch_helper( add_cat_url,'POST' , formData);
    if(response.data.errors)
    {
    //   error_handler(add_cat_modal , response.data , 'add')
    } else if(response.ok == true )
    {
        //HIDE MODEL
        add_cat_modal.hide();
        //FORM RESET
        add_cat_form.reset();
         //GET REFRESH DATA
        // all_records();
        setTimeout(() => {
              Swal.fire({
              toast: true,
              position: 'top-end',
              icon: 'success',
              title: 'Created!',
              timer: 2000,
              showConfirmButton: false
              });
        }, 100); 
    }
   });
    // //--------------------------------------------------------------------------
    // //DELETE
    // async function delete_product(id)
    // {
    // let response = await fetch_helper(delete_Url/id , 'DELETE' , null);
    // if(response.errors)
    // {
    //     //ALERT SHOW ON ANY ERROR
    //    Swal.fire({
    //                 icon: 'error',
    //                 title: 'Error',
    //                 text: response.message || 'Something went wrong'
    //         });
    // } else if(response.ok == true )
    // {
    //      //GET REFRESH DATA
    //     all_records();
    //    delete_prod_modal.hide();
    // }  
    // }
    // //--------------------------------------------------------------------------
    // //SHOW ALL PRODUCTS (PAGINATION HANDLING)
    // async function all_records()
    // {
    // let response = await fetch_helper(all_prods , 'GET' , null);
    // if(response.errors)
    // {
    //     //ALERT SHOW ON ANY ERROR
    //    Swal.fire({
    //                 icon: 'error',
    //                 title: 'Error',
    //                 text: response.message || 'Something went wrong'
    //         });
    // } else if(response.ok == true )
    // {
    // let all_data = response.data.data;
    // let tableRows = '';
    // all_data.forEach((item,index) => {
    // tableRows +=    
    //   `<tr>
    //   <th scope="row">${item.id}</th>
    //   <td>${item.name}</td>
    //   <td>${item.price}</td>
    //   <td>${item.size}</td>
    //   <td>
    //   <img src="${item.image}" class="img-fluid" style="width:60px; height:60px; object-fit:cover;">
    //   </td>
    //   <td>
    //   <div class="btn-group dropend">
    //   <button type="button" class="dropend_btn" data-bs-toggle="dropdown" aria-expanded="false">
    //   <i class="ri-more-line op_logo  "></i>
    //   </button>
    //   <ul class="dropdown-menu">
    //   <li><button class="dropdown-item list_bu_style" onclick="showProduct(${item.id})" ><i class="ri-eye-line me-2" type="button"  data-bs-toggle="modal" data-bs-target="#show_product"></i>Show</button></li>
    //   <li><button class="dropdown-item list_bu_style" onclick="editProduct(${item.id})" ><i class="ri-pencil-line me-2"  type="button"  data-bs-toggle="modal" data-bs-target="#edit_product"></i>Edit</button></li>
    //   <li><button class="dropdown-item list_bu_style" onclick="deleteProduct(${item.id})" ><i class="ri-delete-bin-line me-2"  type="button"  data-bs-toggle="modal" data-bs-target="#delete_delete" ></i>Delete</button></li>
    //   </ul>
    //   </div>
    //   </td>
    //   </tr>`
    //    });
    //    document.getElementById('insert_prod').innerHTML = tableRows; 
    //    //SHOW PAGINATION CONTROL BUTTON
    //    //TOTAL PRODUCTS SHOW
    // } 

    // }
    // //--------------------------------------------------------------------------
    // //SHOW SPECIFIC PRODUCT
    // async function show_spec(id)
    // {
    // let response = await fetch_helper(spec_prod_url/id , 'GET' , null);
    // if(response.data.errors)
    // {
    //     //ALERT SHOW ON ANY ERROR
    //    Swal.fire({
    //                 icon: 'error',
    //                 title: 'Error',
    //                 text: response.message || 'Something went wrong'
    //         });
    // } else if(response.ok == true )
    // {
    //     document.getElementById('spec_prod_name').innerText = response.data.name;
    //     document.getElementById('spec_prod_price').innerText = response.data.price;
    //     document.getElementById('spec_prod_quan').innerText = response.data.quantity;
    //     document.getElementById('spec_prod_spec').innerText = response.data.spec;
    //     document.getElementById('spec_prod_image').innerText = response.data.image;
    //     //SHOW MODEL ON WHICH PRODUCT WILL BE LISTED 
    //     show_spec_prod_modal.show();
    // }  
    // }
    // //--------------------------------------------------------------------------
    // //LEAK CATEGORIES THAT ARE ACTIVE IN STATUS 
     

    // //--------------------------------------------------------------------------
    // //FOR SEARCHING 
     

    // //--------------------------------------------------------------------------
    
});