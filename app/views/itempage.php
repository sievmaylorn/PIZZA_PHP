

<!-- Use for item creation -->
<input type="hidden" name="userid" id="userid" value="<?= $_SESSION['user']['user_id'] ?>">


<section class="border-top mt-4 ps-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="ps-1">
                        <h2 class="m-0 mt-3 text-success">Item Overview</h2>
                        <p class="text-secondary">📲 You can create your own category now 📠</p>
                    </div>
                    <div>
                        <button class="btn btn-outline-success me-4" data-bs-toggle="modal" data-bs-target="#modalitem">
                            Add Item + 
                        </button>
                    </div>
                </div>
               
                <!-- Table -->
                <div class="border rounded-3 overflow-hidden">
                    <table class="table table-striped m-0">
                        <thead>
                            <tr>
                                <th class="text-secondary">#ID</th>
                                <th class="text-secondary">Image</th>
                                <th class="text-secondary">Name</th>
                                <th class="text-secondary">User_id</th>
                                <th class="text-secondary">Create at</th>
                                <th class="text-secondary text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="tbod">
                            <tr class="table">
                                <td>1</td>
                              
                                <!-- image -->
                                <td>
                                    <div style="width: 40px; height: 40px;" class="overflow-hidden bg-success rounded-3">
                                        <img src="" alt="No image" class="w-100 h-100 object-fit-cover">
                                    </div>
                                </td>
                                <td>
                                    <span class="text-success">Mrs. Taylor</span>
                                </td>
                                <td>
                                    <span class="text-secondary">Add BY: <span class="text-dark">Mr. JM</span></span>
                                </td>
                                <td>
                                    <span class="bg-secondary-subtle text-secondary px-2 py-1 rounded-3">2025-07-31</span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#modalupitem">
                                        <i class="bi bi-vector-pen"></i> Update
                                    </button>
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modaldeleteitem">
                                        <i class="bi bi-trash3-fill"></i> Delete
                                    </button>
                                </td>
                            </tr>
               
                        </tbody>
                    </table>
                 </div>

                    <!-- Modal add Item -->
                    <div class="modal fade" id="modalitem">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5">Add Item</h1>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="additemForm">

                                      <!-- Add item form -->
                                        <input type="hidden" name="user_id" id="user_id" value="<?= $_SESSION['user']['user_id'] ?>">

                                        <div class="mb-3">
                                            <h5 for="itemimage" class="form-label text-success">Image</h5>

                                            <div id="previewimage" class="w-100 bg-secondary-subtle overflow-hidden d-flex justify-content-center align-items-center mb-2" style="height: 200px;">
                                                 <img src="app/assets/image/placeholder.png" alt="No Current image" style="height: 100%; width: 100%; object-fit: cover;">
                                            </div>
                                           
                                            <input required type="file" id="image" name="image" class="form-control shadow-none border">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="itemname" class="form-label">Item name</label>
                                            <input class="form-control shadow-none border" type="text" placeholder="Enter Name" name="name" id="name" required>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-success">Add Item +</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Modal Update/edit Item -->
                    <div class="modal fade" id="modalupitem">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5">Update Item</h1>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                
                                <div class="modal-body">
                                    <form id="updateForm" > 

                                        <input type="text" name="up_id" id="up_id">
                                        <input type="text" name="old_img" id="old_img">

                                        <div class="mb-3">
                                            <label for="updateimage" class="form-label">Image</label>
                                            <div id="previewimageup" class="w-100 bg-secondary-subtle overflow-hidden mb-2" style="height: 200px;">
                                                 <img src="app/assets/image/placeholder.png" alt="Current image" style="height: 100%; width: 100%; object-fit: cover;">
                                            </div>
                                            
                                            <input type="file" id="upimage" name="upimage" class="form-control shadow-none border" >
                                      
                                        </div>
                                        <div class="mb-3">
                                            <label for="updatename" class="form-label">Item name</label>
                                           
                                            <input  name="upname" id="upname"  class="form-control shadow-none border" type="text" value="Enter Name"required>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-success">Update Item</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Modal Delete Item -->
                    <div class="modal fade" id="modaldeleteitem">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5">Delete Item</h1>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">

                                    <form id="formDeleteItem">
                                      
                                    <input type="hidden" name="del_id" id="del_id">
                                    
                                        <input type="hidden" name="imageName" id="imageName">

                                        <p class="text-center fs-5">Are you sure you want to <span class="text-danger">delete</span> this item? 🤔</p>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-danger">
                                                <i class="bi bi-trash3-fill"></i>
                                                Delete
                                            </button>
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

               
            </section>
            <!-- Section Item -->

