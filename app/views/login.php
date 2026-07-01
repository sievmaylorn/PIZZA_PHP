<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Account</title>

    <!-- Php link from link.php, header link -->
   <?php include 'app/views/includes/links.php' ?>
   <!-- Php link from link.php, header link -->

</head>
<body>
    <div class="container-fluid d-none d-lg-flex align-items-center justify-content-center" style="height: 100vh;">
        <div class="col-10 col-sm-8 col-md-6 col-lg-4 px-5 py-4 rounded-4 shadow-lg bg-white">
            <div class="text-center mb-4">
                <img src="app/assets/image/pizza.png" alt="Pizza Logo" width="120">
                <h2 class="mb-0">Pizza<span class="text-success">.KH</span></h2>
                <p class="text-secondary">Please field in the form to sign in</p>
            </div>
            <form id="signinForm">
                <div class="mb-3">
                    <input 
                        required 
                        id="nameoremail" 
                        name="nameoremail" 
                        type="text" 
                        class="form-control shadow-none border" 
                        placeholder="Username or Email"
                    >
                </div>
                <div class="mb-3">
                    <input 
                        required 
                        id="password" 
                        name="password" 
                        type="password" 
                        class="form-control shadow-none border" 
                        placeholder="Password"
                    >
                </div>
                <hr>
                <button type="submit" class="btn btn-success w-100">
                    Sign In
                </button>
                <p class="text-center mt-3 mb-0">
                    Don't have an account? 
                    <!-- <a href="./register.html" class="text-decoration-none text-primary">
                        Register here
                    </a> -->

                    <a href="index.php?page=signup" class="text-decoration-none text-primary">
                        Register Here
                    </a>

                </p>
            </form>
        </div>
        
    </div>

    <!-- Mobile View -->
<div class="container-fluid d-flex flex-column justify-content-center align-items-center d-lg-none" style="height: 100vh;">
   
    <!-- Text below -->
    <div class="text-center">
        <h2 class="text-danger">This page doesn't support on phone! 😒</h2>
        <p>Let open on Ur Laptop! 😘</p>
    </div>
     
    <img src="app/assets/image/Not found.gif" alt="Not supported on mobile" class="w-100 mb-3">

</div>
<!-- Mobile View -->

</body>
  <script>
    $(document).ready(function(){
        $('#signinForm').on('submit',function(e){
            e.preventDefault();

            let nameoremail = $('#nameoremail').val();
            let password = $('#password').val();

            console.log(nameoremail,password);

            // syntax ajax
            $.ajax({
                url:'index.php?page=signin',
                method:'POST',
                data:{   
                    func:'login',
                    nameoremail:nameoremail,
                    pass:password,
                },
                success: function(res){
                    if (res) {
                        window.location.href = 'index.php?page=homepage'; 
                    } else {
                        console.log('Error: ' + res);
                    }
                },
                error:function(res){
                    console.log(res);
                }
            })

            $('#nameoremail').val('');
            $('#password').val('')
        })
    })
</script>

</html>
