<!-- home -->

    <input type="hidden" id="userid" name="userid" value="<?= $_SESSION['user']['user_id']?>" >
            <section>
                <h1 class="text-success fs-2 ps-4 pt-3">Welcome to KH <sup class="text-warning">Pizza🍕</sup></h1>
                <p class="text-secondary ps-4">You can order your favorite pizza online! We can't wait to serve you.</p>
                
                <div class="row m-0 p-0 ps-3 pe-2">
                    <!-- Stats Cards -->
                    <div class="col-xxl-3 col-lg-6 ps-0 pe-2 mb-3">
                        <div class="border px-4 py-2 d-flex align-items-center h-100">
                            <div style="font-size: 58px;" class="text-success m-0 border-end border-3 pe-3 border-secondary-subtle">
                                <i class="bi bi-person-fill-up"></i>
                            </div>
                            <div class="ms-3">
                                <p class="m-0 text-secondary">Total order / month</p> 
                                <h2 class="m-0">450</h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-lg-6 ps-0 pe-2 mb-3">
                        <div class="border px-4 py-2 d-flex align-items-center h-100">
                            <div style="font-size: 58px;" class="text-success m-0 border-end border-3 pe-3 border-secondary-subtle">
                                <i class="bi bi-fork-knife"></i>
                            </div>
                            <div class="ms-3">
                                <p class="m-0 text-secondary">Total Items</p>
                                <h2 class="m-0">450</h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-lg-6 ps-0 pe-2 mb-3">
                        <div class="border px-4 py-2 d-flex align-items-center h-100">
                            <div style="font-size: 58px;" class="text-success m-0 border-end border-3 pe-3 border-secondary-subtle">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div class="ms-3">
                                <p class="m-0 text-secondary">Total Customers</p>
                                <h2 class="m-0">12</h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-lg-6 ps-0 pe-2 mb-3">
                        <div class="border px-4 py-2 d-flex align-items-center h-100">
                            <div style="font-size: 58px;" class="text-success m-0 border-end border-3 pe-3 border-secondary-subtle">
                                <i class="bi bi-person-fill-gear"></i>
                            </div>
                            <div class="ms-3">
                                <p class="m-0 text-secondary">Total User</p>
                                <h2 class="m-0">12</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order content -->
                <div class="py-3 pe-2 ps-3">
                    <div class="row m-0 p-0">
                        <div class="col-lg-7 py-3 px-0 pe-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="m-0">Order Now⬇️</h4>
                                <form action="" class="col-md-5 col-7 d-flex border rounded-3">
                                    <input type="text" class="form-control shadow-none border-0" placeholder="Search items...">
                                    <button class="btn border-0 bg-transparent">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </form>
                            </div>
                            
                            <div class="overflow-320">
                                <table class="table table-striped border">
                                    <thead class="sticky-top bg-light">
                                        <tr>
                                            <th class="bg-success text-light col-2 text-center">No <sup>o</sup></th>
                                            <th class="bg-success text-light">Items</th>
                                        </tr>
                                    </thead>
                                  
                                    <tbody id="tb">
                                        <!-- <tr class="align-middle">
                                            <td class="text-center">1</td>
                                            <td>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://ooni.com/cdn/shop/articles/20220211142347-margherita-9920_ba86be55-674e-4f35-8094-2067ab41a671.jpg?crop=center&height=800&v=1737104576&width=800" alt="" class="rounded-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                        <h5 class="m-0 ms-2">Margherita Pizza</h5>
                                                    </div>
                                                    <div>
                                                        <button class="btn btn-success btn-sm">+ Add to Cart</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> -->
                                        <!-- Data load -->               
                                    </tbody>
                                </table>
                            </div>               
                        </div>

                        <!-- Cart Order -->
                        <div class="col-lg-5 py-3">
                            <div class="border rounded-3 p-3 h-100">
                                <div class="text-center mb-3">
                                    <h3 class="text-decoration-underline m-0">Cart Order</h3>
                                </div>
                               
                                <div class="overflow-220 mb-3">
                                    <table class="table">
                                        <thead class="sticky-top bg-light">
                                            <tr>
                                                <th class="text-secondary">N<sup>o</sup></th>
                                                <th class="text-secondary">Item</th>
                                                <th class="text-secondary">Size</th>
                                                <th class="text-secondary">Qty</th>
                                                <th class="text-secondary">SubTotal</th>
                                            </tr>
                                        </thead>

                                        <tbody id="cartTable">
                                            
                                            <!-- <tr class="align-middle">
                                                <td>1</td>
                                                <td>Pizza Yummy</td>
                                                <td class="col-3">
                                                    <select name="size" id="size" class="form-select form-select-sm shadow-none border">
                                                         <option value="1">Small</option>
                                                        <option value="2">Medium</option>
                                                        <option value="3">Large</option>

                                                      
                                                    </select>
                                                </td>
                                                <td class="col-2">
                                                    <input min="1" type="number" value="1" class="form-control form-control-sm shadow-none border">
                                                </td>
                                                <td>$1.50</td>
                                            </tr> -->
                                            <!-- Cart Data -->
                                            
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div class="text-secondary">
                                        <p class="m-0 fs-5">Tax: 5%</p>
                                        <p class="m-0 fs-5">Total: <span class="fw-bold">$0.00</span></p>
                                    </div>
                                    <button type="submit" class="btn btn-success" id="orderbtn">Process Order</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Home page -->

            <input type="hidden" id="userid" name="userid" value="<?= $_SESSION['user']['user_id']?>" >
            <script>

                $(document).ready(function(e){
                    // Call getItem function
                let sizeOptions = '';
                    // getItem();
              

                function getItem(){
                    $.ajax({
                        url: 'index.php?page=homepage',
                        method: 'POST',
                        data: {
                                func: 'getItem', 
                                userid: $('#userid').val() 
                              },
                        success: function(echo){
                            // Append response to table body
                            $('#tb').html(echo);
                        }
                    });
                }

                function getSize(){
                    $.ajax({
                        url: 'index.php?page=homepage',
                        method: 'POST',
                        data: {
                                func: 'getSize', 
                              },
                        success: function(echo){
                            // Append response to table body
                            // $('#size').html(echo);
                            sizeOptions = echo;
                        }
                    });
                }

                getSize();
                getItem();

              /*  $(document).on('click', '.btn-order', function(e){
                    alert($(this).data('id'));
                    alert($(this).data('name'));
                })*/

           let cart = []; // cart array
     
        // Add to cart
        $(document).on('click','.btn-order',function(){

            const itemid = $(this).data('id');
            const name = $(this).data('name');

            const sizeId = parseInt($('#size option:selected').data('id') || 0);
            const price = parseFloat($('#size option:selected').data('price') || 0);

            // check if item with the same id AND size exists
            let exists = cart.find(item => item.itemid === itemid && item.sizeId === sizeId);
            if(exists){
                alert("Item with this size already in cart ✅");
                return;
            }

            let qty = 0; // default quantity
            let tax = 0;
            let subtotal = price * qty;
            let userid = $('#userid').val();

            // push item to cart array
            cart.push({ userid,itemid, name, sizeId, qty, tax, subtotal });

            // build table row
            let row = `
                <tr class="align-middle" data-itemid="${itemid}" data-sizeid="${sizeId}">
                    <td>${itemid}</td>
                    <td>${name}</td>
                    <td class="col-3">
                        <select class="form-select shadow-none border cart-size">
                            ${sizeOptions}
                        </select>
                    </td>
                    <td class="col-2">
                        <input min="1" type="number" value="${qty}" class="form-control shadow-none border cart-qty">
                    </td>
                    <td class="item-total">$${subtotal.toFixed(2)}</td>
                </tr>
            `;

            $('#cartTable').append(row);
            console.table(cart);
        });

        // Update array when size or quantity changes
        $(document).on('change input','.cart-size, .cart-qty',function(){

            let row = $(this).closest('tr');
            const itemid = row.data('itemid');
            const oldsizeid = row.data('sizeid');

            const newsizeId = parseInt(row.find('.cart-size option:selected').data('id') || 0);
            const price = parseFloat(row.find('.cart-size option:selected').data('price') || 0);
            const qty = parseInt(row.find('.cart-qty').val() || 0);
            const subtotal = price * qty;

            // update table
            row.find('.item-total').text(`$${subtotal.toFixed(2)}`);
            row.data('sizeid', newsizeId);

            // update cart array
            const cartItemIndex = cart.findIndex(item => item.itemid === itemid && item.sizeId === oldsizeid);
            if(cartItemIndex !== -1){
                cart[cartItemIndex].sizeId = newsizeId;
                cart[cartItemIndex].qty = qty;
                cart[cartItemIndex].subtotal = subtotal;
            }

            console.table(cart);
        });

        $(document).on('change input', '.cart-size, .cart-qty', function(){
            let row = $(this).closest('tr');
            let price = parseFloat(row.find('.cart-size option:selected').data('price') || 0);
            let qty = parseInt(row.find('.cart-qty').val() || 0);

            // Update total price
            let total = price * qty;
            row.find('.item-total').text(`$${total.toFixed(2)}`);
        });

        $('#orderbtn').on('click', function(e){
            e.preventDefault();
         
            $.ajax({
                url: 'index.php?page=homepage',
                method: 'POST',
                data: { 
                        func: 'order', 
                        cart: cart 
                    },
                    success: function(echo){
                         
                        console.log(echo);

                    }
            });

            $('#cartTable').html('Done love✅');
        });

    })
        
        </script>