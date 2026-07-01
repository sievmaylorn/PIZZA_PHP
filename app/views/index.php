<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KH Pizza Admin Dashboard</title>

    <!-- Link CSS File -->
    <link rel="stylesheet" href="app/assets/style/style.css">

    <!-- Link BS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <!-- Link BS CSS -->

    <!-- Linked icon Boostrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
     <!-- Linked icon Boostrap -->

     <!-- Link jQuery -->
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
     <!-- Link jQuery -->

</head>

<body class="front-Rubik">

    <!-- Desktop View -->
    <div class="container-fluid p-0 d-none d-lg-flex">
        <!-- Sidebar -->
        <aside class="col-2 bg-success sticky-top" style = "height: 100vh">  
           <!-- Logo -->
            <div class="w-100 text-center py-2 border-bottom border-success-subtle">
                <img class="w-25" src="app/assets/image/pizza.png" alt="Pizza Logo">
                <h1 class="text-light mb-0 fs-4">KH<span class="text-warning"><sup>Pizza🍕</sup></span></h1>
                <p class="text-light">Let taste with me!</p>
            </div>
            <!-- Logo -->

            <!-- Menu -->
             <ul class="list-unstyled mt-4 px-2">
                <li>
                    <a href="index.php" class="text-decoration-none text-light">
                        <div class="ps-3 py-2 fs-5 hoverbg hovertext">
                            <i class="bi bi-house-door-fill"></i>
                            Home
                        </div>
                    </a>
                </li>

                <li>
                    <a href="index.php?page=sizepage" class="text-decoration-none text-light">
                        <div class="ps-3 py-2 fs-5 hoverbg hovertext">
                            <i class="bi bi-bookmark-plus-fill"></i>
                           Category
                        </div>
                    </a>
                </li>

                <li>
                    <a href="index.php?page=itempage" class="text-decoration-none text-light">
                        <div class="ps-3 py-2 fs-5 hoverbg hovertext">
                            <i class="bi bi-fork-knife"></i>
                            Items
                        </div>
                    </a>
                </li>
             </ul>

            <!-- Btn logout -->
             <div class="px-2 position-absolute bottom-0 w-100 mb-2">
                    <button data-bs-toggle="modal" data-bs-target="#logoutmodal" class="btn btn-danger w-100">
                        Logout
                    </button> 
            </div>
             <!-- Btn logout -->

            <!-- Menu -->
        </aside>

    <!-- Main Content -->
    <main class="col-10 p-0">
            <header class="d-flex justify-content-between align-items-center bg-light p-3 border-bottom border-success-subtle">
                <p class="m-0 mb-0">Our Pizza is very delicious!😋</p>
                <p class="m-0 mb-0 text-secondary"><i class="bi bi-person-fill fs-4"></i> Mr/Mrs. <?= $_SESSION['user']['username']?> </p>
            </header>
              
            <?php include $views ?>
            
    </main>
     <!-- Main Content -->
 </div> 

 <!-- Btn ask for logout -->
 <div class="modal fade" id="logoutmodal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Logout form</h3>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form  id="formLogout">
                        <h5 class="text-center">Are you sure you want to logout? 🤔</h5>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">No</button>
                            <button data-bs-toggle="modal" data-bs-target="#logoutmodal" class="btn btn-danger">
                                Yes
                            </button>
                        </div>
                    </form>
                </div>
            </div>  
        </div>
    </div>
 <!-- Btn ask for logout -->
    
  
    <!-- Page not found in Phone -->
    <div class="container d-lg-none d-flex flex-column justify-content-center align-items-center" style="height: 100vh;">
        <div class="text-center">
            <h2 class="text-danger">This page doesn't support on phone! 😒</h2>
            <p>Let open on Laptop😘</p>
        </div>
        <img src="app/assets/image/Not found.gif" alt="Not supported on mobile" class="w-100 mb-3">
    </div>
     <!-- Page not found in Phone -->

    
    <script src="app/assets/js/preview.js"></script>
   
</body>
<script>

  $(document).ready(function() {
    $('#formLogout').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: 'index.php?page=homepage',
            method: 'POST',
            data: {
                func: 'logout'
            },
            success: function(res) {
                if (res) {
                    window.location.href = "index.php";
                }
            }
        });
    });
});


</script>
</html>