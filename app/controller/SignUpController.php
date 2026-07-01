<?php
    require_once "app/models/SignUp.php";

    class SignUpController{

        //Navigate to login page
        public function index(){
            include 'app/views/register.php';
        }

        public function signup(){
            session_start();

            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $pass = $_POST['pass'] ?? '';

            if(empty($name) || empty($email) || empty($pass)){
                echo json_decode([
                    'success' => false,
                    'message' => 'Please fill in all fields'
                ]);
            }

            // Create an object to calling function create from model
            $signup = new SignUp();

            // change pass
             $hashPassword = password_hash($pass, PASSWORD_DEFAULT);

            // Call function create from model
            //  rs = result
            $rs = $signup -> create($name, $email, $hashPassword);

            // Check if success send user session to frontend
            if($rs){

                $_SESSION['user'] = [
                    'username' => $name,
                    'email' => $email,
                ];
                // echo json_decode(['success' => true]);

                // sent success
                echo "success";
                exit;
            }
            // If not show message error
            else{
                // echo json_decode(['success' => false, 'message' => 'Faild to Create account']);
                echo 'Faild to create account!';
            }


        }
    }

?>
