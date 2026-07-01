<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Account</title>

   <!-- Php link from link.php, header link -->
   <?php include 'app/views/includes/links.php' ?>
   <!-- Php link from link.php, header link -->
</head>
<body>
    <div class="container-fluid d-flex align-items-center justify-content-center" style="height: 100vh;">
        <div class="col-10 col-sm-8 col-md-6 col-lg-4 px-5 py-4 rounded-4 shadow-lg bg-white">
            <div class="text-center mb-4">
                <img src="app/assets/image/pizza.png" alt="Pizza Logo" width="120px">
                <h2 class="mb-0">Pizza<span class="text-success">.KH</span></h2>
                <p class="text-secondary">Please fill in the form to create your account</p>
            </div>
           
            <form id="signupform">
                <div class="mb-3">
                    <input required id="nameoremail" name="nameoremail" type="text" class="form-control shadow-none border" placeholder="Username">
                </div>
                <div class="mb-3">
                    <input required id="email" name="email" type="email" class="form-control shadow-none border" placeholder="Email">
                </div>
                <div class="mb-3">
                    <input required id="password" name="password" type="password" class="form-control shadow-none border" placeholder="Password">
                </div>
                <hr>
                <button type="submit" class="btn btn-success w-100">
                    Sign Up
                </button>
                <p class="text-center mt-3 mb-0">
                    Do you have an account? 
                    <!-- <a href="index.php?page=auth&fn=signupform" class="text-decoration-none text-primary">
                        Sign In
                    </a> -->

                    <a href="index.php?page=auto" class="text-decoration-none text-primary">
                        Sign In
                    </a>
                </p>
            </form>
        </div>
    </div>

       <!-- Mobile View -->
    <div  class="container-fluid d-flex justify-content-center align-items-center d-lg-none" style="height: 100vh;">
        <div class="text-center">
            <h2 class="text-danger">This page doesn't support on phone! 😒</h2>
            <p>Let open on Ur Laptop!😘</p>
        </div>
        <img src="app/assets/image/Not found.gif" alt="Not supported on mobile" class="w-100 mb-3">
    </div>
     <!-- Mobile View -->
</body>

<script >
    
$(document).ready(function(){
    // Listen to id signupform that submit data or not
    $('#signupform').on('submit', function(e){

        e.preventDefault(); //Prevent reload page

        // Declare var to get value from input
        let name = $('#nameoremail').val();
        let email = $('#email').val();
        let pass = $('#password').val();

        console.log(name, email, pass);

        // syntax ajax
        $.ajax({
            url: 'index.php?page=signup',
            method: 'POST',
            data: {
                func: 'register',
                name: name,
                email: email,
                pass: pass
            },
            // dataType: 'json',
            success: function(res){
                // Success message
                // console.log('Register success:', res);

                if(res){
                    window.location.href = 'index.php';
                }else{
                    alert('Error:' +res);
                }
            },
            error: function(){
                // Error message
                // console.log('Error occurred during register.');
            }
        });

        // Clear input form 
        $('#nameoremail').val('');
        $('#email').val('');
        $('#password').val('');
    });
});


</script>

</html>