<script>
    $(document).ready(function(e){

        // Fetch all data
        function fetchAllData(){
            $.ajax({
                url:"index.php?page=itempage",
                method:'post',
                data:{
                    func:'getAllData',
                    userid:$('#userid').val()
                },
                success: function(res){
                    $('#tbod').html(res);
                }
            })
        }

        // Fetch all data on page load
        fetchAllData();
        $('#additemForm').on('submit',function(e){

            e.preventDefault();

            let formdata = new FormData($('#additemForm')[0])
            formdata.append('func','create')

            // console.log(formdata);
            
            // Loop through all entries
            // for (let [key, value] of formdata.entries()) {
            //     console.log(key, value);
            // }

            $.ajax({
                url: 'index.php?page=itempage',
                method:'post',
                data:formdata,
                processData: false,  // important
                contentType: false,  // important
                success:function(res){
                    console.log(res);
                    $("#modalitem").modal('hide');
                  //  alert(res);
                    
                    // if(res){
                    //     alert("success");
                    // }
                }
            })
            $('#previewimage').empty();
            $('#previewimage').html('<img src="app/assets/image/placeholder.png" class="w-100 h-100 object-fit-cover">');
            $('#additemForm')[0].reset();

            
            
        });

            // preview image before upload
        $(document).on('click','.btn-delete-item', function(e){
            e.preventDefault();

            $('#del_id').val($(this).data('id'))
            $('#imageName').val($(this).data('image'))
        })


        $('#formDeleteItem').on('submit', function(e){
            e.preventDefault();

            let id = $('#del_id').val();
            let imageName = $('#imageName').val();

            $.ajax({
                url: 'index.php?page=itempage',
                method: 'post',
                data:{
                    func:'delete',
                    id:$('#del_id').val(),
                    image:$('#imageName').val(),
                },
                success:function(res){
                    if(res){
                        // alert(res);
                        fetchAllData();
                        $('#modaldeleteitem').modal('hide');
                    }
                }
            })
        })

      
        $(document).on('click','.btn-up-item', function(e){
            // e.preventDefault();

            $('#up_id').val($(this).data('id'))
            $('#old_img').val($(this).data('image'))
            $('#upname').val($(this).data('name'))
     
            // Preview current image
           $('#previewimageup').html(`
                <img src="app/assets/uploads/${$(this).data('image')}" 
                    style="height: 100%; width: auto;" 
                    class="w-100 h-100 object-fit-cover">
            `);
        })

        // Update item
      $('#updateForm').on('submit',function(e){
            // alert(123)
            e.preventDefault();

            let formdata = new FormData($('#updateForm')[0])
            formdata.append('func','update')

            $.ajax({
                url: 'index.php?page=itempage',
                method:'post',
                data:formdata,
                processData: false,  // important
                contentType: false,  // important
                success:function(res){
                    console.log(res);
                    $("#modalupitem").modal('hide');
                    fetchAllData();
                }
            })

            $('#upimage').val('')
        });

      $('#upimage').on('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#previewimageup').html(`
                        <img src="${e.target.result}" 
                            style="height: 100%; width: auto;" 
                            class="w-100 h-100 object-fit-cover">
                    `);
                };
                reader.readAsDataURL(file);
            } else {
                // Clear preview if no file selected
                $('#previewimageup').html(`
                    <img src="app/assets/image/placeholderpizza.png" 
                        style="height: 100%; width: auto;" 
                        class="w-100 h-100 object-fit-cover">
                `);
            }
        });


    })

</script>