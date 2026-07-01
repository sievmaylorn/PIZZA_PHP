<?php
    // require_once 'config/dbconnection.php';

    // $con = Database::connection();

    // if($con){
    //     echo 'Success connect with Database!';
    // }

    // session start
    // use this for check user login or not
    session_start();

    // get page from url if not auto to home
    $page = $_GET['page'] ?? 'homepage';

    // New var
    $publicpage = ['signin', 'signup'];

    // return false
    // !false = 1
    //return false
    // !false = 1

    //$page = signin
    // 1
    // return true
    // 0

   // check user haved login or not and have page or not
    if(!isset($_SESSION['user']) && !in_array($page, $publicpage)){
        header('Location: index.php?page=signin');
        exit;
    }

//  Call all controller form folder controller
require_once 'app/controller/HomeController.php';
require_once 'app/controller/SizeController.php';
require_once 'app/controller/ItemController.php';
require_once 'app/controller/AuthController.php';

// New controller
require_once 'app/controller/SignInController.php';
require_once 'app/controller/SignUpController.php';


// $fn = $_GET['fn'] ?? null;

 // get func from ajax if not null
 $func =  $_POST['func'] ?? null;

    switch($page){

        // for signup
        case 'signup':
            $signup = new SignUpController();

            switch($func){
                // Create case register for call signup function
                // form controller
                case 'register':
                        $signup->signup();
                break;
                                
                default:
                    $signup->index();
                break;
            }
        break;

        // for signin
        case 'signin':
            $signin = new SignInController();

            switch($func){

                // default:
                case 'login':
                    // $signin->index();
                    $signin->login();
                break;
                
                default:
                    $signin -> index();
                break;
            }
        break;


        // home page
        case 'homepage':
            // cerate object from HomeController
            $home = new HomeController();
            switch($func){

                case 'getItem':
                    $home -> getItem();
                break;

                case 'getSize':
                    $home -> getSize();
                break;

                case 'order':
                    $home -> order();
                break;

                case 'logout':
                    $home -> logout();
                break;


                // call function in HomeController like create,update,delete....
                default:
                    // default home page
                    $home->index();
                    break;
            }
        break;

        // size page
        case 'sizepage':
            // cerate object from HomeController
            $size = new SizeController();
            switch($func){  
                // Fetch data
                case 'fetchdata':
                    $size->getAllData();
                break;
                
                // Update size
                case 'update_size':
                    $size->update();
                break;

                case 'create_size':
                         $size->create();
                break;

                // Delete Size
                case 'delete_size':
                    $size->destroy();
                break;

                default:
                    
                // default home page
                    $size->index();
                break;
            }
        break;

        // item page
        case 'itempage':
            // cerate object from HomeController
            $item = new ItemController();
            switch($func){
                
                case 'create':
                    $item->create();
                break;

                case 'getAllData':
                    $item->getAllData();
                break;
                
                case 'delete':
                    $item->destroy();
                break;

                case 'update':
                    $item->update();
                break;

                default:
                    // default home page
                    $item->index();
                break;
            }
        break;
    }

?>