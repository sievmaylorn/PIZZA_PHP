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